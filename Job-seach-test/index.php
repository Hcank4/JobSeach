<?php
session_start();
require_once __DIR__.'/includes/db.php';

// Lấy 10 job mới nhất
$stmt = $conn->prepare("
  SELECT id,title,location,salary,created_at
  FROM jobs
  ORDER BY created_at DESC
  LIMIT 10
");
$stmt->execute();
$jobs = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>JobSearch — Tìm việc nhanh</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet" crossorigin="anonymous">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
        rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="index.php">
        <img src="assets/logo.png" height="48" alt="JobSearch">
      </a>
      <button class="navbar-toggler" type="button"
              data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto">
          <?php if (!empty($_SESSION['user'])): ?>
            <li class="nav-item pe-2">
              <span class="nav-link">Xin chào, <?=htmlspecialchars($_SESSION['user']['name'])?></span>
            </li>
            <?php if ($_SESSION['user']['type']==='admin'): ?>
              <li class="nav-item pe-2">
                <a class="nav-link" href="php/admin_users.php">Quản lý người dùng</a>
              </li>
            <?php endif; ?>
            <?php if ($_SESSION['user']['type']==='candidate'): ?>
              <li class="nav-item pe-2"><a class="nav-link" href="php/profile.php">Hồ sơ của tôi</a></li>
              <li class="nav-item pe-2"><a class="nav-link" href="php/candidate_dashboard.php">Dashboard</a></li>
            <?php elseif ($_SESSION['user']['type']==='recruiter'): ?>
              <li class="nav-item pe-2"><a class="nav-link" href="php/recruiter_dashboard.php">Dashboard</a></li>
            <?php endif; ?>
            <li class="nav-item"><a class="nav-link" href="php/logout.php">Đăng xuất</a></li>
          <?php else: ?>
            <li class="nav-item pe-2">
              <a class="nav-link" href="php/login.php">Đăng nhập</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="php/register.php">Đăng ký</a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <section class="hero text-white py-5" style="background:#28a745">
    <div class="container text-center">
      <h1 class="display-5 fw-bold">Tìm việc mơ ước của bạn</h1>
      <p class="lead mb-4">Hàng ngàn công việc đang chờ bạn khám phá</p>
      <form class="row g-2 justify-content-center" method="get" action="php/search.php">
        <div class="col-md-4">
          <input name="keyword" type="text" class="form-control form-control-lg rounded-pill"
                 placeholder="Chức danh hoặc kỹ năng">
        </div>
        <div class="col-md-3">
          <input name="location" type="text" class="form-control form-control-lg rounded-pill"
                 placeholder="Thành phố">
        </div>
        <div class="col-md-2 d-grid">
          <button class="btn btn-light btn-lg rounded-pill" type="submit">
            <i class="bi bi-search me-1"></i> Tìm kiếm
          </button>
        </div>
      </form>
    </div>
  </section>

  <!-- Latest Jobs -->
  <div class="container my-5">
    <h2 class="mb-4">Việc làm mới nhất</h2>
    <div class="row g-4">
      <?php if ($jobs->num_rows): ?>
        <?php while ($job = $jobs->fetch_assoc()): ?>
          <div class="col-lg-4 col-md-6">
            <div class="card h-100 shadow-sm">
              <div class="card-body d-flex flex-column">
                <h5 class="card-title"><?=htmlspecialchars($job['title'])?></h5>
                <p class="text-secondary mb-1">
                  <i class="bi bi-geo-alt-fill"></i> <?=htmlspecialchars($job['location'])?>
                </p>
                <p class="text-success mb-3">
                  <i class="bi bi-currency-dollar"></i>
                  <?=htmlspecialchars($job['salary'] ?: 'Thỏa thuận')?>
                </p>
                <a href="php/job_detail.php?id=<?=$job['id']?>"
                   class="btn btn-outline-success mt-auto rounded-pill">
                  Xem chi tiết
                </a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <div class="col-12">
          <div class="alert alert-warning">Chưa có công việc mới.</div>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-light py-4">
    <div class="container text-center text-muted">
      &copy; <?=date('Y')?> JobSearch. All rights reserved.
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
          crossorigin="anonymous"></script>
</body>
</html>
