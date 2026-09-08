<?php
include "db/db_conn.php"; // Adjust path as needed, scratch is run from outside, we'll run from evo

$queries = [
    "ALTER TABLE ENERGY_LOG ADD INDEX idx_session_id (SESSION_ID)",
    "ALTER TABLE CHARGING_SESSION ADD INDEX idx_station_id (STATION_ID)",
    "ALTER TABLE CHARGING_SESSION ADD INDEX idx_unit_id_time (UNIT_ID, START_TIME, END_TIME)",
    "ALTER TABLE ENERGY_LOG ADD INDEX idx_session_fee_kwh (SESSION_ID, TOTAL_FEE, KWH_CONSUMED)"
];

foreach ($queries as $q) {
    if (mysqli_query($conn, $q)) {
        echo "Success: $q\n<br>";
    } else {
        echo "Ignored/Error: " . mysqli_error($conn) . "\n<br>";
    }
}
?>
