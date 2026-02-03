<?php
header('Content-Type: application/json');
require '../db.php';
session_start();

/* =========================
   ตรวจสิทธิ์ Admin
========================= */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(["error" => "Forbidden"]);
    exit;
}

/* =========================
   ดึงสินค้าทั้งหมด
========================= */
$sql = "
    SELECT 
        p.id,
        p.title,
        p.price,
        p.status,
        p.created_at,
        u.first_name,
        u.last_name,
        u.profile_image
    FROM products p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.created_at DESC
";

$result = $conn->query($sql);

$products = [];

while ($row = $result->fetch_assoc()) {
    $products[] = [
        "id" => (int)$row['id'],
        "title" => $row['title'],
        "price" => (int)$row['price'],
        "status" => $row['status'], // available | sold_out
        "seller" => $row['first_name'] . ' ' . $row['last_name'],
        "sellerImg" => $row['profile_image'],
        "created_at" => $row['created_at']
    ];
}

echo json_encode($products);
