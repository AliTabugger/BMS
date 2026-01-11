<?php
include '../database/db.php';


if (isset($_POST['toggleStatus']) && isset($_POST['request_id'])) {
    $requestId = $_POST['request_id'];

    // Fetch current status
    $sql = "SELECT status FROM form_request WHERE request_id = $requestId";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    $newStatus = $row['status'] == 1 ? 0 : 1;

    // Update status
    $updateSql = "UPDATE form_request SET status = $newStatus WHERE request_id = $requestId";
    if ($conn->query($updateSql)) {
        header("Location: ../Dashboard/dashboard.php?id=document_status");
        ob_end_flush();
    } else {
        echo "Error updating status: " . $conn->error;
    }
}
?>
