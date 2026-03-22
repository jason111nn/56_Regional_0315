<?php
header('Content-Type: application/json');
include('db.php');

$data = json_decode(file_get_contents("php://input"), true);
if (!$data || !is_array($data)) {
    echo json_encode(['status' => false, 'msg' => 'JSON 格式解析失敗或非陣列格式']);
    exit;
}

foreach ($data as $index => $item) {
    if (!isset($item['title']) || !isset($item['description'])) {
        echo json_encode([
            'status' => false,

            'msg' => "格式錯誤或缺少資料"
        ]);
        exit;
    }
}
$stmt = $pdo->prepare("INSERT INTO `trips` (`title`, `description`, `image`) VALUES (?, ?, ?)");
$successCount = 0;
foreach ($data as $item) {
    $title = trim($item['title']);
    $description = trim($item['description']);
    if ($title !== '' && $description !== '') {
        $stmt->execute([$title, $description, '']);
        $successCount++;
    }
}

echo json_encode([
    'status' => true,
    'msg' => "匯入成功"
]);

