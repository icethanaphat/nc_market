<?php
session_set_cookie_params([
    'path' => '/nc-market',
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();

header('Content-Type: application/json');
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "Not logged in"]);
    exit;
}

$userId = $_SESSION['user_id'];

// 🔴 ดึง role + profile_image จาก DB ทุกครั้ง
$stmt = $conn->prepare("
    SELECT first_name, last_name, student_id, role, profile_image
    FROM users
    WHERE id = ?
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    http_response_code(401);
    echo json_encode(["error" => "User not found"]);
    exit;
}

// อัปเดต session ให้ตรง DB (กันพังในอนาคต)
$_SESSION['role'] = $user['role'];
$_SESSION['profile_image'] = $user['profile_image'];

echo json_encode([
    "user" => [
        "id" => $userId,
        "name" => $user['first_name'] . ' ' . $user['last_name'],
        "student_id" => $user['student_id'],
        "role" => $user['role'],              // ⭐ สำคัญมาก
        "profile_image" => $user['profile_image']
    ]
]);
