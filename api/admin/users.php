<?php
session_start();
header('Content-Type: application/json');
require '../db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(["error" => "Forbidden"]);
    exit;
}

$result = $conn->query("
    SELECT id, first_name, last_name, grade, major,
           student_id, profile_image, card_image, role, status
    FROM users
    ORDER BY id DESC
");

$users = [];

while ($row = $result->fetch_assoc()) {
    $users[] = [
        "id" => $row['id'],
        "name" => $row['first_name'] . ' ' . $row['last_name'],
        "grade" => $row['grade'],
        "major" => $row['major'],
        "student_id" => $row['student_id'],
        "img" => $row['profile_image'] ?: null,
        "card_image" => $row['card_image'] ?: null,
        "role" => $row['role'],
        "status" => $row['status']
    ];
}

echo json_encode($users);
