<?php
session_start();
include __DIR__ . '/../includes/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = $conn->real_escape_string($_POST['email']    ?? '');
    $password = md5($_POST['password'] ?? '');
    $res      = $conn->query(
      "SELECT * FROM users WHERE email='$email' AND password='$password'"
    );
    if ($res && $res->num_rows === 1) {
        $_SESSION['user'] = $res->fetch_assoc();
        header('Location: ../index.php');
        exit;
    } else {
        $error = 'Sai thông tin đăng nhập.';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Đăng nhập — JobSearch</title>

  <link rel="stylesheet" href="../css/bootstrap.min.css" />
  <link rel="stylesheet" href="../css/style.css" />
  <link rel="stylesheet" href="../css/dangnhap.css" />
</head>

<body class="bg-light">
  <div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="login form-box">
      <h2>Đăng nhập</h2>

      <!-- Hiển thị lỗi nếu có -->
      <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <!-- Form đăng nhập -->
      <form method="post" novalidate>
        <div class="inputBox mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="inputBox mb-3">
          <input type="password" name="password" class="form-control" placeholder="Mật khẩu" required>
        </div>

        <div class="inputButton mb-3">
          <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
        </div>
      </form>

      <p class="text-center">
        Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a>
      </p>
    </div>
  </div>
</body>
</html>
