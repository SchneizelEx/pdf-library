<?php
require_once __DIR__ . '/includes/functions.php';

$search     = trim($_GET['search'] ?? '');
$categoryId = (int)($_GET['category'] ?? 0);

$books      = getBooks($search, $categoryId);
$categories = getCategories();
$pageTitle  = 'หน้าแรก';

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section class="hero-section text-center text-white">
  <div class="container py-5">
    <h1 class="display-5 fw-bold mb-3"><i class="bi bi-book-half"></i> <?= e(SITE_NAME) ?></h1>
    <p class="lead mb-4">อ่านหนังสือ PDF ออนไลน์ได้ทุกที่ทุกเวลา ผ่านเบราว์เซอร์ของคุณ</p>

    <form method="get" action="index.php" class="row justify-content-center g-2">
      <div class="col-12 col-md-5">
        <input type="text" name="search" class="form-control form-control-lg" placeholder="ค้นหาชื่อหนังสือหรือผู้แต่ง..." value="<?= e($search) ?>">
      </div>
      <div class="col-8 col-md-3">
        <select name="category" class="form-select form-select-lg">
          <option value="0">ทุกหมวดหมู่</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" <?= $categoryId == $cat['id'] ? 'selected' : '' ?>>
              <?= e($cat['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-4 col-md-auto">
        <button type="submit" class="btn btn-light btn-lg w-100"><i class="bi bi-search"></i> ค้นหา</button>
      </div>
    </form>
  </div>
</section>

<!-- รายการหนังสือ -->
<section class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 fw-bold mb-0">
      <?= $search !== '' || $categoryId > 0 ? 'ผลการค้นหา' : 'หนังสือทั้งหมด' ?>
      <span class="text-muted fs-6">(<?= count($books) ?> เล่ม)</span>
    </h2>
  </div>

  <?php if (empty($books)): ?>
    <div class="text-center text-muted py-5">
      <i class="bi bi-inbox display-1"></i>
      <p class="mt-3 fs-5">ไม่พบหนังสือที่ค้นหา</p>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($books as $book): ?>
        <div class="col-6 col-md-4 col-lg-3">
          <a href="book.php?id=<?= $book['id'] ?>" class="text-decoration-none">
            <div class="card book-card h-100">
              <div class="book-cover">
                <?php if (!empty($book['cover_image']) && file_exists(UPLOAD_COVER_DIR . $book['cover_image'])): ?>
                  <img src="<?= UPLOAD_COVER_URL . e($book['cover_image']) ?>" alt="<?= e($book['title']) ?>">
                <?php else: ?>
                  <div class="book-cover-placeholder">
                    <i class="bi bi-file-earmark-pdf"></i>
                  </div>
                <?php endif; ?>
              </div>
              <div class="card-body">
                <h3 class="card-title h6 mb-1 text-truncate-2"><?= e($book['title']) ?></h3>
                <p class="card-text text-muted small mb-1"><?= e($book['author'] ?: 'ไม่ระบุผู้แต่ง') ?></p>
                <?php if ($book['category_name']): ?>
                  <span class="badge badge-category"><?= e($book['category_name']) ?></span>
                <?php endif; ?>
              </div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
