<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdminLogin();

$id   = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$book = getBookById($id);

if (!$book) {
    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'ไม่พบหนังสือเล่มนี้'];
    header('Location: index.php');
    exit;
}

$errors = [];
$title       = $book['title'];
$author      = $book['author'];
$description = $book['description'];
$categoryId  = $book['category_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $author      = trim($_POST['author'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $categoryId  = (int)($_POST['category_id'] ?? 0);

    if ($title === '') {
        $errors[] = 'กรุณากรอกชื่อหนังสือ';
    }

    $newPdfFilename   = $book['pdf_file'];
    $newCoverFilename = $book['cover_image'];
    $oldPdfToDelete   = null;
    $oldCoverToDelete = null;

    // แทนที่ไฟล์ PDF ถ้ามีการอัปโหลดใหม่
    $pdfResult = handleFileUpload('pdf_file', UPLOAD_PDF_DIR, ['pdf'], MAX_PDF_SIZE);
    if ($pdfResult['error']) {
        $errors[] = 'PDF: ' . $pdfResult['error'];
    } elseif ($pdfResult['filename']) {
        $oldPdfToDelete = $book['pdf_file'];
        $newPdfFilename = $pdfResult['filename'];
    }

    // แทนที่ปกหนังสือ ถ้ามีการอัปโหลดใหม่
    $coverResult = handleFileUpload('cover_image', UPLOAD_COVER_DIR, ['jpg', 'jpeg', 'png', 'webp'], MAX_COVER_SIZE);
    if ($coverResult['error']) {
        $errors[] = 'ปกหนังสือ: ' . $coverResult['error'];
    } elseif ($coverResult['filename']) {
        $oldCoverToDelete = $book['cover_image'];
        $newCoverFilename = $coverResult['filename'];
    }

    if (empty($errors)) {
        $pdo = getDB();
        $stmt = $pdo->prepare('UPDATE books SET title=:title, author=:author, category_id=:category_id,
                                description=:description, cover_image=:cover_image, pdf_file=:pdf_file
                                WHERE id=:id');
        $stmt->execute([
            ':title'       => $title,
            ':author'      => $author ?: null,
            ':category_id' => $categoryId ?: null,
            ':description' => $description ?: null,
            ':cover_image' => $newCoverFilename,
            ':pdf_file'    => $newPdfFilename,
            ':id'          => $id,
        ]);

        if ($oldPdfToDelete) @unlink(UPLOAD_PDF_DIR . $oldPdfToDelete);
        if ($oldCoverToDelete) @unlink(UPLOAD_COVER_DIR . $oldCoverToDelete);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'บันทึกการแก้ไข "' . $title . '" เรียบร้อยแล้ว'];
        header('Location: index.php');
        exit;
    }
}

$categories = getCategories();
$pageTitle = 'แก้ไขหนังสือ';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="d-flex align-items-center gap-2 mb-4">
        <a href="index.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
        <h1 class="h4 fw-bold mb-0"><i class="bi bi-pencil"></i> แก้ไขหนังสือ</h1>
      </div>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <div class="card shadow-sm">
        <div class="card-body p-4">
          <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $book['id'] ?>">

            <div class="mb-3">
              <label class="form-label">ชื่อหนังสือ <span class="text-danger">*</span></label>
              <input type="text" name="title" class="form-control" value="<?= e($title) ?>" required>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">ผู้แต่ง</label>
                <input type="text" name="author" class="form-control" value="<?= e($author) ?>">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">หมวดหมู่</label>
                <select name="category_id" class="form-select">
                  <option value="0">-- ไม่ระบุ --</option>
                  <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $categoryId == $cat['id'] ? 'selected' : '' ?>>
                      <?= e($cat['name']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">คำอธิบาย / เรื่องย่อ</label>
              <textarea name="description" class="form-control" rows="4"><?= e($description) ?></textarea>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">ไฟล์ PDF ปัจจุบัน</label>
                <p class="small text-muted mb-1"><i class="bi bi-file-earmark-pdf"></i> <?= e($book['pdf_file']) ?></p>
                <input type="file" name="pdf_file" class="form-control" accept="application/pdf">
                <div class="form-text">อัปโหลดไฟล์ใหม่เฉพาะถ้าต้องการแทนที่ไฟล์เดิม</div>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">ปกหนังสือปัจจุบัน</label>
                <?php if (!empty($book['cover_image']) && file_exists(UPLOAD_COVER_DIR . $book['cover_image'])): ?>
                  <div class="mb-2"><img src="<?= UPLOAD_COVER_URL . e($book['cover_image']) ?>" class="admin-thumb"></div>
                <?php endif; ?>
                <input type="file" name="cover_image" class="form-control" accept="image/*">
              </div>
            </div>

            <div class="d-flex gap-2 mt-3">
              <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> บันทึกการแก้ไข</button>
              <a href="index.php" class="btn btn-outline-secondary">ยกเลิก</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
