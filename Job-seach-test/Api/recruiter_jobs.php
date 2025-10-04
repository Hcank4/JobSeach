<?php
session_start();
header('Content-Type: application/json');
include '../includes/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'recruiter') {
  echo json_encode(['success' => false, 'message' => 'Không có quyền truy cập.']);
  exit;
}

$recruiter_id = $_SESSION['user']['id'];
$query = "SELECT * FROM jobs WHERE recruiter_id = $recruiter_id ORDER BY id DESC";
$result = $conn->query($query);

$jobs = [];
while ($row = $result->fetch_assoc()) {
  $jobs[] = $row;
}

echo json_encode(['success' => true, 'data' => $jobs]);
