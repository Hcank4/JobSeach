<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
if(!isset($_SESSION['user'])||$_SESSION['user']['type']!=='candidate'){header('Location: login.php'); exit;}
$uid = (int) $_SESSION['user']['id'];
$stmt = $conn->prepare("SELECT j.id, j.title, j.location, a.applied_at FROM applications a JOIN jobs j ON a.job_id=j.id WHERE a.user_id=? ORDER BY a.applied_at DESC");
$stmt->bind_param("i",$uid);
$stmt->execute();
$res = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard Ứng viên</title>
<link rel="stylesheet" href="../css/bootstrap.min.css">
<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="../css/dashboard.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4"><div class="container"><a class="navbar-brand" href="../index.php">JobSearch</a><div class="collapse navbar-collapse"><ul class="navbar-nav ms-auto"><li class="nav-item"><span class="nav-link">Xin chào, <?=htmlspecialchars($_SESSION['user']['name'])?></span></li><li class="nav-item"><a class="nav-link" href="../php/logout.php">Đăng xuất</a></li></ul></div></div></nav>
<div class="container dashboard-container">
  <h2 class="dashboard-header">Việc đã ứng tuyển</h2>
  <?php if($res->num_rows>0): ?>
    <div class="row dashboard-cards">
      <?php while($app=$res->fetch_assoc()): ?>
        <div class="col-md-6">
          <div class="card job-card"><div class="card-body"><h5 class="card-title"><?=htmlspecialchars($app['title'])?></h5><p class="card-text text-muted"><?=htmlspecialchars($app['location'])?></p><p class="text-muted small">Ngày nộp: <?=date('d/m/Y H:i',strtotime($app['applied_at']))?></p><a href="job_detail.php?id=<?=$app['id']?>" class="btn btn-outline-primary btn-sm">Xem chi tiết</a></div></div>
        </div>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="alert alert-info">Bạn chưa ứng tuyển công việc nào.</div>
  <?php endif; ?>
  <!-- Hiện link CV nếu đã upload -->
<?php if (!empty($_SESSION['user']['cv_file'])): ?>
  <p>
    <strong>CV của bạn:</strong>
    <a href="<?=htmlspecialchars($_SESSION['user']['cv_file'])?>" target="_blank">
      Xem / Tải về
    </a>
  </p>
<?php endif; ?>

<!-- Nút lên file CV mới -->
<a href="upload_cv.php" class="btn btn-primary mb-3">
  <i class="bi bi-cloud-arrow-up"></i> Upload / Cập nhật CV
</a>

</div>
<script src="../css/bootstrap.bundle.min.js"></script>
</body>
</html>