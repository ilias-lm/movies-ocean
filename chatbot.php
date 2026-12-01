<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function oc_json(int $status, array $body): void {
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if (empty($_SESSION['email'])) {
    oc_json(401, ['error' => 'Please log in to use Ocean Bot.']);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    oc_json(405, ['error' => 'Method not allowed.']);
}

// Accept both JSON requests and the URL-encoded form data sent by chatbot.js.
$rawInput = file_get_contents('php://input') ?: '';
$input = json_decode($rawInput, true);

if (!is_array($input)) {
    $input = $_POST;
}
if (!is_array($input)) {
    oc_json(400, ['error' => 'Invalid request.']);
}

$message = trim((string)($input['message'] ?? ''));
$length = function_exists('mb_strlen') ? mb_strlen($message, 'UTF-8') : strlen($message);
if ($message === '' || $length > 300) {
    oc_json(400, ['error' => 'Enter a message of up to 300 characters.']);
}

$botSecret = trim((string)@file_get_contents(__DIR__ . '/bot_secret.txt'));
$botUrl = 'http://127.0.0.1:5005/chat';

$history = $_SESSION['ocean_bot_history'] ?? [];
if (!is_array($history)) $history = [];
$username = (string)($_SESSION['username'] ?? '');
$payload = json_encode([
    'message' => $message,
    'history' => array_slice($history, -8),
    'username' => function_exists('mb_substr') ? mb_substr($username, 0, 50, 'UTF-8') : substr($username, 0, 50),
    'lang' => 'auto'
], JSON_UNESCAPED_UNICODE);

if (!function_exists('curl_init')) {
    oc_json(500, ['error' => 'PHP cURL is disabled. Enable php_curl in WAMP and restart Apache.']);
}

$ch = curl_init($botUrl);
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'X-Bot-Secret: ' . $botSecret],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 3,
    CURLOPT_TIMEOUT => 20
]);
$response = curl_exec($ch);
$error = curl_error($ch);
$status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($response === false) {
    error_log('Ocean Bot connection failed: ' . $error);
    oc_json(503, ['error' => 'Ocean Bot is offline. Start the Python service and try again.']);
}
$data = json_decode($response, true);
if ($status !== 200 || !is_array($data) || !isset($data['reply'])) {
    error_log('Ocean Bot HTTP ' . $status . ': ' . substr($response, 0, 400));
    oc_json(502, ['error' => 'Ocean Bot could not process the message.']);
}

$reply = (string)$data['reply'];
$history[] = ['role' => 'user', 'content' => $message];
$history[] = ['role' => 'assistant', 'content' => $reply];
$_SESSION['ocean_bot_history'] = array_slice($history, -8);

oc_json(200, [
    'reply' => $reply,
    'movies' => is_array($data['movies'] ?? null) ? $data['movies'] : [],
    'suggestions' => is_array($data['suggestions'] ?? null) ? $data['suggestions'] : [],
    'language' => (string)($data['debug']['language'] ?? 'en')
]);
?>
