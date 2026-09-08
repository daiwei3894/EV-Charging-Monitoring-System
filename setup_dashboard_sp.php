<?php
include "db/db_conn.php";

$sql1 = "DROP PROCEDURE IF EXISTS sp_get_admin_dashboard_stats";
mysqli_query($conn, $sql1);

$sql2 = "
CREATE PROCEDURE sp_get_admin_dashboard_stats()
BEGIN
    -- Result Set 1: Station Total
    SELECT COUNT(*) as total FROM STATION;
    
    -- Result Set 2: Charger Units Total & Status
    SELECT 
        COUNT(*) as total_units,
        SUM(CASE WHEN UNIT_STATUS = 'Available' THEN 1 ELSE 0 END) as available,
        SUM(CASE WHEN UNIT_STATUS = 'Offline' THEN 1 ELSE 0 END) as offline
    FROM CHARGER_UNIT;
    
    -- Result Set 3: Energy Totals
    SELECT 
        SUM(e.KWH_CONSUMED) as total_kwh, 
        COUNT(DISTINCT DATE(s.START_TIME)) as active_days 
    FROM ENERGY_LOG e 
    JOIN CHARGING_SESSION s ON e.SESSION_ID = s.SESSION_ID;
    
    -- Result Set 4: Energy Per Station
    SELECT st.LOCATION, SUM(e.KWH_CONSUMED) as total_kwh 
    FROM CHARGING_SESSION s 
    JOIN ENERGY_LOG e ON s.SESSION_ID = e.SESSION_ID 
    JOIN STATION st ON s.STATION_ID = st.STATION_ID 
    GROUP BY st.LOCATION;
END
";

if(mysqli_query($conn, $sql2)) {
    echo "sp_get_admin_dashboard_stats created.\n";
} else {
    echo "Error: " . mysqli_error($conn) . "\n";
}

$sql3 = "DROP PROCEDURE IF EXISTS sp_get_analytics_dashboard_stats";
mysqli_query($conn, $sql3);

$sql4 = "
CREATE PROCEDURE sp_get_analytics_dashboard_stats()
BEGIN
    -- 1. Station Usage
    SELECT st.LOCATION, COUNT(s.SESSION_ID) as session_count
    FROM CHARGING_SESSION s
    JOIN STATION st ON s.STATION_ID = st.STATION_ID
    GROUP BY st.LOCATION;
    
    -- 2. Power Output Distribution
    SELECT POWER_OUTPUT, COUNT(UNIT_ID) as unit_count 
    FROM CHARGER_UNIT 
    GROUP BY POWER_OUTPUT 
    ORDER BY POWER_OUTPUT ASC;
    
    -- 3. Peak Hours
    SELECT HOUR(START_TIME) as hr, COUNT(SESSION_ID) as count
    FROM CHARGING_SESSION
    GROUP BY HOUR(START_TIME)
    ORDER BY hr;
    
    -- 4. Trends (Last 14 days)
    SELECT DATE(s.START_TIME) as dt, SUM(e.TOTAL_FEE) as rev, SUM(e.KWH_CONSUMED) as kwh
    FROM CHARGING_SESSION s
    JOIN ENERGY_LOG e ON s.SESSION_ID = e.SESSION_ID
    GROUP BY DATE(s.START_TIME)
    ORDER BY dt DESC LIMIT 14;
    
    -- 5. Overall Totals
    SELECT SUM(e.TOTAL_FEE) as total_rev, SUM(e.KWH_CONSUMED) as total_kwh FROM ENERGY_LOG e;
END
";

if(mysqli_query($conn, $sql4)) {
    echo "sp_get_analytics_dashboard_stats created.\n";
} else {
    echo "Error: " . mysqli_error($conn) . "\n";
}
?>
