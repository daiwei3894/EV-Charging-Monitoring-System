<?php
include_once 'core_headers.php';
include_once '../db/db_conn.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Only GET method is allowed"]);
    exit();
}

// Get counts for dashboard
$analytics = [
    'total_vehicles' => 0,
    'total_stations' => 0,
    'total_units' => 0,
    'open_issues' => 0
];

$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM VEHICLE");
if ($row = mysqli_fetch_assoc($res)) $analytics['total_vehicles'] = $row['c'];

$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM STATION");
if ($row = mysqli_fetch_assoc($res)) $analytics['total_stations'] = $row['c'];

$res = mysqli_query($conn, "SELECT COUNT(*) as c FROM CHARGER_UNIT");
if ($row = mysqli_fetch_assoc($res)) $analytics['total_units'] = $row['c'];

$res = mysqli_query($conn, "SELECT COUNT(i.ISSUE_ID) as c FROM ISSUE i LEFT JOIN MAINTENANCE_LOG m ON i.ISSUE_ID = m.ISSUE_ID WHERE m.STATUS != 'Resolved' OR m.STATUS IS NULL");
if ($res && $row = mysqli_fetch_assoc($res)) {
    $analytics['open_issues'] = $row['c'];
} else {
    // Fallback if MAINTENANCE_LOG join fails
    $res2 = mysqli_query($conn, "SELECT COUNT(*) as c FROM ISSUE");
    if ($res2 && $row2 = mysqli_fetch_assoc($res2)) $analytics['open_issues'] = $row2['c'];
}

http_response_code(200);
echo json_encode(["status" => "success", "data" => $analytics]);
?>
