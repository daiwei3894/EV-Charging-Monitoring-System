<?php
session_start();
// PATH FIX: Step out of admin/ to find the db folder
include "../db/db_conn.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Get Station ID from the URL
if (isset($_GET['station_id'])) {
    $station_id = mysqli_real_escape_string($conn, $_GET['station_id']);
    
    // Fetch Station Name for the header
    $s_query = mysqli_query($conn, "SELECT LOCATION FROM STATION WHERE STATION_ID = '$station_id'");
    $s_data = mysqli_fetch_assoc($s_query);
    $station_name = $s_data['LOCATION'];

    // Fetch all units for THIS station
    $sql = "SELECT * FROM CHARGER_UNIT WHERE STATION_ID = '$station_id'";
    $result = mysqli_query($conn, $sql);
} else {
    header("Location: manage_stations.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EVO | Manage Units</title>
    <style>
        :root { --accent-red: #E23E57; --dark-bg: #111111; }
        body { font-family: 'Segoe UI', sans-serif; background: #F8F9FA; margin: 0; display: flex; }
        .sidebar { width: 260px; height: 100vh; background: var(--dark-bg); color: white; padding: 20px; position: fixed; }
        .main-content { margin-left: 280px; padding: 40px; width: calc(100% - 260px); }
        
        .header-box { background: white; padding: 20px; border-radius: 15px; margin-bottom: 30px; border-left: 5px solid var(--accent-red); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        th { background: #333; color: white; padding: 15px; text-align: left; }
        td { padding: 15px; border-bottom: 1px solid #eee; }
        
        .unit-status { padding: 5px 10px; border-radius: 5px; font-size: 0.8rem; font-weight: bold; }
        .available { background: #E8F5E9; color: #2E7D32; text-transform: uppercase; }
        .occupied { background: #E3F2FD; color: #1976D2; text-transform: uppercase; }
        .unavailable { background: #ffebee; color: #c62828; text-transform: uppercase; }
        
        .btn-add { background: var(--accent-red); color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; float: right; font-weight: bold; transition: 0.3s; }
        .btn-add:hover { background: #b32d42; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <?php include 'breadcrumbs.php'; ?>
        <div class="header-box">
            <a href="add_unit.php?station_id=<?php echo $station_id; ?>" class="btn-add">+ Add Unit</a>
            <h2 style="margin: 0;"><?php echo $station_name; ?></h2>
            <p style="margin: 5px 0 0; color: #666;">Managing Charger Units (Station ID: #<?php echo $station_id; ?>)</p>
        </div>

        <?php if (isset($_GET['msg'])) { ?>
            <div style="background: #e3f2fd; color: #1976d2; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem;">
                <b>System:</b> <?php echo htmlspecialchars($_GET['msg']); ?>
            </div>
        <?php } ?>

                <div style="display: flex; gap: 15px; margin-bottom: 20px; clear: both;">
            <input type="text" id="searchInput" placeholder="Search Unit ID..." style="flex: 1; padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
            <select id="filterType" style="padding: 12px; border-radius: 8px; border: 1px solid #ddd; width: 180px;">
                <option value="all">All Connectors</option>
                <option value="ccs2">CCS2</option>
                <option value="type 2">Type 2</option>
            </select>
            <select id="filterStatus" style="padding: 12px; border-radius: 8px; border: 1px solid #ddd; width: 180px;">
                <option value="all">All Status</option>
                <option value="available">Available</option>
                <option value="maintenance">Maintenance</option>
            </select>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Unit ID</th>
                    <th>Connector Type</th>
                    <th>Power Output</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        // Using strtolower for the CSS class mapping
                        $statusClass = strtolower($row['UNIT_STATUS']);
                        echo "<tr>";
                        echo "<td><b>UNIT-".$row['UNIT_ID']."</b></td>";
                        
                        // DB FIX: Changed from CHARGER_TYPE to CONNECTOR_TYPE
                        echo "<td>".$row['CONNECTOR_TYPE']."</td>";
                        
                        echo "<td>".$row['POWER_OUTPUT']." kW</td>";
                        echo "<td><span class='unit-status $statusClass'>".$row['UNIT_STATUS']."</span></td>";
                        echo "<td>
                                <a href='edit_unit.php?id=".$row['UNIT_ID']."' style='color: #1976d2; text-decoration: none;'>Edit</a> | 
                                <a href='../db/delete_unit.php?id=".$row['UNIT_ID']."&station_id=$station_id' style='color: var(--accent-red); text-decoration: none;' onclick='return confirm(\"Remove this charger?\")'>Remove</a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center; padding: 40px; color: #999;'>No chargers installed at this station yet.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        document.getElementById('searchInput').addEventListener('keyup', filterTable);
        document.getElementById('filterType').addEventListener('change', filterTable);
        document.getElementById('filterStatus').addEventListener('change', filterTable);

        function filterTable() {
            let search = document.getElementById('searchInput').value.toLowerCase();
            let type = document.getElementById('filterType').value.toLowerCase();
            let status = document.getElementById('filterStatus').value.toLowerCase();
            let rows = document.querySelectorAll('tbody tr');

            rows.forEach(row => {
                // If it's a "No units" row
                if(row.cells.length < 4) return;
                
                let text = row.textContent.toLowerCase();
                let typeCell = row.cells[1].textContent.toLowerCase();
                let statusCell = row.cells[3].textContent.toLowerCase();
                
                let matchesSearch = text.includes(search);
                let matchesType = type === 'all' || typeCell.includes(type);
                let matchesStatus = status === 'all' || statusCell.includes(status);

                row.style.display = (matchesSearch && matchesType && matchesStatus) ? '' : 'none';
            });
        }
    </script>
</body>
</html>

