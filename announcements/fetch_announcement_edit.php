<?php
// Include the database connection
require_once('../database/db.php');

// Check if 'id' is provided in the query string
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Sanitize input

    // Prepare the query to retrieve title and content
    $query = "SELECT title, content FROM announcements WHERE announcement_id  = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the announcement exists
    if ($row = $result->fetch_assoc()) {
        echo json_encode([
            'title' => $row['title'],
            'id' => $_GET['id'],
            'content' => $row['content']
        ]);
    } else {
        echo json_encode(['error' => 'Announcement not found']);
    }
} else {
    echo json_encode(['error' => 'Invalid request']);
}

exit;
?>
