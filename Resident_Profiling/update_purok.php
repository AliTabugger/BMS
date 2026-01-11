<?php
include "../database/db.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
    for ($i = 1; $i <= 8; $i++) {
        $purokName = $_POST["purok{$i}Name"] ?? null;

        if ($purokName) {
            $stmt = $conn->prepare("UPDATE purok_leader SET resident_name = ? WHERE purok = ?");
            $stmt->bind_param("si", $purokName, $i);
            $stmt->execute();
        }
    }

    // Close connection
    $conn->close();

    echo json_encode(['status' => 'success', 'message' => 'Purok leaders updated successfully']);
    exit;
}
?>
