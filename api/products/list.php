<?php
// 1. ตั้งค่า Header ให้เป็น JSON และภาษาไทย
header('Content-Type: application/json; charset=utf-8');

// 2. ปิด Error HTML (สำคัญมาก! เพื่อกันหน้าเว็บแดง)
error_reporting(0);
ini_set('display_errors', 0);

require '../db.php';

// 3. ตรวจสอบการเชื่อมต่อ Database อีกรอบ
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "DB Connect Fail"]);
    exit;
}

// 4. คำสั่ง SQL (แก้กลับมาใช้ p.status ตามรูป Database ของคุณ)
$sql = "
    SELECT 
        p.id,
        p.title,
        p.price,
        p.category,
        p.description,
        p.image,
        p.status,  -- ✅ ใช้ status ให้ตรงกับฐานข้อมูล
        u.first_name,
        u.last_name,
        u.profile_image,
        p.line_id,
        p.ig_username
    FROM products p
    JOIN users u ON p.user_id = u.id
    ORDER BY p.id DESC
";

$result = $conn->query($sql);

// ถ้า SQL พัง (เช่น ชื่อคอลัมน์ผิด) ให้ส่ง JSON บอก
if (!$result) {
    echo json_encode([]); 
    exit;
}

$items = [];

while ($row = $result->fetch_assoc()) {
    $items[] = [
        "id" => (int)$row['id'],
        "title" => $row['title'],
        "price" => (int)$row['price'],
        "category" => $row['category'],
        "desc" => $row['description'],
        "image" => $row['image'],
        "status" => $row['status'], // ✅ ส่งค่า 'available' หรือ 'sold_out' ไปตรงๆ เลย
        "seller" => $row['first_name'] . ' ' . $row['last_name'],
        "sellerImg" => !empty($row['profile_image']) 
            ? $row['profile_image'] 
            : "https://api.dicebear.com/7.x/avataaars/svg?seed=" . $row['id'],
        "sellerLine" => $row['line_id'],
        "sellerIg" => $row['ig_username'],
        "reviews" => []
    ];
}

echo json_encode($items);
?>