<?php
session_start();
require '../db.php';

if ($_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'];
$newRole = $data['role'] === 'admin' ? 'user' : 'admin';

$stmt = $conn->prepare("UPDATE users SET role=? WHERE id=?");
$stmt->bind_param("si", $newRole, $id);
$stmt->execute();

echo json_encode(["success" => true]);
