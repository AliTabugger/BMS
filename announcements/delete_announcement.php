<?php
include "../database/db.php"; // Adjust as per your structure

$data = json_decode(file_get_contents('php://input'), true);
$announcementId = $data['announcementId'];

if ($announcementId) {
    $query = "DELETE FROM announcements WHERE announcement_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $announcementId);
    $success = $stmt->execute();

    if ($success) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete announcement.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid announcement ID.']);
}
?>
