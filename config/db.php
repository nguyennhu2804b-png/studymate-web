<?php
// config/db.php
// Thông tin kết nối mặc định cho XAMPP / Laragon (local)
$db_host = 'localhost';
$db_name = 'studymate_db';
$db_user = 'root';
$db_pass = ''; // Nếu dùng MAMP (macOS) thì đổi thành 'root'

$dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Báo lỗi rõ khi dev
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Trả mảng kết hợp
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Chuẩn bảo mật chống SQL Injection
];

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    // Khi demo/triển khai thật nên ẩn chi tiết lỗi
    die('Không thể kết nối cơ sở dữ liệu StudyMate: ' . $e->getMessage());
}