<?php
session_start();
include "db_conn.php";

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'operator'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['issue_id']) && isset($_POST['status'])) {
    $issue_id = mysqli_real_escape_string($conn, $_POST['issue_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $current_date = date('Y-m-d H:i:s');
    
    // Validate status
    if (!in_array($status, ['Pending', 'In Progress', 'Resolved', 'Deleted'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid status']);
        exit();
    }
    
    // Check if a maintenance log already exists for this issue
    $check_sql = "SELECT MAINT_ID FROM MAINTENANCE_LOG WHERE ISSUE_ID = '$issue_id'";
    $check_res = mysqli_query($conn, $check_sql);
    
    $res_date_val = ($status === 'Resolved' || $status === 'Deleted') ? "'$current_date'" : "NULL";
    
    if (mysqli_num_rows($check_res) > 0) {
        $sql = "UPDATE MAINTENANCE_LOG SET STATUS = '$status', RESOLUTION_DATE = $res_date_val WHERE ISSUE_ID = '$issue_id'";
    } else {
        $sql = "INSERT INTO MAINTENANCE_LOG (ISSUE_ID, STATUS, RESOLUTION_DATE, FEEDBACK) VALUES ('$issue_id', '$status', $res_date_val, 'Status updated by operator')";
    }
    
    // If resolved or deleted, update the unit status back to Available
    if ($status === 'Resolved' || $status === 'Deleted') {
        $unit_sql = "SELECT UNIT_ID FROM ISSUE WHERE ISSUE_ID = '$issue_id'";
        $unit_res = mysqli_query($conn, $unit_sql);
        if ($unit_row = mysqli_fetch_assoc($unit_res)) {
            $unit_id = $unit_row['UNIT_ID'];
            mysqli_query($conn, "UPDATE CHARGER_UNIT SET UNIT_STATUS = 'Available' WHERE UNIT_ID = '$unit_id'");
        }
    }
    
    if (mysqli_query($conn, $sql)) {
        $response_date = ($status === 'Resolved' || $status === 'Deleted') ? date('d M Y', strtotime($current_date)) : '-';
        echo json_encode(['success' => true, 'resolution_date' => $response_date]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>
