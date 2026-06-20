<?php
session_start();
include "db_conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $plate_no    = mysqli_real_escape_string($conn, $_POST['plate_no']);
    $brand       = mysqli_real_escape_string($conn, $_POST['brand']);
    $model       = mysqli_real_escape_string($conn, $_POST['model']);
    $battery     = mysqli_real_escape_string($conn, $_POST['battery_capacity']);
    $contact     = mysqli_real_escape_string($conn, $_POST['owner_contact']);

    $sql = "INSERT INTO VEHICLE (PLATE_NO, BRAND, MODEL, BATTERY_CAPACITY, OWNER_CONTACT) 
            VALUES ('$plate_no', '$brand', '$model', '$battery', '$contact')";

    if (mysqli_query($conn, $sql)) {
        header("Location: ../admin/manage_vehicles.php?msg=Vehicle registered successfully");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>