<?php
include_once 'core_headers.php';
include_once '../db/db_conn.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Only POST method is allowed"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"));
$location = $_POST['location'] ?? $data->location ?? '';
$status = $_POST['status'] ?? $data->status ?? '';
$latitude = $_POST['latitude'] ?? $data->latitude ?? '';
$longitude = $_POST['longitude'] ?? $data->longitude ?? '';

if (empty($location) || empty($status)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Location and Status are required"]);
    exit();
}

$location = mysqli_real_escape_string($conn, $location);
$status = mysqli_real_escape_string($conn, $status);
$latitude = mysqli_real_escape_string($conn, $latitude);
$longitude = mysqli_real_escape_string($conn, $longitude);

// Use ACTIVE_STATUS as per the web logic
$sql = "INSERT INTO STATION (LOCATION, ACTIVE_STATUS, LATITUDE, LONGITUDE) VALUES ('$location', '$status', '$latitude', '$longitude')";

if (mysqli_query($conn, $sql)) {
    http_response_code(201);
    echo json_encode(["status" => "success", "message" => "Station added successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Error adding station: " . mysqli_error($conn)]);
}
?>
