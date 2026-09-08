<?php 
// 1. Start the session
session_start();

if (isset($_SESSION['lockout_time'])) {
    if (time() < $_SESSION['lockout_time']) {
        $remaining = ceil(($_SESSION['lockout_time'] - time()) / 60);
        header("Location: ../auth/login.php?error=Account locked. Please try again in $remaining minutes.");
        exit();
    } else {
        // Time expired, unlock
        unset($_SESSION['login_attempts']);
        unset($_SESSION['lockout_time']);
    }
}

// 2. Include the database connection
// Since this file is already in 'db/', we just call 'db_conn.php' directly
include "db_conn.php";

if (isset($_POST['username']) && isset($_POST['password'])) {

    // 3. Sanitize inputs
    $uname = mysqli_real_escape_string($conn, $_POST['username']);
    $pass  = $_POST['password']; 

    if (empty($uname) || empty($pass)) {
        // PATH FIX: Step out of db/ then into auth/
        header("Location: ../auth/login.php?error=All fields are required");
        exit();
    } else {
        
        // 4. Query the USER table
        $sql = "SELECT * FROM USER WHERE (EMAIL='$uname' OR USER_ID='$uname' OR NAME='$uname')";
        
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);

            if (password_verify($pass, $row['PASSWORD']) || $pass === $row['PASSWORD']) {
                // Reset attempts on successful login
                unset($_SESSION['login_attempts']);
                unset($_SESSION['lockout_time']);

                // 5. Set Session Variables
                $_SESSION['user_id'] = $row['USER_ID'];
                $_SESSION['name']    = $row['NAME'];
                $_SESSION['role']    = strtolower($row['ROLE']);

                // 6. REDIRECTION LOGIC (Path Fixes for subfolders)
                switch (strtolower($row['ROLE'])) {
                    case 'admin':
                        header("Location: ../admin/admin_dashboard.php");
                        break;
                    case 'operator':
                        header("Location: ../admin/admin_dashboard.php");
                        break;
                    case 'management':
                        header("Location: ../admin/analytics_dashboard.php");
                        break;
                    default:
                        header("Location: ../auth/login.php?error=Role not recognized");
                        break;
                }
                exit();
            } else {
                // Failed password attempt
                $_SESSION['login_attempts'] = isset($_SESSION['login_attempts']) ? $_SESSION['login_attempts'] + 1 : 1;
                if ($_SESSION['login_attempts'] >= 5) {
                    $_SESSION['lockout_time'] = time() + (15 * 60); // 15 mins
                    header("Location: ../auth/login.php?error=Account locked for 15 minutes due to too many failed attempts.");
                    exit();
                }
                header("Location: ../auth/login.php?error=Invalid Credentials");
                exit();
            }
        } else {
            // PATH FIX: Return to login inside auth folder
            $_SESSION['login_attempts'] = isset($_SESSION['login_attempts']) ? $_SESSION['login_attempts'] + 1 : 1;
            if ($_SESSION['login_attempts'] >= 5) {
                $_SESSION['lockout_time'] = time() + (15 * 60); // 15 mins
                header("Location: ../auth/login.php?error=Account locked for 15 minutes due to too many failed attempts.");
                exit();
            }
            header("Location: ../auth/login.php?error=Invalid Credentials");
            exit();
        }
    }
} else {
    header("Location: ../auth/login.php");
    exit();
}
?>