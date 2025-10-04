<?php
session_start();
require_once __DIR__.'/../includes/db.php';

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $conn->prepare("SELECT id,name FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user) {
            $token   = sprintf('%06d', rand(0,999999));
            $expires = date('Y-m-d H:i:s', time() + 15*60);

            $stmt = $conn->prepare("
              INSERT INTO password_resets (user_id, token, expires_at)
              VALUES (?, ?, ?)
            ");
            $stmt->bind_param('iss', $user['id'], $token, $expires);
            $stmt->execute();

            // Gửi mail
            $to      = $email;
            $subject = 'Mã xác thực lấy lại mật khẩu';
            $message = "Chào {$user['name']},\n\nMã xác thực của bạn là: $token\nHết hạn sau 15 phút.\n\nNếu không có yêu cầu, bỏ qua thư này.";
            $headers = 'From: no-reply@domain.com' . "\r\n";

            mail($to, $subject, $message, $headers);
            $success = 'Mã xác thực đã được gửi qua email.';
        } else {
            $error = 'Email chưa được đăng ký.';
        }
    } else {
        $error = 'Email không hợp lệ.';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Quên mật khẩu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5" style="max-width:400px">
    <h4 class="mb-4">Quên mật khẩu</h4>
    <?php if($error):?><div class="alert alert-danger"><?=$error?></div><?php endif;?>
    <?php if($success):?><div class="alert alert-success"><?=$success?></div><?php endif;?>
    <form method="post">
      <div class="mb-3">
        <input name="email" type="email" class="form-control" placeholder="Email đăng ký" required>
      </div>
      <div class="d-grid">
        <button class="btn btn-primary">Gửi mã xác thực</button>
      </div>
    </form>
    <a href="login.php" class="d-block mt-3">← Quay lại Đăng nhập</a>
  </div>
</body>
</html>
