<?php
include('../database/db.php');

$purok_id = $_GET['purok_id'];

// Fetch current purok leader
$leaderQuery = $conn->prepare("
  SELECT p.purok, CONCAT(r.first_name, ' ', r.last_name) AS current_leader
  FROM purok_leader p
  JOIN resident r ON p.resident_id = r.resident_id
  WHERE p.purok = ?
");
$leaderQuery->bind_param('i', $purok_id);
$leaderQuery->execute();
$leaderResult = $leaderQuery->get_result()->fetch_assoc();

// Fetch residents
$residentQuery = $conn->query("
  SELECT resident_id, first_name, last_name 
  FROM resident
");
$residents = $residentQuery->fetch_all(MYSQLI_ASSOC);

// Output JSON
echo json_encode([
  'purok' => $leaderResult['purok'],
  'current_leader' => $leaderResult['current_leader'],
  'residents' => $residents,
]);
?>
