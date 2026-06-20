<?php
session_start();
include "db_conn.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Unauthorized access");
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["backup_file"])) {
    $file = $_FILES["backup_file"];
    
    // Check for errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        header("Location: ../admin/backup_restore.php?error=Upload failed with error code " . $file['error']);
        exit();
    }
    
    // Check file extension
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    if (strtolower($ext) !== 'sql') {
        header("Location: ../admin/backup_restore.php?error=Only .sql files are allowed");
        exit();
    }

    $sqlScript = file_get_contents($file['tmp_name']);
    
    if (empty($sqlScript)) {
        header("Location: ../admin/backup_restore.php?error=The uploaded file is empty");
        exit();
    }

    // Execute queries
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0;");
    
    if (mysqli_multi_query($conn, $sqlScript)) {
        do {
            if ($result = mysqli_store_result($conn)) {
                mysqli_free_result($result);
            }
        } while (mysqli_more_results($conn) && mysqli_next_result($conn));
        
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");
        header("Location: ../admin/backup_restore.php?msg=Database restored successfully!");
    } else {
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1;");
        header("Location: ../admin/backup_restore.php?error=Restore failed: " . urlencode(mysqli_error($conn)));
    }
    exit();
}
header("Location: ../admin/backup_restore.php");
?>
