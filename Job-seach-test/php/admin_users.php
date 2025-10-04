<?php
session_start();
if (empty($_SESSION['user']) || $_SESSION['user']['type'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}
require_once __DIR__.'/../includes/db.php';

$res = $conn->query("
  SELECT id, name, email, type, created_at
  FROM users
  ORDER BY created_at DESC
");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Quản lý tài khoản</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-4">
    <h3>Danh sách tài khoản</h3>
    <table class="table table-hover">
      <thead>
        <tr>
          <th>#</th><th>Họ và tên</th><th>Email</th><th>Loại</th><th>Ngày tạo</th>
        </tr>
      </thead>
      <tbody>
        <?php while($u = $res->fetch_assoc()): ?>
          <tr>
            <td><?=$u['id']?></td>
            <td><?=htmlspecialchars($u['name'])?></td>
            <td><?=htmlspecialchars($u['email'])?></td>
            <td><?=$u['type']?></td>
            <td><?=date('d/m/Y H:i', strtotime($u['created_at']))?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <a href="logout.php" class="btn btn-outline-secondary">Đăng xuất</a>
  </div>
</body>
</html>
