-- StudyMate: danh mục, sản phẩm, lô hàng, tồn kho. LƯU Ý: import lại sẽ xóa dữ liệu 3 bảng này.
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS studymate_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE studymate_db;
DROP VIEW IF EXISTS v_stock;
DROP TABLE IF EXISTS batches, products, categories;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(50) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  parent_id INT NULL,
  FOREIGN KEY (parent_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(20) NOT NULL UNIQUE,
  isbn VARCHAR(20) NULL,
  category_id INT NOT NULL,
  name VARCHAR(200) NOT NULL,
  author VARCHAR(150) NOT NULL,          -- văn phòng phẩm: tên thương hiệu
  publish_year SMALLINT NULL,            -- năm xuất bản lần đầu
  language VARCHAR(30) NULL,
  price INT UNSIGNED NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE batches (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  batch_code VARCHAR(30) NOT NULL UNIQUE,
  import_date DATE NOT NULL,
  import_price INT UNSIGNED NOT NULL,
  quantity_in INT UNSIGNED NOT NULL,
  quantity_left INT UNSIGNED NOT NULL,
  FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

CREATE VIEW v_stock AS
  SELECT product_id, SUM(quantity_left) AS stock FROM batches GROUP BY product_id;
