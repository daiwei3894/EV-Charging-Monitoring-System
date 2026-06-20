<?php 
// 1. Start the session
session_start();

// 2. Include the database connection
// Since this file is already in 'db/', we just call 'db_conn.php' directly
include "db_conn.php";

if (isset($_POST['username']) && isset($_POST['password'])) {

    // 3. Sanitize inputs
    $uname = mysqli_real_escape_string($conn, $_POST['username']);
    $pass  = $_POST['password']; 
    $role  = mysqli_real_escape_string($conn, $_POST['role']);

    if (empty($uname) || empty($pass) || empty($role)) {
        // PATH FIX: Step out of db/ then into auth/
        header("Location: ../auth/login.php?error=All fields are required");
        exit();
    } else {
        
        // 4. Query the USER table
        $sql = "SELECT * FROM USER WHERE (EMAIL='$uname' OR USER_ID='$uname') 
                AND PASSWORD='$pass' AND ROLE='$role'";
        
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);

            // 5. Set Session Variables
            $_SESSION['user_id'] = $row['USER_ID'];
            $_SESSION['name']    = $row['NAME'];
            $_SESSION['role']    = $row['ROLE'];

            // 6. REDIRECTION LOGIC (Path Fixes for subfolders)
            switch ($row['ROLE']) {
                case 'admin':
                    // From db/ -> up to root -> into admin/
                    header("Location: ../admin/admin_dashboard.php");
                    break;
                case 'operator':
                    header("Location: ../admin/admin_dashboard.php");
                    break;
                case 'management':
                    header("Location: ../management/management_report.php");
                    break;
                default:
                    header("Location: ../auth/login.php?error=Role not recognized");
                    break;
            }
            exit();

        } else {
            // PATH FIX: Return to login inside auth folder
            header("Location: ../auth/login.php?error=Invalid Credentials or Role");
            exit();
        }
    }
} else {
    header("Location: ../auth/login.php");
    exit();
}
?>