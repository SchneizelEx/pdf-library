<?php
/**
 * ฟังก์ชันช่วยเหลือที่ใช้ร่วมกันทั้งระบบ
 */

require_once __DIR__ . '/../config/database.php';

/** ดึงหนังสือทั้งหมด พร้อมรองรับค้นหาและกรองหมวดหมู่ */
function getBooks($search = '', $categoryId = 0) {
    $pdo = getDB();
    $sql = 'SELECT b.*, c.name AS category_name
            FROM books b
            LEFT JOIN categories c ON b.category_id = c.id
            WHERE 1=1';
    $params = [];

    if ($search !== '') {
        $sql .= ' AND (b.title LIKE :search OR b.author LIKE :search)';
        $params[':search'] = '%' . $search . '%';
    }
    if ($categoryId > 0) {
        $sql .= ' AND b.category_id = :cat';
        $params[':cat'] = $categoryId;
    }

    $sql .= ' ORDER BY b.created_at DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/** ดึงหนังสือเล่มเดียวจาก id */
function getBookById($id) {
    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT b.*, c.name AS category_name
                            FROM books b
                            LEFT JOIN categories c ON b.category_id = c.id
                            WHERE b.id = :id');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

/** ดึงหมวดหมู่ทั้งหมด */
function getCategories() {
    $pdo = getDB();
    return $pdo->query('SELECT * FROM categories ORDER BY name ASC')->fetchAll();
}

/** เพิ่มจำนวนการเข้าชม */
function incrementViews($id) {
    $pdo = getDB();
    $stmt = $pdo->prepare('UPDATE books SET views = views + 1 WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

/** ทำความสะอาดข้อความก่อนแสดงผล (ป้องกัน XSS) */
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

/** ตรวจสอบว่าล็อกอินแอดมินอยู่หรือไม่ */
function isAdminLoggedIn() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

/** บังคับให้ต้องล็อกอินก่อนเข้าหน้านี้ */
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

/** สร้างชื่อไฟล์ที่ปลอดภัยและไม่ซ้ำ */
function safeFilename($originalName) {
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $base = pathinfo($originalName, PATHINFO_FILENAME);
    $base = preg_replace('/[^a-zA-Z0-9ก-๙_-]/u', '_', $base);
    return $base . '_' . uniqid() . '.' . $ext;
}

/**
 * อัปโหลดไฟล์อย่างปลอดภัย
 * @return array ['ok' => bool, 'filename' => string|null, 'error' => string|null]
 */
function handleFileUpload($fileKey, $targetDir, array $allowedExt, $maxSize) {
    if (!isset($_FILES[$fileKey]) || $_FILES[$fileKey]['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => false, 'filename' => null, 'error' => null]; // ไม่มีไฟล์แนบมา ไม่ถือเป็น error เสมอไป
    }

    $file = $_FILES[$fileKey];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'filename' => null, 'error' => 'เกิดข้อผิดพลาดขณะอัปโหลดไฟล์ (code: ' . $file['error'] . ')'];
    }

    if ($file['size'] > $maxSize) {
        return ['ok' => false, 'filename' => null, 'error' => 'ไฟล์มีขนาดใหญ่เกินไป (สูงสุด ' . round($maxSize / 1024 / 1024, 1) . ' MB)'];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        return ['ok' => false, 'filename' => null, 'error' => 'ประเภทไฟล์ไม่ได้รับอนุญาต (.' . $ext . ')'];
    }

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $filename = safeFilename($file['name']);
    $destination = $targetDir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['ok' => false, 'filename' => null, 'error' => 'ไม่สามารถบันทึกไฟล์ลงเซิร์ฟเวอร์ได้'];
    }

    return ['ok' => true, 'filename' => $filename, 'error' => null];
}

/** จัดรูปแบบวันที่แบบไทย */
function formatThaiDate($datetime) {
    $months = ['', 'ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
    $ts = strtotime($datetime);
    $day = date('j', $ts);
    $month = $months[(int)date('n', $ts)];
    $year = (int)date('Y', $ts) + 543;
    return "$day $month $year";
}
