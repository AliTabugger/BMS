<?php
include "../database/db.php";

// Check if the request is a POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize inputs
    $incidentID = isset($_GET["blotter_id"]) ? intval($_GET["blotter_id"]) : null;
    $residentID = isset($_POST['residentInput']) ? intval($_POST['residentInput']) : null;
    $personType = isset($_POST['incidentTypeSelect']) ? trim($_POST['incidentTypeSelect']) : null;
    $complainantTypeSelect = isset($_POST["complainantTypeSelect"]) ? trim($_POST["complainantTypeSelect"]) : null;
    $complainantGenderSelect = isset($_POST["complainantGenderSelect"]) ? intval($_POST["complainantGenderSelect"]) : null;
    $complainantPhoneInput = isset($_POST["complainantPhoneInput"]) ? trim($_POST["complainantPhoneInput"]) : null;
    $complainantDateInput = isset($_POST["complainantDateInput"]) ? trim($_POST["complainantDateInput"]) : null;
    $complainantAddressInput = isset($_POST["complainantAddressInput"]) ? trim($_POST["complainantAddressInput"]) : null;
    $incidentDescriptionInput = isset($_POST["incidentDescriptionInput"]) ? trim($_POST["incidentDescriptionInput"]) : null;
    $complainantNameInput = isset($_POST["complainantNameInput"]) ? trim($_POST["complainantNameInput"]) : null;

    // Validate required fields
    if (!$incidentID || !$personType || !$complainantTypeSelect) {
        echo "<script>alert('Error: Missing required fields.');</script>";
        exit;
    }

    // Check if the person is a resident
    if ($complainantTypeSelect === "resident") {
        if (!$residentID) {
            echo "<script>alert('Error: Resident ID is required for residents.');</script>";
            exit;
        }

        // Check if the resident already exists in the blotter
        $checkQuery = "SELECT COUNT(*) AS count FROM blotter_parties WHERE blotter_id = ? AND resident_id = ?";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->bind_param("ii", $incidentID, $residentID);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        $row = $checkResult->fetch_assoc();

        if ($row['count'] > 0) {
            echo "<script>alert('Error: This resident is already associated with the blotter.');</script>";
            echo "<script>window.history.back();</script>";
            exit;
        }

        // Insert the resident into blotter_parties
        $query = "INSERT INTO blotter_parties (role, blotter_id, resident_id, description) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("siis", $personType, $incidentID, $residentID, $incidentDescriptionInput);

    } else if ($complainantTypeSelect === "non-resident") {
        // Validate non-resident fields
        if (!$complainantGenderSelect) { // || !$complainantPhoneInput || !$complainantDateInput || !$complainantAddressInput) {
            echo "<script>alert('Error: Missing required fields for non-resident. --Gender');</script>";
            exit;
        }

        // Insert the non-resident into blotter_non_resident
        $nonResidentQuery = "INSERT INTO blotter_non_resident (name, gender_id, birthdate, phone, address, description) 
                             VALUES (?, ?, ?, ?, ?, ?)";
        $nonResidentStmt = $conn->prepare($nonResidentQuery);
        $nonResidentStmt->bind_param("sissss", $complainantNameInput, $complainantGenderSelect, $complainantDateInput, $complainantPhoneInput, $complainantAddressInput, $incidentDescriptionInput);

        if ($nonResidentStmt->execute()) {
            $nonResidentID = $conn->insert_id;

            // Insert the non-resident into blotter_parties
            $query = "INSERT INTO blotter_parties (role, blotter_id, non_resident_id, description) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("siis", $personType, $incidentID, $nonResidentID, $incidentDescriptionInput);
        } else {
            echo "<script>alert('Error: Could not add the non-resident.');</script>";
            exit;
        }
    }

    // Execute the final query
    if ($stmt->execute()) {
        header("Location: ../Dashboard/dashboard.php?id=viewPerson&blotter_id=$incidentID");
        ob_end_flush();
        exit;
    } else {
        echo "<script>alert('Error: Could not add the new person.');</script>";
    }

    // Close the statements and connection
    if (isset($nonResidentStmt)) $nonResidentStmt->close();
    $stmt->close();
    $conn->close();
}
?>
