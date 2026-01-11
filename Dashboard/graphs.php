<?php
include '../database/db.php'; // Database connection

$query = "SELECT a.purok_ID, COUNT(r.resident_id) AS total_residents
          FROM resident_address a
          JOIN resident r ON a.address_ID = r.address_id
          GROUP BY a.purok_ID";

$result = $conn->query($query);

$purok_ids = [];
$resident_counts = [];

while ($row = $result->fetch_assoc()) {
    $purok_ids[] = 'Purok ' . $row['purok_ID']; // Label as 'Purok <ID>'
    $resident_counts[] = $row['total_residents'];
}

echo json_encode([
    'labels' => $purok_ids,
    'data' => $resident_counts
]);
?>
