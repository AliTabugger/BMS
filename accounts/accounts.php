<?php
include '../database/db.php';
include 'add_account.php';

// Query with user_accounts as the base table
$sql = "SELECT CONCAT(r.last_name, ', ', r.first_name, ' ', COALESCE(CONCAT(SUBSTR(r.middle_name, 1, 1), '.'), ''), ' ', COALESCE(r.suffix_id, '')) AS fullName,
               ua.username, ua.account_id, ua.status, rl.role_name, rl.role_id,  ua.last_login
        FROM user_accounts ua
        LEFT JOIN resident r ON ua.resident_id = r.resident_id
        LEFT JOIN role rl ON ua.role_id = rl.role_id";



$result = $conn->query($sql);

include "../alert/alert.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $account_id = intval($_GET['id']); // Use the account ID from the request

    $username = trim($_POST['usernameInput']);
    $password = trim($_POST['passwordInput']);
    $confirm_password = trim($_POST['confirmPasswordInput']);

    // Validation
    if (empty($username) || empty($password) || empty($confirm_password)) {
        echo "<script>
                showPopup('Missing Fields', 'All fields are required');
            </script>";
        return;
    }

    if ($password !== $confirm_password) {
        echo "<script>
                showPopup('Wrong Password', 'Passwords do not match');
            </script>";
        return;
    }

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
            echo "<script>
                    showPopup('Success', 'Account updated successfully');
                </script>";
        } else {
            echo "<script>
                    showPopup('Error', 'Error updating account: " . $stmt->error . "');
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

<div id="peaceContainer">
    <div id="peaceTop">
        
        <div class="peace">
            
            <h1>Accounts</h1>
            <button style="margin-left: 650px" id="add-resident" onclick="openPopup()">Add Account</button>
        </div>
        <div id="length">
           
            <label style="margin-left: 800px" for="search-input" id="search">Search: <input type="text" id="search-input"></label>
        </div>

        <hr>

    </div>

    <div id="table">
    <table border="1" id="incidentsTable">
        <thead>
            <tr>
                <th>Name</th>
                <th>Username</th>
                <th>Position</th>
                <th>Last Login</th>
                <th width="12%">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?php echo $row['fullName']; ?></td>
                        <td><?php echo $row['username']; ?></td>
                        <td><?php echo $row['role_name']; ?></td>
                        <td><?php echo $row['last_login']; ?></td>
                        <td id="accounts_action"><button onclick="window.location.href=`dashboard.php?id=profile&acc_id=<?php echo $row['account_id'] ?>`;">Edit</button> 
                        <form action="../accounts/status.php" method="POST">
                            <button style="background-color: rgb(220, 53, 69);" type="submit" name="toggleStatus" value="<?php echo $row['account_id']; ?>">
                                <?php echo $row['status'] == 1 ? 'Active' : 'Inactive'; ?>
                            </button>
                        </form>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='5'>No data found</td></tr>";
            }
            ?>
        </tbody>
    </table>
    </div>
   
    
</div>

<script>
    function openPopup() {
        document.getElementById("modalContainer").style.display = "block";
        document.getElementById("overlayBlur").style.display = "block";
    }

    function closePopup() {
        document.getElementById("popupContainer").style.display = "none";
        document.getElementById("backgroundBlur").style.display = "none";
    }

    function openUniquePopup(residentId) {
        document.getElementById("uniquePopupContainer").style.display = "block";
        document.getElementById("uniqueBackgroundBlur").style.display = "block";
    }

    function closeUniquePopup() {
        document.getElementById("uniquePopupContainer").style.display = "none";
        document.getElementById("uniqueBackgroundBlur").style.display = "none";
    }

    function goBack() {
    window.history.back();
}

    document.getElementById('search-input').addEventListener('keyup', function() {
        const searchQuery = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#incidentsTable tbody tr');

        tableRows.forEach(row => {
            const nameCell = row.querySelector('td:nth-child(1)'); // First column (Name)
            if (nameCell) {
                const nameText = nameCell.textContent.toLowerCase();
                row.style.display = nameText.includes(searchQuery) ? '' : 'none';
            }
        });
    });


</script>
