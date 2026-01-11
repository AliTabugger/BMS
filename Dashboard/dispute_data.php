<?php
include '../database/db.php'; // Adjust path as needed

$sql = "SELECT dispute_type, COUNT(dispute_id) AS total
        FROM blotter_dispute
        GROUP BY dispute_type";

$result = $conn->query($sql);

$data = [
    'labels' => [],
    'data' => []
];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data['labels'][] = $row['dispute_type'];
        $data['data'][] = $row['total'];
    }
}

// Return data as JSON
header('Content-Type: application/json');
echo json_encode($data);

$conn->close();
?>
