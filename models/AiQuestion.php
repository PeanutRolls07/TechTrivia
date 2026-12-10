<?php

require_once __DIR__ . '/Model.php';
require_once __DIR__ . '/../core/GeminiClient.php';

class AiQuestion extends Model
{
    protected $table = 'ai_question_pending';
    private $allowedDifficulties = ['easy', 'medium', 'hard'];

    protected function getPrimaryKey() { return 'ai_question_id'; }

    public function pending($limit = 200)
    {
        $limit = max(1, min(500, (int)$limit));
        $stmt = $this->conn->prepare("SELECT * FROM ai_question_pending WHERE status = 'pending' ORDER BY created_at DESC LIMIT {$limit}");
        $stmt->execute();
        $rows = $stmt->fetchAll();
        foreach ($rows as &$row) {
            $row['choices'] = json_decode($row['choices_json'], true) ?: [];
            unset($row['choices_json']);
        }
        return $rows;
    }

    public function countForSession($session)
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM ai_question_pending WHERE generation_session = :session AND status <> 'rejected'");
        $stmt->execute([':session' => $session]);
        return (int)$stmt->fetchColumn();
    }

    public function generateBatch($category, $difficulty, $quantity, $source, $session, $createdBy)
    {
        $category = trim((string)$category);
        $difficulty = trim((string)$difficulty);
        $quantity = max(1, min(AI_DEFAULT_BATCH_SIZE, (int)$quantity));
        if ($category === '' || strlen($category) > 60 || !in_array($difficulty, $this->allowedDifficulties, true)) {
            throw new InvalidArgumentException('Invalid category or difficulty.');
        }

        $client = new GeminiClient();
        $raw = $client->generateQuestions($category, $difficulty, $quantity);
        if (isset($raw['questions']) && is_array($raw['questions'])) {
            $raw = $raw['questions'];
        }
        if (!is_array($raw)) {
            throw new InvalidArgumentException('Gemini response must be a JSON array.');
        }

        $inserted = 0;
        $rejected = 0;
        foreach (array_slice($raw, 0, $quantity) as $question) {
            $validated = $this->validateQuestion($question, $category, $difficulty);
            if ($validated === null || $this->questionExists($validated['question_text'], $validated['question_hash'])) {
                $rejected++;
                continue;
            }
            $stmt = $this->conn->prepare(
                "INSERT IGNORE INTO ai_question_pending
                 (question_hash, question_text, difficulty, category, choices_json, source, generation_session, created_by)
                 VALUES (:hash, :text, :difficulty, :category, :choices, :source, :session, :created_by)"
            );
            $stmt->execute([
                ':hash' => $validated['question_hash'],
                ':text' => $validated['question_text'],
                ':difficulty' => $validated['difficulty'],
                ':category' => $validated['category'],
                ':choices' => json_encode($validated['choices']),
                ':source' => $source === 'automatic' ? 'automatic' : 'manual',
                ':session' => substr((string)$session, 0, 64),
                ':created_by' => $createdBy > 0 ? $createdBy : null,
            ]);
            $inserted += $stmt->rowCount();
        }
        return ['inserted' => $inserted, 'rejected' => $rejected, 'received' => count($raw)];
    }

    public function approve($id, $adminId)
    {
        $this->conn->beginTransaction();
        try {
            $stmt = $this->conn->prepare("SELECT * FROM ai_question_pending WHERE ai_question_id = :id AND status = 'pending' FOR UPDATE");
            $stmt->execute([':id' => (int)$id]);
            $pending = $stmt->fetch();
            if (!$pending) throw new RuntimeException('Pending question not found.');
            $choices = json_decode($pending['choices_json'], true);
            $validated = $this->validateQuestion([
                'question_text' => $pending['question_text'],
                'difficulty' => $pending['difficulty'],
                'category' => $pending['category'],
                'choices' => $choices,
            ], $pending['category'], $pending['difficulty']);
            if ($validated === null || $this->existingDatabaseQuestion($validated['question_text'])) {
                throw new RuntimeException('Question is invalid or already exists.');
            }

            $insert = $this->conn->prepare("INSERT INTO question (question_text, difficulty, category) VALUES (:text, :difficulty, :category)");
            $insert->execute([':text' => $validated['question_text'], ':difficulty' => $validated['difficulty'], ':category' => $validated['category']]);
            $questionId = (int)$this->conn->lastInsertId();
            $choiceInsert = $this->conn->prepare("INSERT INTO choice (question_id, choice_text, is_correct) VALUES (:question_id, :text, :correct)");
            foreach ($validated['choices'] as $choice) {
                $choiceInsert->execute([':question_id' => $questionId, ':text' => $choice['choice_text'], ':correct' => $choice['is_correct'] ? 1 : 0]);
            }
            $update = $this->conn->prepare("UPDATE ai_question_pending SET status = 'approved', reviewed_by = :reviewer, reviewed_at = NOW() WHERE ai_question_id = :id");
            $update->execute([':reviewer' => (int)$adminId, ':id' => (int)$id]);
            $this->conn->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) $this->conn->rollBack();
            return false;
        }
    }

    public function reject($id, $adminId, $reason = '')
    {
        $stmt = $this->conn->prepare("UPDATE ai_question_pending SET status = 'rejected', reviewed_by = :reviewer, reviewed_at = NOW(), rejection_reason = :reason WHERE ai_question_id = :id AND status = 'pending'");
        return $stmt->execute([':reviewer' => (int)$adminId, ':reason' => substr(trim((string)$reason), 0, 255), ':id' => (int)$id]) && $stmt->rowCount() === 1;
    }

    private function validateQuestion($question, $category, $difficulty)
    {
        if (!is_array($question)) return null;
        $text = trim((string)($question['question_text'] ?? ''));
        $actualCategory = trim((string)($question['category'] ?? $category));
        $actualDifficulty = strtolower(trim((string)($question['difficulty'] ?? $difficulty)));
        $choices = $question['choices'] ?? null;
        if ($text === '' || strlen($text) > 255 || $actualCategory !== $category || $actualDifficulty !== $difficulty || strlen($actualCategory) > 60 || !in_array($actualDifficulty, $this->allowedDifficulties, true) || !is_array($choices) || count($choices) !== 4) return null;
        $correct = 0;
        $cleanChoices = [];
        foreach ($choices as $choice) {
            $choiceText = trim((string)($choice['choice_text'] ?? ''));
            $isCorrect = !empty($choice['is_correct']);
            if ($choiceText === '' || strlen($choiceText) > 100) return null;
            if ($isCorrect) $correct++;
            $cleanChoices[] = ['choice_text' => $choiceText, 'is_correct' => $isCorrect];
        }
        if ($correct !== 1 || count(array_unique(array_map(function ($c) { return strtolower($c['choice_text']); }, $cleanChoices))) !== 4) return null;
        return ['question_text' => $text, 'difficulty' => $actualDifficulty, 'category' => $actualCategory, 'choices' => $cleanChoices, 'question_hash' => $this->hash($text)];
    }

    private function questionExists($text, $hash)
    {
        return $this->existingDatabaseQuestion($text) || (bool)$this->findOneBy('question_hash', $hash);
    }

    private function existingDatabaseQuestion($text)
    {
        $stmt = $this->conn->prepare("SELECT question_id FROM question WHERE LOWER(TRIM(question_text)) = LOWER(TRIM(:text)) LIMIT 1");
        $stmt->execute([':text' => $text]);
        return (bool)$stmt->fetchColumn();
    }

    private function hash($text) { return hash('sha256', strtolower(preg_replace('/\s+/', ' ', trim($text)))); }
}
