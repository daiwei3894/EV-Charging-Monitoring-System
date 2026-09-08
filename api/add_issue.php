<?php
include_once 'core_headers.php';
include_once '../db/db_conn.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Only POST method is allowed"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"));

$station_id = $_POST['station_id'] ?? $data->station_id ?? '';
$unit_id = $_POST['unit_id'] ?? $data->unit_id ?? '';
$issue_desc = $_POST['issue_desc'] ?? $data->issue_desc ?? '';
$priority = $_POST['priority'] ?? $data->priority ?? '';
$op_note = $_POST['operator_note'] ?? $data->operator_note ?? '';
$operator_id = $_POST['operator_id'] ?? $data->operator_id ?? '';

if (empty($station_id) || empty($unit_id) || empty($issue_desc) || empty($operator_id)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit();
}

$station_id = mysqli_real_escape_string($conn, $station_id);
$unit_id = mysqli_real_escape_string($conn, $unit_id);
$issue_desc = mysqli_real_escape_string($conn, $issue_desc);
$priority = mysqli_real_escape_string($conn, $priority);
$op_note = mysqli_real_escape_string($conn, $op_note);
$operator_id = mysqli_real_escape_string($conn, $operator_id);

$fault_date = date("Y-m-d");
$fault_time = date("H:i:s");

$sql = "INSERT INTO ISSUE (ISSUE_DESC, OPERATOR_NOTE, UNIT_ID, STATION_ID, PRIORITY, FAULT_DATE, FAULT_TIME, OPERATOR_ID) 
        VALUES ('$issue_desc', '$op_note', '$unit_id', '$station_id', '$priority', '$fault_date', '$fault_time', '$operator_id')";

if (mysqli_query($conn, $sql)) {
    mysqli_query($conn, "UPDATE CHARGER_UNIT SET UNIT_STATUS = 'Unavailable' WHERE UNIT_ID = '$unit_id'");
    
    http_response_code(201);
    echo json_encode(["status" => "success", "message" => "Issue reported successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Database error: " . mysqli_error($conn)]);
}
?>
