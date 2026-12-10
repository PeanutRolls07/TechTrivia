<?php
require_once __DIR__ . '/../autoload.php';
if ( !is_admin() ) redirect_to('../index.php');
require_once __DIR__ . '/../models/Question.php';
$questionModel = new Question();
$categories = $questionModel->getCategories();
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>AI Question Generator - CEZ Admin</title>
<link rel="stylesheet" href="../assets/css/admin.css"><link rel="stylesheet" href="../assets/css/ai_generator.css">
</head><body>
<main class="ai-page">
  <a href="admin.php">← Back to Admin Panel</a>
  <h1>AI Question Generator</h1>
  <p>Generated questions stay pending until you approve them individually.</p>
  <form id="aiGenerateForm" class="ai-form">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
    <label>Category<select name="category" required><?php foreach ($categories as $category): ?><option><?= htmlspecialchars($category) ?></option><?php endforeach; ?></select></label>
    <label>Difficulty<select name="difficulty"><option value="easy">Easy</option><option value="medium">Medium</option><option value="hard">Hard</option></select></label>
    <label>Quantity<input name="quantity" type="number" min="1" max="50" value="50" required></label>
    <button type="submit">Generate Questions</button>
  </form>
  <p id="aiStatus" role="status"></p>
  <section><h2>Pending Review</h2><div id="pendingQuestions"></div></section>
</main>
<script>window.aiCsrf = <?= json_encode(csrf_token()) ?>;</script>
<script src="../assets/js/ai_generator.js"></script>
</body></html>
