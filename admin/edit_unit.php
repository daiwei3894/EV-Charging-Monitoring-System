<?php
session_start();
include "../db/db_conn.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

if (isset($_GET['id'])) {
    $unit_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Fetch current data for this unit
    $query = mysqli_query($conn, "SELECT * FROM CHARGER_UNIT WHERE UNIT_ID = '$unit_id'");
    $unit = mysqli_fetch_assoc($query);

    // If unit doesn't exist, safety redirect
    if (!$unit) { 
        header("Location: manage_stations.php"); 
        exit(); 
    }
} else {
    header("Location: manage_stations.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EVO | Edit Unit</title>
    <style>
        :root { --accent-red: #E23E57; --dark-bg: #111111; }
        body { font-family: 'Segoe UI', sans-serif; background: #F8F9FA; display: flex; margin: 0; }
        .sidebar { width: 260px; height: 100vh; background: var(--dark-bg); color: white; padding: 20px; position: fixed; }
        .main-content { margin-left: 280px; padding: 40px; width: 100%; max-width: 600px; }
        .form-card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; }
        input, select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; }
        .btn-update { background: var(--dark-bg); color: white; padding: 15px; border: none; border-radius: 8px; cursor: pointer; width: 100%; font-weight: bold; }
        .btn-update:hover { background: var(--accent-red); }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <?php include 'breadcrumbs.php'; ?>
        <h1>Edit Charger Unit #<?php echo $unit_id; ?></h1>
        
        <div class="form-card">
            <form action="../db/edit_unit_logic.php" method="POST">
                <input type="hidden" name="unit_id" value="<?php echo $unit['UNIT_ID']; ?>">
                <input type="hidden" name="station_id" value="<?php echo $unit['STATION_ID']; ?>">

                <div class="form-group">
                    <label>Connector Type</label>
                    <select name="charger_type" required>
                        <option value="Type 2" <?php if($unit['CONNECTOR_TYPE'] == 'Type 2' || $unit['CONNECTOR_TYPE'] == 'AC Type 2') echo 'selected'; ?>>Type 2</option>
                        <option value="CCS2" <?php if($unit['CONNECTOR_TYPE'] == 'CCS2' || $unit['CONNECTOR_TYPE'] == 'DC CCS2') echo 'selected'; ?>>CCS2</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Power Output (kW)</label>
                    <input type="number" name="power_output" step="0.1" value="<?php echo $unit['POWER_OUTPUT']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Charging Rate (RM/kWh)</label>
                    <input type="number" name="unit_rate" step="0.01" value="<?php echo $unit['UNIT_RATE']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="unit_status" required>
                        <option value="Available" <?php if($unit['UNIT_STATUS'] == 'Available') echo 'selected'; ?>>Available</option>
                        <option value="Maintenance" <?php if($unit['UNIT_STATUS'] == 'Maintenance' || $unit['UNIT_STATUS'] == 'Unavailable') echo 'selected'; ?>>Maintenance</option>
                    </select>
                </div>

                <button type="submit" class="btn-update">Save Changes</button>
            </form>
        </div>
    </div>
</body>
</html>

