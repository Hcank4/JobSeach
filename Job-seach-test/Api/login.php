<?php
session_start();
header('Content-Type: application/json');
include '../includes/db.php';

$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'] ?? '';
$password = md5($data['password'] ?? '');

$query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
  $_SESSION['user'] = $result->fetch_assoc();
  echo json_encode(['success' => true, 'redirect' => '../index.php']);
} else {
  echo json_encode(['success' => false, 'message' => 'Sai thông tin đăng nhập.']);
}
