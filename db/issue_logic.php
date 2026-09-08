<?php
session_start();
include "db_conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $station_id   = mysqli_real_escape_string($conn, $_POST['station_id']);
    $unit_id      = mysqli_real_escape_string($conn, $_POST['unit_id']);
    $issue_desc   = trim(mysqli_real_escape_string($conn, $_POST['issue_desc']));
    $priority     = mysqli_real_escape_string($conn, $_POST['priority']);
    $op_note      = mysqli_real_escape_string($conn, $_POST['operator_note']);
    
    if (empty($issue_desc)) {
        header("Location: ../admin/report_issue.php?error=Issue Title cannot be empty");
        exit();
    }
    
    // Automatic system data or user selected
    $fault_date   = isset($_POST['fault_date']) ? mysqli_real_escape_string($conn, $_POST['fault_date']) : date("Y-m-d");
    $fault_time   = isset($_POST['fault_time']) ? mysqli_real_escape_string($conn, $_POST['fault_time']) : date("H:i:s");
    $operator_id  = $_SESSION['user_id']; // Logged in operator

    $sql = "INSERT INTO ISSUE (ISSUE_DESC, OPERATOR_NOTE, UNIT_ID, STATION_ID, PRIORITY, FAULT_DATE, FAULT_TIME, OPERATOR_ID) 
            VALUES ('$issue_desc', '$op_note', '$unit_id', '$station_id', '$priority', '$fault_date', '$fault_time', '$operator_id')";

    if (mysqli_query($conn, $sql)) {
        // Set unit status to Maintenance so it can't be used for sessions
        mysqli_query($conn, "UPDATE CHARGER_UNIT SET UNIT_STATUS = 'Maintenance' WHERE UNIT_ID = '$unit_id'");
        
        header("Location: ../admin/report_issue.php?msg=Issue reported successfully");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
