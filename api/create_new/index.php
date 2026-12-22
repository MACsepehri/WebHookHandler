<?php

require_once __DIR__ . '/../db/index.php';

header('Content-Type: application/json');

$method = [$_POST['method']??null,$_GET['method']??null];
if (!$method[0] && !$method[1]) {
    echo json_encode([
        'success' => false,
        'message' => 'Please enter your method'
    ]);
    exit;
}
if ($method[0]) { $hash = createHash($method[0]); } else {
    $hash = createHash($method[1]);
}
$result = getByHash($hash);

echo json_encode([
    'success' => true,
    'token' => $hash,
    'data' => $result
]);