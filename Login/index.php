<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="log.css">
</head>
<body>
    <img src="../assets/Lanao.png" alt="" width="180px" id="logo">
    <div id="container">
        <div #label>
            <img src="../assets/Lanao.png" alt="" width="75px" >
            <h2>Login</h2>
        </div>
        
        <form method="POST" action="">
        <input type="text" name="username" id="username" placeholder="username" required> 
        <div id="div"><input type="password" name="password" id="password"  placeholder="password" required> <button type="button" id="seePassword" onclick="togglePassword('password')"><i class="fa-solid fa-eye"></i></button></div>
        <button type="submit" name="login" id="login"><i class="fa-solid fa-right-to-bracket"></i>  Login</button>
    </form>

    <?php
    session_start();

   

    if(isset($_SESSION["logged_in"])) {
        if($_SESSION["logged_in"] == true) {
            header("Location: ../Dashboard/dashboard.php");
        }   
    }
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
        // Include the database connection file
        include '../database/db.php';

        // Get user input
        $user = $_POST['username'];
        $pass = $_POST['password'];
        $hashed_pass = hash('sha256', $pass);

        // Prepare and bind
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
        $stmt->bind_param("s", $user);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($account_id, $username, $official_id, $password_hash, $role_name, $role_id, $last_name, $first_name, $middle_name);
            $stmt->fetch();

            // Verify password
            if ($hashed_pass == $password_hash) {
                
                $_SESSION['account_id'] = $account_id;
                $_SESSION['username'] = $username;
                $_SESSION['official_id'] = $official_id;
                $_SESSION['role'] = $role_name;
                $_SESSION['role_id'] = $role_id;
                $_SESSION['last_name'] = $last_name;
                $_SESSION['first_name'] = $first_name;
                $_SESSION['middle_name'] = $middle_name;
                $_SESSION['logged_in'] = true;

                // Update last login time
                $update_stmt = $conn->prepare("UPDATE user_accounts SET last_login = NOW() WHERE account_id = ?");
                $update_stmt->bind_param("i", $account_id);
                $update_stmt->execute();
                $update_stmt->close();

                // Redirect to dashboard
                header("Location: ../Dashboard/dashboard.php?id=''");
                exit();
            } else {
                echo "<p style='color:red;'>Invalid password.</p>";
                echo $hashed_pass. "<br>". $password_hash;
            }
        } else {
            echo "<p style='color:red;'>Invalid username or account is inactive.</p>";
        }

        $stmt->close();
        $conn->close();
    }
    ?>



    </div>

    <script src="https://kit.fontawesome.com/b2c9f4dee0.js" crossorigin="anonymous"></script>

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
</body>
</html>


