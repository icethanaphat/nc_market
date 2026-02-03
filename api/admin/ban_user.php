<?php
session_start();
require '../db.php';

if ($_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'];
$status = $data['status'] === 'banned' ? 'active' : 'banned';

$stmt = $conn->prepare("UPDATE users SET status=? WHERE id=?");
$stmt->bind_param("si", $status, $id);
$stmt->execute();

echo json_encode(["success" => true]);
