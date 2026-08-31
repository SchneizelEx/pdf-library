-- ==============================================
-- ฐานข้อมูลสำหรับเว็บไซต์อ่านหนังสือ PDF
-- Digital Library System
-- ==============================================

CREATE DATABASE IF NOT EXISTS pdf_library CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pdf_library;

-- ตารางหมวดหมู่หนังสือ
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ตารางหนังสือ
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(150) DEFAULT NULL,
    category_id INT DEFAULT NULL,
    description TEXT DEFAULT NULL,
    cover_image VARCHAR(255) DEFAULT NULL,
    pdf_file VARCHAR(255) NOT NULL,
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ข้อมูลตัวอย่าง: หมวดหมู่เริ่มต้น
INSERT INTO categories (name) VALUES
('นิยาย'),
('การ์ตูน'),
('วิชาการ'),
('ธุรกิจ'),
('พัฒนาตนเอง');

-- หมายเหตุ:
-- ระบบนี้ไม่มีระบบสมาชิก (ไม่มีตารางผู้ใช้/ล็อกอินสำหรับผู้อ่าน)
-- หน้าแอดมินสำหรับเพิ่ม/แก้ไข/ลบหนังสือใช้รหัสผ่านเดียวที่ตั้งค่าไว้ใน config/config.php
-- (ตัวแปร ADMIN_PASSWORD) เพื่อป้องกันการเข้าถึงเบื้องต้น ไม่ใช่ระบบสมาชิกเต็มรูปแบบ
