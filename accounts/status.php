<?php
include '../database/db.php'; // Make sure to include your database connection

if (isset($_POST['toggleStatus'])) {
    $account_id = $_POST['toggleStatus'];

    // Fetch the current status
    $sql = "SELECT status FROM user_accounts WHERE account_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $account_id);
    $stmt->execute();
    $stmt->bind_result($current_status);
    $stmt->fetch();
    $stmt->close();

    // Toggle the status
    $new_status = ($current_status == 1) ? 0 : 1;

    // Update the status in the database
    $sql = "UPDATE user_accounts SET status = ? WHERE account_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ii', $new_status, $account_id);

    if ($stmt->execute()) {
        header("Location: ../Dashboard/dashboard.php?id=account"); // Redirect back to the page to see changes
        exit;
    } else {
        echo "Error updating status: " . $stmt->error;
    }

    $stmt->close();
}
?>
