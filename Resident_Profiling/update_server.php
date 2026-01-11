<?php
include '../database/db.php'; // Ensure the database connection is included

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resID'])) {
    $resident_id = $_POST['resID']; // Get resident ID from the URL
    
    $firstName = $_POST['firstName'];
    $middleName = $_POST['middleName'];
    $lastName = $_POST['lastName'];
    $suffix = $_POST['suffix'];
    $sex = $_POST['sex'];
    $status = $_POST['status'];
    $birthdate = $_POST['birthdate'];
    $civilStatus = $_POST['civilStatus'];
    $contact = $_POST['contact'];
    $citizenship = $_POST['citizenship'];
    $religion = $_POST['religion'];
    $occupation = $_POST['occupation'];
    $otherOccupation = isset($_POST["otherOccupation"]) ? trim($_POST["otherOccupation"]) : null; // Trim to handle empty spaces
    $occupationStatus = $_POST['occupationStatus'];

    // Determine occupation_id and other_occ_id logic
    if ($occupation === "other") {
        $occupation_id = null;
        $other_occ_id = !empty($otherOccupation) ? $otherOccupation : null; // Assign null if empty
    } else {
        $occupation_id = $occupation;
        $other_occ_id = null; // Ensure other_occ_id is null if a valid occupation is selected
    }

    $unitRoomFloor = isset($_POST['UnitRoomFloor']) && !empty($_POST['UnitRoomFloor']) ? $_POST['UnitRoomFloor'] : null;
    $buildingName = isset($_POST['BuildingName']) && !empty($_POST['BuildingName']) ? $_POST['BuildingName'] : null;
    $lot = isset($_POST['Lot']) && !empty($_POST['Lot']) ? $_POST['Lot'] : null;
    $block = isset($_POST['block']) && !empty($_POST['block']) ? $_POST['block'] : null;
    $phase = isset($_POST['phase']) && !empty($_POST['phase']) ? $_POST['phase'] : null;
    $houseNumber = isset($_POST['houseNumber']) && !empty($_POST['houseNumber']) ? $_POST['houseNumber'] : null;
    $street = $_POST['Street'];
    $subdivision = isset($_POST['subdivision']) && !empty($_POST['subdivision']) ? $_POST['subdivision'] : null;
    $purokNumber = $_POST['PurokNumber'];
    $addressType = $_POST['AddressType'];

    $countryID = 169;
    $regionID = 11;
    $provinceID = 57;
    $citymunID = 1225;
    $brgyID = 10230;

    $conn->begin_transaction();

    try {
        // Update the resident's address
        $stmtAddress = $conn->prepare("
            UPDATE resident_address 
            SET 
                address_Unit_Room_Floor_num = ?,
                address_BuildingName = ?,
                address_Lot_No = ?,
                address_Block_No = ?,
                address_Phase_No = ?,
                address_House_No = ?,
                address_Street_Name = ?,
                address_Subdivision = ?,
                country_ID = ?,
                region_ID = ?,
                province_ID = ?,
                citymun_ID = ?,
                brgy_ID = ?,
                purok_ID = ?,
                addressType_ID = ?
            WHERE address_ID = (
                SELECT address_id FROM resident WHERE resident_id = ?
            )
        ");

        $stmtAddress->bind_param(
            "sssssssssiiiiiii", 
            $unitRoomFloor, 
            $buildingName, 
            $lot, 
            $block, 
            $phase, 
            $houseNumber, 
            $street, 
            $subdivision, 
            $countryID, 
            $regionID, 
            $provinceID, 
            $citymunID, 
            $brgyID, 
            $purokNumber, 
            $addressType,
            $resident_id
        );

        $stmtAddress->execute();

        // Update the resident's information
        $stmtResident = $conn->prepare("
            UPDATE resident 
            SET 
                first_name = ?,
                middle_name = ?,
                last_name = ?,
                suffix_id = ?,
                birthdate = ?,
                phone = ?,
                marital_id = ?,
                gender_id = ?,
                religion_id = ?,
                occupation_id = ?,
                other_occ_id = ?,
                occupation_status_id = ?,
                date_record = NOW(),
                status = ?
            WHERE resident_id = ?
        ");

        $stmtResident->bind_param(
            "ssssssssssissi", 
            $firstName, 
            $middleName, 
            $lastName, 
            $suffix, 
            $birthdate,
            $contact, 
            $civilStatus, 
            $sex, 
            $religion, 
            $occupation_id, 
            $other_occ_id, 
            $occupationStatus, 
            $status,
            $resident_id
        );

        $stmtResident->execute();

        $conn->commit();
        header("Location: ../Dashboard/dashboard.php?id=resident");
        echo "Data updated successfully";

    } catch (Exception $e) {
        $conn->rollback();
        echo "Error updating data: " . $e->getMessage();
    }

    $stmtAddress->close();
    $stmtResident->close();
}

?>
