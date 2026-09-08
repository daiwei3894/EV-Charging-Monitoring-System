<?php
include_once 'core_headers.php';
include_once '../db/db_conn.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Only POST or DELETE method is allowed"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"));
$session_id = $_POST['session_id'] ?? $data->session_id ?? '';

if (empty($session_id)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing required field: session_id"]);
    exit();
}

$session_id = mysqli_real_escape_string($conn, $session_id);

// Delete the Energy Log first (Child record) to avoid Foreign Key Constraint errors
$sql_del_log = "DELETE FROM ENERGY_LOG WHERE SESSION_ID = '$session_id'";

if (mysqli_query($conn, $sql_del_log)) {
    // Delete the Session record (Parent record)
    $sql_del_session = "DELETE FROM CHARGING_SESSION WHERE SESSION_ID = '$session_id'";
    
    if (mysqli_query($conn, $sql_del_session)) {
        if (mysqli_affected_rows($conn) > 0) {
            http_response_code(200);
            echo json_encode(["status" => "success", "message" => "Session and associated energy log deleted successfully"]);
        } else {
            http_response_code(404);
            echo json_encode(["status" => "error", "message" => "Session not found"]);
        }
    } else {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Error deleting session: " . mysqli_error($conn)]);
    }
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Error deleting energy log: " . mysqli_error($conn)]);
}
?>
