<?php
require '../db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    http_response_code(400);
    echo json_encode(["error" => "Missing product id"]);
    exit;
}

$stmt = $conn->prepare("
    SELECT 
        p.id,
        p.title,
        p.price,
        p.description AS `desc`,
        p.image,
        p.category,
        p.status,
        u.first_name,
        u.last_name,
        u.profile_image
    FROM products p
    JOIN users u ON p.user_id = u.id
    WHERE p.id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    http_response_code(404);
    echo json_encode(["error" => "Product not found"]);
    exit;
}

// จัดรูปแบบให้ตรงกับ frontend
echo json_encode([
    "id" => (int)$product['id'],
    "title" => $product['title'],
    "price" => (int)$product['price'],
    "desc" => $product['desc'],
    "image" => $product['image'],
    "category" => $product['category'],
    "status" => $product['status'],
    "seller" => $product['first_name'] . ' ' . $product['last_name'],
    "sellerImg" => $product['profile_image']
        ? $product['profile_image']
        : "https://api.dicebear.com/7.x/avataaars/svg?seed=".$product['id']
]);
