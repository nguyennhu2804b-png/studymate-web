<?php
// includes/auth.php - Xác thực, phân quyền, CSRF, flash (Nhóm 9 - phụ trách: Đăng ký/Đăng nhập, Phân quyền, Form B2B & Đặt lịch)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Ho_Chi_Minh'); // XAMPP mặc định múi giờ châu Âu

define('ROLE_CUSTOMER', 'customer');
define('ROLE_STAFF',    'staff');
define('ROLE_ADMIN',    'admin');

/** Escape output chống XSS */
function e($v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

/** Ngườì dùng đang đăng nhập: ['id','name','email','role'] hoặc null */
function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool {
    return current_user() !== null;
}

function is_admin(): bool {
    $u = current_user();
    return $u !== null && ($u['role'] ?? '') === ROLE_ADMIN;
}

/** Chặn truy cập nếu chưa đăng nhập */
function require_login(): void {
    if (!is_logged_in()) {
        set_flash('warning', 'Vui lòng đăng nhập để tiếp tục.');
        $back = $_SERVER['REQUEST_URI'] ?? '';
        header('Location: ' . ($GLOBALS['rootPath'] ?? '../') . 'pages/login.php?redirect=' . urlencode($back));
        exit;
    }
}

/** Chặn truy cập nếu không phải admin */
function require_admin(): void {
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        exit('403 - Bạn không có quyền truy cập trang quản trị. <a href="../index.php">Về trang chủ</a>');
    }
}

function is_staff(): bool {
    $u = current_user();
    return $u !== null && in_array($u['role'] ?? '', [ROLE_STAFF, ROLE_ADMIN], true);
}

/** Đọc lại quyền từ CSDL để việc đổi quyền có hiệu lực ngay (cần có $pdo) */
function refresh_role(): void {
    global $pdo;
    $st = $pdo->prepare('SELECT role FROM users WHERE id = ?');
    $st->execute([$_SESSION['user']['id']]);
    $role = $st->fetchColumn();
    if ($role === false) { unset($_SESSION['user']); return; }
    $_SESSION['user']['role'] = $role;
}

/** Trang xử lý yêu cầu: nhân viên và admin */
function require_staff(): void {
    require_login();
    refresh_role();
    if (!is_staff()) {
        http_response_code(403);
        exit('403 - Bạn không có quyền truy cập trang quản trị. <a href="../../index.php">Về trang chủ</a>');
    }
}

/** Ghi session sau khi đăng nhập thành công (tránh lưu password_hash) */
function login_user(array $u): void {
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'    => (int)$u['id'],
        'name'  => $u['name'],
        'email' => $u['email'],
        'role'  => $u['role'],
    ];
}

/** Chỉ cho phép redirect nội bộ, chống open redirect */
function safe_internal_path(string $url): string {
    $url = trim($url);
    if (preg_match('/[\x00-\x1F]/', $url)) return '';
    if ($url === '' || strpos($url, '://') !== false || strpos($url, '//') === 0 || strpos($url, '\\') !== false) {
        return '';
    }
    if ($url[0] === '/' || strpos($url, 'pages/') === 0 || strpos($url, '../') === 0 || strpos($url, 'index.php') === 0) {
        return $url;
    }
    return '';
}

// ---------- CSRF ----------
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}
function csrf_check(): void {
    $t = $_POST['csrf'] ?? '';
    if (!is_string($t) || !hash_equals($_SESSION['csrf'] ?? '', $t)) {
        http_response_code(419);
        exit('Phiên làm việc hết hạn hoặc không hợp lệ. Vui lòng tải lại trang và thử lại.');
    }
}

// ---------- Flash message ----------
function set_flash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}
function render_flash(): void {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    if (is_array($f) && isset($f['msg'])) {
        echo '<div class="alert alert-' . e($f['type'] ?? 'info') . '"><i class="fa-solid fa-circle-info"></i> ' . e($f['msg']) . '</div>';
    }
}

// ---------- Nhãn trạng thái / kiểu dữ liệu dùng chung ----------
function request_statuses(): array {
    return ['moi' => 'Mới', 'da_lien_he' => 'Đã liên hệ', 'da_bao_gia' => 'Đã báo giá', 'hoan_tat' => 'Hoàn tất', 'huy' => 'Đã hủy'];
}
function b2b_status_label(string $s): string  { return request_statuses()[$s] ?? $s; }
function appt_status_label(string $s): string { return request_statuses()[$s] ?? $s; }
function org_types(): array {
    return ['truong_hoc' => 'Trường học', 'trung_tam' => 'Trung tâm đào tạo', 'thu_vien' => 'Thư viện / cà phê sách',
            'doanh_nghiep' => 'Doanh nghiệp', 'khac' => 'Tổ chức khác'];
}
function org_type_label(string $s): string { return org_types()[$s] ?? $s; }
function appt_type_label(string $s): string {
    return [
        'tu_van_b2b'  => 'Tư vấn mua sỉ trực tiếp tại văn phòng',
        'goi_dien'    => 'Tư vấn qua điện thoại',
        'nhan_hang' => 'Nhận hàng tại điểm',
    ][$s] ?? $s;
}

/** Các khung giờ được phép đặt lịch (08:00 - 19:30, mỗi slot 30 phút) */
function time_slots(): array {
    $slots = [];
    for ($h = 8; $h <= 19; $h++) {
        foreach (['00', '30'] as $m) {
            if ($h === 19 && $m === '30') break;
            $slots[] = sprintf('%02d:%s', $h, $m);
        }
    }
    return $slots;
}

/** Kiểm tra số điện thoại VN cơ bản */
function valid_phone(string $p): bool {
    return (bool)preg_match('/^(0|\+84)\d{8,10}$/', $p);
}