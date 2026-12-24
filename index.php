<?php
// index.php
$pageTitle  = 'StudyMate – Sách Chính Hãng & Văn Phòng Phẩm';
$rootPath   = './';
$activePage = 'home';

// Khi đã tạo CSDL studymate_db và import file .sql thì bỏ dấu // ở dòng dưới
// require_once 'config/db.php';

require_once 'includes/header.php';
?>

<div class="container">
    <!-- Banner chính -->
    <section class="hero-banner">
        <img src="<?= $rootPath ?>assets/images/banner-web.png" alt="StudyMate - Người bạn đồng hành tri thức">
    </section>

    <!-- 4 cam kết dịch vụ -->
    <section class="feature-grid">
        <div class="feature-card">
            <i class="fa-solid fa-book-open"></i>
            <div>
                <h3>100% Sách chính hãng</h3>
                <p>Nhập trực tiếp từ NXB &amp; đơn vị phát hành uy tín, rõ mã ISBN.</p>
            </div>
        </div>
        <div class="feature-card">
            <i class="fa-solid fa-box-open"></i>
            <div>
                <h3>Đóng gói chống sốc</h3>
                <p>Bọc xốp, chèn góc bìa cứng hạn chế móp rách khi vận chuyển.</p>
            </div>
        </div>
        <div class="feature-card">
            <i class="fa-solid fa-layer-group"></i>
            <div>
                <h3>Combo tiết kiệm</h3>
                <p>Gộp sách + văn phòng phẩm theo mùa thi, học kỳ tiện lợi.</p>
            </div>
        </div>
        <div class="feature-card">
            <i class="fa-solid fa-rotate-left"></i>
            <div>
                <h3>Đổi trả minh bạch</h3>
                <p>Hỗ trợ đổi mới nhanh nếu sách lỗi in, thiếu trang, hư hại.</p>
            </div>
        </div>
    </section>

    <!-- Vùng chờ thành viên code phần danh sách sản phẩm -->
    <section class="section">
        <h2 class="section-title">Sản phẩm nổi bật</h2>
        <p style="color: var(--text-muted);">
            (Khu vực này dành cho thành viên phụ trách chức năng sản phẩm ghép danh sách sách &amp; combo từ CSDL.)
        </p>
    </section>
</div>

<?php require_once 'includes/footer.php'; ?>