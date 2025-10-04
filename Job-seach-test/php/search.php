<?php
session_start();
include __DIR__ . '/../includes/db.php';

$keyword  = trim($_GET['keyword']  ?? '');
$location = trim($_GET['location'] ?? '');

$sql = "
  SELECT * FROM jobs
  WHERE title    LIKE '%".$conn->real_escape_string($keyword)."%'
    AND location LIKE '%".$conn->real_escape_string($location)."%'
  ORDER BY created_at DESC
";
$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kết quả tìm kiếm — JobSearch</title>
  <link rel="stylesheet" href="../css/bootstrap.min.css">
  <link rel="stylesheet" href="../css/style.css">
  <!-- nếu bạn có custom CSS cho search -->
  <link rel="stylesheet" href="../css/search.css">
</head>
<body class="search-page bg-light">
  <div class="container py-5">
    <a href="../index.php" class="back-link">← JobSearch</a>

    <h2 class="search-title">
      Kết quả tìm kiếm cho “<?= htmlspecialchars($keyword) ?>” tại “<?= htmlspecialchars($location) ?>”
    </h2>

    <?php if ($res && $res->num_rows): ?>
      <?php while ($job = $res->fetch_assoc()): ?>
        <div class="job-card mb-4">
          <h3><?= htmlspecialchars($job['title']) ?></h3>
          <p class="meta location">
            <i class="fa fa-map-marker-alt"></i>
            <?= htmlspecialchars($job['location']) ?>
          </p>
          <p class="meta date mb-3">
            Đăng ngày <?= date('d/m/Y', strtotime($job['created_at'])) ?>
          </p>
          <a href="job_detail.php?id=<?= $job['id'] ?>" class="btn-detail">
            Xem chi tiết
          </a>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="no-result">Không tìm thấy công việc nào phù hợp.</p>
    <?php endif; ?>
  </div>
</body>
</html>
