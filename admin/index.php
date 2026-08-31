<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdminLogin();

$books = getBooks();
$pageTitle = 'จัดการหนังสือ';
require_once __DIR__ . '/../includes/header.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>

<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <h1 class="h4 fw-bold mb-0"><i class="bi bi-gear-fill"></i> จัดการหนังสือ</h1>
    <div class="d-flex gap-2">
      <a href="add.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> เพิ่มหนังสือ</a>
      <a href="logout.php" class="btn btn-outline-secondary"><i class="bi bi-box-arrow-right"></i> ออกจากระบบ</a>
    </div>
  </div>

  <?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
  <?php endif; ?>

  <?php if (empty($books)): ?>
    <div class="text-center text-muted py-5">
      <i class="bi bi-inbox display-1"></i>
      <p class="mt-3 fs-5">ยังไม่มีหนังสือในระบบ</p>
      <a href="add.php" class="btn btn-primary mt-2">เพิ่มหนังสือเล่มแรก</a>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-hover align-middle bg-white">
        <thead class="table-light">
          <tr>
            <th style="width:60px;">ปก</th>
            <th>ชื่อหนังสือ</th>
            <th>ผู้แต่ง</th>
            <th>หมวดหมู่</th>
            <th class="text-center">เข้าชม</th>
            <th>เพิ่มเมื่อ</th>
            <th class="text-end">จัดการ</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($books as $book): ?>
            <tr>
              <td>
                <?php if (!empty($book['cover_image']) && file_exists(UPLOAD_COVER_DIR . $book['cover_image'])): ?>
                  <img src="<?= UPLOAD_COVER_URL . e($book['cover_image']) ?>" class="admin-thumb" alt="">
                <?php else: ?>
                  <div class="admin-thumb admin-thumb-placeholder"><i class="bi bi-file-earmark-pdf"></i></div>
                <?php endif; ?>
              </td>
              <td class="fw-semibold"><?= e($book['title']) ?></td>
              <td><?= e($book['author'] ?: '-') ?></td>
              <td><?= e($book['category_name'] ?: '-') ?></td>
              <td class="text-center"><?= (int)$book['views'] ?></td>
              <td><?= formatThaiDate($book['created_at']) ?></td>
              <td class="text-end">
                <a href="../book.php?id=<?= $book['id'] ?>" class="btn btn-sm btn-outline-secondary" title="ดู" target="_blank">
                  <i class="bi bi-eye"></i>
                </a>
                <a href="edit.php?id=<?= $book['id'] ?>" class="btn btn-sm btn-outline-primary" title="แก้ไข">
                  <i class="bi bi-pencil"></i>
                </a>
                <form method="post" action="delete.php" class="d-inline" onsubmit="return confirm('ยืนยันการลบหนังสือเล่มนี้? การลบไม่สามารถย้อนกลับได้');">
                  <input type="hidden" name="id" value="<?= $book['id'] ?>">
                  <button type="submit" class="btn btn-sm btn-outline-danger" title="ลบ">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
