<?php
session_start();
header('Content-Type: application/json');
include '../includes/db.php';

// Chỉ cho phép recruiter đăng bài
if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'recruiter') {
  echo json_encode(['success' => false, 'message' => 'Bạn không có quyền truy cập.']);
  exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$title = $data['title'] ?? '';
$location = $data['location'] ?? '';
$description = $data['description'] ?? '';
$recruiter_id = $_SESSION['user']['id'];

if (!$title || !$location || !$description) {
  echo json_encode(['success' => false, 'message' => 'Vui lòng điền đầy đủ thông tin.']);
  exit;
}

$stmt = $conn->prepare("INSERT INTO jobs (title, location, description, recruiter_id) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssi", $title, $location, $description, $recruiter_id);

if ($stmt->execute()) {
  echo json_encode(['success' => true, 'redirect' => 'recruiter_dashboard.php']);
} else {
  echo json_encode(['success' => false, 'message' => 'Lỗi: ' . $stmt->error]);
}
