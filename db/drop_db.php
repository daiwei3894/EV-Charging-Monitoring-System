<?php
session_start();
include "db_conn.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Unauthorized access");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $drop_tables = isset($_POST['drop_tables']) ? $_POST['drop_tables'] : [];
    
    if (empty($drop_tables)) {
        header("Location: ../admin/backup_restore.php?error=No tables selected to drop");
        exit();
    }
    
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0;");
    
    $success = true;
    foreach ($drop_tables as $table) {
        $table = mysqli_real_escape_string($conn, $table);
        if (!mysqli_query($conn, "DROP TABLE IF EXISTS `$table`")) {
            $success = false;
        }
    }
    
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");
    
    if ($success) {
        header("Location: ../admin/backup_restore.php?msg=Selected tables dropped successfully");
    } else {
        header("Location: ../admin/backup_restore.php?error=Error dropping some tables");
    }
    exit();
} else {
    header("Location: ../admin/backup_restore.php");
    exit();
}
?>
