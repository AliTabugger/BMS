<style>
        /* Styles for the modal */
        .modal {
            display: none; /* Hidden by default */
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.5); /* Black background with transparency */
            z-index: 9000;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 10% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 50%; /* Width of the pop-up */
            text-align: center;
            border-radius: 8px;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        /* Button for opening the modal */
        .open-modal {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .open-modal:hover {
            background-color: #0056b3;
        }
    </style>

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
                // Convert all empty cells to NULL
                foreach ($data as $key => $value) {
                    $data[$key] = empty($value) ? null : $value;
                }

                // Convert date from Excel to MySQL format
                $birthdate = null;
                if (!empty($data[6])) { // Assuming column 6 is the birthdate
                    $birthdate = DateTime::createFromFormat('m/d/Y', $data[6]); // Adjust format as needed
                    if ($birthdate) {
                        $birthdate = $birthdate->format('Y-m-d'); // Convert to MySQL format
                    } else {
                        $birthdate = null; // Set to null if the date is invalid
                    }
                }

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
                    $birthdate, $data[7], $data[8], $data[9], $data[10], 
                    $data[11], $data[12], $data[13], $data[14], $data[15]
                );
                $stmt_resident->execute();
            }

            // Commit the transaction
            mysqli_commit($conn);
            echo "Data imported successfully!";
        } catch (Exception $e) {
            // Rollback the transaction in case of an error
            mysqli_rollback($conn);
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "Error uploading file!";
    }
}
?>



<div id="importModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeImportModal()">&times;</span>
            <h1>Import CSV File</h1>
            <form method="post" enctype="multipart/form-data">
                <label for="csv_file">Choose CSV File:</label>
                <input type="file" name="csv_file" id="csv_file" accept=".csv" required>
                <br><br>
                <button type="submit" name="import">Import</button>
            </form>
        </div>
    </div>

    <script>
        // Function to open the import modal
        function openImportModal() {
            const modal = document.getElementById("importModal");
            modal.style.display = "block";
        }

        // Function to close the import modal
        function closeImportModal() {
            const modal = document.getElementById("importModal");
            modal.style.display = "none";
        }

        // Close modal when clicking outside the modal content
        window.onclick = function (event) {
            const modal = document.getElementById("importModal");
            if (event.target === modal) {
                closeImportModal();
            }
        };
    </script>
