<?php
// php/logout.php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng xuất — JobSearch</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-ENjdO4Dr2bkBIFxQpeoYz1HIcje39Wm4a3zlZDXOcDM+z1DGIa/iJTQUOhcWr7x9"
    crossorigin="anonymous"
  >
  <style>
    body { background: #f8f9fa; }
    .logout-box {
      max-width: 400px;
      margin: 100px auto;
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      text-align: center;
    }
  </style>
  <script>
    // Chuyển về trang chủ sau 2s
    setTimeout(() => {
      window.location.href = '../index.php';
    }, 2000);
  </script>
</head>
<body>
  <div class="logout-box">
    <div class="alert alert-success mb-3">
      Bạn đã đăng xuất thành công!
    </div>
    <p>Bạn sẽ được chuyển về trang chủ trong giây lát.</p>
    <a href="../index.php" class="btn btn-primary">Quay về Trang chủ ngay</a>
  </div>
</body>
</html>
