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
$brand = $_POST['brand'] ?? $data->brand ?? '';
$model = $_POST['model'] ?? $data->model ?? '';
$battery = $_POST['battery_capacity'] ?? $data->battery_capacity ?? '';

if (empty($plate_no) || empty($brand) || empty($model) || empty($battery)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit();
}

$plate_no = mysqli_real_escape_string($conn, $plate_no);
$brand = mysqli_real_escape_string($conn, $brand);
$model = mysqli_real_escape_string($conn, $model);
$battery = mysqli_real_escape_string($conn, $battery);

// Check for duplicate plate
$check_res = mysqli_query($conn, "SELECT PLATE_NO FROM VEHICLE WHERE PLATE_NO = '$plate_no'");
if (mysqli_num_rows($check_res) > 0) {
    http_response_code(409); // Conflict
    echo json_encode(["status" => "error", "message" => "Plate number already exists"]);
    exit();
}

// Inserting without driver_name and driver_contact
$sql = "INSERT INTO VEHICLE (PLATE_NO, BRAND, MODEL, BATTERY_CAPACITY) 
        VALUES ('$plate_no', '$brand', '$model', '$battery')";

if (mysqli_query($conn, $sql)) {
    http_response_code(201);
    echo json_encode(["status" => "success", "message" => "Vehicle registered successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Database error: " . mysqli_error($conn)]);
}
?>
