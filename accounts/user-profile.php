<?php
session_start();
include '../database/db.php';
include "../alert/alert.php"; // Replace with your database connection file

// Check if user is logged in
if (!isset($_SESSION['account_id'])) {
    echo "Unauthorized access.";
    exit;
}

$account_id = $_GET["acc_id"];

if(!isset($_GET["acc_id"])) {
    $account_id = $_SESSION['account_id'];
}


// Fetch the user's current username
$username = '';
$password_hash = '';
$sql = "SELECT username, password_hash FROM user_accounts WHERE account_id = ?";
$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param('i', $account_id);
    $stmt->execute();
    $stmt->bind_result($username, $password_hash);
    $stmt->fetch();
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_GET["id"] == "user_profile") {
    $username = trim($_POST['usernameInput']);
    $hash = trim($_POST['hash']);
    $oldPassword = trim($_POST['oldPasswordInput']);
    $password = trim($_POST['passwordInput']);
    $confirm_password = trim($_POST['confirmPasswordInput']);

    // Validation
    if (empty($username) || empty($password) || empty($confirm_password)) {
        echo "<script>
                showPopup('Missing Fields', 'All fields are required');
            </script>";
        return;
    }

    $hash_old = hash('sha256', $oldPassword);

    if ($hash_old !== $hash) {
        echo "<script>
                showPopup('Wrong Password', 'Old Passwords do not match');
            </script>";
        return;
    }


    

    if ($password !== $confirm_password) {
        echo "<script>
                showPopup('Wrong Password', 'Passwords do not match');
            </script>";
        return;
    }

    // Hash the password
    // Hash the password using SHA-256
$password_hash = hash('sha256', $password);


    // Update query
    $sql = "UPDATE user_accounts 
            SET username = ?, password_hash = ?
            WHERE account_id = ?";

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('ssi', $username, $password_hash, $account_id);

        if ($stmt->execute()) {
            if(isset($_GET["acc_id"])) {
                unset($_GET["acc_id"]);
            }
            echo "<script>
                    showPopup('Success', 'Profile updated successfully');
                </script>";
        } else {
            echo "<script>
                    showPopup('Error', 'Error updating profile: " . $stmt->error . "');
                </script>";
        }

        $stmt->close();
    } else {
        echo "<script>
                showPopup('Error', 'Database error: " . $conn->error . "');
            </script>";
    }

    $conn->close();
}
?>



<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<div id="peaceContainer">
    <div class="peace">
        <h1>Edit Profile</h1>
    </div>

    <hr>

    <form method="POST" id="editProfileForm">
        <!-- Username -->
        <div class="type">
            <label for="usernameInput">Username</label>
            <input type="text" id="usernameInput" name="usernameInput" value="<?php echo htmlspecialchars($username); ?>" placeholder="Enter new username" required>
        </div>

        <input type="password" id="hash" name="hash" value="<?php echo htmlspecialchars($password_hash); ?>" style = "display: none;" required>

        <div class="type">
            <label for="passwordInput">Old Password</label>
            <div class="input-container">
                <input type="password" id="oldPasswordInput" name="oldPasswordInput" placeholder="Enter new password" required>
                <button type="button" class="toggle-password" onclick="togglePassword('passwordInput')">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
        </div>


        <!-- Password -->
        <div class="type">
            <label for="passwordInput">New Password</label>
            <div class="input-container">
                <input type="password" id="passwordInput" name="passwordInput" placeholder="Enter new password" required>
                <button type="button" class="toggle-password" onclick="togglePassword('passwordInput')">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
        </div>

        <!-- Confirm Password -->
        <div class="type">
            <label for="confirmPasswordInput">Confirm Password</label>
            <div class="input-container">
                <input type="password" id="confirmPasswordInput" name="confirmPasswordInput" placeholder="Confirm new password" required>
                <button type="button" class="toggle-password" onclick="togglePassword('confirmPasswordInput')">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
        </div>

        <br>
        <button type="submit" id="submit">Save Changes</button>
    </form>
</div>

<style>
    .input-container {
        position: relative;
        display: flex;
        align-items: center;
        border: 1px solid #ccc;
        width: 50%;
        border-radius: 5px;
        padding: 5px;
    }

    .input-container input {
        border: none;
        outline: none;
        flex-grow: 1;
        padding: 5px 10px;
    }

    .input-container button {
        background: none;
        border: none;
        outline: none;
        cursor: pointer;
        padding: 5px;
        color: #888;
    }

    .input-container button:hover {
        color: #000;
    }

    .input-container:focus-within {
        border-color: #007BFF; /* Highlighted color when focused */
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
    }
</style>

<script>
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        const toggleButton = input.nextElementSibling.querySelector('i');

        if (input.type === "password") {
            input.type = "text";
            toggleButton.classList.remove("fa-eye");
            toggleButton.classList.add("fa-eye-slash");
        } else {
            input.type = "password";
            toggleButton.classList.remove("fa-eye-slash");
            toggleButton.classList.add("fa-eye");
        }
    }
</script>


