<?php
header('Content-Type: application/json');
include('db.php');

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? null;
$message = $data['message'] ?? '';

if ($id && $message) {
    $stmt = $pdo->prepare("UPDATE `submissions` SET `message` = ? WHERE `id` = ?");
    $result = $stmt->execute([$message, $id]);

    echo json_encode(['status' => $result]);
} else {
    echo json_encode(['status' => false, 'msg' => '資料不完整']);
}