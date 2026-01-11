<?php
include "../database/db.php"; // Adjust as per your structure

$announcementId = $_POST['announcementId'];
$title = $_POST['title'];
$content = $_POST['content'];
$recipients = $_POST['recipients'] ?? [];

if ($announcementId && $title && $content) {
    $query = "UPDATE announcements SET title = ?, content = ? WHERE announcement_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ssi', $title, $content, $announcementId);
    $success = $stmt->execute();

    if ($success) {
        // Update recipients
        $query = "DELETE FROM announcement_receiver WHERE announcement_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('i', $announcementId);
        $stmt->execute();

        foreach ($recipients as $recipient) {
            $query = "INSERT INTO announcement_receiver (announcement_id, official_id) VALUES (?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('ii', $announcementId, $recipient);
            $stmt->execute();
        }

        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update announcement.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid input.']);
}
?>
