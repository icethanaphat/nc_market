<?php
session_set_cookie_params([
    'path' => '/nc-market',
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();

header('Content-Type: application/json');
require 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    http_response_code(400);
    echo json_encode(["error" => "No data"]);
    exit;
}

$identifier = trim($data['identifier'] ?? '');
$password = $data['password'] ?? '';

if ($identifier === '' || $password === '') {
    http_response_code(400);
    echo json_encode(["error" => "Missing fields"]);
    exit;
}

$stmt = $conn->prepare(
    "SELECT id, first_name, last_name, student_id, password, profile_image, role
     FROM users
     WHERE student_id = ?"
);
$stmt->bind_param("s", $identifier);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

if (!$user || !password_verify($password, $user['password'])) {
    http_response_code(401);
    echo json_encode(["error" => "Invalid login"]);
    exit;
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
$_SESSION['student_id'] = $user['student_id'];
$_SESSION['role'] = $user['role'];
$_SESSION['profile_image'] = $user['profile_image'];

echo json_encode([
    "success" => true,
    "user" => [
        "id" => $user['id'],
        "name" => $_SESSION['user_name'],
        "student_id" => $user['student_id'],
        "role" => $user['role'],
        "profile_image" => $user['profile_image']
    ]
]);
