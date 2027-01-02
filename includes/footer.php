<?php
// includes/footer.php
$rootPath = $rootPath ?? './';
?>
    </main>

    <footer class="site-footer" id="footer-contact">
        <div class="container footer-grid">
            <!-- Cột 1: Giới thiệu thương hiệu -->
            <div class="footer-col">
                <a href="<?= $rootPath ?>index.php" class="footer-logo">
                    <img src="<?= $rootPath ?>assets/images/logo-ngang.png" alt="StudyMate">
                </a>
                <p class="footer-desc">
                    StudyMate – Kênh bán trực tuyến sách chính hãng và văn phòng phẩm dành cho học sinh,
                    sinh viên và người đi làm. Minh bạch nguồn gốc xuất bản, đóng gói chống sốc cẩn thận.
                </p>
                <div class="footer-socials">
                    <a href="https://facebook.com" target="_blank" rel="noopener" class="social-pill" title="Facebook StudyMate">
                        <i class="fa-brands fa-facebook-f"></i>
                        <span>StudyMate</span>
                    </a>
                    <a href="https://zalo.me" target="_blank" rel="noopener" class="social-pill" title="Zalo StudyMate">
                        <span class="zalo-badge">Zalo</span>
                        <span>StudyMate</span>
                    </a>
                    <a href="https://tiktok.com" target="_blank" rel="noopener" class="social-pill" title="TikTok StudyMate">
                        <i class="fa-brands fa-tiktok"></i>
                        <span>StudyMate</span>
                    </a>
                    <a href="https://instagram.com" target="_blank" rel="noopener" class="social-pill" title="Instagram StudyMate">
    <i class="fa-brands fa-instagram"></i>
    <span>StudyMate</span>
</a>
                </div>
            </div>

            <!-- Cột 2: Danh mục sản phẩm -->
            <div class="footer-col">
                <h4 class="footer-title">Danh mục</h4>
                <ul class="footer-links">
                    <li><a href="<?= $rootPath ?>pages/products.php?cat=giao-trinh">Sách giáo trình &amp; học tập</a></li>
                    <li><a href="<?= $rootPath ?>pages/products.php?cat=ngoai-ngu">Sách ngoại ngữ và luyện thi</a></li>
                    <li><a href="<?= $rootPath ?>pages/products.php?cat=ky-nang">Sách kỹ năng sống</a></li>
                    <li><a href="<?= $rootPath ?>pages/products.php?cat=van-phong-pham">Văn phòng phẩm</a></li>
                    <li><a href="<?= $rootPath ?>pages/products.php?cat=combo">Combo tiết kiệm</a></li>
                </ul>
            </div>

            <!-- Cột 3: Hỗ trợ & Chính sách -->
            <div class="footer-col">
                <h4 class="footer-title">Hỗ trợ khách hàng</h4>
                <ul class="footer-links">
                    <li><a href="<?= $rootPath ?>pages/b2b.php">Đăng ký mua sỉ </a></li>
                    <li><a href="<?= $rootPath ?>pages/appointment.php">Đặt lịch hẹn</a></li>
                    <li><a href="<?= $rootPath ?>pages/policy-auth.php">Cam kết sách chính hãng</a></li>
                    <li><a href="<?= $rootPath ?>pages/policy-shipping.php">Chính sách giao hàng</a></li>
                    <li><a href="<?= $rootPath ?>pages/policy-return.php">Chính sách đổi trả &amp; hoàn tiền</a></li>
                    <li><a href="<?= $rootPath ?>pages/policy-payment.php">Hướng dẫn thanh toán</a></li>
                    <li><a href="<?= $rootPath ?>pages/policy-privacy.php">Chính sách bảo mật dữ liệu</a></li>
                </ul>
            </div>

            <!-- Cột 4: Thông tin liên hệ -->
            <div class="footer-col">
                <h4 class="footer-title">Liên hệ StudyMate</h4>
                <ul class="footer-contact">
                    <li>
                        <i class="fa-solid fa-location-dot"></i>
                        <span>142 Nguyễn Gia Trí, P. Thạnh Mỹ Tây, TP. Hồ Chí Minh</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-phone"></i>
                        <a href="tel:0909456789">0909 456 789</a>
                    </li>
                    <li>
                        <i class="fa-solid fa-envelope"></i>
                        <a href="mailto:studymate123@gmail.com">studymate123@gmail.com</a>
                    </li>
                    <li>
                        <i class="fa-regular fa-clock"></i>
                        <span>Giờ mở cửa: 08:00 – 20:00 (Thứ 2 – Chủ nhật)</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container footer-bottom__inner">
                <p>&copy; <?= date('Y') ?> <strong>StudyMate</strong>. Đồ án môn Thương mại điện tử – Nhóm 9.</p>
                <p>Facebook / Zalo / TikTok / Instagram : <strong>StudyMate</strong></p>
            </div>
        </div>
    </footer>

    <script src="<?= $rootPath ?>assets/js/main.js"></script>
</body>
</html>