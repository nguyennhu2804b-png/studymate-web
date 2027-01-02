<?php
// pages/logout.php - Đăng xuất (Nhóm 9)
require_once '../includes/auth.php';

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

// Khởi session mới chỉ để hiển thị thông báo
session_start();
set_flash('success', 'Bạn đã đăng xuất. Hẹn gặp lại!');
header('Location: ../index.php');
exit;
