<?php
session_start();
include "db_conn.php";

$action = $_GET['action'] ?? '';

if ($action == 'create') {
    $plate   = mysqli_real_escape_string($conn, $_POST['plate_no']);
    $brand   = mysqli_real_escape_string($conn, $_POST['brand']);
    $model   = mysqli_real_escape_string($conn, $_POST['model']);
    $battery = mysqli_real_escape_string($conn, $_POST['battery_capacity']);
    $driver  = mysqli_real_escape_string($conn, $_POST['driver_name']);
    $contact = mysqli_real_escape_string($conn, $_POST['driver_contact']);

    $sql = "INSERT INTO VEHICLE (PLATE_NO, BRAND, MODEL, BATTERY_CAPACITY, DRIVER_NAME, DRIVER_CONTACT) 
            VALUES ('$plate', '$brand', '$model', '$battery', '$driver', '$contact')";
    
    if(mysqli_query($conn, $sql)) header("Location: ../admin/manage_vehicles.php?msg=Registered");
}

elseif ($action == 'update') {
    $old_plate = mysqli_real_escape_string($conn, $_POST['old_plate_no']);
    $plate     = mysqli_real_escape_string($conn, $_POST['plate_no']);
    $brand     = mysqli_real_escape_string($conn, $_POST['brand']);
    $model     = mysqli_real_escape_string($conn, $_POST['model']);
    $battery   = mysqli_real_escape_string($conn, $_POST['battery_capacity']);
    $driver    = mysqli_real_escape_string($conn, $_POST['driver_name']);
    $contact   = mysqli_real_escape_string($conn, $_POST['driver_contact']);

    $sql = "UPDATE VEHICLE SET PLATE_NO='$plate', BRAND='$brand', MODEL='$model', 
            BATTERY_CAPACITY='$battery', DRIVER_NAME='$driver', DRIVER_CONTACT='$contact' WHERE PLATE_NO='$old_plate'";
    
    if(mysqli_query($conn, $sql)) header("Location: ../admin/manage_vehicles.php?msg=Updated");
}

elseif ($action == 'delete') {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $sql = "DELETE FROM VEHICLE WHERE PLATE_NO = '$id'";
    
    if(mysqli_query($conn, $sql)) header("Location: ../admin/manage_vehicles.php?msg=Removed");
    else header("Location: ../admin/manage_vehicles.php?msg=Error: Linked to active sessions");
}
?>