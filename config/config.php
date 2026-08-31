<?php
/**
 * ตั้งค่าหลักของระบบ
 * แก้ไขค่าต่าง ๆ ในไฟล์นี้ให้ตรงกับสภาพแวดล้อมของคุณ
 */

// ----- ฐานข้อมูล -----
define('DB_HOST', 'localhost');
define('DB_NAME', 'pdf_library');
define('DB_USER', 'root');
define('DB_PASS', '');

// ----- รหัสผ่านสำหรับเข้าหน้าแอดมิน -----
// เปลี่ยนรหัสผ่านนี้ก่อนนำไปใช้งานจริงเสมอ!
define('ADMIN_PASSWORD', 'admin123');

// ----- พาธสำหรับอัปโหลดไฟล์ -----
define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', '/pdf-library'); // แก้เป็นพาธจริงของโปรเจกต์บนเซิร์ฟเวอร์ เช่น '' ถ้าอยู่ที่ root
define('UPLOAD_PDF_DIR', BASE_PATH . '/uploads/pdf/');
define('UPLOAD_PDF_URL', BASE_URL . '/uploads/pdf/');
define('UPLOAD_COVER_DIR', BASE_PATH . '/uploads/covers/');
define('UPLOAD_COVER_URL', BASE_URL . '/uploads/covers/');

// ----- ขนาดไฟล์สูงสุดที่อนุญาต (ไบต์) -----
define('MAX_PDF_SIZE', 50 * 1024 * 1024);   // 50 MB
define('MAX_COVER_SIZE', 5 * 1024 * 1024);  // 5 MB

// ----- ชื่อเว็บไซต์ -----
define('SITE_NAME', 'ห้องสมุด PDF ออนไลน์');

// เริ่ม session สำหรับใช้งานทั้งระบบ (จำเป็นสำหรับหน้าแอดมิน)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// แสดง error ระหว่างพัฒนา (ปิดใน production โดยตั้งเป็น 0)
error_reporting(E_ALL);
ini_set('display_errors', 1);
