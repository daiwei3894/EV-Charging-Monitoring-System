<?php
include_once 'core_headers.php';
include_once '../db/db_conn.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Only POST method is allowed"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"));

$plate_no = $_POST['plate_no'] ?? $data->plate_no ?? '';
$station_id = $_POST['station_id'] ?? $data->station_id ?? '';
$unit_id = $_POST['unit_id'] ?? $data->unit_id ?? '';
$start_time = $_POST['start_time'] ?? $data->start_time ?? '';
$end_time = $_POST['end_time'] ?? $data->end_time ?? '';
$kwh = $_POST['kwh'] ?? $data->kwh ?? '';
$rate = $_POST['rate'] ?? $data->rate ?? '';

if (empty($plate_no) || empty($station_id) || empty($unit_id) || empty($start_time) || empty($end_time) || $kwh === '' || $rate === '') {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit();
}

$plate_no = mysqli_real_escape_string($conn, $plate_no);
$station_id = mysqli_real_escape_string($conn, $station_id);
$unit_id = mysqli_real_escape_string($conn, $unit_id);
$start_time = mysqli_real_escape_string($conn, $start_time);
$end_time = mysqli_real_escape_string($conn, $end_time);
$kwh = mysqli_real_escape_string($conn, $kwh);
$rate = mysqli_real_escape_string($conn, $rate);

// Validate if plate number exists
$plate_check = mysqli_query($conn, "SELECT PLATE_NO FROM VEHICLE WHERE PLATE_NO = '$plate_no'");
if (mysqli_num_rows($plate_check) == 0) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid Vehicle. The plate number does not exist."]);
    exit();
}

// Validate time logic
$start_ts = strtotime($start_time);
$end_ts = strtotime($end_time);

if ($end_ts <= $start_ts) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid time range. End time must be after start time."]);
    exit();
}
if (($end_ts - $start_ts) > 43200) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid time range. Session duration cannot exceed 12 hours."]);
    exit();
}

// [OPTIMIZATION 1]: Check Unit Status
$unit_check = mysqli_query($conn, "SELECT UNIT_STATUS FROM CHARGER_UNIT WHERE UNIT_ID = '$unit_id'");
if ($unit_check && $unit_row = mysqli_fetch_assoc($unit_check)) {
    if ($unit_row['UNIT_STATUS'] === 'Maintenance') {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Unit is under maintenance. Cannot record session."]);
        exit();
    }
}

// [OPTIMIZATION 2]: Check Time Overlap
$overlap_query = "SELECT COUNT(1) AS cnt FROM CHARGING_SESSION WHERE UNIT_ID = '$unit_id' AND START_TIME < '$end_time' AND END_TIME > '$start_time'";
$overlap_res = mysqli_query($conn, $overlap_query);
if ($overlap_res && $overlap_row = mysqli_fetch_assoc($overlap_res)) {
    if ($overlap_row['cnt'] > 0) {
        http_response_code(409); // Conflict
        echo json_encode(["status" => "error", "message" => "Time overlap. Another session exists for this unit during the specified time."]);
        exit();
    }
}

$total_fee = $kwh * $rate;

$sql_session = "INSERT INTO CHARGING_SESSION (START_TIME, END_TIME, UNIT_ID, STATION_ID, PLATE_NO) 
                VALUES ('$start_time', '$end_time', '$unit_id', '$station_id', '$plate_no')";

if (mysqli_query($conn, $sql_session)) {
    $session_id = mysqli_insert_id($conn);
    
    $sql_log = "INSERT INTO ENERGY_LOG (KWH_CONSUMED, COST_PER_KWH, TOTAL_FEE, SESSION_ID) 
                VALUES ('$kwh', '$rate', '$total_fee', '$session_id')";
    
    if (mysqli_query($conn, $sql_log)) {
        http_response_code(201);
        echo json_encode(["status" => "success", "message" => "Session and Energy Log recorded successfully", "session_id" => $session_id]);
    } else {
        // Rollback session if log fails could be done here, but keeping it simple as per original logic
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Error saving Energy Log: " . mysqli_error($conn)]);
    }
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Error saving Session: " . mysqli_error($conn)]);
}
?>
