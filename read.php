<?php
require_once __DIR__ . '/includes/functions.php';

$id   = (int)($_GET['id'] ?? 0);
$book = getBookById($id);

if (!$book || !file_exists(UPLOAD_PDF_DIR . $book['pdf_file'])) {
    http_response_code(404);
    $pageTitle = 'ไม่พบไฟล์หนังสือ';
    require_once __DIR__ . '/includes/header.php';
    echo '<div class="container py-5 text-center"><i class="bi bi-exclamation-triangle display-1 text-warning"></i>
          <p class="fs-4 mt-3">ไม่พบไฟล์ PDF ของหนังสือเล่มนี้</p>
          <a href="index.php" class="btn btn-primary mt-2">กลับหน้าแรก</a></div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

incrementViews($id);

$pageTitle = 'อ่าน: ' . $book['title'];
$pdfUrl    = UPLOAD_PDF_URL . rawurlencode($book['pdf_file']);
require_once __DIR__ . '/includes/header.php';
?>

<div class="reader-toolbar sticky-top">
  <div class="container-fluid px-3">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 py-2">
      <div class="d-flex align-items-center gap-2 text-truncate">
        <a href="book.php?id=<?= $book['id'] ?>" class="btn btn-sm btn-outline-light" title="กลับ">
          <i class="bi bi-arrow-left"></i>
        </a>
        <span class="text-white text-truncate fw-semibold" style="max-width:260px;"><?= e($book['title']) ?></span>
      </div>

      <div class="d-flex align-items-center gap-1">
        <button id="prevPage" class="btn btn-sm btn-outline-light" title="หน้าก่อนหน้า">
          <i class="bi bi-chevron-left"></i>
        </button>
        <span class="text-white small mx-1">
          หน้า <input type="number" id="pageNumInput" value="1" min="1" class="page-input"> / <span id="pageCount">-</span>
        </span>
        <button id="nextPage" class="btn btn-sm btn-outline-light" title="หน้าถัดไป">
          <i class="bi bi-chevron-right"></i>
        </button>
      </div>

      <div class="d-flex align-items-center gap-1">
        <button id="zoomOut" class="btn btn-sm btn-outline-light" title="ย่อ"><i class="bi bi-zoom-out"></i></button>
        <span class="text-white small" id="zoomLevel">100%</span>
        <button id="zoomIn" class="btn btn-sm btn-outline-light" title="ขยาย"><i class="bi bi-zoom-in"></i></button>
        <a href="<?= e($pdfUrl) ?>" download class="btn btn-sm btn-outline-light ms-2" title="ดาวน์โหลด">
          <i class="bi bi-download"></i>
        </a>
      </div>
    </div>
  </div>
</div>

<div id="pdfContainer" class="pdf-container">
  <div id="loadingIndicator" class="text-center text-white py-5">
    <div class="spinner-border" role="status"></div>
    <p class="mt-3">กำลังโหลดหนังสือ...</p>
  </div>
  <canvas id="pdfCanvas"></canvas>
</div>

<!-- PDF.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
  pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
  const PDF_URL = <?= json_encode($pdfUrl) ?>;
</script>
<script src="<?= BASE_URL ?>/assets/js/reader.js"></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
