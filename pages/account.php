<?php
// pages/account.php - Trang tài khoản: hồ sơ + yêu cầu B2B & lịch hẹn của tôi 
$pageTitle  = 'Tài khoản của tôi - StudyMate';
$rootPath   = '../';
$activePage = 'account';

require_once '../includes/auth.php';
require_once '../config/db.php';
require_login();

$u = current_user();

// Dữ liệu cá nhân mới nhất từ CSDL
$st = $pdo->prepare('SELECT name, email, phone, role, created_at FROM users WHERE id = ?');
$st->execute([$u['id']]);
$me = $st->fetch() ?: $u;

// Yêu cầu B2B của tôi
$st = $pdo->prepare('SELECT code, org_name, org_type, status, created_at FROM b2b_requests
                     WHERE user_id = ? ORDER BY id DESC LIMIT 20');
$st->execute([$u['id']]);
$myB2b = $st->fetchAll();

// Lịch hẹn của tôi
$st = $pdo->prepare('SELECT code, type, appt_date, appt_time, status FROM appointments
                     WHERE user_id = ? ORDER BY appt_date DESC, appt_time DESC LIMIT 20');
$st->execute([$u['id']]);
$myAppt = $st->fetchAll();

require_once '../includes/header.php';
?>
<link rel="stylesheet" href="<?= $rootPath ?>assets/css/auth.css">

<div class="container page-wrap">
    <h1 class="page-title"><i class="fa-regular fa-user"></i> Tài khoản của tôi</h1>
    <?php render_flash(); ?>

    <div class="account-grid">
        <!-- Thẻ hồ sơ -->
        <div class="panel">
            <h2 class="panel-title"><i class="fa-solid fa-id-card"></i> Hồ sơ</h2>
            <ul class="profile-list">
                <li><span>Họ tên</span><strong><?= e($me['name']) ?></strong></li>
                <li><span>Email</span><strong><?= e($me['email']) ?></strong></li>
                <li><span>Điện thoại</span><strong><?= e($me['phone'] ?? '—') ?></strong></li>
                <li><span>Vai trò</span><strong><?= e($me['role'] === ROLE_ADMIN ? 'Quản trị viên' : ($me['role'] === ROLE_STAFF ? 'Nhân viên' : 'Khách hàng')) ?></strong></li>
                <li><span>Tham gia</span><strong><?= e(date('d/m/Y', strtotime($me['created_at']))) ?></strong></li>
            </ul>
            <div class="panel-actions">
                <?php if ($me['role'] === ROLE_ADMIN || $me['role'] === ROLE_STAFF): ?>
                    <a href="admin/index.php" class="btn btn-primary"><i class="fa-solid fa-screwdriver-wrench"></i> Quản trị hệ thống</a>
                <?php endif; ?>
                <a href="logout.php" class="btn btn-outline"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a>
            </div>
        </div>

        <!-- Các tiện ích -->
        <div class="panel">
            <h2 class="panel-title"><i class="fa-solid fa-bolt"></i> Tiện ích</h2>
            <div class="quick-links">
                <a href="b2b.php" class="quick-link"><i class="fa-solid fa-building"></i> Đăng ký mua sỉ <span>Báo giá số lượng lớn cho trường học, doanh nghiệp</span></a>
                <a href="appointment.php" class="quick-link"><i class="fa-regular fa-calendar-check"></i> Đặt lịch hẹn <span>Tư vấn mua sỉ · gọi điện · nhận hàng</span></a>
                <a href="cart.php" class="quick-link"><i class="fa-solid fa-cart-shopping"></i> Giỏ hàng của tôi</a>
            </div>
        </div>
    </div>

    <!-- Yêu cầu B2B của tôi -->
    <div class="panel">
        <h2 class="panel-title"><i class="fa-solid fa-file-signature"></i> Yêu cầu báo giá của tôi</h2>
        <?php if (!$myB2b): ?>
            <p class="empty-text">Bạn chưa có yêu cầu báo giá nào. <a href="b2b.php">Gửi yêu cầu ngay</a>.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead><tr><th>Mã YC</th><th>Tổ chức</th><th>Loại hình</th><th>Ngày gửi</th><th>Trạng thái</th></tr></thead>
                    <tbody>
                        <?php foreach ($myB2b as $r): ?>
                        <tr>
                            <td><strong><?= e($r['code']) ?></strong></td>
                            <td><?= e($r['org_name']) ?></td>
                            <td><?= e(org_type_label($r['org_type'])) ?></td>
                            <td><?= e(date('d/m/Y', strtotime($r['created_at']))) ?></td>
                            <td><span class="badge badge-<?= e($r['status']) ?>"><?= e(b2b_status_label($r['status'])) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Lịch hẹn của tôi -->
    <div class="panel">
        <h2 class="panel-title"><i class="fa-regular fa-calendar"></i> Lịch hẹn của tôi</h2>
        <?php if (!$myAppt): ?>
            <p class="empty-text">Bạn chưa có lịch hẹn nào. <a href="appointment.php">Đặt lịch ngay</a>.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="data-table">
                    <thead><tr><th>Mã lịch hẹn</th><th>Hình thức</th><th>Thờì gian</th><th>Trạng thái</th></tr></thead>
                    <tbody>
                        <?php foreach ($myAppt as $r): ?>
                        <tr>
                            <td><strong><?= e($r['code']) ?></strong></td>
                            <td><?= e(appt_type_label($r['type'])) ?></td>
                            <td><?= e(date('d/m/Y', strtotime($r['appt_date']))) ?> lúc <?= e(substr($r['appt_time'], 0, 5)) ?></td>
                            <td><span class="badge badge-appt-<?= e($r['status']) ?>"><?= e(appt_status_label($r['status'])) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
