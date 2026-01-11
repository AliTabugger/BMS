<?php

include '../database/db.php';
include "../alert/alert.php";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['username'])) {
    
    $residentName = $_POST['residentName'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $position = $_POST['position'];
    $phone = $_POST['phone'];

    // Check if the number starts with 0 and replace it with +63
    if (substr($phone, 0, 1) === '0') {
        // Remove the leading 0 and prepend +63
        $phone = '+63' . substr($phone, 1);
    } else {
        // If the number doesn't start with 0, just prepend +63 if not already present
        if (substr($phone, 0, 3) !== '+63') {
            $phone = '+63' . $phone;
        }
    }
    $residentID = $_POST['id'];  

    
    $passwordHash = hash('sha256', $password); 

    
    $lastLogin = date('Y-m-d H:i:s');

    $status = 1;

    $check_username_query = "SELECT username FROM user_accounts WHERE username = ? OR resident_id = ?";
    $stmt_check = $conn->prepare($check_username_query);
    $stmt_check->bind_param("si", $username, $residentID);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        // Username already exists
        echo "<script>
        showPopup('Invalid Username or ID', 'Username or ID already exist!');
        </script>";
return;
    } else {

    
    $sql_official = "INSERT INTO officials (resident_id, position, phone)
                     VALUES (?, ?, ?)";

    // Prepare the statement for officials table insertion
    if ($stmt_official = mysqli_prepare($conn, $sql_official)) {
        // Bind the parameters for officials table insertion
        mysqli_stmt_bind_param($stmt_official, "iss", $residentID, $position, $phone);

        // Execute the statement for the officials table
        if (mysqli_stmt_execute($stmt_official)) {
            // Get the last inserted official_id
            $official_id = mysqli_insert_id($conn);
            
            // Now insert into user_accounts table with the obtained official_id
            $sql_user_account = "INSERT INTO user_accounts (official_id, resident_id, username, password_hash, role_id, last_login, status)
                                 VALUES (?, ?, ?, ?, ?, ?, ?)";

            // Get the role_id based on position
            switch ($position) {
                case '1':
                    $roleID = 1; // Barangay Secretary
                    break;
                case '2':
                    $roleID = 2; // Barangay Councilor
                    break;
                case '3':
                    $roleID = 3; // Barangay Treasurer
                    break;
                case '5':
                    $roleID = 5; // Barangay Captain
                    break;
                default:
                    $roleID = 0; // Default or error case
                    break;
            }

            // Prepare the statement for user account insertion
            if ($stmt_user_account = mysqli_prepare($conn, $sql_user_account)) {
                // Bind the parameters for user account insertion
                mysqli_stmt_bind_param($stmt_user_account, "iisssis", $official_id, $residentID, $username, $passwordHash, $roleID, $lastLogin, $status);

                // Execute the statement for user account insertion
                if (mysqli_stmt_execute($stmt_user_account)) {
                    echo "New user account and official position added successfully!";
                } else {
                    echo "Error inserting into user_accounts table: " . mysqli_error($conn);
                }

                // Close the user account statement
                mysqli_stmt_close($stmt_user_account);
            } else {
                echo "Error preparing the query for user account insertion: " . mysqli_error($conn);
            }
        } else {
            echo "Error inserting into officials table: " . mysqli_error($conn);
        }

        // Close the officials statement
        mysqli_stmt_close($stmt_official);
    } else {
        echo "Error preparing the query for officials table: " . mysqli_error($conn);
    }

    // Close the database connection
    mysqli_close($conn);
}

}
?>
