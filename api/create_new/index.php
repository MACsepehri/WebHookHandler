<?php

require_once __DIR__ . '/../db/index.php';

header('Content-Type: application/json');

$hash = createHash('POST');
$result = getByHash($hash);

echo json_encode([
    'success' => true,
    'token' => $hash,
    'data' => $result
]);