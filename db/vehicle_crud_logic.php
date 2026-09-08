<?php
session_start();
include "db_conn.php";

$action = $_GET['action'] ?? '';

if ($action == 'create') {
    $plate   = mysqli_real_escape_string($conn, $_POST['plate_no']);
    $brand   = mysqli_real_escape_string($conn, $_POST['brand']);
    $model   = mysqli_real_escape_string($conn, $_POST['model']);
    $battery = mysqli_real_escape_string($conn, $_POST['battery_capacity']);

    // Check for duplicate plate
    $check_res = mysqli_query($conn, "SELECT PLATE_NO FROM VEHICLE WHERE PLATE_NO = '$plate'");
    if(mysqli_num_rows($check_res) > 0) {
        header("Location: ../admin/manage_vehicles.php?error=Plate number already exists");
        exit();
    }

    $sql = "INSERT INTO VEHICLE (PLATE_NO, BRAND, MODEL, BATTERY_CAPACITY) 
            VALUES ('$plate', '$brand', '$model', '$battery')";
    
    if(mysqli_query($conn, $sql)) header("Location: ../admin/manage_vehicles.php?msg=Registered");
}

elseif ($action == 'update') {
    $old_plate = mysqli_real_escape_string($conn, $_POST['old_plate_no']);
    $plate     = mysqli_real_escape_string($conn, $_POST['plate_no']);
    $brand     = mysqli_real_escape_string($conn, $_POST['brand']);
    $model     = mysqli_real_escape_string($conn, $_POST['model']);
    $battery   = mysqli_real_escape_string($conn, $_POST['battery_capacity']);

    if ($plate !== $old_plate) {
        // Check for duplicate plate if it changed
        $check_res = mysqli_query($conn, "SELECT PLATE_NO FROM VEHICLE WHERE PLATE_NO = '$plate'");
        if(mysqli_num_rows($check_res) > 0) {
            header("Location: ../admin/manage_vehicles.php?error=Plate number already exists");
            exit();
        }
    }

    $sql = "UPDATE VEHICLE SET PLATE_NO='$plate', BRAND='$brand', MODEL='$model', 
            BATTERY_CAPACITY='$battery' WHERE PLATE_NO='$old_plate'";
    
    if(mysqli_query($conn, $sql)) header("Location: ../admin/manage_vehicles.php?msg=Updated");
}

elseif ($action == 'delete') {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $sql = "DELETE FROM VEHICLE WHERE PLATE_NO = '$id'";
    
    if(mysqli_query($conn, $sql)) header("Location: ../admin/manage_vehicles.php?msg=Removed");
    else header("Location: ../admin/manage_vehicles.php?msg=Error: Linked to active sessions");
}
?>