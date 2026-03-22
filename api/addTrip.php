<?php
include('db.php');
header('Content-Type: application/json');

$title = $_POST['title'] ?? '';
$desc = $_POST['description'] ?? '';
$img = '';

if (isset($_FILES['image'])) {
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $newName = time() . '.' . $ext;
    $target = '../media/' . $newName;
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $img = './media/' . $newName;
    }
}

$stmt = $pdo->prepare("INSERT INTO `trips` (`title`, `description`, `image`) VALUES (?, ?, ?)");
$res = $stmt->execute([$title, $desc, $img]);

echo json_encode(['status' => $res]);