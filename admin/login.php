<?php
require_once __DIR__ . '/../includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    if ($password === ADMIN_PASSWORD) {
        $_SESSION['is_admin'] = true;
        header('Location: index.php');
        exit;
    }
    $error = 'รหัสผ่านไม่ถูกต้อง';
}

if (isAdminLoggedIn()) {
    header('Location: index.php');
    exit;
}

$pageTitle = 'เข้าสู่ระบบแอดมิน';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
      <div class="card shadow-sm">
        <div class="card-body p-4">
          <h1 class="h4 fw-bold text-center mb-4"><i class="bi bi-shield-lock"></i> เข้าสู่ระบบแอดมิน</h1>

          <?php if ($error): ?>
            <div class="alert alert-danger py-2"><?= e($error) ?></div>
          <?php endif; ?>

          <form method="post">
            <div class="mb-3">
              <label class="form-label">รหัสผ่าน</label>
              <input type="password" name="password" class="form-control" required autofocus>
            </div>
            <button type="submit" class="btn btn-primary w-100">เข้าสู่ระบบ</button>
          </form>
          <p class="text-muted small mt-3 mb-0 text-center">
            รหัสผ่านตั้งค่าได้ที่ <code>config/config.php</code>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
