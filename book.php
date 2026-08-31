<?php
require_once __DIR__ . '/includes/functions.php';

$id   = (int)($_GET['id'] ?? 0);
$book = getBookById($id);

if (!$book) {
    http_response_code(404);
    $pageTitle = 'ไม่พบหนังสือ';
    require_once __DIR__ . '/includes/header.php';
    echo '<div class="container py-5 text-center"><i class="bi bi-exclamation-triangle display-1 text-warning"></i>
          <p class="fs-4 mt-3">ไม่พบหนังสือเล่มนี้</p>
          <a href="index.php" class="btn btn-primary mt-2">กลับหน้าแรก</a></div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $book['title'];
require_once __DIR__ . '/includes/header.php';
?>

<section class="container py-5">
  <div class="row g-5">
    <div class="col-md-4">
      <div class="book-cover book-cover-detail shadow">
        <?php if (!empty($book['cover_image']) && file_exists(UPLOAD_COVER_DIR . $book['cover_image'])): ?>
          <img src="<?= UPLOAD_COVER_URL . e($book['cover_image']) ?>" alt="<?= e($book['title']) ?>">
        <?php else: ?>
          <div class="book-cover-placeholder">
            <i class="bi bi-file-earmark-pdf"></i>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <div class="col-md-8">
      <?php if ($book['category_name']): ?>
        <span class="badge badge-category mb-2"><?= e($book['category_name']) ?></span>
      <?php endif; ?>
      <h1 class="h2 fw-bold"><?= e($book['title']) ?></h1>
      <p class="text-muted fs-5 mb-3"><i class="bi bi-person"></i> <?= e($book['author'] ?: 'ไม่ระบุผู้แต่ง') ?></p>

      <p class="text-muted small mb-4">
        <i class="bi bi-eye"></i> <?= (int)$book['views'] ?> ครั้ง &nbsp;•&nbsp;
        <i class="bi bi-calendar3"></i> เพิ่มเมื่อ <?= formatThaiDate($book['created_at']) ?>
      </p>

      <?php if (!empty($book['description'])): ?>
        <h2 class="h6 fw-bold">เกี่ยวกับหนังสือเล่มนี้</h2>
        <p class="mb-4" style="white-space:pre-line;"><?= e($book['description']) ?></p>
      <?php endif; ?>

      <div class="d-flex gap-2 flex-wrap">
        <a href="read.php?id=<?= $book['id'] ?>" class="btn btn-primary btn-lg">
          <i class="bi bi-book"></i> อ่านหนังสือเล่มนี้
        </a>
        <a href="<?= UPLOAD_PDF_URL . e($book['pdf_file']) ?>" download class="btn btn-outline-secondary btn-lg">
          <i class="bi bi-download"></i> ดาวน์โหลด PDF
        </a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
