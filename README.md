# ห้องสมุด PDF ออนไลน์ (PDF Library)

เว็บไซต์สำหรับอ่านหนังสือไฟล์ PDF ผ่านเบราว์เซอร์ พัฒนาด้วย PHP + MySQL + Bootstrap 5 และแสดงผล PDF ด้วย PDF.js

## ฟีเจอร์

- หน้ารายการหนังสือทั้งหมด พร้อมค้นหาและกรองตามหมวดหมู่
- หน้ารายละเอียดหนังสือแต่ละเล่ม
- หน้าอ่านหนังสือในเบราว์เซอร์ (เปลี่ยนหน้า / ซูมเข้า-ออก / ดาวน์โหลด) โดยไม่ต้องติดตั้งปลั๊กอินใด ๆ
- หน้าแอดมิน (ป้องกันด้วยรหัสผ่าน) สำหรับเพิ่ม/แก้ไข/ลบหนังสือ และอัปโหลดไฟล์ PDF + ภาพปก
- ไม่มีระบบสมาชิกสำหรับผู้อ่าน (ตามที่ออกแบบไว้ในเวอร์ชันพื้นฐาน)

## โครงสร้างไฟล์

```
pdf-library/
├── admin/                 หน้าจัดการหนังสือ (ต้องล็อกอิน)
│   ├── add.php
│   ├── edit.php
│   ├── delete.php
│   ├── index.php
│   ├── login.php
│   └── logout.php
├── assets/
│   ├── css/style.css
│   └── js/reader.js        สคริปต์แสดงผล PDF ด้วย PDF.js
├── config/
│   ├── config.php          ตั้งค่าฐานข้อมูล / รหัสผ่านแอดมิน / พาธไฟล์
│   └── database.php        เชื่อมต่อ MySQL ด้วย PDO
├── includes/
│   ├── functions.php       ฟังก์ชันช่วยเหลือทั้งระบบ
│   ├── header.php
│   └── footer.php
├── uploads/
│   ├── pdf/                ไฟล์ PDF ที่อัปโหลด
│   └── covers/             ภาพปกหนังสือ
├── database.sql            สคริปต์สร้างฐานข้อมูลและตาราง
├── index.php                หน้ารายการหนังสือ
├── book.php                 หน้ารายละเอียดหนังสือ
└── read.php                 หน้าอ่านหนังสือ (PDF.js)
```

## วิธีติดตั้ง (ตัวอย่างด้วย XAMPP / Local Server)

1. **เตรียมเซิร์ฟเวอร์**
   ติดตั้ง PHP 8.0+ และ MySQL (แนะนำ XAMPP, MAMP หรือ Laragon) พร้อมเปิดใช้งาน Apache/PHP

2. **คัดลอกไฟล์โปรเจกต์**
   นำโฟลเดอร์ `pdf-library` ทั้งหมดไปวางไว้ใน `htdocs` (XAMPP) หรือ document root ของเว็บเซิร์ฟเวอร์
   เช่น `C:\xampp\htdocs\pdf-library`

3. **สร้างฐานข้อมูล**
   เปิด phpMyAdmin หรือใช้คำสั่งบรรทัดคำสั่ง แล้วนำเข้าไฟล์ `database.sql`:
   ```bash
   mysql -u root -p < database.sql
   ```
   คำสั่งนี้จะสร้างฐานข้อมูลชื่อ `pdf_library` พร้อมตาราง `books` และ `categories`

4. **ตั้งค่าการเชื่อมต่อ**
   แก้ไขไฟล์ `config/config.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'pdf_library');
   define('DB_USER', 'root');
   define('DB_PASS', '');           // ใส่รหัสผ่าน MySQL ของคุณ

   define('ADMIN_PASSWORD', 'admin123'); // เปลี่ยนรหัสผ่านแอดมินให้ปลอดภัย

   define('BASE_URL', '/pdf-library');   // แก้ตามพาธจริงบนเซิร์ฟเวอร์ (ใส่ '' ถ้าอยู่ที่ root)
   ```

5. **กำหนดสิทธิ์โฟลเดอร์อัปโหลด** (สำคัญบน Linux/Mac)
   ```bash
   chmod -R 755 uploads/
   ```

6. **เปิดใช้งาน**
   เข้าเว็บผ่าน `http://localhost/pdf-library/index.php`
   หน้าแอดมิน: `http://localhost/pdf-library/admin/login.php` (รหัสผ่านเริ่มต้น: `admin123`)

## การใช้งาน

- **ผู้อ่านทั่วไป**: เข้าหน้าแรก ค้นหา/เลือกหนังสือ กดปุ่ม "อ่านหนังสือเล่มนี้" เพื่อเปิดตัวอ่าน PDF ในเบราว์เซอร์
- **แอดมิน**: ล็อกอินที่ `admin/login.php` แล้วไปที่ "จัดการหนังสือ" เพื่อเพิ่ม/แก้ไข/ลบหนังสือ พร้อมอัปโหลดไฟล์ PDF และภาพปก

## ความปลอดภัยที่ควรทำก่อนใช้งานจริง

- เปลี่ยน `ADMIN_PASSWORD` ในไฟล์ `config/config.php` ทันที
- ปิดการแสดง error โดยตั้ง `display_errors` เป็น `0` ใน `config/config.php` เมื่อขึ้น production
- ควรใช้ HTTPS เพื่อป้องกันการดักจับรหัสผ่านแอดมินระหว่างส่งข้อมูล
- พิจารณาจำกัดขนาด/ประเภทไฟล์อัปโหลดเพิ่มเติมตามความเหมาะสมของเซิร์ฟเวอร์
- โฟลเดอร์ `uploads/` มีไฟล์ `.htaccess` ปิดการรันไฟล์ PHP อยู่แล้วเพื่อความปลอดภัยเบื้องต้น (ใช้ได้กับ Apache เท่านั้น)

## เทคโนโลยีที่ใช้

- **Backend**: PHP (PDO + MySQL)
- **Frontend**: Bootstrap 5, Bootstrap Icons
- **การแสดงผล PDF**: [PDF.js](https://mozilla.github.io/pdf.js/) (โหลดผ่าน CDN)
- **ฟอนต์**: Noto Sans Thai (Google Fonts)
