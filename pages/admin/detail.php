<?php
// pages/admin/detail.php - Chi tiết yêu cầu B2B / lịch hẹn (Nhóm 9)
$pageTitle  = 'Chi tiết - Quản trị StudyMate';
$rootPath   = '../../';
$activePage = 'admin';

require_once '../../includes/auth.php';
require_once '../../config/db.php';
require_staff();

$type = ($_GET['type'] ?? 'b2b') === 'appt' ? 'appt' : 'b2b';
$id   = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $status     = $_POST['status'] ?? '';
    $adminNote  = trim($_POST['admin_note'] ?? '');
    if ($status === 'huy' && $adminNote === '') {
        set_flash('error', 'Vui lòng ghi lý do hủy vào ô ghi chú.');
    } elseif ($type === 'b2b') {
        $ok = array_keys(request_statuses());
        if (in_array($status, $ok, true)) {
            $pdo->prepare('UPDATE b2b_requests SET status = ?, admin_note = ? WHERE id = ?')->execute([$status, $adminNote !== '' ? $adminNote : null, $id]);
            set_flash('success', 'Đã lưu cập nhật.');
        }
    } else {
        $ok = array_keys(request_statuses());
        if (in_array($status, $ok, true)) {
            $pdo->prepare('UPDATE appointments SET status = ?, admin_note = ? WHERE id = ?')->execute([$status, $adminNote !== '' ? $adminNote : null, $id]);
            set_flash('success', 'Đã lưu cập nhật.');
        }
    }
    header("Location: detail.php?type=$type&id=$id"); exit;
}

$st = $pdo->prepare("SELECT * FROM " . ($type === 'b2b' ? 'b2b_requests' : 'appointments') . " WHERE id = ?");
$st->execute([$id]);
$r = $st->fetch();
if (!$r) exit('Không tìm thấy bản ghi. <a href="index.php">Quay lại</a>');

require_once '../../includes/header.php';
?>
<link rel="stylesheet" href="<?= $rootPath ?>assets/css/auth.css">
<div class="container page-wrap narrow">
    <h1 class="page-title"><i class="fa-solid fa-file-lines"></i> Chi tiết <?= $type === 'b2b' ? 'yêu cầu B2B' : 'lịch hẹn' ?> <?= e($r['code']) ?></h1>
    <?php render_flash(); ?>
    <div class="panel">
        <ul class="profile-list">
            <?php if ($type === 'b2b'): ?>
                <li><span>Tổ chức</span><strong><?= e($r['org_name']) ?> (<?= e(org_type_label($r['org_type'])) ?>)</strong></li>
                <li><span>Liên hệ</span><strong><?= e($r['contact_name']) ?> · <?= e($r['phone']) ?> · <?= e($r['email']) ?></strong></li>
                <li><span>Ngân sách</span><strong><?= $r['budget'] ? number_format($r['budget']) . 'đ' : '—' ?></strong></li>
                <li><span>Danh sách SP</span><strong style="white-space:pre-line"><?= e($r['products']) ?></strong></li>
                <li><span>Số lượng dự kiến</span><strong><?= $r['quantity'] ? number_format($r['quantity']) : '—' ?></strong></li>
            <?php else: ?>
                <?php if ($r['org_name']): ?>
                <li><span>Tổ chức</span><strong><?= e($r['org_name']) ?> (<?= e(org_type_label($r['org_type'])) ?>) · SL dự kiến: <?= number_format((int)$r['quantity']) ?></strong></li>
                <?php endif; ?>
                <li><span>Hình thức</span><strong><?= e(appt_type_label($r['type'])) ?></strong></li>
                <li><span>Khách hàng</span><strong><?= e($r['full_name']) ?> · <?= e($r['phone']) ?> · <?= e($r['email']) ?></strong></li>
                <li><span>Thời gian</span><strong><?= e(date('d/m/Y', strtotime($r['appt_date']))) ?> lúc <?= e(substr($r['appt_time'], 0, 5)) ?></strong></li>
            <?php endif; ?>
            <?php if ($r['note']): ?><li><span>Ghi chú</span><strong><?= e($r['note']) ?></strong></li><?php endif; ?>
        </ul>

        <form method="POST" class="auth-form" style="margin-top:16px">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group">
                    <label>Trạng thái</label>
                    <select name="status">
                        <?php
                        $opts = array_keys(request_statuses());
                        foreach ($opts as $s): ?>
                            <option value="<?= $s ?>" <?= $r['status'] === $s ? 'selected' : '' ?>><?= e($type === 'b2b' ? b2b_status_label($s) : appt_status_label($s)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Ghi chú của admin (báo giá, lý do hủy...)</label>
                    <input type="text" name="admin_note" maxlength="1000" value="<?= e($r['admin_note'] ?? '') ?>">
                </div>
            </div>
            <button class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Lưu</button>
            <a class="btn btn-outline" href="index.php?tab=<?= $type ?>">Quay lại danh sách</a>
        </form>
    </div>
</div>
<?php require_once '../../includes/footer.php'; ?>
