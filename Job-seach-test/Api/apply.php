<?php
session_start();
header('Content-Type: application/json');
include '../includes/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'candidate') {
  echo json_encode(['success' => false, 'message' => 'Bạn cần đăng nhập với tư cách ứng viên để ứng tuyển.']);
  exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$user_id = $_SESSION['user']['id'];
$job_id = $data['job_id'] ?? 0;

if (!$job_id || !is_numeric($job_id)) {
  echo json_encode(['success' => false, 'message' => 'Thiếu hoặc sai ID công việc.']);
  exit;
}

// Kiểm tra trùng lặp
$check = $conn->query("SELECT * FROM applications WHERE user_id = $user_id AND job_id = $job_id");
if ($check->num_rows > 0) {
  echo json_encode(['success' => false, 'message' => 'Bạn đã ứng tuyển công việc này.']);
  exit;
}

$conn->query("INSERT INTO applications (user_id, job_id) VALUES ($user_id, $job_id)");
echo json_encode(['success' => true, 'message' => 'Ứng tuyển thành công!']);
