<?php
session_start();
include "db_conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $unit_id      = mysqli_real_escape_string($conn, $_POST['unit_id']);
    $station_id   = mysqli_real_escape_string($conn, $_POST['station_id']);
    $charger_type = mysqli_real_escape_string($conn, $_POST['connector_type']);
    $power_output = mysqli_real_escape_string($conn, $_POST['power_output']);
    $unit_status  = mysqli_real_escape_string($conn, $_POST['unit_status']);

    $sql = "UPDATE CHARGER_UNIT SET 
            CHARGER_TYPE = '$connector_type', 
            POWER_OUTPUT = '$power_output', 
            UNIT_STATUS = '$unit_status' 
            WHERE UNIT_ID = '$unit_id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: ../admin/manage_units.php?station_id=$station_id&msg=Unit updated");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>