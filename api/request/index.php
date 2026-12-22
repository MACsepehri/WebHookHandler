<?php

header('Content-Type: application/json');

$rawBody = file_get_contents('php://input');
$decodedBody = json_decode($rawBody, true);
$body = (is_array($decodedBody)) ? $decodedBody : $rawBody;

$token = [
    $_POST['token'] ?? null,
    $_GET['token'] ?? null,
    is_array($body) ? ($body['token'] ?? null) : null
];

if (!$token[0] && !$token[1] && !$token[2]) {
    echo json_encode([
        'success' => false,
        'message' => 'Please enter your token'
    ]);
    exit;
}

require_once __DIR__ . '/../db/index.php';

$resolvedToken = $token[0] ?? $token[1] ?? $token[2];

// remove the token from the payload so it is not saved as part of the body
if (is_array($body)) {
    unset($body['token']);
}
$db = getByHash($resolvedToken);

if (!$db || $db['method'] !== $_SERVER['REQUEST_METHOD']) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
    exit;
}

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