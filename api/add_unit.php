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
$connector_type = $_POST['connector_type'] ?? $data->connector_type ?? '';
$power_output = $_POST['power_output'] ?? $data->power_output ?? '';
$unit_rate = $_POST['unit_rate'] ?? $data->unit_rate ?? '';
$unit_status = $_POST['unit_status'] ?? $data->unit_status ?? '';

if (empty($station_id) || empty($connector_type) || empty($unit_status)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit();
}

$station_id = mysqli_real_escape_string($conn, $station_id);
$connector_type = mysqli_real_escape_string($conn, $connector_type);
$power_output = mysqli_real_escape_string($conn, $power_output);
$unit_rate = mysqli_real_escape_string($conn, $unit_rate);
$unit_status = mysqli_real_escape_string($conn, $unit_status);

$sql = "INSERT INTO CHARGER_UNIT (STATION_ID, CONNECTOR_TYPE, POWER_OUTPUT, UNIT_RATE, UNIT_STATUS) 
        VALUES ('$station_id', '$connector_type', '$power_output', '$unit_rate', '$unit_status')";

if (mysqli_query($conn, $sql)) {
    http_response_code(201);
    echo json_encode(["status" => "success", "message" => "Unit added successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Error adding unit: " . mysqli_error($conn)]);
}
?>
