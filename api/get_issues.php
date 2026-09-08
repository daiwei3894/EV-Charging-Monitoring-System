<?php
include_once 'core_headers.php';
include_once '../db/db_conn.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Only GET method is allowed"]);
    exit();
}

$sql = "SELECT i.*, IFNULL(m.STATUS, 'Open') as STATUS FROM ISSUE i LEFT JOIN MAINTENANCE_LOG m ON i.ISSUE_ID = m.ISSUE_ID ORDER BY i.FAULT_DATE DESC, i.FAULT_TIME DESC";
$result = mysqli_query($conn, $sql);

$issues = [];
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        array_push($issues, $row);
    }
    http_response_code(200);
    echo json_encode(["status" => "success", "data" => $issues]);
} else {
    http_response_code(200);
    echo json_encode(["status" => "success", "message" => "No issues found", "data" => []]);
}
?>
