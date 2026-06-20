<?php
session_start();
include "../db/db_conn.php"; // Path is correct!

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php"); // Path is correct!
    exit();
}

// Get the ID from the URL
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $sql = "SELECT * FROM STATION WHERE STATION_ID = '$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
} else {
    header("Location: manage_stations.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EVO | Edit Station</title>
    <style>
        :root { --accent-red: #E23E57; --dark-bg: #111111; }
        body { font-family: 'Segoe UI', sans-serif; background: #F8F9FA; display: flex; margin: 0; }
        .sidebar { width: 260px; height: 100vh; background: var(--dark-bg); color: white; padding: 20px; position: fixed; }
        .main-content { margin-left: 280px; padding: 40px; width: 100%; max-width: 800px; }
        .form-card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; }
        input, select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn-update { background: var(--dark-bg); color: white; padding: 15px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; }
        .btn-update:hover { background: var(--accent-red); }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <h1>Edit Station #<?php echo $id; ?></h1>
        
        <div class="form-card">
            <form action="../db/edit_station_logic.php" method="POST">
                <input type="hidden" name="station_id" value="<?php echo $row['STATION_ID']; ?>">

                <div class="form-group">
                    <label>Station Location Name</label>
                    <input type="text" name="location" value="<?php echo $row['LOCATION']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Operational Status</label>
                    <select name="status" required>
                        <option value="Active" <?php if($row['ACTIVE_STATUS'] == 'Active') echo 'selected'; ?>>Active</option>
                        <option value="Inactive" <?php if($row['ACTIVE_STATUS'] == 'Inactive') echo 'selected'; ?>>Inactive</option>
                        <option value="Maintenance" <?php if($row['ACTIVE_STATUS'] == 'Maintenance') echo 'selected'; ?>>Maintenance</option>
                    </select>
                </div>

                <div style="display: flex; gap: 20px;">
                    <div class="form-group" style="flex: 1;">
                        <label>Latitude</label>
                        <input type="text" name="latitude" value="<?php echo $row['LATITUDE']; ?>" required>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>Longitude</label>
                        <input type="text" name="longitude" value="<?php echo $row['LONGITUDE']; ?>" required>
                    </div>
                </div>

                <button type="submit" class="btn-update">Update Changes</button>
            </form>
        </div>
    </div>

</body>
</html>