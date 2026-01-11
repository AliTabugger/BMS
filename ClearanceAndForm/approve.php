<?php
include '../database/db.php';

if (isset($_POST['approveAll'])) {
    // Update all records to "Approved" (status = 1)
    $updateSql = "UPDATE form_request SET status = 1";

    if ($conn->query($updateSql)) {
        // Redirect back to the dashboard after successful update
        header("Location: ../Dashboard/dashboard.php?id=document_status");
        exit();
    } else {
        echo "Error updating statuses: " . $conn->error;
    }
}
?>
