<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle  = $pageTitle  ?? 'StudyMate – Sách Chính Hãng & Văn Phòng Phẩm';
$rootPath   = $rootPath   ?? './';
$activePage = $activePage ?? 'home';

// Đếm nhanh số lượng sản phẩm trong giỏ (nếu các bạn khác lưu trong $_SESSION['cart'])
$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += (int)($item['quantity'] ?? 1);
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= $rootPath ?>assets/images/logo-chinh.png">

    <!-- Google Font hỗ trợ tiếng Việt đẹp -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- CSS chung của toàn web -->
   <link rel="stylesheet" href="<?= $rootPath ?>assets/css/style.css?v=2">
</head>
<body>

    <!-- Thanh thông báo trên cùng -->
    <div class="top-bar">
        <div class="container top-bar__inner">
            <span><i class="fa-solid fa-shield-halved"></i> Cam kết 100% sách chính hãng có mã ISBN & hóa đơn NXB</span>
            <span class="top-bar__hours"><i class="fa-regular fa-clock"></i> Mở cửa: 08:00 – 20:00 mỗi ngày</span>
        </div>
    </div>

    <!-- Header chính -->
    <header class="site-header">
        <div class="container header-main">
            <!-- Logo chữ ngang -->
            <a href="<?= $rootPath ?>index.php" class="brand-logo" aria-label="Trang chủ StudyMate">
                <img src="<?= $rootPath ?>assets/images/logo-ngang.png" alt="StudyMate Logo">
            </a>

            <!-- Ô tìm kiếm -->
            <form action="<?= $rootPath ?>pages/products.php" method="GET" class="header-search">
                <input
                    type="text"
                    name="q"
                    placeholder="Tìm tên sách, tác giả, mã ISBN, văn phòng phẩm..."
                    value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"
                >
                <button type="submit" aria-label="Tìm kiếm">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>

            <!-- Tài khoản & Giỏ hàng -->
            <div class="header-actions">
                <?php if (!empty($_SESSION['user'])): ?>
                    <a href="<?= $rootPath ?>pages/account.php" class="action-link">
                        <i class="fa-regular fa-user"></i>
                        <span><?= htmlspecialchars($_SESSION['user']['name'] ?? 'Tài khoản') ?></span>
                    </a>
                <?php else: ?>
                    <a href="<?= $rootPath ?>pages/login.php" class="action-link">
                        <i class="fa-regular fa-user"></i>
                        <span>Đăng nhập</span>
                    </a>
                    <a href="<?= $rootPath ?>pages/register.php" class="action-link">
                        <i class="fa-solid fa-user-plus"></i>
                        <span>Đăng ký</span>
                    </a>
                <?php endif; ?>

                <a href="<?= $rootPath ?>pages/cart.php" class="action-link action-cart">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span>Giỏ hàng</span>
                    <span class="cart-badge"><?= $cartCount ?></span>
                </a>

                <!-- Nút mở menu trên mobile -->
                <button type="button" class="nav-toggle" id="navToggle" aria-label="Mở menu">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Thanh Menu điều hướng -->
        <nav class="main-nav" id="mainNav">
    <div class="container">
        <ul class="nav-list">
            <li><a href="<?= $rootPath ?>index.php" class="<?= $activePage === 'home' ? 'active' : '' ?>">Trang chủ</a></li>
            <li class="has-sub">
                <a href="<?= $rootPath ?>pages/products.php?cat=sach">Sách ▾</a>
                <ul class="sub-menu">
                    <li><a href="<?= $rootPath ?>pages/products.php?cat=giao-trinh">Sách giáo trình</a></li>
                    <li><a href="<?= $rootPath ?>pages/products.php?cat=chuyen-nganh">Sách chuyên ngành</a></li>
                    <li><a href="<?= $rootPath ?>pages/products.php?cat=ngoai-ngu">Sách ngoại ngữ và luyện thi</a></li>
                    <li><a href="<?= $rootPath ?>pages/products.php?cat=ky-nang">Sách kỹ năng</a></li>
                    <li><a href="<?= $rootPath ?>pages/products.php?cat=van-hoc">Sách văn học</a></li>
                    <li><a href="<?= $rootPath ?>pages/products.php?cat=thieu-nhi">Sách thiếu nhi</a></li>
                    <li><a href="<?= $rootPath ?>pages/products.php?cat=ngoai-van">Sách ngoại văn</a></li>
                </ul>
            </li>
            <li class="has-sub">
                <a href="<?= $rootPath ?>pages/products.php?cat=van-phong-pham">Văn phòng phẩm ▾</a>
                <ul class="sub-menu">
                    <li><a href="<?= $rootPath ?>pages/products.php?cat=so-tay-giay">Sổ tay &amp; giấy viết</a></li>
                    <li><a href="<?= $rootPath ?>pages/products.php?cat=but-dung-cu">Bút &amp; dụng cụ học tập</a></li>
                    <li><a href="<?= $rootPath ?>pages/products.php?cat=phu-kien">Phụ kiện bàn học</a></li>
                </ul>
            </li>
            <li><a href="<?= $rootPath ?>pages/products.php?cat=combo">Combo học tập</a></li>
            <li><a href="<?= $rootPath ?>pages/b2b.php" class="<?= $activePage === 'b2b' ? 'active' : '' ?>">Mua sỉ </a></li>
            <li><a href="<?= $rootPath ?>pages/about.php">Giới thiệu</a></li>
            <li><a href="#footer-contact">Liên hệ</a></li>
        </ul>
    </div>
</nav>
    </header>

    <main class="site-main">