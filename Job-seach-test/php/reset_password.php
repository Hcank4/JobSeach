<?php
session_start();
require_once __DIR__.'/../includes/db.php';

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token   = trim($_POST['token'] ?? '');
    $pass    = $_POST['password'] ?? '';
    $confirm = $_POST['confirm']  ?? '';

    if ($token && $pass && $pass === $confirm) {
        $stmt = $conn->prepare("
          SELECT user_id
          FROM password_resets
          WHERE token = ? AND expires_at > NOW()
          LIMIT 1
        ");
        $stmt->bind_param('s', $token);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        if ($row) {
            $hash = md5($pass);
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->bind_param('si', $hash, $row['user_id']);
            $stmt->execute();

            $stmt = $conn->prepare("DELETE FROM password_resets WHERE user_id = ?");
            $stmt->bind_param('i', $row['user_id']);
            $stmt->execute();

            $success = 'Đổi mật khẩu thành công. <a href="login.php">Đăng nhập</a>';
        } else {
            $error = 'Mã xác thực không hợp lệ hoặc đã hết hạn.';
        }
    } else {
        $error = 'Vui lòng kiểm tra mã và mật khẩu.';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Đặt lại mật khẩu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5" style="max-width:400px">
    <h4 class="mb-4">Đặt lại mật khẩu</h4>
    <?php if($error):?><div class="alert alert-danger"><?=$error?></div><?php endif;?>
    <?php if($success):?><div class="alert alert-success"><?=$success?></div><?php endif;?>
    <form method="post">
      <div class="mb-3">
        <input name="token" type="text" maxlength="6" class="form-control" placeholder="Mã xác thực" required>
      </div>
      <div class="mb-3">
        <input name="password" type="password" class="form-control" placeholder="Mật khẩu mới" required>
      </div>
      <div class="mb-3">
        <input name="confirm" type="password" class="form-control" placeholder="Xác nhận mật khẩu" required>
      </div>
      <div class="d-grid">
        <button class="btn btn-success">Đặt lại mật khẩu</button>
      </div>
    </form>
  </div>
</body>
</html>
