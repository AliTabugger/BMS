<?php
include "../database/db.php";

    

        $party_id = $_GET['partyID'];
        $blotter_id = $_GET['blotter_id'];

        // Delete the person from the `blotter_parties` table
        $delete_query = "DELETE FROM blotter_parties WHERE party_id = ?";
        $stmt = $conn->prepare($delete_query);
        $stmt->bind_param("i", $party_id);

        if ($stmt->execute()) {
            echo "Person successfully removed.";
            header("Location: ../Dashboard/dashboard.php?id=viewPerson&blotter_id= <?php echo $blotter_id; ?>");
        } else {
            echo "Error removing person.";
        }
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();


?>
