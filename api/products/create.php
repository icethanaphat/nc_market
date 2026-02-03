<?php
session_start();
header('Content-Type: application/json');
require '../db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

$title = trim($_POST['title'] ?? '');
$desc = trim($_POST['desc'] ?? '');
$price = intval($_POST['price'] ?? 0);
$category = $_POST['category'] ?? '';
$lineId = trim($_POST['lineId'] ?? '');
$ig = trim($_POST['igUsername'] ?? '');

if (!$title || !$price || !$category) {
    http_response_code(400);
    echo json_encode(["error" => "Missing fields"]);
    exit;
}

$imagePath = null;

if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','webp'];

    if (!in_array($ext, $allowed)) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid image"]);
        exit;
    }

    $filename = 'product_' . time() . '_' . rand(1000,9999) . '.' . $ext;
    $uploadDir = __DIR__ . '/../../uploads/products/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename);
    $imagePath = 'uploads/products/' . $filename;
}

$stmt = $conn->prepare("
    INSERT INTO products 
    (user_id, title, description, price, category, image, line_id, ig_username)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "ississss",
    $_SESSION['user_id'],
    $title,
    $desc,
    $price,
    $category,
    $imagePath,
    $lineId,
    $ig
);

$stmt->execute();

echo json_encode(["success" => true]);
