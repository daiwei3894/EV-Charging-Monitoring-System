<?php
include_once 'core_headers.php';
include_once '../db/db_conn.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Only POST or PUT method is allowed"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"));

$issue_id = $_POST['issue_id'] ?? $data->issue_id ?? '';
$status = $_POST['status'] ?? $data->status ?? '';
$unit_id = $_POST['unit_id'] ?? $data->unit_id ?? '';

if (empty($issue_id) || empty($status)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing required fields (issue_id, status)"]);
    exit();
}

$issue_id = mysqli_real_escape_string($conn, $issue_id);
$status = mysqli_real_escape_string($conn, $status);

$check = mysqli_query($conn, "SELECT * FROM MAINTENANCE_LOG WHERE ISSUE_ID='$issue_id'");
if (mysqli_num_rows($check) > 0) {
    $sql = "UPDATE MAINTENANCE_LOG SET STATUS='$status', FEEDBACK='Resolved via mobile app' WHERE ISSUE_ID='$issue_id'";
} else {
    $sql = "INSERT INTO MAINTENANCE_LOG (ISSUE_ID, STATUS, FEEDBACK, MAINTENANCE_DATE) VALUES ('$issue_id', '$status', 'Resolved via mobile app', CURDATE())";
}
if(mysqli_query($conn, $sql)) {
    // If resolved, optionally set unit back to available
    if (strtolower($status) === 'resolved' && !empty($unit_id)) {
        $unit_id = mysqli_real_escape_string($conn, $unit_id);
        mysqli_query($conn, "UPDATE CHARGER_UNIT SET UNIT_STATUS = 'Available' WHERE UNIT_ID = '$unit_id'");
    }
    
    http_response_code(200);
    echo json_encode(["status" => "success", "message" => "Issue updated successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Database error: " . mysqli_error($conn)]);
}
?>
