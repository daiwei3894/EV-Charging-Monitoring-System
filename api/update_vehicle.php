<?php
include_once 'core_headers.php';
include_once '../db/db_conn.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Only POST or PUT method is allowed"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"));

$old_plate = $_POST['old_plate_no'] ?? $data->old_plate_no ?? '';
$plate = $_POST['plate_no'] ?? $data->plate_no ?? '';
$brand = $_POST['brand'] ?? $data->brand ?? '';
$model = $_POST['model'] ?? $data->model ?? '';
$battery = $_POST['battery_capacity'] ?? $data->battery_capacity ?? '';

if (empty($old_plate) || empty($plate) || empty($brand) || empty($model) || empty($battery)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit();
}

$old_plate = mysqli_real_escape_string($conn, $old_plate);
$plate = mysqli_real_escape_string($conn, $plate);
$brand = mysqli_real_escape_string($conn, $brand);
$model = mysqli_real_escape_string($conn, $model);
$battery = mysqli_real_escape_string($conn, $battery);

if ($plate !== $old_plate) {
    $check_res = mysqli_query($conn, "SELECT PLATE_NO FROM VEHICLE WHERE PLATE_NO = '$plate'");
    if(mysqli_num_rows($check_res) > 0) {
        http_response_code(409);
        echo json_encode(["status" => "error", "message" => "New plate number already exists"]);
        exit();
    }
}

$sql = "UPDATE VEHICLE SET PLATE_NO='$plate', BRAND='$brand', MODEL='$model', BATTERY_CAPACITY='$battery' WHERE PLATE_NO='$old_plate'";

if(mysqli_query($conn, $sql)) {
    http_response_code(200);
    echo json_encode(["status" => "success", "message" => "Vehicle updated successfully"]);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Database error: " . mysqli_error($conn)]);
}
?>
