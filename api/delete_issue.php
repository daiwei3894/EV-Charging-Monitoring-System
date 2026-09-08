<?php
include_once 'core_headers.php';
include_once '../db/db_conn.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Only POST or DELETE method is allowed"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"));
$issue_id = $_POST['issue_id'] ?? $data->issue_id ?? '';

if (empty($issue_id)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing required field: issue_id"]);
    exit();
}

$issue_id = mysqli_real_escape_string($conn, $issue_id);
$sql = "DELETE FROM ISSUE WHERE ISSUE_ID = '$issue_id'";

if(mysqli_query($conn, $sql)) {
    if (mysqli_affected_rows($conn) > 0) {
        http_response_code(200);
        echo json_encode(["status" => "success", "message" => "Issue deleted successfully"]);
    } else {
        http_response_code(404);
        echo json_encode(["status" => "error", "message" => "Issue not found"]);
    }
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Error deleting issue: " . mysqli_error($conn)]);
}
?>
