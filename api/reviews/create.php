<?php
session_start();
header('Content-Type: application/json');
require '../db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "Not logged in"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$productId = $data['product_id'] ?? null;
$rating = $data['rating'] ?? null;
$comment = trim($data['comment'] ?? '');

if (!$productId || !$rating || !$comment) {
    http_response_code(400);
    echo json_encode(["error" => "Missing fields"]);
    exit;
}

$userId = $_SESSION['user_id'];

$stmt = $conn->prepare("
    INSERT INTO reviews (product_id, user_id, rating, comment)
    VALUES (?, ?, ?, ?)
    ON DUPLICATE KEY UPDATE
        rating = VALUES(rating),
        comment = VALUES(comment)
");

$stmt->bind_param("iiis", $productId, $userId, $rating, $comment);

$stmt->execute();

echo json_encode(["success" => true]);
