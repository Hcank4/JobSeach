<?php
// php/upload_cv.php
session_start();
if (empty($_SESSION['user']) || $_SESSION['user']['type'] !== 'candidate') {
  header('Location: ../index.php');
  exit;
}
require_once __DIR__ . '/../includes/db.php';
$userId = $_SESSION['user']['id'];

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_FILES['cv']) && $_FILES['cv']['error'] === UPLOAD_ERR_OK) {
    $ext     = pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION);
    $allowed = ['pdf','doc','docx'];
    if (in_array(strtolower($ext), $allowed)) {
      $newName = 'cv_'.$userId.'_'.time().'.'.$ext;
      $dest    = __DIR__ . '/../uploads/cv/' . $newName;
      if (move_uploaded_file($_FILES['cv']['tmp_name'], $dest)) {
        // Lưu đường dẫn relative vào DB
        $path = 'uploads/cv/' . $newName;
        $stmt = $conn->prepare("UPDATE users SET cv_file = ? WHERE id = ?");
        $stmt->bind_param('si', $path, $userId);
        $stmt->execute();
        // Cập nhật session để hiển thị ngay
        $_SESSION['user']['cv_file'] = $path;
        $success = 'Upload CV thành công!';
      } else {
        $error = 'Không thể lưu file lên server.';
      }
    } else {
      $error = 'Chỉ cho phép các định dạng PDF, DOC hoặc DOCX.';
    }
  } else {
    $error = 'Vui lòng chọn file CV để upload.';
  }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Upload CV — JobSearch</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5" style="max-width:600px;">
    <h3 class="mb-4">Upload CV của bạn</h3>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?=htmlspecialchars($error)?></div>
    <?php elseif ($success): ?>
      <div class="alert alert-success"><?=htmlspecialchars($success)?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <div class="mb-3">
        <label class="form-label">Chọn file CV (PDF, DOC, DOCX)</label>
        <input type="file" name="cv" class="form-control">
      </div>

      <?php if (!empty($_SESSION['user']['cv_file'])): ?>
        <div class="mb-3">
          <label class="form-label">CV hiện tại:</label><br>
          <a href="../<?=htmlspecialchars($_SESSION['user']['cv_file'])?>" target="_blank">
            <i class="bi bi-file-earmark-text"></i> Xem / Tải về
          </a>
        </div>
      <?php endif; ?>

      <div class="d-grid">
        <button type="submit" class="btn btn-primary">Upload CV</button>
      </div>
    </form>

    <a href="candidate_dashboard.php" class="d-block mt-4">← Quay lại Dashboard</a>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
