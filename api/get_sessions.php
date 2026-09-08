<?php
include_once 'core_headers.php';
include_once '../db/db_conn.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Only GET method is allowed"]);
    exit();
}

// Corrected table name to CHARGING_SESSION
$sql = "SELECT * FROM CHARGING_SESSION";
$result = mysqli_query($conn, $sql);

$sessions = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        array_push($sessions, $row);
    }
    http_response_code(200);
    echo json_encode(["status" => "success", "data" => $sessions]);
} else {
    http_response_code(200);
    echo json_encode(["status" => "success", "message" => "No sessions found", "data" => []]);
}
?>
