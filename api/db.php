<?php
// 1. ปิดการแสดง Error หน้าเว็บ (สำคัญมาก! เพื่อกัน <br> <b> หลุดไปปนกับ JSON)
error_reporting(0);
ini_set('display_errors', 0);

// 2. บอก Browser ว่าจะส่งข้อมูลเป็น JSON (เผื่อไฟล์อื่นลืมใส่)
header('Content-Type: application/json; charset=utf-8');

// 3. ตั้งค่า Database
$servername = "localhost";
$username = "root";
$password = ""; // ปกติ XAMPP รหัสผ่านจะว่างไว้
$dbname = "nc_market";

// 4. เชื่อมต่อ (ใส่ @ นำหน้าเพื่อดัก Error ไม่ให้ PHP โวยวายออกมาเป็น HTML)
$conn = @new mysqli($servername, $username, $password, $dbname);

// 5. ถ้าเชื่อมต่อไม่ได้ ให้ส่ง JSON บอก Frontend ดีๆ
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        "error" => "Database Connection Failed",
        "message" => $conn->connect_error
    ]);
    exit; // จบการทำงานทันที
}

// 6. ตั้งค่าภาษาไทย
$conn->set_charset("utf8mb4");
?>