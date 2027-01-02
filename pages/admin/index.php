<?php
// pages/admin/index.php - Quản trị: yêu cầu B2B, lịch hẹn, phân quyền (Nhóm 9)
$pageTitle  = 'Quản trị StudyMate';
$rootPath   = '../../';
$activePage = 'admin';

require_once '../../includes/auth.php';
require_once '../../config/db.php';
require_staff();

$tab = $_GET['tab'] ?? 'b2b';
if (!in_array($tab, ['b2b', 'appt', 'users'], true) || ($tab === 'users' && !is_admin())) $tab = 'b2b';
$roles = [ROLE_CUSTOMER => 'Khách hàng', ROLE_STAFF => 'Nhân viên', ROLE_ADMIN => 'Quản trị viên'];

// Đổi quyền: chỉ admin, không cho tự đổi quyền của mình
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    require_admin();
    $id = (int)($_POST['id'] ?? 0);
    $role = $_POST['role'] ?? '';
    if (is_string($role) && isset($roles[$role]) && $id !== current_user()['id']) {
        $pdo->prepare('UPDATE users SET role = ? WHERE id = ?')->execute([$role, $id]);
        set_flash('success', 'Đã cập nhật quyền.');
    }
    header('Location: index.php?tab=users'); exit;
}

$sql = [
    'b2b'   => 'SELECT * FROM b2b_requests ORDER BY id DESC LIMIT 200',
    'appt'  => 'SELECT * FROM appointments ORDER BY appt_date DESC, appt_time DESC LIMIT 200',
    'users' => 'SELECT id, name, email, role FROM users ORDER BY id DESC LIMIT 200',
][$tab];
$rows = $pdo->query($sql)->fetchAll();

require_once '../../includes/header.php';
?>
<link rel="stylesheet" href="<?= $rootPath ?>assets/css/auth.css">
<div class="container page-wrap">
    <h1 class="page-title"><i class="fa-solid fa-screwdriver-wrench"></i> Quản trị</h1>
    <?php render_flash(); ?>
    <div class="tabs">
        <a class="btn <?= $tab === 'b2b' ? 'btn-primary' : '' ?>" href="index.php?tab=b2b">Yêu cầu mua sỉ</a>
        <a class="btn <?= $tab === 'appt' ? 'btn-primary' : '' ?>" href="index.php?tab=appt">Lịch hẹn</a>
        <?php if (is_admin()): ?><a class="btn <?= $tab === 'users' ? 'btn-primary' : '' ?>" href="index.php?tab=users">Phân quyền</a><?php endif; ?>
    </div>
    <div class="panel">
    <?php if (!$rows): ?>
        <p class="empty-text">Chưa có dữ liệu.</p>
    <?php else: ?>
        <div class="table-responsive"><table class="data-table">
        <?php if ($tab === 'b2b'): ?>
            <thead><tr><th>Mã</th><th>Tổ chức</th><th>Liên hệ</th><th>Trạng thái</th><th></th></tr></thead>
            <?php foreach ($rows as $r): ?>
            <tr><td><?= e($r['code']) ?></td><td><?= e($r['org_name']) ?></td><td><?= e($r['contact_name']) ?> · <?= e($r['phone']) ?></td>
                <td><span class="badge"><?= e(b2b_status_label($r['status'])) ?></span></td>
                <td><a href="detail.php?type=b2b&amp;id=<?= (int)$r['id'] ?>">Xem / xử lý</a></td></tr>
            <?php endforeach; ?>
        <?php elseif ($tab === 'appt'): ?>
            <thead><tr><th>Mã</th><th>Khách</th><th>Hình thức</th><th>Thời gian</th><th>Trạng thái</th><th></th></tr></thead>
            <?php foreach ($rows as $r): ?>
            <tr><td><?= e($r['code']) ?></td><td><?= e($r['full_name']) ?> · <?= e($r['phone']) ?></td><td><?= e(appt_type_label($r['type'])) ?></td>
                <td><?= e(date('d/m/Y', strtotime($r['appt_date']))) ?> <?= e(substr($r['appt_time'], 0, 5)) ?></td>
                <td><span class="badge"><?= e(appt_status_label($r['status'])) ?></span></td>
                <td><a href="detail.php?type=appt&amp;id=<?= (int)$r['id'] ?>">Xem / xử lý</a></td></tr>
            <?php endforeach; ?>
        <?php else: ?>
            <thead><tr><th>Họ tên</th><th>Email</th><th>Quyền</th></tr></thead>
            <?php foreach ($rows as $r): ?>
            <tr><td><?= e($r['name']) ?></td><td><?= e($r['email']) ?></td><td>
                <?php if ((int)$r['id'] === current_user()['id']): ?><?= e($roles[$r['role']]) ?> (bạn)<?php else: ?>
                <form method="POST" class="inline-form">
                    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <select name="role" aria-label="Quyền"><?php foreach ($roles as $k => $v): ?><option value="<?= $k ?>" <?= $r['role'] === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select>
                    <button class="btn">Lưu</button>
                </form><?php endif; ?>
            </td></tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </table></div>
    <?php endif; ?>
    </div>
</div>
<?php require_once '../../includes/footer.php'; ?>
