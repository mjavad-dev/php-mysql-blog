-- Blog Database Setup
-- Run this file to create the database and tables

CREATE DATABASE IF NOT EXISTS blog_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE blog_db;

-- جدول دسته‌بندی‌ها
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول پست‌ها
CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255),
    status ENUM('draft', 'published') DEFAULT 'draft',
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- داده‌های نمونه
INSERT INTO categories (name, slug) VALUES
('برنامه‌نویسی', 'programming'),
('طراحی وب', 'web-design'),
('امنیت', 'security');

INSERT INTO posts (category_id, title, slug, content, status) VALUES
(1, 'آشنایی با PHP', 'ashnayi-ba-php-1000000001', 'PHP یک زبان برنامه‌نویسی سمت سرور است که برای ساخت وب‌سایت‌های پویا استفاده می‌شود.', 'published'),
(1, 'کار با MySQL', 'kar-ba-mysql-1000000002', 'MySQL یک سیستم مدیریت پایگاه داده رابطه‌ای است که به طور گسترده‌ای در وب استفاده می‌شود.', 'published'),
(2, 'طراحی ریسپانسیو', 'tarahi-responsive-1000000003', 'طراحی ریسپانسیو به معنای ساخت وب‌سایتی است که در تمام دستگاه‌ها به خوبی نمایش داده شود.', 'published');
