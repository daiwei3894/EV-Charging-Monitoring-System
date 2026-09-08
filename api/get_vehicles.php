<?php
include_once 'core_headers.php';
include_once '../db/db_conn.php';

// Only allow GET requests for retrieving vehicles
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Only GET method is allowed"]);
    exit();
}

$sql = "SELECT * FROM VEHICLE";
$result = mysqli_query($conn, $sql);

$vehicles = [];

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        array_push($vehicles, $row);
    }
    
    http_response_code(200);
    echo json_encode([
        "status" => "success",
        "data" => $vehicles
    ]);
} else {
    http_response_code(200); // 200 OK because the request was successful, just empty data
    echo json_encode([
        "status" => "success",
        "message" => "No vehicles found",
        "data" => []
    ]);
}
?>
