<?php
include_once 'core_headers.php';
include_once '../db/db_conn.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Only POST or DELETE method is allowed"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"));
$plate_no = $_POST['plate_no'] ?? $data->plate_no ?? '';

if (empty($plate_no)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing required field: plate_no"]);
    exit();
}

$plate_no = mysqli_real_escape_string($conn, $plate_no);
$sql = "DELETE FROM VEHICLE WHERE PLATE_NO = '$plate_no'";

if(mysqli_query($conn, $sql)) {
    if (mysqli_affected_rows($conn) > 0) {
        http_response_code(200);
        echo json_encode(["status" => "success", "message" => "Vehicle deleted successfully"]);
    } else {
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "Vehicle not found"]);
    }
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Error deleting vehicle. It may be linked to active sessions."]);
}
?>
