<?php
// pages/b2b.php - Form B2B: đăng ký mua sỉ / báo giá số lượng lớn (Nhóm 9)
$pageTitle  = 'Đăng ký mua sỉ B2B - StudyMate';
$rootPath   = '../';
$activePage = 'b2b';

require_once '../includes/auth.php';
require_once '../config/db.php';

$u = current_user();
$errors = [];
$old = ['org_name'=>'','org_type'=>'doanh_nghiep','contact_name'=>'','email'=>'','phone'=>'','products'=>'','quantity'=>'','budget'=>'','note'=>''];
if ($u) { $old['contact_name']=$u['name']; $old['email']=$u['email']; }

$orgTypes = org_types();

// Gợi ý sản phẩm từ danh mục CSDL
try {
    $products = $pdo->query('SELECT code, name, price FROM products WHERE is_active = 1 ORDER BY name LIMIT 500')->fetchAll();
} catch (Throwable $ex) { $products = []; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($old as $k => $v) $old[$k] = trim($_POST[$k] ?? '');

    if (mb_strlen($old['org_name']) < 2  || mb_strlen($old['org_name']) > 200) $errors[] = 'Tên tổ chức phải từ 2 đến 200 ký tự.';
    if (!isset($orgTypes[$old['org_type']])) $errors[] = 'Vui lòng chọn loại hình tổ chức.';
    if (mb_strlen($old['contact_name']) < 2) $errors[] = 'Vui lòng nhập người liên hệ.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email không hợp lệ.';
    if (!valid_phone($old['phone'])) $errors[] = 'Số điện thoại không hợp lệ.';
    if (mb_strlen($old['products']) < 10) $errors[] = 'Vui lòng liệt kê ít nhất 1 sản phẩm và số lượng.';
    if (!ctype_digit($old['quantity']) || (int)$old['quantity'] < 1 || (int)$old['quantity'] > 100000) $errors[] = 'Vui lòng nhập tổng số lượng dự kiến (1 - 100.000).';
    if (($_POST['consent'] ?? '') !== '1') $errors[] = 'Bạn cần đồng ý cho phép xử lý dữ liệu.';
    if ($old['budget'] !== '' && (!ctype_digit($old['budget']) || (int)$old['budget'] <= 0)) $errors[] = 'Ngân sách dự kiến phải là số dương (VND).';

    if (!$errors) {
        $pdo->beginTransaction();
        $tmp = 'TMP-' . bin2hex(random_bytes(6));
        $st = $pdo->prepare('INSERT INTO b2b_requests (code, user_id, org_name, org_type, contact_name, email, phone, products, budget, note, quantity, consent_at)
                             VALUES (?,?,?,?,?,?,?,?,?,?,?,?)');
        $st->execute([$tmp, $u['id'] ?? null, $old['org_name'], $old['org_type'], $old['contact_name'],
                      $old['email'], $old['phone'], $old['products'],
                      $old['budget'] !== '' ? (int)$old['budget'] : null, $old['note'] !== '' ? $old['note'] : null,
                      (int)$old['quantity'], date('Y-m-d H:i:s')]);
        $id = (int)$pdo->lastInsertId();
        $code = 'B2B-' . date('Y') . '-' . str_pad($id, 4, '0', STR_PAD_LEFT);
        $pdo->prepare('UPDATE b2b_requests SET code = ? WHERE id = ?')->execute([$code, $id]);
        $pdo->commit();

        set_flash('success', "Gửi yêu cầu thành công! Mã yêu cầu của bạn là $code. StudyMate sẽ liên hệ báo giá trong 24h làm việc.");
        header('Location: ' . ($u ? 'account.php' : 'b2b.php')); exit; // khách vãng lai ở lại trang để thấy thông báo
    }
}

require_once '../includes/header.php';
?>
<link rel="stylesheet" href="<?= $rootPath ?>assets/css/auth.css">

<div class="container page-wrap narrow">
    <h1 class="page-title"><i class="fa-solid fa-building"></i> Đăng ký mua sỉ B2B</h1>
    <p class="page-sub">Dành cho trường học, thư viện, doanh nghiệp, trung tâm đào tạo cần mua sách & văn phòng phẩm số lượng lớn. StudyMate sẽ lập báo giá, xác nhận số lượng và thống nhất giao hàng, xuất hóa đơn theo yêu cầu.</p>

    <?php render_flash(); ?>
    <?php if ($errors): ?>
        <div class="alert alert-error"><ul class="error-list">
            <?php foreach ($errors as $err): ?><li><i class="fa-solid fa-circle-exclamation"></i> <?= e($err) ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <div class="panel">
        <form method="POST" action="" class="auth-form" novalidate>
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group">
                    <label for="org_name">Tên tổ chức <span class="req">*</span></label>
                    <input type="text" id="org_name" name="org_name" required maxlength="200" value="<?= e($old['org_name']) ?>" placeholder="VD: Trường THPT Nguyễn Du">
                </div>
                <div class="form-group">
                    <label for="org_type">Loại hình <span class="req">*</span></label>
                    <select id="org_type" name="org_type">
                        <?php foreach ($orgTypes as $k => $lbl): ?>
                            <option value="<?= e($k) ?>" <?= $old['org_type'] === $k ? 'selected' : '' ?>><?= e($lbl) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="contact_name">Người liên hệ <span class="req">*</span></label>
                    <input type="text" id="contact_name" name="contact_name" required maxlength="100" value="<?= e($old['contact_name']) ?>">
                </div>
                <div class="form-group">
                    <label for="phone">Số điện thoại <span class="req">*</span></label>
                    <input type="tel" id="phone" name="phone" required maxlength="13" value="<?= e($old['phone']) ?>" placeholder="0901234567">
                </div>
            </div>
            <div class="form-group">
                <label for="email">Email <span class="req">*</span></label>
                <input type="email" id="email" name="email" required value="<?= e($old['email']) ?>" placeholder="vanthu@truong.edu.vn">
            </div>

            <?php if ($products): ?>
            <div class="form-group picker">
                <label>Chọn nhanh từ danh mục StudyMate</label>
                <div class="picker-row">
                    <select id="productPicker">
                        <?php foreach ($products as $p): ?>
                            <option value="<?= e($p['name']) ?> (<?= e($p['code']) ?>)"><?= e($p['name']) ?> — <?= number_format($p['price']) ?>đ</option>
                        <?php endforeach; ?>
                    </select>
                    <input type="number" id="pickerQty" min="1" max="99999" value="10" aria-label="Số lượng">
                    <button type="button" class="btn btn-outline" id="pickerAdd"><i class="fa-solid fa-plus"></i> Thêm</button>
                </div>
            </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="products">Danh sách sản phẩm & số lượng <span class="req">*</span></label>
                <textarea id="products" name="products" rows="5" required placeholder="Mỗi dòng 1 sản phẩm, VD: Giáo trình Kinh tế vi mô - SL: 150"><?= e($old['products']) ?></textarea>
            </div>
            <div class="form-group">
                <label for="quantity">Tổng số lượng dự kiến <span class="req">*</span></label>
                <input type="number" id="quantity" name="quantity" min="1" max="100000" required value="<?= e($old['quantity']) ?>" placeholder="VD: 200">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="budget">Ngân sách dự kiến (VND)</label>
                    <input type="number" id="budget" name="budget" min="0" step="1000" value="<?= e($old['budget']) ?>" placeholder="VD: 50000000">
                </div>
                <div class="form-group">
                    <label for="note">Ghi chú / yêu cầu khác</label>
                    <input type="text" id="note" name="note" maxlength="500" value="<?= e($old['note']) ?>" placeholder="Thời gian giao, xuất hóa đơn VAT...">
                </div>
            </div>
            <label class="check"><input type="checkbox" name="consent" value="1" required <?= isset($_POST['consent']) ? 'checked' : '' ?>>
                <span>Tôi đồng ý để StudyMate xử lý thông tin trên theo <a href="policy-privacy.php" target="_blank">Chính sách bảo mật dữ liệu</a>.</span></label>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-paper-plane"></i> Gửi yêu cầu báo giá</button>
        </form>
    </div>
</div>

<script src="<?= $rootPath ?>assets/js/auth.js"></script>
<?php require_once '../includes/footer.php'; ?>