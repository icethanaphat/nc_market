<?php
header('Content-Type: application/json; charset=utf-8');
require '../db.php';

$productId = $_GET['product_id'] ?? null;

if (!$productId) {
    http_response_code(400);
    echo json_encode([]);
    exit;
}

// เพิ่ม r.id และ r.image เข้าไปใน SQL เผื่อต้องใช้
$stmt = $conn->prepare("
    SELECT r.id, r.rating, r.comment, r.image, r.created_at,
           u.first_name, u.last_name, u.profile_image
    FROM reviews r
    JOIN users u ON r.user_id = u.id
    WHERE r.product_id = ?
    ORDER BY r.created_at DESC
");

$stmt->bind_param("i", $productId);
$stmt->execute();

$result = $stmt->get_result();

$reviews = [];

while ($row = $result->fetch_assoc()) {
    $reviews[] = [
        // ✅ 1. แก้ชื่อ key จาก "user" เป็น "userName"
        "userName" => $row['first_name'] . ' ' . $row['last_name'],
        
        // ✅ 2. แก้ชื่อ key จาก "img" เป็น "userImg" และใส่รูปสำรองให้
        "userImg" => !empty($row['profile_image']) 
            ? $row['profile_image'] 
            : "https://api.dicebear.com/7.x/avataaars/svg?seed=" . $row['first_name'],

        "rating" => (int)$row['rating'],
        "comment" => $row['comment'],
        "reviewImg" => $row['image'], // เผื่อมีรูปรีวิว
        "date" => date('d/m/Y', strtotime($row['created_at']))
    ];
}

echo json_encode($reviews);
?>