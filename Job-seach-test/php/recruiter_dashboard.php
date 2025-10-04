<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
if(!isset($_SESSION['user'])||$_SESSION['user']['type']!=='recruiter'){header('Location: login.php'); exit;}
$rid = (int) $_SESSION['user']['id'];
$stmt = $conn->prepare("SELECT id, title, location, created_at FROM jobs WHERE recruiter_id=? ORDER BY created_at DESC");
$stmt->bind_param("i",$rid);
$stmt->execute();
$res = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard Nhà tuyển dụng</title>
<link rel="stylesheet" href="../css/bootstrap.min.css">
<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="../css/dashboard.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4"><div class="container"><a class="navbar-brand" href="../index.php">JobSearch</a><div class="collapse navbar-collapse"><ul class="navbar-nav ms-auto"><li class="nav-item"><span class="nav-link">Xin chào, <?=htmlspecialchars($_SESSION['user']['name'])?></span></li><li class="nav-item"><a class="nav-link" href="post_job.php">Đăng tin mới</a></li><li class="nav-item"><a class="nav-link" href="../php/logout.php">Đăng xuất</a></li></ul></div></div></nav>
<div class="container dashboard-container">
  <h2 class="dashboard-header">Việc bạn đã đăng</h2>
  <?php if($res->num_rows>0): ?>
    <div class="row dashboard-cards">
      <?php while($job=$res->fetch_assoc()): ?>
        <div class="col-md-6">
          <div class="card job-card"><div class="card-body"><h5 class="card-title"><?=htmlspecialchars($job['title'])?></h5><p class="card-text text-muted"><?=htmlspecialchars($job['location'])?></p><p class="text-muted small">Ngày đăng: <?=date('d/m/Y',strtotime($job['created_at']))?></p><a href="view_applicants.php?job_id=<?=$job['id']?>" class="btn btn-outline-primary btn-sm">Xem ứng viên</a></div></div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="alert alert-info">Bạn chưa đăng tin nào.</div>
  <?php endif; ?>
</div>
<script src="../css/bootstrap.bundle.min.js"></script>
</body>
</html>