-- =====================================================================
-- StudyMate - BỔ SUNG cho chức năng: Đăng ký/Đăng nhập, Phân quyền,
-- Form B2B & Đặt lịch hẹn (Nhóm 9)
-- CÁCH DÙNG: import file này SAU KHI đã import schema.sql & seed.sql
-- (dùng CREATE TABLE IF NOT EXISTS nên an toàn khi import lại)
-- =====================================================================
SET NAMES utf8mb4;
USE studymate_db;

-- 1) TÀI KHOẢN NGƯỜI DÙNG (phân quyền: customer / staff / admin)
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(20) NULL,
  password_hash VARCHAR(255) NOT NULL,   -- luôn lưu hash, KHÔNG lưu mật khẩu thô
  role ENUM('customer','staff','admin') NOT NULL DEFAULT 'customer',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2) YÊU CẦU BÁO GIÁ B2B (đơn số lượng lớn cho trường học, thư viện, doanh nghiệp)
CREATE TABLE IF NOT EXISTS b2b_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(20) NOT NULL UNIQUE,      -- ví dụ: B2B-2026-0001
  user_id INT NULL,                      -- ngưởi gửi (nếu đã đăng nhập)
  org_name VARCHAR(200) NOT NULL,        -- tên tổ chức
  org_type VARCHAR(30) NOT NULL,         -- truong_hoc / thu_vien / doanh_nghiep / trung_tam / khac
  contact_name VARCHAR(100) NOT NULL,    -- ngườì liên hệ
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  products TEXT NOT NULL,                -- danh sách sản phẩm + số lượng (mỗi dòng 1 món)
  budget INT UNSIGNED NULL,              -- ngân sách dự kiến (VND)
  note TEXT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'moi',  -- moi / da_lien_he / da_bao_gia / hoan_tat / huy
  quantity INT UNSIGNED NULL,            -- số lượng dự kiến
  consent_at DATETIME NULL,              -- lúc đồng ý xử lý dữ liệu
  admin_note TEXT NULL,                  -- ghi chú của admin khi báo giá/xử lý
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_b2b_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 3) LỊCH HẸN (tư vấn B2B / tư vấn điện thoại / nhận hàng O2O)
CREATE TABLE IF NOT EXISTS appointments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(20) NOT NULL UNIQUE,      -- ví dụ: HEN-2026-0001
  user_id INT NULL,
  type VARCHAR(30) NOT NULL,             -- tu_van_b2b / goi_dien / nhan_hang_o2o
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  appt_date DATE NOT NULL,
  appt_time TIME NOT NULL,               -- khung giờ 30 phút, trong giờ mở cửa 08:00-20:00
  note TEXT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'moi',
  org_name VARCHAR(200) NULL,
  org_type VARCHAR(30) NULL,
  quantity INT UNSIGNED NULL,
  consent_at DATETIME NULL,
  admin_note TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_appt_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  INDEX idx_appt_slot (appt_date, appt_time)
) ENGINE=InnoDB;

-- =====================================================================
-- TÀI KHOẢN ADMIN MẪU: chạy file database/make_admin.php (mở 1 lần bằng
-- trình duyệt hoặc CLI) để tạo admin@studymate.vn / Admin@123
-- =====================================================================
