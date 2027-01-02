<?php
// pages/appointment.php - Đặt lịch hẹn: tư vấn B2B / gọi điện / nhận hàng O2O
$pageTitle  = 'Đặt lịch hẹn - StudyMate';
$rootPath   = '../';
$activePage = 'appointment';

require_once '../includes/auth.php';
require_once '../config/db.php';

$u = current_user();
$errors = [];
$old = ['type'=>'tu_van_b2b','full_name'=>'','email'=>'','phone'=>'','appt_date'=>'','appt_time'=>'08:00','note'=>'','org_name'=>'','org_type'=>'truong_hoc','quantity'=>''];
if ($u) { $old['full_name']=$u['name']; $old['email']=$u['email']; }

$types  = ['tu_van_b2b'=>'Tư vấn mua sỉ trực tiếp tại văn phòng','goi_dien'=>'Tư vấn qua điện thoại','nhan_hang'=>'Nhận hàng tại điểm'];
$slots  = time_slots();
$today  = date('Y-m-d');
$maxDay = date('Y-m-d', strtotime('+30 days'));

// AJAX: trả về các khung giờ đã bị chiếm của 1 ngày (để khóa trên form)
if (($_GET['ajax'] ?? '') === 'slots') {
    header('Content-Type: application/json; charset=utf-8');
    $d = $_GET['date'] ?? '';
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) { echo '[]'; exit; }
    $st = $pdo->prepare("SELECT TIME_FORMAT(appt_time,'%H:%i') t FROM appointments WHERE appt_date = ? AND status <> 'huy'");
    $st->execute([$d]);
    echo json_encode(array_map('strval', array_column($st->fetchAll(), 't')));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($old as $k => $v) $old[$k] = trim($_POST[$k] ?? '');

    if (!isset($types[$old['type']])) $errors[] = 'Vui lòng chọn hình thức lịch hẹn.';
    if (mb_strlen($old['full_name']) < 2) $errors[] = 'Vui lòng nhập họ tên.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email không hợp lệ.';
    if (!valid_phone($old['phone'])) $errors[] = 'Số điện thoại không hợp lệ.';
        $d = DateTime::createFromFormat('!Y-m-d', $old['appt_date']);
    if (!$d || $d->format('Y-m-d') !== $old['appt_date'] || $old['appt_date'] < $today || $old['appt_date'] > $maxDay)
        $errors[] = 'Ngày hẹn phải trong vòng 30 ngày tới.';
    if (!in_array($old['appt_time'], $slots, true)) $errors[] = 'Khung giờ không hợp lệ (08:00 - 19:30).';

    // Lịch tư vấn mua sỉ cần thông tin tổ chức; hẹn nhận hàng thì không
    $needOrg = $old['type'] === 'tu_van_b2b';
    if ($needOrg) {
        if (mb_strlen($old['org_name']) < 2 || mb_strlen($old['org_name']) > 200) $errors[] = 'Vui lòng nhập tên tổ chức.';
        if (!isset(org_types()[$old['org_type']])) $errors[] = 'Vui lòng chọn loại tổ chức.';
        if (!ctype_digit($old['quantity']) || (int)$old['quantity'] < 1 || (int)$old['quantity'] > 100000) $errors[] = 'Vui lòng nhập số lượng dự kiến (1 - 100.000).';
        if (mb_strlen($old['note']) < 5) $errors[] = 'Vui lòng ghi nội dung nhu cầu.';
    }
    if (($_POST['consent'] ?? '') !== '1') $errors[] = 'Bạn cần đồng ý cho phép xử lý dữ liệu.';
    if (!$errors && $old['appt_date'] . ' ' . $old['appt_time'] <= date('Y-m-d H:i')) $errors[] = 'Khung giờ này đã qua, vui lòng chọn giờ khác.';

    if (!$errors) {
        $st = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE appt_date = ? AND appt_time = ? AND status <> 'huy'");
        $st->execute([$old['appt_date'], $old['appt_time']]);
        if ($st->fetchColumn() > 0) $errors[] = 'Khung giờ này đã có ngườì đặt, vui lòng chọn giờ khác.';
    }

    if (!$errors) {
        $pdo->beginTransaction();
        $tmp = 'TMP-' . bin2hex(random_bytes(6));
        $st = $pdo->prepare('INSERT INTO appointments (code, user_id, type, full_name, email, phone, appt_date, appt_time, note, org_name, org_type, quantity, consent_at)
                             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
        $st->execute([$tmp, $u['id'] ?? null, $old['type'], $old['full_name'], $old['email'], $old['phone'],
                      $old['appt_date'], $old['appt_time'] . ':00', $old['note'] !== '' ? $old['note'] : null,
                      $needOrg ? $old['org_name'] : null, $needOrg ? $old['org_type'] : null,
                      $needOrg ? (int)$old['quantity'] : null, date('Y-m-d H:i:s')]);
        $id = (int)$pdo->lastInsertId();
        $code = 'HEN-' . date('Y') . '-' . str_pad($id, 4, '0', STR_PAD_LEFT);
        $pdo->prepare('UPDATE appointments SET code = ? WHERE id = ?')->execute([$code, $id]);
        $pdo->commit();

        set_flash('success', "Đặt lịch thành công! Mã lịch hẹn $code — " . date('d/m/Y', strtotime($old['appt_date'])) . " lúc {$old['appt_time']}. StudyMate sẽ xác nhận sớm nhất.");
        header('Location: ' . ($u ? 'account.php' : 'appointment.php')); exit;
    }
}

require_once '../includes/header.php';
?>
<link rel="stylesheet" href="<?= $rootPath ?>assets/css/auth.css">

<div class="container page-wrap narrow">
    <h1 class="page-title"><i class="fa-regular fa-calendar-check"></i> Đặt lịch hẹn</h1>
    <p class="page-sub">Giờ làm việc 08:00 – 20:00 mỗi ngày. Đặt lịch tư vấn mua sỉ, tư vấn qua điện thoại hoặc nhận hàng tại điểm.</p>

    <?php render_flash(); ?>
    <?php if ($errors): ?>
        <div class="alert alert-error"><ul class="error-list">
            <?php foreach ($errors as $err): ?><li><i class="fa-solid fa-circle-exclamation"></i> <?= e($err) ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <div class="panel">
        <form method="POST" action="" class="auth-form" id="apptForm" novalidate>
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="type">Hình thức lịch hẹn <span class="req">*</span></label>
                <select id="type" name="type">
                    <?php foreach ($types as $k => $lbl): ?>
                        <option value="<?= e($k) ?>" <?= $old['type'] === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="full_name">Họ tên <span class="req">*</span></label>
                    <input type="text" id="full_name" name="full_name" required maxlength="100" value="<?= e($old['full_name']) ?>">
                </div>
                <div class="form-group">
                    <label for="phone">Số điện thoại <span class="req">*</span></label>
                    <input type="tel" id="phone" name="phone" required maxlength="13" value="<?= e($old['phone']) ?>" placeholder="0901234567">
                </div>
            </div>
            <div class="form-group">
                <label for="email">Email <span class="req">*</span></label>
                <input type="email" id="email" name="email" required value="<?= e($old['email']) ?>">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="appt_date">Ngày hẹn <span class="req">*</span></label>
                    <input type="date" id="appt_date" name="appt_date" required min="<?= $today ?>" max="<?= $maxDay ?>" value="<?= e($old['appt_date']) ?>">
                </div>
                <div class="form-group">
                    <label for="appt_time">Khung giờ <span class="req">*</span></label>
                    <select id="appt_time" name="appt_time">
                        <?php foreach ($slots as $s): ?>
                            <option value="<?= $s ?>" <?= $old['appt_time'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="org_name">Tên tổ chức</label>
                    <input type="text" id="org_name" name="org_name" maxlength="200" value="<?= e($old['org_name']) ?>" placeholder="Bắt buộc khi đặt lịch tư vấn">
                </div>
                <div class="form-group">
                    <label for="org_type">Loại tổ chức</label>
                    <select id="org_type" name="org_type">
                        <?php foreach (org_types() as $k => $lbl): ?><option value="<?= e($k) ?>" <?= $old['org_type'] === $k ? 'selected' : '' ?>><?= e($lbl) ?></option><?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="quantity">Số lượng dự kiến</label>
                <input type="number" id="quantity" name="quantity" min="1" max="100000" value="<?= e($old['quantity']) ?>" placeholder="Bắt buộc khi đặt lịch tư vấn">
            </div>
            <div class="form-group">
                <label for="note">Nội dung cần tư vấn / ghi chú</label>
                <textarea id="note" name="note" rows="3" maxlength="1000" placeholder="VD: Cần báo giá bộ sách giáo trình cho lớp 200 sinh viên..."><?= e($old['note']) ?></textarea>
            </div>
            <label class="check"><input type="checkbox" name="consent" value="1" required <?= isset($_POST['consent']) ? 'checked' : '' ?>>
                <span>Tôi đồng ý để StudyMate xử lý thông tin trên theo <a href="policy-privacy.php" target="_blank">Chính sách bảo mật dữ liệu</a>.</span></label>
            <button type="submit" class="btn btn-primary"><i class="fa-regular fa-calendar-check"></i> Xác nhận đặt lịch</button>
        </form>
    </div>
</div>

<script src="<?= $rootPath ?>assets/js/auth.js"></script>
<?php require_once '../includes/footer.php'; ?>