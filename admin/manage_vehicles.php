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
        <?php include 'breadcrumbs.php'; ?>
        <a href="vehicle_form.php" class="btn-add">+ New Vehicle</a>
        <h1>Vehicle Registry</h1>

        <?php if(isset($_GET['msg'])): ?>
            <div style="padding: 15px; background: #e8f5e9; color: #2e7d32; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
                <?php echo htmlspecialchars($_GET['msg']); ?>
            </div>
        <?php endif; ?>
        <?php if(isset($_GET['error'])): ?>
            <div style="padding: 15px; background: #ffebee; color: #c62828; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

                <div style="display: flex; gap: 15px; margin-bottom: 20px; clear: both;">
            <input type="text" id="searchInput" placeholder="Search Plate Number or Model..." style="flex: 1; padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
            <select id="filterBrand" style="padding: 12px; border-radius: 8px; border: 1px solid #ddd; width: 200px;">
                <option value="all">All Brands</option>
                <option value="tesla">Tesla</option>
                <option value="byd">BYD</option>
                <option value="proton">Proton</option>
                <option value="gwm">GWM</option>
                <option value="chery">Chery</option>
                <option value="perodua">Perodua</option>
                <option value="bmw">BMW</option>
            </select>
        </div>
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Plate No</th>
                        <th>Brand & Model</th>
                        <th>Battery</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><strong><?php echo $row['PLATE_NO']; ?></strong></td>
                        <td><?php echo $row['BRAND'] . " " . $row['MODEL']; ?></td>
                        <td><?php echo $row['BATTERY_CAPACITY']; ?> kWh</td>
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
    <script>
        document.getElementById('searchInput').addEventListener('keyup', filterTable);
        document.getElementById('filterBrand').addEventListener('change', filterTable);

        function filterTable() {
            let search = document.getElementById('searchInput').value.toLowerCase();
            let brand = document.getElementById('filterBrand').value.toLowerCase();
            let rows = document.querySelectorAll('tbody tr');

            rows.forEach(row => {
                let text = row.textContent.toLowerCase();
                let brandCell = row.cells[1].textContent.toLowerCase(); // Brand & Model is index 1
                
                let matchesSearch = text.includes(search);
                let matchesBrand = brand === 'all' || brandCell.includes(brand);

                row.style.display = (matchesSearch && matchesBrand) ? '' : 'none';
            });
        }
    </script>
</body>
</html>

