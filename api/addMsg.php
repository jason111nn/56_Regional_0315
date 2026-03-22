<?php
session_start();
header('Content-Type: application/json');
include('db.php');
$_POST = json_decode(file_get_contents("php://input"), true);

$sToken = $_SESSION['token'] ?? '';
$token = $_POST['token'] ?? '';

$name = htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8');
$country = htmlspecialchars($_POST['country'] ?? '', ENT_QUOTES, 'UTF-8');
$interests = htmlspecialchars($_POST['interests'] ?? '', ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8');

if ($sToken !== $token){
    echo json_encode(['status' => false, 'msg' => 'CSRF驗證失敗']);
    exit;
}

if (empty($name) || empty($email) || empty($message)) {
    echo json_encode(['status' => false, 'msg' => '請填寫姓名、Email與留言']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => false, 'msg' => 'Email格式錯誤']);
    exit;
}

try {
    $stmt = $pdo->prepare('INSERT INTO submissions(name,email,country,interests,message) VALUES(?,?,?,?,?)');
    $stmt->execute([$name, $email, $country, $interests, $message]);
    echo json_encode(['status' => true, 'msg' => '成功']);
} catch(Exception $e) {
    echo json_encode(['status' => false, 'msg' => '新增失敗']);
}
