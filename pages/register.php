<?php
// pages/register.php - Đăng ký tài khoản (Nhóm 9)
$pageTitle  = 'Đăng ký tài khoản - StudyMate';
$rootPath   = '../';
$activePage = 'register';

require_once '../includes/auth.php';
require_once '../config/db.php';

$errors  = [];
$old     = ['name' => '', 'email' => '', 'phone' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $old['name']  = trim($_POST['name'] ?? '');
    $old['email'] = trim($_POST['email'] ?? '');
    $old['phone'] = trim($_POST['phone'] ?? '');
    $password     = (string)($_POST['password'] ?? '');
    $confirm      = (string)($_POST['password_confirm'] ?? '');

    if (mb_strlen($old['name']) < 2 || mb_strlen($old['name']) > 100) {
        $errors[] = 'Họ tên phải từ 2 đến 100 ký tự.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không hợp lệ.';
    }
    if ($old['phone'] !== '' && !valid_phone($old['phone'])) {
        $errors[] = 'Số điện thoại không hợp lệ (ví dụ: 0901234567).';
    }
    if (strlen($password) < 6 || strlen($password) > 72) {
        $errors[] = 'Mật khẩu phải từ 6 đến 72 ký tự.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Mật khẩu xác nhận không khớp.';
    }

    // Kiểm tra email đã tồn tại chưa
    if (!$errors) {
        $st = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $st->execute([$old['email']]);
        if ($st->fetch()) {
            $errors[] = 'Email này đã được đăng ký. Vui lòng đăng nhập hoặc dùng email khác.';
        }
    }

    if (!$errors) {
        $st = $pdo->prepare('INSERT INTO users (name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?)');
        $st->execute([$old['name'], $old['email'], $old['phone'] !== '' ? $old['phone'] : null,
                      password_hash($password, PASSWORD_DEFAULT), ROLE_CUSTOMER]);
        $newId = (int)$pdo->lastInsertId();

        login_user(['id' => $newId, 'name' => $old['name'], 'email' => $old['email'], 'role' => ROLE_CUSTOMER]);
        set_flash('success', 'Đăng ký thành công! Chào mừng bạn đến với StudyMate.');
        header('Location: account.php');
        exit;
    }
}

require_once '../includes/header.php';
?>
<link rel="stylesheet" href="<?= $rootPath ?>assets/css/auth.css">

<div class="container auth-wrap">
    <div class="auth-card">
        <h1 class="auth-title"><i class="fa-solid fa-user-plus"></i> Đăng ký tài khoản</h1>
        <p class="auth-sub">Tạo tài khoản để mua sắm nhanh hơn và theo dõi đơn hàng, báo giá, lịch hẹn.</p>

        <?php render_flash(); ?>
        <?php if ($errors): ?>
            <div class="alert alert-error">
                <ul class="error-list">
                    <?php foreach ($errors as $err): ?><li><i class="fa-solid fa-circle-exclamation"></i> <?= e($err) ?></li><?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="" class="auth-form" id="registerForm" novalidate>
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="name">Họ và tên <span class="req">*</span></label>
                <input type="text" id="name" name="name" required maxlength="100"
                       placeholder="Nguyễn Văn A" value="<?= e($old['name']) ?>">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email <span class="req">*</span></label>
                    <input type="email" id="email" name="email" required
                           placeholder="vidu@email.com" value="<?= e($old['email']) ?>">
                </div>
                <div class="form-group">
                    <label for="phone">Số điện thoại</label>
                    <input type="tel" id="phone" name="phone" maxlength="13"
                           placeholder="0901234567" value="<?= e($old['phone']) ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">Mật khẩu <span class="req">*</span></label>
                    <div class="password-box">
                        <input type="password" id="password" name="password" required minlength="6" maxlength="72"
                               placeholder="Tối thiểu 6 ký tự">
                        <button type="button" class="pw-toggle" data-target="password" aria-label="Hiện/ẩn mật khẩu">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="form-group">
                    <label for="password_confirm">Xác nhận mật khẩu <span class="req">*</span></label>
                    <div class="password-box">
                        <input type="password" id="password_confirm" name="password_confirm" required
                               placeholder="Nhập lại mật khẩu">
                        <button type="button" class="pw-toggle" data-target="password_confirm" aria-label="Hiện/ẩn mật khẩu">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                <i class="fa-solid fa-user-plus"></i> Đăng ký
            </button>
        </form>

        <p class="auth-switch">Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
    </div>
</div>

<script src="<?= $rootPath ?>assets/js/auth.js"></script>
<?php require_once '../includes/footer.php'; ?>
