<?php
session_start();
include "db_conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize data
    $station_id   = mysqli_real_escape_string($conn, $_POST['station_id']);
    
    $hardware_profile = $_POST['hardware_profile'];
    $hardware = explode('|', $hardware_profile);
    
    $connector    = mysqli_real_escape_string($conn, $hardware[0]);
    $power_output = mysqli_real_escape_string($conn, $hardware[1]);
    $unit_rate    = mysqli_real_escape_string($conn, $hardware[2]);
    
    $unit_status  = mysqli_real_escape_string($conn, $_POST['unit_status']);

    $sql = "INSERT INTO CHARGER_UNIT (STATION_ID, CONNECTOR_TYPE, POWER_OUTPUT, UNIT_RATE, UNIT_STATUS) 
            VALUES ('$station_id', '$connector', '$power_output', '$unit_rate', '$unit_status')";

    if (mysqli_query($conn, $sql)) {
        header("Location: ../admin/manage_units.php?station_id=$station_id&msg=Unit added");
        exit();
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>