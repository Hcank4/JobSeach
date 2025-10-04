<?php
header('Content-Type: application/json');
include '../includes/db.php';

$keyword = $_GET['keyword'] ?? '';
$location = $_GET['location'] ?? '';

$keyword = $conn->real_escape_string($keyword);
$location = $conn->real_escape_string($location);

$sql = "SELECT * FROM jobs WHERE title LIKE '%$keyword%' AND location LIKE '%$location%'";
$result = $conn->query($sql);

$jobs = [];
while ($row = $result->fetch_assoc()) {
  $jobs[] = $row;
}

echo json_encode([
  "success" => true,
  "count" => count($jobs),
  "data" => $jobs
]);
