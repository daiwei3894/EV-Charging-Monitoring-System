<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

include "../db/db_conn.php";

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Prevent admin from deleting themselves, optional but good practice
    if ($id == $_SESSION['user_id']) {
        header("Location: manage_users.php?error=Cannot delete your own account");
        exit();
    }
    
    $sql = "DELETE FROM USER WHERE USER_ID = '$id'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: manage_users.php?msg=User deleted successfully");
    } else {
        header("Location: manage_users.php?error=Failed to delete user");
    }
} else {
    header("Location: manage_users.php");
}
?>

