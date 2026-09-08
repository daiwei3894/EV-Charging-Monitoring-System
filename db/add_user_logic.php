<?php
session_start();
include "db_conn.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    // Assuming USER_ID is AUTO_INCREMENT. If not, logic for generating USER_ID goes here.
    // Let's check how many users are there and generate an ID if not auto increment.
    // For safety, assuming it's AUTO_INCREMENT or we just omit USER_ID to let DB handle it.
    
    $sql = "INSERT INTO USER (NAME, EMAIL, PASSWORD, ROLE) VALUES ('$name', '$email', '$password', '$role')";

    if (mysqli_query($conn, $sql)) {
        header("Location: ../admin/manage_users.php?msg=User added successfully");
    } else {
        header("Location: ../admin/manage_users.php?error=Failed to add user");
    }
} else {
    header("Location: ../admin/manage_users.php");
}
?>
