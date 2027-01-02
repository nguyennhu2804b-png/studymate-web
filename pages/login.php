<?php
// pages/login.php - Đăng nhập (Nhóm 9)
$pageTitle  = 'Đăng nhập - StudyMate';
$rootPath   = '../';
$activePage = 'login';

require_once '../includes/auth.php';
require_once '../config/db.php';

$error   = '';
$email   = trim($_POST['email'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $password = (string)($_POST['password'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email không hợp lệ.';
    } elseif ($password === '') {
        $error = 'Vui lòng nhập mật khẩu.';
    } else {
        $st = $pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ?');
        $st->execute([$email]);
        $u = $st->fetch();

        if ($u && password_verify($password, $u['password_hash'])) {
            login_user($u);
            set_flash('success', 'Chào mừng ' . $u['name'] . ' quay trở lại StudyMate!');
            $to = safe_internal_path($_POST['redirect'] ?? '');
            if ($to === '') {
                $to = in_array($u['role'], [ROLE_ADMIN, ROLE_STAFF], true) ? 'admin/index.php' : 'account.php';
            }
            header('Location: ' . $to);
            exit;
        }
        $error = 'Email hoặc mật khẩu không đúng.';
    }
}

require_once '../includes/header.php';
?>
<link rel="stylesheet" href="<?= $rootPath ?>assets/css/auth.css">

<div class="container auth-wrap">
    <div class="auth-card">
        <h1 class="auth-title"><i class="fa-solid fa-right-to-bracket"></i> Đăng nhập</h1>
        <p class="auth-sub">Đăng nhập để theo dõi đơn hàng, yêu cầu báo giá và lịch hẹn của bạn.</p>

        <?php render_flash(); ?>
        <?php if ($error !== ''): ?>
            <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="" class="auth-form" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="redirect" value="<?= e(safe_internal_path($_GET['redirect'] ?? '')) ?>">

            <div class="form-group">
                <label for="email">Email <span class="req">*</span></label>
                <input type="email" id="email" name="email" required autofocus
                       placeholder="vidu@email.com" value="<?= e($email) ?>">
            </div>

            <div class="form-group">
                <label for="password">Mật khẩu <span class="req">*</span></label>
                <div class="password-box">
                    <input type="password" id="password" name="password" required placeholder="Nhập mật khẩu">
                    <button type="button" class="pw-toggle" data-target="password" aria-label="Hiện/ẩn mật khẩu">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                <i class="fa-solid fa-right-to-bracket"></i> Đăng nhập
            </button>
        </form>

        <p class="auth-switch">
            Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a>
            &nbsp;·&nbsp; <a href="b2b.php">Đăng ký mua sỉ</a>
        </p>
    </div>
</div>

<script src="<?= $rootPath ?>assets/js/auth.js"></script>
<?php require_once '../includes/footer.php'; ?>
