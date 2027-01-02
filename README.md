# StudyMate – Website Bán Sách Chính Hãng & Văn Phòng Phẩm (Nhóm 9)

## 1. Cách chạy local (XAMPP / Laragon)
1. Clone dự án vào `C:\xampp\htdocs\studymate`.
2. Tạo CSDL tên `studymate_db` trong phpMyAdmin và import file `.sql` của nhóm.
3. Kiểm tra tài khoản MySQL trong `config/db.php` (mặc định `root`, mật khẩu rỗng).
4. Mở trình duyệt: `http://localhost/studymate/`
5. Import file cơ sở dữ liệu trong phpMyAdmin (http://localhost/phpmyadmin):
   - Bật **Apache** và **MySQL** trong XAMPP.
   - Vào tab **Import**, chọn `database/schema.sql`, bấm **Import** (làm bước này trước).
   - Tiếp tục import `database/seed.sql` để nạp 200 sản phẩm mẫu.

## 2. Quy ước làm việc Git (BẮT BUỘC)
- **KHÔNG code và push trực tiếp lên nhánh `main`.**
- Mỗi thành viên tự tạo **1 nhánh riêng** theo chức năng (ví dụ: `feat/products`, `feat/cart`, `feat/auth`, `feat/admin`).
- Không tự ý sửa `includes/header.php`, `includes/footer.php`, `assets/css/style.css` khi chưa báo Quỳnh để tránh xung đột (conflict).

### Quy trình mỗi lần code:
```bash
# 1. Lấy code mới nhất từ main trước khi làm
git checkout main
git pull origin main

# 2. Tạo nhánh riêng (chỉ chạy lệnh -b ở lần đầu)
git checkout -b feat/ten-chuc-nang

# 3. Sau khi code xong, lưu và đẩy nhánh của mình lên GitHub
git add .
git commit -m "feat: mo ta ngan gon chuc nang vua lam"
git push -u origin feat/ten-chuc-nang
```
4. Lên GitHub bấm **Compare & pull request** → chọn merge vào `main` → báo Quỳnh kiểm tra và bấm **Merge pull request**.
