<?php
require '../db.php';
session_start();

// 1. ต้อง login ก่อน
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized"]);
    exit;
}

// 2. รับข้อมูลจาก frontend
$data = json_decode(file_get_contents("php://input"), true);

$productId = $data['product_id'] ?? null;
$status = $data['status'] ?? null;

if (!$productId || !in_array($status, ['available', 'sold_out'])) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid data"]);
    exit;
}

// 3. เช็กว่าเป็นเจ้าของสินค้าจริงไหม
$stmt = $conn->prepare("
    SELECT user_id 
    FROM products 
    WHERE id = ?
");
$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

if (!$result) {
    http_response_code(404);
    echo json_encode(["error" => "Product not found"]);
    exit;
}

if ($result['user_id'] != $_SESSION['user_id']) {
    http_response_code(403);
    echo json_encode(["error" => "Forbidden"]);
    exit;
}

// 4. อัปเดตสถานะตามที่ frontend ส่งมา
$stmt = $conn->prepare("
    UPDATE products 
    SET status = ?
    WHERE id = ?
");
$stmt->bind_param("si", $status, $productId);
$stmt->execute();

echo json_encode([
    "success" => true,
    "status" => $status
]);
