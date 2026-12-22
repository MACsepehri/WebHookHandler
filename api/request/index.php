<?php

header('Content-Type: application/json');

$token = [
    $_POST['token'] ?? null,
    $_GET['token'] ?? null
];

if (!$token[0] && !$token[1]) {
    echo json_encode([
        'success' => false,
        'message' => 'Please enter your token'
    ]);
    exit;
}

require_once __DIR__ . '/../db/index.php';

$resolvedToken = $token[0] ?? $token[1];
$db = getByHash($resolvedToken);

if (!$db || $db['method'] !== $_SERVER['REQUEST_METHOD']) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
    exit;
}

$rawBody = file_get_contents('php://input');
$decodedBody = json_decode($rawBody, true);
$body = (json_last_error() === JSON_ERROR_NONE) ? $decodedBody : $rawBody;

$saved = appendCacheByToken($resolvedToken, [
    'method' => $_SERVER['REQUEST_METHOD'],
    'received_at' => date('c'),
    'headers' => function_exists('getallheaders') ? getallheaders() : [],
    'query' => $_GET,
    'body' => $body,
]);

if (!$saved) {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to save request body'
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Request has successfully saved'
]);
exit;