<?php

// This endpoint is consumed by fetch(), so PHP warnings/notices must never be
// mixed into its JSON response.
ini_set('display_errors', '0');
$aiResponseSent = false;

function ai_json_response(array $payload, $status = 200)
{
    global $aiResponseSent;
    $aiResponseSent = true;
    http_response_code((int)$status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES);
    exit;
}

function ai_redacted_log_message($message)
{
    $message = preg_replace('/(key|token|secret)[^\s:=]*\s*[:=]\s*[^\s,]+/i', '$1=[REDACTED]', (string)$message);
    if (defined('GEMINI_API_KEY') && GEMINI_API_KEY !== '') {
        $message = str_replace(GEMINI_API_KEY, '[REDACTED]', $message);
    }
    return substr($message, 0, 500);
}

register_shutdown_function(function () use (&$aiResponseSent) {
    if ($aiResponseSent) {
        return;
    }
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
        error_log('[AI endpoint] fatal error: ' . ai_redacted_log_message($error['message']));
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'The AI service encountered an internal server error.']);
    }
});

set_error_handler(function ($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) {
        return false;
    }
    throw new ErrorException($message, 0, $severity, $file, $line);
});

require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../models/AiQuestion.php';
require_once __DIR__ . '/../models/Question.php';

if (!is_admin()) {
    ai_json_response(['success' => false, 'message' => 'Forbidden.'], 403);
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$model = new AiQuestion();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !verify_csrf($_POST['csrf_token'] ?? '')) {
    ai_json_response(['success' => false, 'message' => 'Invalid CSRF token.'], 419);
}

try {
    if ($action === 'list_pending') {
        ai_json_response(['success' => true, 'questions' => $model->pending()]);
    }

    if ($action === 'generate_batch') {
        $category = trim($_POST['category'] ?? '');
        $difficulty = trim($_POST['difficulty'] ?? '');
        $quantity = (int)($_POST['quantity'] ?? AI_DEFAULT_BATCH_SIZE);
        $session = preg_replace('/[^a-zA-Z0-9_-]/', '', $_POST['generation_session'] ?? bin2hex(random_bytes(16)));
        $result = $model->generateBatch($category, $difficulty, $quantity, 'manual', $session, (int)$_SESSION['user_id']);
        ai_json_response(['success' => true, 'session' => $session, 'result' => $result, 'pending' => $model->pending()]);
    }

    $id = (int)($_POST['id'] ?? 0);
    if ($action === 'approve') {
        ai_json_response(['success' => $model->approve($id, (int)$_SESSION['user_id']), 'pending' => $model->pending()]);
    }
    if ($action === 'reject') {
        ai_json_response(['success' => $model->reject($id, (int)$_SESSION['user_id'], $_POST['reason'] ?? ''), 'pending' => $model->pending()]);
    }

    ai_json_response(['success' => false, 'message' => 'Unknown action.'], 400);
} catch (GeminiApiException $e) {
    $status = $e->getStatus();
    $providerMessage = strtolower($e->getMessage());
    $quota = $e->isQuotaError() || $status === 429;
    $diagnostics = $e->getDiagnostics();
    $category = $e->getCategory();

    if (getenv('GEMINI_API_KEY') === false || getenv('GEMINI_API_KEY') === '') {
        $message = 'Gemini API key is missing. Configure GEMINI_API_KEY in PowerShell, then restart the PHP server.';
        $responseCode = 503;
        $category = 'missing_api_key';
    } elseif ($quota) {
        $message = 'Gemini FREE API quota or rate limit reached. Wait and try again later.';
        $responseCode = 429;
        $category = 'quota';
    } elseif (in_array($status, [401, 403], true) || ($status === 400 && strpos($providerMessage, 'api key') !== false)) {
        $message = 'Gemini rejected the configured API key. Check GEMINI_API_KEY and try again.';
        $responseCode = 502;
        $category = 'authentication';
    } elseif ($status === 0) {
        $message = 'Could not connect to Gemini. Check internet access and PHP cURL support.';
        $responseCode = 502;
        $category = 'connection';
    } elseif ($status >= 500) {
        $message = 'Gemini is temporarily unavailable. Please try again later.';
        $responseCode = 502;
        $category = 'provider_unavailable';
    } elseif ($status === 400) {
        $message = 'Gemini rejected the generation request format. Check the model request configuration.';
        $responseCode = 502;
        $category = 'invalid_request';
    } elseif ($category === 'safety_block') {
        $message = 'Gemini blocked this response for safety reasons. Try a different request.';
        $responseCode = 502;
    } elseif ($category === 'empty_response') {
        $message = 'Gemini returned no candidates or text content.';
        $responseCode = 502;
    } elseif ($category === 'malformed_json') {
        $message = 'Gemini returned text that was not valid JSON.';
        $responseCode = 502;
    } else {
        $message = 'Gemini returned an invalid or unsupported response.';
        $responseCode = 502;
        $category = $category ?: 'unsupported_response';
    }

    error_log('[AI endpoint] Gemini failure status=' . $status
        . ' model=' . GEMINI_MODEL
        . ' errno=' . (int)($diagnostics['curl_errno'] ?? 0)
        . ' curl_error=' . ai_redacted_log_message($diagnostics['curl_error'] ?? '')
        . ' ip=' . preg_replace('/[^0-9a-fA-F:.]/', '', (string)($diagnostics['primary_ip'] ?? ''))
        . ' connect_s=' . (float)($diagnostics['connect_time'] ?? 0)
        . ' total_s=' . (float)($diagnostics['total_time'] ?? 0)
        . ' candidates=' . (int)($diagnostics['candidate_count'] ?? -1)
        . ' parts=' . (int)($diagnostics['part_count'] ?? -1)
        . ' finish=' . preg_replace('/[^A-Z_]/', '', (string)($diagnostics['finish_reason'] ?? ''))
        . ' block=' . preg_replace('/[^A-Z_]/', '', (string)($diagnostics['prompt_block_reason'] ?? ''))
        . ' error_keys=' . implode(',', array_slice((array)($diagnostics['response_error_keys'] ?? []), 0, 10))
        . ' message=' . ai_redacted_log_message($e->getMessage()));
    ai_json_response(['success' => false, 'category' => $category, 'quota' => $quota, 'message' => $message], $responseCode);
} catch (Throwable $e) {
    error_log('[AI endpoint] unexpected failure: ' . ai_redacted_log_message($e->getMessage()));
    ai_json_response(['success' => false, 'message' => 'The AI request could not be completed.'], 500);
}
