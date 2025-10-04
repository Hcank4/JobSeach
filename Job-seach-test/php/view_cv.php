<?php
// php/view_cv.php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$file = basename($_GET['file'] ?? '');
$fullPath = __DIR__ . '/../uploads/cv/' . $file;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Xem CV — JobSearch</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-ENjdO4Dr2bkBIFxQpeoYz1HIcje39Wm4a3zlZDXOcDM+z1DGIa/iJTQUOhcWr7x9"
    crossorigin="anonymous"
  >
  <link rel="stylesheet" href="../css/style.css">
  <style>
    .cv-container { height: 80vh; }
  </style>
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand" href="../index.php">JobSearch</a>
      <ul class="navbar-nav ms-auto">
        <?php if (!empty($_SESSION['user'])): ?>
          <li class="nav-item"><span class="nav-link"><?= htmlspecialchars($_SESSION['user']['name']) ?></span></li>
          <li class="nav-item"><a class="nav-link" href="logout.php">Đăng xuất</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </nav>

  <div class="container my-4">
    <?php if (file_exists($fullPath)): ?>
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Xem CV: <?= htmlspecialchars($file) ?></h4>
        <a 
          href="<?= '../uploads/cv/' . urlencode($file) ?>" 
          class="btn btn-outline-success" 
          download="<?= htmlspecialchars($file) ?>"
        >
          <i class="bi bi-download"></i> Tải về
        </a>
      </div>
      <div class="cv-container border">
        <embed 
          src="<?= '../uploads/cv/' . urlencode($file) ?>" 
          type="application/pdf" 
          width="100%" 
          height="100%">
        <p class="text-center mt-4">
          Trình duyệt của bạn không hỗ trợ xem file PDF. 
          <a href="<?= '../uploads/cv/' . urlencode($file) ?>" download>Nhấn vào đây để tải CV</a>
        </p>
      </div>
    <?php else: ?>
      <div class="alert alert-danger">
        Không tìm thấy file CV: <strong><?= htmlspecialchars($file) ?></strong>
      </div>
    <?php endif; ?>

    <a href="javascript:history.back()" class="btn btn-secondary mt-3">
      ← Quay lại
    </a>
  </div>

  <!-- Bootstrap Bundle -->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"
    crossorigin="anonymous"
  ></script>
</body>
</html>
