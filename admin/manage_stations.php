<?php
session_start();
// Path fix: Step out of admin/ to find the db folder
include "../db/db_conn.php";

// 1. Security Check: Ensure only admins access this
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php?error=Unauthorized access");
    exit();
}

// 2. Fetch all stations from your database
$sql = "SELECT * FROM STATION ORDER BY STATION_ID DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EVO | Station Management</title>
    <style>
        :root {
            --sidebar-bg: #111111;
            --main-bg: #F8F9FA;
            --accent-red: #E23E57;
            --text-dark: #333333;
        }

        body { display: flex; margin: 0; font-family: 'Segoe UI', sans-serif; background: var(--main-bg); }

        /* Sidebar Styling */
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar-bg); color: white; padding: 30px 20px; position: fixed; }
        .sidebar h2 { color: var(--accent-red); letter-spacing: 2px; margin-bottom: 40px; }
        .nav-item { padding: 15px; margin-bottom: 10px; border-radius: 8px; color: #888; text-decoration: none; display: block; }
        .nav-item:hover, .nav-item.active { background: #222; color: var(--accent-red); }

        /* Main Content Area */
        .main-content { margin-left: 260px; padding: 40px; width: calc(100% - 260px); }
        .header-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        
        .btn-add {
            background-color: var(--accent-red); color: white; padding: 12px 24px;
            text-decoration: none; border-radius: 10px; font-weight: bold; transition: 0.3s;
        }
        .btn-add:hover { background-color: #b32d42; box-shadow: 0 4px 12px rgba(226, 62, 87, 0.3); }

        /* Table Design */
        .table-container { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; border-bottom: 2px solid #eee; color: var(--text-dark); }
        td { padding: 15px; border-bottom: 1px solid #eee; color: #555; }
        
        /* Status Badges */
        .status { padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; }
        .active { background: #e8f5e9; color: #2e7d32; }
        .inactive { background: #ffebee; color: #c62828; }
        .maintenance { background: #fff3e0; color: #ef6c00; }

        /* --- DROPDOWN CSS --- */
        .dropdown { position: relative; display: inline-block; }
        .dropbtn { 
            background-color: #f1f1f1; color: #333; padding: 8px 16px; 
            font-size: 14px; border: 1px solid #ddd; border-radius: 6px; 
            cursor: pointer; font-weight: bold; 
        }
        .dropdown-content {
            display: none; position: absolute; right: 0; background-color: white;
            min-width: 180px; box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.1);
            z-index: 100; border-radius: 8px; overflow: hidden; border: 1px solid #eee;
        }
        .dropdown-content a {
            color: #333; padding: 12px 16px; text-decoration: none;
            display: block; font-size: 14px; transition: 0.2s;
        }
        .dropdown-content a:hover { background-color: #f9f9f9; color: var(--accent-red); }
        .dropdown:hover .dropdown-content { display: block; }
        .dropdown:hover .dropbtn { background-color: #e2e2e2; }

    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <?php include 'breadcrumbs.php'; ?>
        <div class="header-row">
            <div>
                <h1>Station Management</h1>
                <p style="color: #888;">Monitor and configure your charging locations.</p>
            </div>
            <a href="add_station.php" class="btn-add">+ Add New Station</a>
        </div>

        <?php if (isset($_GET['msg'])) { ?>
            <div style="background: #e8f5e9; color: #2e7d32; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <b>Notice:</b> <?php echo htmlspecialchars($_GET['msg']); ?>
            </div>
        <?php } ?>

                <div style="display: flex; gap: 15px; margin-bottom: 20px; clear: both;">
            <input type="text" id="searchInput" placeholder="Search Location or Coordinates..." style="flex: 1; padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
            <select id="filterSelect" style="padding: 12px; border-radius: 8px; border: 1px solid #ddd; width: 250px;">
                <option value="all">All Status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Location Name</th>
                        <th>State</th>
                        <th>Status</th>
                        <th>Coordinates</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if (mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            $statusClass = strtolower($row['ACTIVE_STATUS']);
                            $id = $row['STATION_ID'];
                            echo "<tr>";
                            echo "<td>#$id</td>";
                            echo "<td><strong>".$row['LOCATION']."</strong></td>";
                            echo "<td>".$row['STATE']."</td>";
                            echo "<td><span class='status $statusClass'>".$row['ACTIVE_STATUS']."</span></td>";
                            echo "<td>".$row['LATITUDE'].", ".$row['LONGITUDE']."</td>";
                            
                            // DROPDOWN STARTS HERE
                            echo "<td style='text-align: right;'>
                                                                        <div class='dropdown'>
                                        <button class='dropbtn'>Options &#x25BE;</button>
                                        <div class='dropdown-content'>
                                            <a href='manage_units.php?station_id=$id' style='color: #2e7d32; font-weight:bold;'>&#x26A1; Manage Units</a>
                                            <a href='edit_station.php?id=$id'>&#x270E; Edit Details</a>
                                            <a href='../db/delete_station.php?id=$id' 
                                               style='color: var(--accent-red);' 
                                               onclick='return confirm(\"Are you sure you want to delete this station?\")'>
                                               &#x1F5D1; Delete Station
                                            </a>
                                        </div>
                                    </div>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center; padding: 40px;'>No stations found in the database.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.getElementById('searchInput').addEventListener('keyup', filterTable);
        document.getElementById('filterSelect').addEventListener('change', filterTable);

        function filterTable() {
            let search = document.getElementById('searchInput').value.toLowerCase();
            let filter = document.getElementById('filterSelect').value.toLowerCase();
            let rows = document.querySelectorAll('tbody tr');

            rows.forEach(row => {
                let text = row.textContent.toLowerCase();
                let statusCell = row.cells[3].textContent.toLowerCase();
                
                let matchesSearch = text.includes(search);
                let matchesFilter = filter === 'all' || statusCell.includes(filter);

                row.style.display = (matchesSearch && matchesFilter) ? '' : 'none';
            });
        }
    </script>
</body>
</html>



