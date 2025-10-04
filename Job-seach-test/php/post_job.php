<?php
// php/post_job.php
session_start();
if (empty($_SESSION['user']) || $_SESSION['user']['type'] !== 'recruiter') {
  header('Location: ../index.php');
  exit;
}
require_once __DIR__ . '/../includes/db.php';
$recruiterId = $_SESSION['user']['id'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title       = trim($_POST['title'] ?? '');
  $location    = trim($_POST['location'] ?? '');
  $salary      = trim($_POST['salary'] ?? '');
  $requirement = trim($_POST['requirement'] ?? '');
  $description = trim($_POST['description'] ?? '');

  if (!$title || !$location) {
    $error = 'Vui lòng nhập tiêu đề và địa điểm.';
  } else {
    $stmt = $conn->prepare("
      INSERT INTO jobs
        (recruiter_id, title, location, salary, requirement, description)
      VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
      'isssss',
      $recruiterId,
      $title,
      $location,
      $salary,
      $requirement,
      $description
    );
    if ($stmt->execute()) {
      $success = 'Đăng tin thành công!';
      $_POST = [];
    } else {
      $error = 'Lỗi khi lưu dữ liệu.';
    }
  }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Đăng tin tuyển dụng</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
    <div class="container">
      <a class="navbar-brand" href="../index.php">
        <img src="../assets/logo.png" height="48" alt="JobSearch">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navBar">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navBar">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item pe-2">
            <span class="nav-link">Xin chào, <?=htmlspecialchars($_SESSION['user']['name'])?></span>
          </li>
          <li class="nav-item pe-2">
            <a class="nav-link" href="recruiter_dashboard.php">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="logout.php">Đăng xuất</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container" style="max-width:800px;">
    <a href="recruiter_dashboard.php" class="btn btn-outline-secondary mb-4">
      ← Quay về Dashboard
    </a>

    <div class="card mb-5 shadow-sm">
      <div class="card-body">
        <h3 class="card-title mb-4">Đăng tin tuyển dụng</h3>

        <?php if ($error): ?>
          <div class="alert alert-danger"><?=htmlspecialchars($error)?></div>
        <?php elseif ($success): ?>
          <div class="alert alert-success"><?=htmlspecialchars($success)?></div>
        <?php endif; ?>

        <form method="post">
          <div class="mb-3">
            <label class="form-label">Tiêu đề công việc <span class="text-danger">*</span></label>
            <input name="title" type="text" class="form-control form-control-lg"
                   value="<?=htmlspecialchars($_POST['title'] ?? '')?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Địa điểm <span class="text-danger">*</span></label>
            <input name="location" type="text" class="form-control"
                   value="<?=htmlspecialchars($_POST['location'] ?? '')?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Mức lương</label>
            <input name="salary" type="text" class="form-control"
                   value="<?=htmlspecialchars($_POST['salary'] ?? '')?>">
          </div>

          <div class="mb-3">
            <label class="form-label">Yêu cầu công việc</label>
            <textarea name="requirement" class="form-control" rows="3"><?=htmlspecialchars($_POST['requirement'] ?? '')?></textarea>
          </div>

          <div class="mb-4">
            <label class="form-label">Mô tả chi tiết</label>
            <textarea name="description" class="form-control" rows="5"><?=htmlspecialchars($_POST['description'] ?? '')?></textarea>
          </div>

          <div class="d-grid">
            <button type="submit" class="btn btn-success btn-lg">Đăng tuyển</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
          crossorigin="anonymous"></script>
</body>
</html>
