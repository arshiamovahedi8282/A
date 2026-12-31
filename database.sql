CREATE DATABASE IF NOT EXISTS ta_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ta_shop;
CREATE TABLE admins (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(80) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE categories (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, sort_order INT NOT NULL DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE products (id INT AUTO_INCREMENT PRIMARY KEY, category_id INT NULL, name VARCHAR(180) NOT NULL, code VARCHAR(100) DEFAULT '', brand VARCHAR(120) DEFAULT '', price BIGINT NOT NULL DEFAULT 0, description TEXT, image VARCHAR(255) DEFAULT '', is_active TINYINT(1) NOT NULL DEFAULT 1, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX idx_product_search(name,code,brand), CONSTRAINT fk_product_category FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE SET NULL);
INSERT INTO categories(name,sort_order) VALUES ('تسمه خودرویی',1),('تسمه صنعتی',2),('تسمه تایم',3),('تسمه دینام و کولر',4),('تسمه‌های خاص و سفارشی',5);
INSERT INTO products(name,code,brand,category_id,price,description,is_active) VALUES ('تسمه صنعتی نمونه','TA-001','POWER GRIP',2,0,'برای مشاهده قیمت و موجودی با واحد فروش تماس بگیرید.',1),('تسمه خودرویی نمونه','TA-002','DANGIL',1,0,'مشخصات و سازگاری محصول را پیش از خرید استعلام کنید.',1);
