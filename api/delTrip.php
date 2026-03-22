<?php
header('Content-Type: application/json');
include('db.php');

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? null;

try {
    // 直接刪除資料庫紀錄即可，不用管實體檔案
    $stmt = $pdo->prepare("DELETE FROM `trips` WHERE `id` = ?");
    $result = $stmt->execute([$id]);

    echo json_encode(['status' => $result]);
} catch (PDOException $e) {
    echo json_encode(['status' => false, 'msg' => '資料庫錯誤']);
}
