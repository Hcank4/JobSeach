<?php
header('Content-Type: application/json');
include '../includes/db.php';

$query = "SELECT * FROM jobs ORDER BY id DESC LIMIT 10";
$result = $conn->query($query);

$jobs = [];
while ($row = $result->fetch_assoc()) {
  $jobs[] = $row;
}

echo json_encode([
  'success' => true,
  'data' => $jobs
]);
