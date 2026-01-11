<?php
header("Access-Control-Allow-Origin: *"); // Allow access from any origin
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS"); // Allowed HTTP methods
header("Access-Control-Allow-Headers: Content-Type, Authorization"); // Allowed headers
header("Content-Type: application/json");
session_start();

// Database connection
include '../database/db.php';

// Function to send JSON responses
function sendResponse($success, $message, $data = null) {
    echo json_encode([
        "success" => $success,
        "message" => $message,
        "data" => $data
    ]);
    exit();
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, "Invalid request method.");
}

// Get JSON input
$input = json_decode(file_get_contents("php://input"), true);
if (!$input) {
    sendResponse(false, "Invalid input.");
}

$username = $input['username'] ?? '';
$password = $input['password'] ?? '';

// Check if username and password are provided
if (empty($username) || empty($password)) {
    sendResponse(false, "Username and password are required.");
}

// Hash the provided password
$hashed_pass = hash('sha256', $password);

// Prepare and execute query
$stmt = $conn->prepare("
    SELECT 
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
        user_accounts.username = ? AND user_accounts.status = 1
");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($account_id, $username, $official_id, $password_hash, $role_name, $role_id, $last_name, $first_name, $middle_name);
    $stmt->fetch();

    // Verify password
    if ($hashed_pass === $password_hash) {
        // Update last login time
        $update_stmt = $conn->prepare("UPDATE user_accounts SET last_login = NOW() WHERE account_id = ?");
        $update_stmt->bind_param("i", $account_id);
        $update_stmt->execute();
        $update_stmt->close();

        // Create session data
        $_SESSION['account_id'] = $account_id;
        $_SESSION['username'] = $username;
        $_SESSION['official_id'] = $official_id;
        $_SESSION['role'] = $role_name;
        $_SESSION['role_id'] = $role_id;
        $_SESSION['last_name'] = $last_name;
        $_SESSION['first_name'] = $first_name;
        $_SESSION['middle_name'] = $middle_name;
        $_SESSION['logged_in'] = true;

        // Respond with user data
        sendResponse(true, "Login successful.", [
            "account_id" => $account_id,
            "username" => $username,
            "official_id" => $official_id,
            "role" => $role_name,
            "last_name" => $last_name,
            "first_name" => $first_name,
            "middle_name" => $middle_name
        ]);
    } else {
        sendResponse(false, "Invalid password.");
    }
} else {
    sendResponse(false, "Invalid username or account is inactive.");
}

$stmt->close();
$conn->close();
?>
