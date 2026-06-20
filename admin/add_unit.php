<?php
session_start();
include "../db/db_conn.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Capture the Station ID from the URL so we know where to link the unit
if (isset($_GET['station_id'])) {
    $station_id = mysqli_real_escape_string($conn, $_GET['station_id']);
    
    // Fetch Station Name to display on the form
    $query = mysqli_query($conn, "SELECT LOCATION FROM STATION WHERE STATION_ID = '$station_id'");
    $res = mysqli_fetch_assoc($query);
    $station_name = $res['LOCATION'];
} else {
    header("Location: manage_stations.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EVO | Add Charger Unit</title>
    <style>
        :root { --accent-red: #E23E57; --dark-bg: #111111; }
        body { font-family: 'Segoe UI', sans-serif; background: #F8F9FA; display: flex; margin: 0; }
        .sidebar { width: 260px; height: 100vh; background: var(--dark-bg); color: white; padding: 20px; position: fixed; }
        .main-content { margin-left: 280px; padding: 40px; width: 100%; max-width: 600px; }
        .form-card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
        input, select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn-submit { background: var(--dark-bg); color: white; padding: 15px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; width: 100%; }
        .btn-submit:hover { background: var(--accent-red); }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <h1>Add New Unit</h1>
        <p style="color: #666;">Installing a new charger at <strong><?php echo htmlspecialchars($station_name); ?></strong></p>

        <div class="form-card">
            <form action="../db/add_unit_logic.php" method="POST">
                <input type="hidden" name="station_id" value="<?php echo htmlspecialchars($station_id); ?>">

                <div class="form-group">
                    <label>Hardware Profile (Type | Power | Rate)</label>
                    <select name="hardware_profile" required>
                        <option value="">-- Select Profile --</option>
                        <option value="Type 2|7.4|0.60">Type 2 AC (7.4 kW) - RM 0.60/kWh</option>
                        <option value="Type 2|11.0|0.75">Type 2 AC (11 kW) - RM 0.75/kWh</option>
                        <option value="Type 2|22.0|0.90">Type 2 AC (22 kW) - RM 0.90/kWh</option>
                        <option value="CCS2|50.0|1.20">CCS Type 2 DC (50 kW) - RM 1.20/kWh</option>
                        <option value="CCS2|90.0|1.40">CCS Type 2 DC (90 kW) - RM 1.40/kWh</option>
                        <option value="CCS2|180.0|1.50">CCS Type 2 DC (180 kW) - RM 1.50/kWh</option>
                        <option value="CCS2|350.0|2.20">CCS Type 2 DC (350 kW) - RM 2.20/kWh</option>
                        <option value="CHAdeMO|50.0|1.20">CHAdeMO DC (50 kW) - RM 1.20/kWh</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Initial Status</label>
                    <select name="unit_status" required>
                        <option value="Available">Available</option>
                        <option value="Occupied">Occupied</option>
                        <option value="Offline">Offline / Maintenance</option>
                    </select>
                </div>

                <button type="submit" class="btn-submit">Install Unit</button>
            </form>
        </div>
    </div>

</body>
</html>