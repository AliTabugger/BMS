<?php
include "../database/db.php"; // Adjust as per your structure

$announcementId = $_GET['announcementId'];

$query = "SELECT * FROM announcements WHERE announcement_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $announcementId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $announcement = $result->fetch_assoc();
    echo json_encode($announcement);
} else {
    echo json_encode(null);
}
?>
