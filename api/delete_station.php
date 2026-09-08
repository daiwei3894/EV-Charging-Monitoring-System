<?php
include_once 'core_headers.php';
include_once '../db/db_conn.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Only POST or DELETE method is allowed"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"));
$station_id = $_POST['station_id'] ?? $data->station_id ?? '';

if (empty($station_id)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing required field: station_id"]);
    exit();
}

$station_id = mysqli_real_escape_string($conn, $station_id);

// First delete all associated charger units
mysqli_query($conn, "DELETE FROM CHARGER_UNIT WHERE STATION_ID = '$station_id'");

$sql = "DELETE FROM STATION WHERE STATION_ID = '$station_id'";

if(mysqli_query($conn, $sql)) {
    if (mysqli_affected_rows($conn) > 0) {
        http_response_code(200);
        echo json_encode(["status" => "success", "message" => "Station deleted successfully"]);
    } else {
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "Station not found"]);
    }
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Error deleting station: " . mysqli_error($conn)]);
}
?>
