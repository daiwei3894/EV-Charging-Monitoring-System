<?php
session_start();
// Since this file is already in the db/ folder, this path is correct
include "db_conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id        = mysqli_real_escape_string($conn, $_POST['station_id']);
    $location  = mysqli_real_escape_string($conn, $_POST['location']);
    $status    = mysqli_real_escape_string($conn, $_POST['status']);
    $latitude  = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($conn, $_POST['longitude']);

    $sql = "UPDATE STATION SET 
            LOCATION = '$location', 
            ACTIVE_STATUS = '$status', 
            LATITUDE = '$latitude', 
            LONGITUDE = '$longitude' 
            WHERE STATION_ID = '$id'";

    if (mysqli_query($conn, $sql)) {
        // PATH FIX: Step out of db/ and into admin/ folder
        header("Location: ../admin/manage_stations.php?msg=Station updated successfully");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    // Safety redirect if accessed directly
    header("Location: ../admin/manage_stations.php");
    exit();
}
?>