<?php
// Include your database connection
include '../database/db.php';

// Check if the request is POST and has valid JSON
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    if (isset($input['incidentId'], $input['statusId'])) {
        $incidentId = intval($input['incidentId']);
        $statusId = intval($input['statusId']);

        // Update the status in the database
        $stmt = $conn->prepare("UPDATE blotter SET status_id = ? WHERE blotter_id = ?");
        $stmt->bind_param('ii', $statusId, $incidentId);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => $stmt->error]);
        }

        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid data provided.']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method.']);
}

$conn->close();
?>

