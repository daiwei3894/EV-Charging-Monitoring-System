<?php
session_start();
// Path fix: Since this file is already in the db/ folder, remove the 'db/' prefix
include "db_conn.php";

// 1. Security Check: Step out to root, then into auth/ folder
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php?error=Unauthorized access");
    exit();
}

// 2. Check if the ID is provided in the URL
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // 3. Execute Delete Query
    $sql = "DELETE FROM STATION WHERE STATION_ID = '$id'";

    if (mysqli_query($conn, $sql)) {
        // PATH FIX: Step out of db/ and into admin/ folder
        header("Location: ../admin/manage_stations.php?msg=Station deleted successfully");
        exit();
    } else {
        // Handle potential Foreign Key constraints (e.g., if chargers are still linked)
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    // PATH FIX: Step out of db/ and into admin/ folder
    header("Location: ../admin/manage_stations.php");
    exit();
}
?>