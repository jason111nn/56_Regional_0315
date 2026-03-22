<?php
session_start();
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$userInput =$data['code'] ?? '';
$realAns = $_SESSION['ans'] ?? '';

if (empty($userInput)) {
    echo json_encode(['status' => false]);
} elseif ($userInput === $realAns) {
    unset($_SESSION['ans']);
    echo json_encode(['status' => true]);
} else {
    echo json_encode(['status' => false]);
}