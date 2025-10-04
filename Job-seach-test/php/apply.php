<?php
// php/apply.php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Kiểm tra phiên đăng nhập
if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'candidate') {
    header('Location: login.php');
    exit;
}

$user_id = (int) $_SESSION['user']['id'];
$job_id  = (int) ($_GET['job_id'] ?? 0);

// Kiểm tra tham số hợp lệ
if ($job_id <= 0) {
    $message = ['type'=>'danger','text'=>'ID công việc không hợp lệ.'];
} else {
    // Kiểm tra đã ứng tuyển chưa
    $check = $conn->query("SELECT 1 FROM applications WHERE user_id=$user_id AND job_id=$job_id");
    if ($check && $check->num_rows > 0) {
        $message = ['type'=>'warning','text'=>'Bạn đã ứng tuyển công việc này trước đó.'];
    } else {
        // Thêm bản ghi ứng tuyển
        if ($conn->query("INSERT INTO applications (user_id,job_id) VALUES ($user_id,$job_id)")) {
            $message = ['type'=>'success','text'=>'Ứng tuyển thành công!'];
        } else {
            $message = ['type'=>'danger','text'=>'Xảy ra lỗi: '.htmlspecialchars($conn->error)];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Ứng tuyển — JobSearch</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-ENjdO4Dr2bkBIFxQpeoYz1HIcje39Wm4a3zlZDXOcDM+z1DGIa/iJTQUOhcWr7x9"
    crossorigin="anonymous"
  >
  <link rel="stylesheet" href="../css/style.css">
  <script>
    // Tự động chuyển về dashboard sau 2s
    setTimeout(() => {
      window.location.href = 'candidate_dashboard.php';
    }, 2000);
  </script>
</head>
<body class="bg-light">
  <div class="container d-flex justify-content-center align-items-center" style="min-height:50vh;">
    <div class="alert alert-<?= $message['type'] ?> text-center" role="alert">
      <?= htmlspecialchars($message['text']) ?><br>
      <small>Bạn sẽ được chuyển về Dashboard trong giây lát...</small><br>
      <a href="candidate_dashboard.php" class="btn btn-link mt-2">Nếu không, click vào đây</a>
    </div>
  </div>
</body>
</html>
