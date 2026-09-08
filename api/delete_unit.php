<?php
include_once 'core_headers.php';
include_once '../db/db_conn.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Only POST or DELETE method is allowed"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"));
$unit_id = $_POST['unit_id'] ?? $data->unit_id ?? '';

if (empty($unit_id)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing required field: unit_id"]);
    exit();
}

$unit_id = mysqli_real_escape_string($conn, $unit_id);
$sql = "DELETE FROM CHARGER_UNIT WHERE UNIT_ID = '$unit_id'";

if(mysqli_query($conn, $sql)) {
    if (mysqli_affected_rows($conn) > 0) {
        http_response_code(200);
        echo json_encode(["status" => "success", "message" => "Unit deleted successfully"]);
    } else {
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "Unit not found"]);
    }
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Error deleting unit: " . mysqli_error($conn)]);
}
?>
