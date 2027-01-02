# StudyMate – Website Bán Sách Chính Hãng & Văn Phòng Phẩm (Nhóm 9)

Đồ án môn Thương mại điện tử. PHP thuần (PDO) + MySQL/MariaDB, chạy trên XAMPP hoặc Laragon. Cần PHP 8.0 trở lên.

## 1. Cách chạy local
1. Đặt thư mục dự án vào `htdocs`, đặt tên `studymate-web-main` (ví dụ `C:\xampp\htdocs\studymate-web-main`).
2. Mở XAMPP, bấm **Start** ở **Apache** và **MySQL**.
3. Vào `http://localhost/phpmyadmin`, tab **Import**, import lần lượt:
   1. `database/schema.sql` (tạo CSDL `studymate_db`; **import lại sẽ xóa dữ liệu sản phẩm**)
   2. `database/seed.sql` (200 sản phẩm mẫu)
   3. `database/schema_auth.sql` (tài khoản, yêu cầu B2B, lịch hẹn)

   Máy đã cài CSDL bản cũ: chỉ cần import `database/update_ch3.sql`.
4. Kiểm tra `config/db.php` (mặc định `root`, mật khẩu rỗng).
5. Mở `http://localhost/studymate-web-main/`

## 2. Tài khoản admin
Mở `http://localhost/studymate-web-main/`.

- Email: `admin@studymate.vn`
- Mật khẩu: `Admin@123`

## 3. Chức năng đăng ký / đăng nhập, phân quyền, B2B, đặt lịch
| Trang | Chức năng |
|---|---|
| `pages/register.php` | Đăng ký tài khoản |
| `pages/login.php`, `pages/logout.php` | Đăng nhập, đăng xuất |
| `pages/account.php` | Hồ sơ, yêu cầu mua sỉ(B2B) và lịch hẹn của tôi |
| `pages/b2b.php` | Yêu cầu báo giá số lượng lớn |
| `pages/appointment.php` | Đặt lịch: tư vấn, gọi điện, nhận hàng O2O (08:00–19:00, 30 ngày tới) |
| `pages/admin/index.php` | Danh sách yêu cầu B2B, lịch hẹn, phân quyền |
| `pages/admin/detail.php` | Đổi trạng thái, ghi chú |

### Phân quyền
| Việc | Khách chưa đăng nhập | Khách hàng | Nhân viên | Admin |
|---|:-:|:-:|:-:|:-:|
| Gửi yêu cầu (B2B), đặt lịch | ✔ | ✔ | ✔ | ✔ |
| Xem tài khoản và yêu cầu của mình | | ✔ | ✔ | ✔ |
| Xử lý yêu cầu B2B, lịch hẹn | | | ✔ | ✔ |
| Đổi quyền người dùng | | | | ✔ |

Bảo mật: mật khẩu băm bằng `password_hash`, truy vấn dùng prepared statement, form POST có CSRF token, dữ liệu in ra được escape.

### Dùng lại cho chức năng khác
```php
require_once '../includes/auth.php';
require_once '../config/db.php';
require_login();    // bắt đăng nhập
// require_staff(); // nhân viên hoặc admin
// require_admin(); // chỉ admin
```

### Quy trình xử lý (Chương III, Bảng 3.5)
Mới → Đã liên hệ → Đã báo giá → Hoàn tất. Khách không tiếp tục: Đã hủy (bắt buộc ghi lý do).
Báo giá, hợp đồng, thanh toán và hóa đơn xử lý ngoài hệ thống.

## 4. Cấu trúc thư mục
```
assets/    css, js, hình ảnh
config/    kết nối CSDL
database/  file SQL và script tạo dữ liệu
includes/  header, footer, xác thực và phân quyền
pages/     các trang (pages/admin: quản trị)
index.php  trang chủ
```

## 5. Chưa có
- Giỏ hàng (`cart.php`), trang Giới thiệu và các trang chính sách.
- Quên mật khẩu, xác minh email, gửi email thông báo.
- Giới hạn số lần đăng nhập sai.
- Chống trùng lịch khi hai người bấm gửi cùng lúc.

