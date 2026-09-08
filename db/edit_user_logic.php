<?php
session_start();
include "db_conn.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    
    // Check if password is provided
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql = "UPDATE USER SET NAME='$name', EMAIL='$email', ROLE='$role', PASSWORD='$password' WHERE USER_ID='$user_id'";
    } else {
        $sql = "UPDATE USER SET NAME='$name', EMAIL='$email', ROLE='$role' WHERE USER_ID='$user_id'";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: ../admin/manage_users.php?msg=User updated successfully");
    } else {
        header("Location: ../admin/manage_users.php?error=Failed to update user");
    }
} else {
    header("Location: ../admin/manage_users.php");
}
?>
