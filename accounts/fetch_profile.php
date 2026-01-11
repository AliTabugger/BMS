<?php
session_start();
include '../database/db.php'; // Include your database connection file

// Check if account_id is provided
if (!isset($_GET['acc_id'])) {
    echo json_encode(['success' => false, 'error' => 'Account ID is required.']);
    exit;
}

$account_id = $_GET['acc_id'];

// Fetch user data with the updated query
$sql = "SELECT 
            user_accounts.account_id,
            user_accounts.username,
            user_accounts.official_id,
            user_accounts.password_hash,
            role.role_name,
            role.role_id,
            resident.last_name,
            resident.first_name,
            resident.middle_name
        FROM 
            user_accounts
        INNER JOIN 
            role ON user_accounts.role_id = role.role_id
        INNER JOIN 
            resident ON user_accounts.resident_id = resident.resident_id
        WHERE 
            user_accounts.account_id = ? AND user_accounts.status = 1";

$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param('i', $account_id);
    $stmt->execute();
    $stmt->bind_result(
        $account_id, 
        $username, 
        $official_id, 
        $password_hash, 
        $role_name, 
        $role_id, 
        $last_name, 
        $first_name, 
        $middle_name
    );

    if ($stmt->fetch()) {
        echo json_encode([
            'success' => true,
            'account_id' => $account_id,
            'username' => $username,
            'official_id' => $official_id,
            'hash' => $password_hash,
            'role_name' => $role_name,
            'role_id' => $role_id,
            'last_name' => $last_name,
            'first_name' => $first_name,
            'middle_name' => $middle_name
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'User not found or inactive.']);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $conn->error]);
}

$conn->close();
?>
