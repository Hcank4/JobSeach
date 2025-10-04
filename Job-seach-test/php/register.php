<?php
// php/register.php
require_once __DIR__ . '/../includes/db.php';
$error = '';

// Khi form được submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = $conn->real_escape_string($_POST['name']     ?? '');
    $email    = $conn->real_escape_string($_POST['email']    ?? '');
    $password = md5($_POST['password'] ?? '');
    $type     = $conn->real_escape_string($_POST['type']     ?? 'candidate');

    // Chèn người dùng mới
    $sql = "INSERT INTO users (name, email, password, type)
            VALUES ('$name', '$email', '$password', '$type')";
    if ($conn->query($sql)) {
        header('Location: login.php');
        exit;
    } else {
        $error = $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng ký — JobSearch</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
 <!-- php/register.php -->
<head>
  <link rel="stylesheet" href="../css/bootstrap.min.css">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="../css/dangnhap.css">
</head>

</head>
<body class="bg-light">

  <div class="form-box">
    <h2 class="text-center mb-4">Đăng ký tài khoản</h2>

    <?php if ($error): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
      <div class="mb-3">
        <label class="form-label">Họ tên</label>
        <input 
          type="text" 
          name="name" 
          class="form-control" 
          placeholder="Nhập họ tên" 
          required
        >
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input 
          type="email" 
          name="email" 
          class="form-control" 
          placeholder="Nhập email" 
          required
        >
      </div>
      <div class="mb-3">
        <label class="form-label">Mật khẩu</label>
        <input 
          type="password" 
          name="password" 
          class="form-control" 
          placeholder="Nhập mật khẩu" 
          required
        >
      </div>
      <div class="mb-3">
        <label class="form-label">Loại tài khoản</label>
        <select name="type" class="form-select" required>
          <option value="candidate">Ứng viên</option>
          <option value="recruiter">Nhà tuyển dụng</option>
        </select>
      </div>
      <button type="submit" class="btn btn-success w-100">Đăng ký</button>
    </form>

    <p class="text-center mt-3">
      Đã có tài khoản? 
      <a href="login.php">Đăng nhập ngay</a>
    </p>
  </div>

</body>
</html>
