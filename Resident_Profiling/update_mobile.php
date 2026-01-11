<?php
header("Access-Control-Allow-Origin: *"); // Allow access from any origin
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS"); // Allowed HTTP methods
header("Access-Control-Allow-Headers: Content-Type, Authorization"); // Allowed headers
include '../database/db.php'; // Ensure the database connection is included

// Handle a POST request to update resident details
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the raw POST data (as JSON)
    $data = $_POST;;

    if (isset($data['resID'])) {
        $resident_id = $data['resID']; // Get resident ID from request body

        // Extract all the other data from the JSON payload
        $firstName = $data['firstName'];
        $middleName = $data['middleName'];
        $lastName = $data['lastName'];
        $suffix = $data['suffix'];
        $sex = $data['sex'];
        $status = $data['status'];
        $birthdate = $data['birthdate'];
        $civilStatus = $data['civilStatus'];
        $contact = $data['contact'];
        $citizenship = $data['citizenship'];
        $religion = $data['religion'];
        $occupation = $data['occupation'];
        $otherOccupation = isset($data["otherOccupation"]) ? trim($data["otherOccupation"]) : null;
        $occupationStatus = $data['occupationStatus'];

        if ($occupation === "other") {
            $occupation_id = null;
            $other_occ_id = !empty($otherOccupation) ? $otherOccupation : null;
        } else {
            $occupation_id = $occupation;
            $other_occ_id = null;
        }

        // Extract address-related details from JSON
        $unitRoomFloor = isset($data['UnitRoomFloor']) && !empty($data['UnitRoomFloor']) ? $data['UnitRoomFloor'] : null;
        $buildingName = isset($data['BuildingName']) && !empty($data['BuildingName']) ? $data['BuildingName'] : null;
        $lot = isset($data['Lot']) && !empty($data['Lot']) ? $data['Lot'] : null;
        $block = isset($data['block']) && !empty($data['block']) ? $data['block'] : null;
        $phase = isset($data['phase']) && !empty($data['phase']) ? $data['phase'] : null;
        $houseNumber = isset($data['houseNumber']) && !empty($data['houseNumber']) ? $data['houseNumber'] : null;
        $street = $data['Street'];
        $subdivision = isset($data['subdivision']) && !empty($data['subdivision']) ? $data['subdivision'] : null;
        $purokNumber = $data['PurokNumber'];
        $addressType = $data['AddressType'];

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
            $stmtAddress->bind_param("sssssssssiiiiiii", 
                $unitRoomFloor, $buildingName, $lot, $block, $phase, $houseNumber, 
                $street, $subdivision, $countryID, $regionID, $provinceID, 
                $citymunID, $brgyID, $purokNumber, $addressType, $resident_id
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
            $stmtResident->bind_param("ssssssssssissi", 
                $firstName, $middleName, $lastName, $suffix, $birthdate, $contact, 
                $civilStatus, $sex, $religion, $occupation_id, $other_occ_id, 
                $occupationStatus, $status, $resident_id
            );
            $stmtResident->execute();

            // Commit transaction
            $conn->commit();

            // Send a success response
            echo json_encode(['message' => 'Data updated successfully']);

        } catch (Exception $e) {
            $conn->rollback();
            echo json_encode(['error' => 'Error updating data: ' . $e->getMessage()]);
        }

        $stmtAddress->close();
        $stmtResident->close();
    } else {
        echo json_encode(['error' => 'Missing resident ID']);
    }
}
?>
