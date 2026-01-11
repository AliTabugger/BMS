<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['firstName'])) {
    $firstName = $_POST['firstName'];
    $middleName = $_POST['middleName'];
    $lastName = $_POST['lastName'];
    $suffix = $_POST['suffix'];
    $sex = $_POST['sex'];
    $birthdate = $_POST['birthdate'];
    $civilStatus = $_POST['civilStatus'];
    $contact = $_POST['contact'];
    $citizenship = $_POST['citizenship'];
    $religion = $_POST['religion'];
    $occupation = $_POST['occupation'] == "other" ? $_POST["otherOccupation"] : $_POST['occupation'];
    $occupationStatus = $_POST['occupationStatus'];
    $status = "active";

    // Use isset and empty to set NULL for optional fields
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
    $todate = date("Y-m-d");

    $countryID = 169;
    $regionID = 11;
    $provinceID = 57;
    $citymunID = 1225;
    $brgyID = 10230;

    $conn->begin_transaction();

    if($_POST['occupation'] == "other") {
        try {
            $stmtAddress = $conn->prepare("
                INSERT INTO resident_address (
                    address_Unit_Room_Floor_num,
                    address_BuildingName,
                    address_Lot_No,
                    address_Block_No,
                    address_Phase_No,
                    address_House_No,
                    address_Street_Name,
                    address_Subdivision,
                    country_ID,
                    region_ID,
                    province_ID,
                    citymun_ID,
                    brgy_ID,
                    purok_ID,
                    addressType_ID
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
    
            // Bind parameters, using 's' for string and 'i' for integer types
            $stmtAddress->bind_param("sssssssssiiiiii", 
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
                $addressType
            );
    
            $stmtAddress->execute();
            $addressID = $conn->insert_id;

            $stmtOtherocc = $conn->prepare("INSERT INTO other_occupation(occ_name) VALUES(?)");

            $stmtOtherocc->bind_param("s", $occupation);

            $stmtOtherocc->execute();
            $otherOccID = $conn->insert_id;
    
            $stmtResident = $conn->prepare("
                INSERT INTO resident (
                    address_id,
                    first_name,
                    last_name,
                    middle_name,
                    suffix_id,
                    birthdate,
                    phone,
                    marital_id,
                    gender_id,
                    religion_id,
                    other_occ_id,
                    date_record,
                    occupation_status_id,
                    status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
    
            $stmtResident->bind_param("issssssiiiisis", 
                $addressID, 
                $firstName, 
                $lastName, 
                $middleName, 
                $suffix, 
                $birthdate,
                $contact, 
                $civilStatus, 
                $sex, 
                $religion, 
                $otherOccID,
                $todate,  
                $occupationStatus,
                $status
            );
    
            $stmtResident->execute();
            $conn->commit();
    
            echo "Data inserted successfully";
    
        } catch (Exception $e) {
            $conn->rollback();
            echo "Error inserting data: " . $e->getMessage();
        }
    
        $stmtAddress->close();
        $stmtResident->close();
    } else {
        try {
            $stmtAddress = $conn->prepare("
                INSERT INTO resident_address (
                    address_Unit_Room_Floor_num,
                    address_BuildingName,
                    address_Lot_No,
                    address_Block_No,
                    address_Phase_No,
                    address_House_No,
                    address_Street_Name,
                    address_Subdivision,
                    country_ID,
                    region_ID,
                    province_ID,
                    citymun_ID,
                    brgy_ID,
                    purok_ID,
                    addressType_ID
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
    
            // Bind parameters, using 's' for string and 'i' for integer types
            $stmtAddress->bind_param("sssssssssiiiiii", 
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
                $addressType
            );
    
            $stmtAddress->execute();
            $addressID = $conn->insert_id;
    
            $stmtResident = $conn->prepare("
                INSERT INTO resident (
                    address_id,
                    first_name,
                    last_name,
                    middle_name,
                    suffix_id,
                    birthdate,
                    phone,
                    marital_id,
                    gender_id,
                    religion_id,
                    occupation_id,
                    date_record,
                    occupation_status_id,
                    status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
    
            $stmtResident->bind_param("issssssiiiisis", 
                $addressID, 
                $firstName, 
                $lastName, 
                $middleName, 
                $suffix, 
                $birthdate,
                $contact, 
                $civilStatus, 
                $sex, 
                $religion, 
                $occupation,
                $todate, 
                $occupationStatus,
                $status
            );
    
            $stmtResident->execute();
            $conn->commit();
    
            echo "Data inserted successfully";
    
        } catch (Exception $e) {
            $conn->rollback();
            echo "Error inserting data: " . $e->getMessage();
        }
    
        $stmtAddress->close();
        $stmtResident->close();
    }

    
}

?>
