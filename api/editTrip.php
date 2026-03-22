<?php

include('db.php');
header('Content-Type: application/json');

$id = $_POST['id'];
$title = $_POST['title'];
$desc = $_POST['description'];
$removeImg = $_POST['removeImg'] === '1';

$stmt = $pdo->prepare("SELECT `image` FROM `trips` WHERE `id` = ?");
$stmt->execute([$id]);
$oldImg = $stmt->fetchColumn();

$newImgPath = $oldImg;

if ($removeImg) {
    $newImgPath = '';
}

if (isset($_FILES['image'])) {
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $newName = time() . '.' . $ext;
    if (move_uploaded_file($_FILES['image']['tmp_name'], '../media/' . $newName)) {
        $newImgPath = './media/' . $newName;
    }
}
$update = $pdo->prepare("UPDATE `trips` SET `title` = ?, `description` = ?, `image` = ? WHERE `id` = ?");
$res = $update->execute([$title, $desc, $newImgPath, $id]);

echo json_encode(['status' => $res]);