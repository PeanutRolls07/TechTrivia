<?php

require_once __DIR__ . '/../config/ai.php';

class GeminiApiException extends RuntimeException
{
    private $status;
    private $quota;
    private $diagnostics;
    private $category;

    public function __construct($message, $status = 0, $quota = false, array $diagnostics = [], $category = 'provider_error')
    {
        parent::__construct($message);
        $this->status = (int)$status;
        $this->quota = (bool)$quota;
        $this->diagnostics = $diagnostics;
        $this->category = $category;
    }

    public function getStatus() { return $this->status; }
    public function isQuotaError() { return $this->quota; }
    public function getDiagnostics() { return $this->diagnostics; }
    public function getCategory() { return $this->category; }
}

class GeminiClient
{
    public function generateQuestions($category, $difficulty, $quantity)
    {
        if (GEMINI_API_KEY === '') {
            throw new GeminiApiException('Gemini API key is not configured.');
        }

        $quantity = max(1, min(AI_DEFAULT_BATCH_SIZE, (int)$quantity));
        $prompt = $this->buildPrompt($category, $difficulty, $quantity);
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/'
            . rawurlencode(GEMINI_MODEL) . ':generateContent';
        $body = [
            'contents' => [['parts' => [['text' => $prompt]]]],
            'generationConfig' => [
                'temperature' => 0.35,
                'responseMimeType' => 'application/json',
                'responseJsonSchema' => [
                    'type' => 'array',
                    'items' => [
                        'type' => 'object',
                        'properties' => [
                            'question_text' => ['type' => 'string'],
                            'category' => ['type' => 'string'],
                            'difficulty' => ['type' => 'string'],
                            'choices' => [
                                'type' => 'array',
                                'minItems' => 4,
                                'maxItems' => 4,
                                'items' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'choice_text' => ['type' => 'string'],
                                        'is_correct' => ['type' => 'boolean'],
                                    ],
                                    'required' => ['choice_text', 'is_correct'],
                                ],
                            ],
                        ],
                        'required' => ['question_text', 'category', 'difficulty', 'choices'],
                    ],
                ],
            ],
        ];

        $last = null;
        for ($attempt = 0; $attempt < 3; $attempt++) {
            $response = $this->request($url, $body);
            $status = $response['status'];
            $decoded = $response['json'];
            if ($status >= 200 && $status < 300) {
                $candidates = is_array($decoded['candidates'] ?? null) ? $decoded['candidates'] : [];
                $promptFeedback = is_array($decoded['promptFeedback'] ?? null) ? $decoded['promptFeedback'] : [];
                $candidate = is_array($candidates[0] ?? null) ? $candidates[0] : [];
                $finishReason = (string)($candidate['finishReason'] ?? '');
                $parts = is_array($candidate['content']['parts'] ?? null) ? $candidate['content']['parts'] : [];
                $textParts = [];
                $partTypes = [];
                foreach ($parts as $part) {
                    if (!is_array($part)) continue;
                    $partTypes[] = implode(',', array_keys($part));
                    if (isset($part['text']) && is_string($part['text'])) {
                        $textParts[] = $part['text'];
                    }
                }
                $text = trim(implode('', $textParts));
                $responseDiagnostics = array_merge($response['diagnostics'] ?? [], [
                    'candidate_count' => count($candidates),
                    'part_count' => count($parts),
                    'part_types' => array_slice($partTypes, 0, 10),
                    'finish_reason' => $finishReason,
                    'prompt_feedback_keys' => array_keys($promptFeedback),
                    'prompt_block_reason' => (string)($promptFeedback['blockReason'] ?? ''),
                    'response_error_keys' => array_keys(is_array($decoded['error'] ?? null) ? $decoded['error'] : []),
                ]);
                if ($text === '') {
                    $blocked = !empty($promptFeedback['blockReason']) || in_array($finishReason, ['SAFETY', 'BLOCKLIST', 'PROHIBITED_CONTENT', 'RECITATION'], true);
                    throw new GeminiApiException(
                        $blocked ? 'Gemini blocked the response.' : 'Gemini returned no text content.',
                        $status,
                        false,
                        $responseDiagnostics,
                        $blocked ? 'safety_block' : (empty($candidates) ? 'empty_response' : 'unsupported_response')
                    );
                }
                try {
                    $questions = json_decode($text, true, 512, JSON_THROW_ON_ERROR);
                } catch (JsonException $jsonError) {
                    throw new GeminiApiException('Gemini returned malformed JSON.', $status, false, $responseDiagnostics, 'malformed_json');
                }
                if (!is_array($questions)) {
                    throw new GeminiApiException('Gemini returned unsupported JSON.', $status, false, $responseDiagnostics, 'unsupported_response');
                }
                return $questions;
            }

            $message = $decoded['error']['message'] ?? 'Gemini API request failed.';
            $quota = $status === 429 || stripos($message, 'quota') !== false || stripos($message, 'rate') !== false;
            $last = new GeminiApiException($message, $status, $quota, array_merge($response['diagnostics'] ?? [], [
                'response_error_keys' => array_keys(is_array($decoded['error'] ?? null) ? $decoded['error'] : []),
            ]), $quota ? 'quota' : 'provider_error');
            if (!in_array($status, [429, 500, 502, 503, 504], true)) {
                throw $last;
            }
            if ($quota && $attempt === 2) {
                throw $last;
            }
            usleep((int)(250000 * (2 ** $attempt)));
        }

        throw $last ?: new GeminiApiException('Gemini API request failed.');
    }

    private function buildPrompt($category, $difficulty, $quantity)
    {
        return "Generate {$quantity} technology-education multiple-choice questions. "
            . "Use category exactly: " . json_encode($category) . "; difficulty exactly: " . json_encode($difficulty) . ". "
            . "Each question must have exactly four choices and exactly one correct choice. "
            . "Choices must be distinct, reasonable, concise, and each no longer than 100 characters. "
            . "Question text must be no longer than 255 characters. Return only a JSON array, with no Markdown or explanation. "
            . "Do not repeat these existing questions: " . json_encode($this->existingQuestionHints());
    }

    private function existingQuestionHints()
    {
        // The model performs final duplicate checks locally; this list only
        // reduces obvious repeats without exposing the whole database.
        return [];
    }

    private function request($url, array $body)
    {
        if (!function_exists('curl_init')) {
            throw new GeminiApiException('PHP cURL extension is not enabled.', 0);
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 45,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'x-goog-api-key: ' . GEMINI_API_KEY,
            ],
            CURLOPT_POSTFIELDS => json_encode($body),
        ]);
        if (GEMINI_CA_BUNDLE !== '') {
            curl_setopt($ch, CURLOPT_CAINFO, GEMINI_CA_BUNDLE);
        }
        $raw = curl_exec($ch);
        $error = curl_error($ch);
        $errno = curl_errno($ch);
        $info = curl_getinfo($ch);
        $status = (int)($info['http_code'] ?? 0);
        $diagnostics = [
            'curl_errno' => $errno,
            'curl_error' => $error,
            'http_status' => $status,
            'namelookup_time' => (float)($info['namelookup_time'] ?? 0),
            'connect_time' => (float)($info['connect_time'] ?? 0),
            'starttransfer_time' => (float)($info['starttransfer_time'] ?? 0),
            'total_time' => (float)($info['total_time'] ?? 0),
            'primary_ip' => (string)($info['primary_ip'] ?? ''),
        ];
        // The handle is released automatically when this scope ends on modern PHP.
        if ($raw === false) {
            throw new GeminiApiException('Could not connect to Gemini: ' . ($error ?: 'Unknown cURL error.'), $status, false, $diagnostics);
        }
        $json = json_decode($raw, true);
        return ['status' => $status, 'json' => is_array($json) ? $json : [], 'diagnostics' => $diagnostics];
    }
}
