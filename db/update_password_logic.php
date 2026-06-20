<?php
session_start();
// Path fix: Since this file is already in 'db/', we just call it directly
include "db_conn.php";

if (isset($_POST['new_password']) && isset($_POST['confirm_password'])) {
    
    $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
    $token = mysqli_real_escape_string($conn, $_POST['token']);
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    // 1. Check if passwords match
    if ($new_pass !== $confirm_pass) {
        // PATH FIX: Go up and into the auth folder
        header("Location: ../auth/reset_password.php?token=$token&error=Passwords do not match");
        exit();
    }

    // 2. Update the USER table
    // Note for BITU 3973: Using plain text for now, but password_hash() is for production.
    $update_query = "UPDATE USER SET PASSWORD = '$new_pass' WHERE USER_ID = '$user_id'";
    
    if (mysqli_query($conn, $update_query)) {
        
        // 3. SUCCESS! Delete the used token
        mysqli_query($conn, "DELETE FROM PASSWORD_RESET WHERE TOKEN = '$token'");

        // 4. PATH FIX: Redirect to login inside auth/ with success message
        header("Location: ../auth/login.php?error=Password updated successfully. Please login.");
        exit();
        
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
} else {
    // PATH FIX: Go back to login
    header("Location: ../auth/login.php");
    exit();
}
?>