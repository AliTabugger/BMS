<?php
include '../database/db.php';

if (isset($_GET['request_id'])) {
    $requestId = $_GET['request_id'];
    $sql = "SELECT document FROM form_release WHERE release_id = $requestId";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        header("Content-Type: application/pdf");
        echo $row['document'];
    } else {
        echo "No document found.";
    }
}
?>
