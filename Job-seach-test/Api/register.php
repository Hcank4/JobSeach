<?php
header('Content-Type: application/json');
include '../includes/db.php';

$data = json_decode(file_get_contents("php://input"), true);
$name = $data['name'] ?? '';
$email = $data['email'] ?? '';
$password = md5($data['password'] ?? '');
$type = $data['type'] ?? 'candidate';

if (!$name || !$email || !$password) {
  echo json_encode(['success' => false, 'message' => 'Thiếu thông tin đăng ký.']);
  exit;
}

// Kiểm tra email đã tồn tại chưa
$check = $conn->query("SELECT id FROM users WHERE email = '$email'");
if ($check->num_rows > 0) {
  echo json_encode(['success' => false, 'message' => 'Email đã được sử dụng.']);
  exit;
}

$query = "INSERT INTO users (name, email, password, type) VALUES ('$name', '$email', '$password', '$type')";
if ($conn->query($query)) {
  echo json_encode(['success' => true, 'redirect' => 'login.php']);
} else {
  echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống khi đăng ký.']);
}
