<?php
header('Content-type: application/json');
include('db.php');

$stmt = $pdo->prepare("SELECT * FROM `submissions` WHERE 1 ");
$stmt->execute();

$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($rows as $key => $row) {
    $rows[$key]['name'] = htmlspecialchars_decode($row['name']);
    $rows[$key]['email'] = htmlspecialchars_decode($row['email']);
    $rows[$key]['country'] = htmlspecialchars_decode($row['country']);
    $rows[$key]['interests'] = htmlspecialchars_decode($row['interests']);
    $rows[$key]['message'] = htmlspecialchars_decode($row['message']);
}
echo json_encode($rows);