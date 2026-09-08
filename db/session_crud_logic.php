<?php
session_start();
include "db_conn.php";

// Check if an action is specified in the URL
$action = $_GET['action'] ?? '';

if ($action == 'create') {
    // 1. Capture and Sanitize Inputs
    $plate_no    = mysqli_real_escape_string($conn, $_POST['plate_no']);
    $station_id  = mysqli_real_escape_string($conn, $_POST['station_id']);
    $unit_id     = mysqli_real_escape_string($conn, $_POST['unit_id']);
    $start_time  = mysqli_real_escape_string($conn, $_POST['start_time']);
    $end_time    = mysqli_real_escape_string($conn, $_POST['end_time']);
    $kwh         = mysqli_real_escape_string($conn, $_POST['kwh']);
    $rate        = mysqli_real_escape_string($conn, $_POST['rate']);
    
    // Validate if plate number exists
    $plate_check = mysqli_query($conn, "SELECT PLATE_NO FROM VEHICLE WHERE PLATE_NO = '$plate_no'");
    if (mysqli_num_rows($plate_check) == 0) {
        header("Location: ../admin/manage_sessions.php?error=Invalid Vehicle. The plate number does not exist.");
        exit();
    }
    
    // Validate time logic: end time must be after start time and not exceed 24 hours
    $start_ts = strtotime($start_time);
    $end_ts = strtotime($end_time);

    if ($end_ts <= $start_ts) {
        header("Location: ../admin/manage_sessions.php?error=Invalid time range. End time must be after start time.");
        exit();
    }

    if (($end_ts - $start_ts) > 43200) {
        header("Location: ../admin/manage_sessions.php?error=Invalid time range. Session duration cannot exceed 12 hours.");
        exit();
    }

    // Calculate Total Fee (Math is done here to ensure accuracy)
    $total_fee   = $kwh * $rate;

    // 2. Insert into CHARGING_SESSION table (Database trigger handles ENERGY_LOG)
    $sql_session = "INSERT INTO CHARGING_SESSION (START_TIME, END_TIME, UNIT_ID, STATION_ID, PLATE_NO) 
                    VALUES ('$start_time', '$end_time', '$unit_id', '$station_id', '$plate_no')";

    if (mysqli_query($conn, $sql_session)) {
        // Success! Send user back to the management page
        header("Location: ../admin/manage_sessions.php?msg=Session and Energy Log recorded successfully");
        exit();
    } else {
        echo "Error saving Session: " . mysqli_error($conn);
    }
}

elseif ($action == 'delete') {
    $session_id = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. Delete the Energy Log first (Child record)
    // We do this first to avoid Foreign Key Constraint errors
    $sql_del_log = "DELETE FROM ENERGY_LOG WHERE SESSION_ID = '$session_id'";
    
    if (mysqli_query($conn, $sql_del_log)) {
        // 2. Delete the Session record (Parent record)
        $sql_del_session = "DELETE FROM CHARGING_SESSION WHERE SESSION_ID = '$session_id'";
        
        if (mysqli_query($conn, $sql_del_session)) {
            header("Location: ../admin/manage_sessions.php?msg=Session deleted successfully");
            exit();
        }
    }
    
    echo "Error deleting record: " . mysqli_error($conn);
}
?>