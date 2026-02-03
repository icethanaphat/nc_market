<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'db.php';

/* =====================
   รับค่าจากฟอร์ม
===================== */
$first = trim($_POST['first_name'] ?? '');
$last = trim($_POST['last_name'] ?? '');
$grade = $_POST['grade'] ?? '';
$major = trim($_POST['major'] ?? '');
$studentId = trim($_POST['student_id'] ?? '');
$password = $_POST['password'] ?? '';

if (!$first || !$last || !$grade || !$major || !$studentId || !$password) {
    http_response_code(400);
    echo json_encode(["error" => "กรอกข้อมูลไม่ครบ"]);
    exit;
}

/* =====================
   เช็ก student_id ซ้ำ
===================== */
$check = $conn->prepare("SELECT id FROM users WHERE student_id = ?");
$check->bind_param("s", $studentId);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    http_response_code(400);
    echo json_encode(["error" => "รหัสนักเรียนนี้ถูกใช้แล้ว"]);
    exit;
}

/* =====================
   อัปโหลดรูปโปรไฟล์ (ถ้ามี)
===================== */
$profilePath = null;

if (!empty($_FILES['profile_image']['name'])) {
    $ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','webp'];

    if (!in_array($ext, $allowed)) {
        http_response_code(400);
        echo json_encode(["error" => "รูปโปรไฟล์ไม่ถูกต้อง"]);
        exit;
    }

    $dir = __DIR__ . '/../uploads/profile/';
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    $filename = 'profile_' . time() . '_' . rand(1000,9999) . '.' . $ext;
    move_uploaded_file($_FILES['profile_image']['tmp_name'], $dir . $filename);

    $profilePath = 'uploads/profile/' . $filename;
}

/* =====================
   อัปโหลดรูปบัตรนักเรียน (ถ้ามี)
===================== */
$cardPath = null;

if (!empty($_FILES['card_image']['name'])) {
    $ext = strtolower(pathinfo($_FILES['card_image']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','webp'];

    if (!in_array($ext, $allowed)) {
        http_response_code(400);
        echo json_encode(["error" => "รูปบัตรนักเรียนไม่ถูกต้อง"]);
        exit;
    }

    $dir = __DIR__ . '/../uploads/card/';
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    $filename = 'card_' . time() . '_' . rand(1000,9999) . '.' . $ext;
    move_uploaded_file($_FILES['card_image']['tmp_name'], $dir . $filename);

    $cardPath = 'uploads/card/' . $filename;
}

/* =====================
   บันทึกข้อมูล
===================== */
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("
    INSERT INTO users
    (first_name, last_name, grade, major, student_id, password, profile_image, card_image, role, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'user', 'active')
");

$stmt->bind_param(
    "ssssssss",
    $first,
    $last,
    $grade,
    $major,
    $studentId,
    $hash,
    $profilePath,
    $cardPath
);

if ($stmt->execute()) {
    echo json_encode(["success" => true]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "ไม่สามารถสมัครสมาชิกได้"]);
}
