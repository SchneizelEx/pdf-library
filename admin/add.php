<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdminLogin();

$errors = [];
$title = $author = $description = '';
$categoryId = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $author      = trim($_POST['author'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $categoryId  = (int)($_POST['category_id'] ?? 0);

    if ($title === '') {
        $errors[] = 'กรุณากรอกชื่อหนังสือ';
    }

    // ไฟล์ PDF (บังคับ)
    $pdfResult = handleFileUpload('pdf_file', UPLOAD_PDF_DIR, ['pdf'], MAX_PDF_SIZE);
    if ($pdfResult['error']) {
        $errors[] = 'PDF: ' . $pdfResult['error'];
    } elseif (!$pdfResult['filename']) {
        $errors[] = 'กรุณาแนบไฟล์ PDF ของหนังสือ';
    }

    // ไฟล์ปก (ไม่บังคับ)
    $coverResult = handleFileUpload('cover_image', UPLOAD_COVER_DIR, ['jpg', 'jpeg', 'png', 'webp'], MAX_COVER_SIZE);
    if ($coverResult['error']) {
        $errors[] = 'ปกหนังสือ: ' . $coverResult['error'];
    }

    if (empty($errors)) {
        $pdo = getDB();
        $stmt = $pdo->prepare('INSERT INTO books (title, author, category_id, description, cover_image, pdf_file)
                                VALUES (:title, :author, :category_id, :description, :cover_image, :pdf_file)');
        $stmt->execute([
            ':title'       => $title,
            ':author'      => $author ?: null,
            ':category_id' => $categoryId ?: null,
            ':description' => $description ?: null,
            ':cover_image' => $coverResult['filename'],
            ':pdf_file'    => $pdfResult['filename'],
        ]);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'เพิ่มหนังสือ "' . $title . '" เรียบร้อยแล้ว'];
        header('Location: index.php');
        exit;
    }

    // อัปโหลดไฟล์ไปแล้วแต่บันทึกไม่สำเร็จ -> ลบไฟล์ทิ้งเพื่อไม่ให้ค้าง
    if (!empty($pdfResult['filename'])) @unlink(UPLOAD_PDF_DIR . $pdfResult['filename']);
    if (!empty($coverResult['filename'])) @unlink(UPLOAD_COVER_DIR . $coverResult['filename']);
}

$categories = getCategories();
$pageTitle = 'เพิ่มหนังสือใหม่';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="d-flex align-items-center gap-2 mb-4">
        <a href="index.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
        <h1 class="h4 fw-bold mb-0"><i class="bi bi-plus-lg"></i> เพิ่มหนังสือใหม่</h1>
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
                <label class="form-label">ไฟล์ PDF <span class="text-danger">*</span></label>
                <input type="file" name="pdf_file" class="form-control" accept="application/pdf" required>
                <div class="form-text">ไฟล์ .pdf เท่านั้น ขนาดไม่เกิน <?= round(MAX_PDF_SIZE / 1024 / 1024) ?> MB</div>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">ปกหนังสือ (ไม่บังคับ)</label>
                <input type="file" name="cover_image" class="form-control" accept="image/*">
                <div class="form-text">.jpg, .png, .webp ขนาดไม่เกิน <?= round(MAX_COVER_SIZE / 1024 / 1024) ?> MB</div>
              </div>
            </div>

            <div class="d-flex gap-2 mt-3">
              <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> บันทึกหนังสือ</button>
              <a href="index.php" class="btn btn-outline-secondary">ยกเลิก</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
