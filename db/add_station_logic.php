<?php
session_start();
// Since this file is already in the db/ folder, the include path is fine
include "db_conn.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $location  = mysqli_real_escape_string($conn, $_POST['location']);
    $status    = mysqli_real_escape_string($conn, $_POST['status']);
    $latitude  = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($conn, $_POST['longitude']);

    $sql = "INSERT INTO STATION (LOCATION, ACTIVE_STATUS, LATITUDE, LONGITUDE) 
            VALUES ('$location', '$status', '$latitude', '$longitude')";

    if (mysqli_query($conn, $sql)) {
        // PATH FIX: Go up one level to root, then into the admin folder
        header("Location: ../admin/manage_stations.php?success=Station added");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    // Safety redirect if someone tries to access this file directly
    header("Location: ../admin/manage_stations.php");
    exit();
}
?>