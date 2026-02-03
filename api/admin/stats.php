<?php
session_start();
header('Content-Type: application/json');
require '../db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(["error" => "Forbidden"]);
    exit;
}

$users = $conn->query("SELECT COUNT(*) total FROM users")->fetch_assoc()['total'];
$products = $conn->query("SELECT COUNT(*) total FROM products")->fetch_assoc()['total'];

echo json_encode([
    "users" => $users,
    "products" => $products
]);
