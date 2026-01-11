<?php
include '../database/db.php';

if (isset($_GET['request_id'])) {
    $request_id = $_GET['request_id'];

    $sql = "DELETE FROM form_request WHERE request_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $request_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $stmt->error]);
    }

    $stmt->close();
    $conn->close();
}
?>
