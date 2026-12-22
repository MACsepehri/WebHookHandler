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
$cache = getCacheByToken($resolvedToken);
echo json_encode([
    'success' => true,
    'cache' => $cache
]);