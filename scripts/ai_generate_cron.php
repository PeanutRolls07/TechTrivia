<?php
// Run from cron/task scheduler after configuring GEMINI_API_KEY:
// php scripts/ai_generate_cron.php "JavaScript" medium 50
require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../models/AiQuestion.php';
if (PHP_SAPI !== 'cli') exit("CLI only\n");
$category = $argv[1] ?? getenv('AI_AUTO_CATEGORY') ?: 'General';
$difficulty = $argv[2] ?? getenv('AI_AUTO_DIFFICULTY') ?: 'easy';
$target = min(AI_MAX_QUESTIONS_PER_RUN, max(1, (int)($argv[3] ?? getenv('AI_AUTO_QUANTITY') ?: 50)));
$model = new AiQuestion(); $session = 'auto-' . bin2hex(random_bytes(12)); $created = 0;
while ($created < $target) {
    try { $result = $model->generateBatch($category, $difficulty, min(AI_DEFAULT_BATCH_SIZE, $target - $created), 'automatic', $session, 0); $created += $result['inserted']; echo "Progress: {$created}/{$target}\n"; if ($result['inserted'] === 0) break; sleep(1); }
    catch (Throwable $e) { fwrite(STDERR, 'Generation paused: ' . $e->getMessage() . "\n"); break; }
}
echo "Finished with {$created}/{$target} pending questions.\n";
