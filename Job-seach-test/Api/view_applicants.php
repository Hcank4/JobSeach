<?php
session_start();
header('Content-Type: application/json');
include '../includes/db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['type'] !== 'recruiter') {
  echo json_encode(['success' => false, 'message' => 'Bạn không có quyền.']);
  exit;
}

$recruiter_id = $_SESSION['user']['id'];
$job_id = $_GET['job_id'] ?? null;

$sql = "
  SELECT 
    jobs.id AS job_id,
    jobs.title,
    users.name AS candidate_name,
    users.email AS candidate_email,
    users.cv_file,
    applications.applied_at
  FROM applications
  JOIN jobs ON applications.job_id = jobs.id
  JOIN users ON applications.user_id = users.id
  WHERE jobs.recruiter_id = $recruiter_id
";

if ($job_id) {
  $job_id = intval($job_id);
  $sql .= " AND jobs.id = $job_id";
}

$sql .= " ORDER BY applications.applied_at DESC";

$result = $conn->query($sql);
$applicants = [];

while ($row = $result->fetch_assoc()) {
  $applicants[] = $row;
}

echo json_encode(['success' => true, 'data' => $applicants]);
