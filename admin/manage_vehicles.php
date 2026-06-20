<?php
session_start();
include "../db/db_conn.php";

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'operator'])) {
    header("Location: ../auth/login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM VEHICLE");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EVO | Vehicle Registry</title>
    <style>
        :root { --accent-red: #E23E57; --dark-bg: #111111; }
        body { font-family: 'Segoe UI', sans-serif; background: #F8F9FA; display: flex; margin: 0; }
        .sidebar { width: 260px; height: 100vh; background: var(--dark-bg); color: white; padding: 20px; position: fixed; }
        .main-content { margin-left: 280px; padding: 40px; width: calc(100% - 280px); }
        .table-card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 15px; border-bottom: 1px solid #eee; }
        .btn-add { background: var(--accent-red); color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; float: right; font-weight: bold; }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <a href="vehicle_form.php" class="btn-add">+ New Vehicle</a>
        <h1>Vehicle Registry</h1>

        <?php if(isset($_GET['msg'])) echo "<p style='color: green;'>".$_GET['msg']."</p>"; ?>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Plate No</th>
                        <th>Brand & Model</th>
                        <th>Battery</th>
                        <th>Driver Name</th>
                        <th>Driver Contact</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><strong><?php echo $row['PLATE_NO']; ?></strong></td>
                        <td><?php echo $row['BRAND'] . " " . $row['MODEL']; ?></td>
                        <td><?php echo $row['BATTERY_CAPACITY']; ?> kWh</td>
                        <td><?php echo $row['DRIVER_NAME']; ?></td>
                        <td><?php echo $row['DRIVER_CONTACT']; ?></td>
                        <td>
                            <a href="vehicle_form.php?id=<?php echo $row['PLATE_NO']; ?>" style="color: #1976D2; text-decoration: none;">Edit</a> | 
                            <a href="../db/vehicle_crud_logic.php?action=delete&id=<?php echo $row['PLATE_NO']; ?>" 
                               style="color: var(--accent-red); text-decoration: none;" 
                               onclick="return confirm('Delete this vehicle?')">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>