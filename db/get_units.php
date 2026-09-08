<?php
session_start();
include "db_conn.php";

if (!isset($_SESSION['role'])) {
    echo json_encode([]);
    exit();
}

$station_id = isset($_GET['station_id']) ? mysqli_real_escape_string($conn, $_GET['station_id']) : '';

    if ($station_id !== '') {
        $sql = "SELECT UNIT_ID, CONNECTOR_TYPE, UNIT_RATE, POWER_OUTPUT FROM CHARGER_UNIT WHERE STATION_ID = '$station_id' AND UNIT_STATUS = 'Available'";
        $result = mysqli_query($conn, $sql);
        
        $units = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $units[] = [
                'id' => $row['UNIT_ID'],
                'type' => $row['CONNECTOR_TYPE'],
                'rate' => $row['UNIT_RATE'],
                'power' => $row['POWER_OUTPUT']
            ];
        }
        
        header('Content-Type: application/json');
        echo json_encode($units);
} else {
    echo json_encode([]);
}
?>
