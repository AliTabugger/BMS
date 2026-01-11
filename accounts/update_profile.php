<?php
session_start();
include '../database/db.php'; // Include your database connection file

// Get the JSON input
$data = json_decode(file_get_contents('php://input'), true);

// Check if required fields are present
if (
    !isset($data['accountId']) ||
    !isset($data['username']) ||
    !isset($data['password'])
) {
    echo json_encode(['success' => false, 'error' => 'Missing required fields.']);
    exit;
}

$account_id = $data['accountId'];
$username = trim($data['username']);
$password_hash = trim($data['password']);

// Update user data
$sql = "UPDATE user_accounts SET username = ?, password_hash = ? WHERE account_id = ?";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param('ssi', $username, $password_hash, $account_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Profile updated successfully.']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Error updating profile: ' . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $conn->error]);
}

$conn->close();
?>
