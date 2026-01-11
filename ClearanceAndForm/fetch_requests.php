<?php
include '../database/db.php';

// Get the search query from the request
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Build the SQL query
$sql = "SELECT 
            r.request_id, 
            r.resident_id, 
            r.form_id, 
            r.request_date, 
            r.status, 
            CONCAT(res.first_name, ' ', res.middle_name, ' ', res.last_name) AS full_name
        FROM form_request r
        LEFT JOIN resident res ON r.resident_id = res.resident_id
        WHERE CONCAT(res.first_name, ' ', res.middle_name, ' ', res.last_name) LIKE '%$search%'
        OR r.request_id LIKE '%$search%'
        OR r.form_id LIKE '%$search%'";

$result = $conn->query($sql);

// Fetch data and return as JSON
$data = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'request_id' => $row['request_id'],
            'full_name' => $row['full_name'],
            'form_id' => $row['form_id'],
            'request_date' => $row['request_date'],
            'status' => $row['status'],
        ];
    }
}

header('Content-Type: application/json');
echo json_encode($data);
?>
