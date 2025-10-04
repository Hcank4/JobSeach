<?php
// php/view_applicants.php
session_start();
if (empty($_SESSION['user']) || $_SESSION['user']['type'] !== 'recruiter') {
  header('Location: ../index.php');
  exit;
}
require_once __DIR__ . '/../includes/db.php';

$jobId = intval($_GET['job_id'] ?? 0);

// Lấy tiêu đề công việc
$stmt = $conn->prepare("SELECT title FROM jobs WHERE id = ?");
$stmt->bind_param('i', $jobId);
$stmt->execute();
$job = $stmt->get_result()->fetch_assoc();
if (!$job) {
  die('Không tìm thấy tin tuyển dụng.');
}

// Lấy ứng viên và đường dẫn CV
$stmt = $conn->prepare("
  SELECT u.name, u.email, a.applied_at,
         COALESCE(p.cv_path, u.cv_file) AS cv_path
  FROM applications a
  JOIN users u        ON u.id = a.user_id
  LEFT JOIN profiles p ON p.user_id = u.id
  WHERE a.job_id = ?
  ORDER BY a.applied_at DESC
");
$stmt->bind_param('i', $jobId);
$stmt->execute();
$applicants = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Ứng viên — <?=htmlspecialchars($job['title'])?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-4">

    <h3 class="mb-4">Ứng viên cho: <strong><?=htmlspecialchars($job['title'])?></strong></h3>

    <?php if ($applicants->num_rows === 0): ?>
      <div class="alert alert-warning">Chưa có ai ứng tuyển.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-light">
            <tr>
              <th>Họ tên</th>
              <th>Email</th>
              <th>Ngày ứng tuyển</th>
              <th>CV</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $applicants->fetch_assoc()): ?>
              <tr>
                <td><?=htmlspecialchars($row['name'])?></td>
                <td><?=htmlspecialchars($row['email'])?></td>
                <td><?=date('d/m/Y H:i', strtotime($row['applied_at']))?></td>
                <td>
                  <?php if (!empty($row['cv_path'])): 
                    // đảm bảo đường dẫn luôn từ root
                    $cv = '/' . ltrim($row['cv_path'], '/');
                  ?>
                    <a href="<?=htmlspecialchars($cv)?>"
                       target="_blank"
                       download>
                      <i class="bi bi-file-earmark-text"></i> Xem CV
                    </a>
                  <?php else: ?>
                    <span class="text-muted">Chưa có</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

    <a href="recruiter_dashboard.php" class="btn btn-outline-secondary mt-3">
      ← Quay lại Dashboard
    </a>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
