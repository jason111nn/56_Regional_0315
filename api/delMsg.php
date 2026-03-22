<?php

header('Content-Type: application/json');
include('db.php');

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM `submissions` WHERE `id` = ?");
    $result = $stmt->execute([$id]);

    echo json_encode(['status' => $result]);
} else {
    echo json_encode(['status' => false, 'msg' => '找不到 ID']);
}