<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id   = (int)($_POST['id'] ?? 0);
$book = getBookById($id);

if ($book) {
    $pdo = getDB();
    $stmt = $pdo->prepare('DELETE FROM books WHERE id = :id');
    $stmt->execute([':id' => $id]);

    if (!empty($book['pdf_file'])) @unlink(UPLOAD_PDF_DIR . $book['pdf_file']);
    if (!empty($book['cover_image'])) @unlink(UPLOAD_COVER_DIR . $book['cover_image']);

    $_SESSION['flash'] = ['type' => 'success', 'message' => 'ลบหนังสือ "' . $book['title'] . '" เรียบร้อยแล้ว'];
} else {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'ไม่พบหนังสือเล่มนี้'];
}

header('Location: index.php');
exit;
