<?php
// Include the database connection
include '../database/db.php';

if (isset($_POST['import'])) {
    if ($_FILES['csv_file']['error'] == 0) {
        $file = $_FILES['csv_file']['tmp_name'];
        $handle = fopen($file, "r");

        // Skip the first row (header)
        $headers = fgetcsv($handle, 1000, ",");

        // Start a database transaction
        mysqli_begin_transaction($conn);

        try {
            while (($data = fgetcsv($handle, 1000, ",")) !== false) {
                // Insert into `resident_address` table
                $query_address = "INSERT INTO resident_address (
                    address_Unit_Room_Floor_num, address_BuildingName, address_Lot_No, 
                    address_Block_No, address_Phase_No, address_House_No, 
                    address_Street_Name, address_Subdivision, country_ID, 
                    region_ID, province_ID, citymun_ID, brgy_ID, purok_ID, 
                    addressType_ID
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                
                $stmt_address = $conn->prepare($query_address);
                $stmt_address->bind_param( 
                    "ssssssssiiiiiii",
                    $data[16], $data[17], $data[18], $data[19], $data[20],
                    $data[21], $data[22], $data[23], $data[24], $data[25],
                    $data[26], $data[27], $data[28], $data[29], $data[30]
                );
                $stmt_address->execute();

                // Get the last inserted address_id
                $last_address_id = $conn->insert_id;

                // Insert into `resident` table
                $query_resident = "INSERT INTO resident (
                    address_id, first_name, last_name, middle_name, suffix_id, 
                    birthdate, phone, marital_id, gender_id, religion_id, 
                    occupation_id, other_occ_id, occupation_status_id, 
                    date_record, status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                
                $stmt_resident = $conn->prepare($query_resident);
                $stmt_resident->bind_param(
                    "isssissiiiiisss",
                    $last_address_id, $data[2], $data[3], $data[4], $data[5], 
                    $data[6], $data[7], $data[8], $data[9], $data[10], 
                    $data[11], $data[12], $data[13], $data[14], $data[15]
                );
                $stmt_resident->execute();
            }

            // Commit the transaction
            mysqli_commit($conn);
            echo "Data imported successfully!";
        } catch (Exception $e) {
            // Rollback the transaction in case of an error
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "Error uploading file!";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import CSV</title>
</head>
<body>
    <h1>Import CSV File</h1>
    <form method="post" enctype="multipart/form-data">
        <label for="csv_file">Choose CSV File:</label>
        <input type="file" name="csv_file" id="csv_file" accept=".csv" required>
        <button type="submit" name="import">Import</button>
    </form>
</body>
</html>
