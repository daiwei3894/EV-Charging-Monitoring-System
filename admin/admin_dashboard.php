<?php
session_start();
include "../db/db_conn.php";

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'operator', 'management'])) {
    header("Location: ../auth/login.php?error=Unauthorized access");
    exit();
}

// Call Stored Procedure
if (mysqli_multi_query($conn, "CALL sp_get_admin_dashboard_stats()")) {
    
    // 1. Station Analytics
    $result1 = mysqli_store_result($conn);
    $total_stations = mysqli_fetch_assoc($result1)['total'] ?? 0;
    mysqli_free_result($result1);
    
    // 2. Charger Unit Analytics
    mysqli_next_result($conn);
    $result2 = mysqli_store_result($conn);
    $unit_data = mysqli_fetch_assoc($result2);
    $total_units = $unit_data['total_units'] ?? 0;
    $available_units = $unit_data['available'] ?? 0;
    $offline_units = $unit_data['offline'] ?? 0;
    mysqli_free_result($result2);
    
    // 3. Energy Usage Analytics
    mysqli_next_result($conn);
    $result3 = mysqli_store_result($conn);
    $energy_data = mysqli_fetch_assoc($result3);
    $total_kwh = number_format($energy_data['total_kwh'] ?? 0, 1);
    $active_days = ($energy_data['active_days'] > 0) ? $energy_data['active_days'] : 1;
    $kwh_per_day = number_format((($energy_data['total_kwh'] ?? 0) / $active_days), 1);
    mysqli_free_result($result3);
    
    // 4. Energy Consumption per Station
    mysqli_next_result($conn);
    $result4 = mysqli_store_result($conn);
    $labels = [];
    $data = [];
    while($row = mysqli_fetch_assoc($result4)) {
        $labels[] = $row['LOCATION'];
        $data[] = $row['total_kwh'] ?? 0;
    }
    mysqli_free_result($result4);
    
    // Clear remaining procedure results to avoid sync errors
    while (mysqli_more_results($conn) && mysqli_next_result($conn)) {
        if ($extraResult = mysqli_store_result($conn)) {
            mysqli_free_result($extraResult);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EVO Admin | Command Center</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root { --sidebar-bg: #111111; --main-bg: #F8F9FA; --accent-red: #E23E57; }
        body { display: flex; margin: 0; font-family: 'Segoe UI', sans-serif; background: var(--main-bg); }
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar-bg); color: white; padding: 30px 20px; position: fixed; }
        .sidebar h2 { color: var(--accent-red); letter-spacing: 2px; margin-bottom: 40px; }
        .nav-item { padding: 15px; margin-bottom: 10px; border-radius: 8px; color: #888; text-decoration: none; display: block; transition: 0.3s; }
        .nav-item:hover, .nav-item.active { background: #222; color: var(--accent-red); }
        
        .main-content { margin-left: 260px; padding: 40px; width: calc(100% - 280px); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }

        /* Adjusted grid to 4 columns */
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        .card { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-top: 4px solid var(--accent-red); }
        .card h3 { margin: 0; color: #666; font-size: 0.8rem; text-transform: uppercase; }
        .card p { font-size: 1.8rem; font-weight: bold; margin: 10px 0 5px; color: #111; }
        
        .health-bar-bg { background: #eee; height: 8px; border-radius: 4px; margin-top: 10px; overflow: hidden; }
        .health-bar-fill { background: var(--accent-red); height: 100%; transition: 0.5s; }

        .quick-action-card, .chart-container { margin-top: 30px; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .btn-group { display: flex; gap: 15px; margin-top: 20px; flex-wrap: wrap; }
        .btn { padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 0.9rem; }
        .btn-dark { background: #111; color: white; }
        .btn-light { background: #f0f0f0; color: #333; border: 1px solid #ddd; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <?php include 'breadcrumbs.php'; ?>
        <div class="header">
            <h1>System Overview</h1>
            <span style="color: #666;"><?php echo date('l, d F Y'); ?></span>
        </div>

        <div class="stats-grid">
            <div class="card">
                <h3>Total Stations</h3>
                <p><?php echo $total_stations; ?></p>
                <span style="font-size: 0.8rem; color: #999;">Across Melaka</span>
            </div>

            <div class="card">
                <h3>Total Chargers</h3>
                <p><?php echo $total_units; ?></p>
                <span style="font-size: 0.8rem; color: #999;"><?php echo $available_units; ?> Available Now</span>
            </div>

            <div class="card">
                <h3>Total Usage</h3>
                <p><?php echo $total_kwh; ?> <span style="font-size: 1rem; font-weight: normal; color: #666;">kWh</span></p>
                <span style="font-size: 0.8rem; color: #999;">Lifetime energy delivered</span>
            </div>

            <div class="card">
                <h3>Usage Per Day</h3>
                <p><?php echo $kwh_per_day; ?> <span style="font-size: 1rem; font-weight: normal; color: #666;">kWh/d</span></p>
                <span style="font-size: 0.8rem; color: #999;">Average daily consumption</span>
            </div>
        </div>

        <div class="chart-container">
            <h3 style="color: #666; font-size: 0.8rem; text-transform: uppercase; margin-top: 0;">Grid Load (Energy Consumption per Station)</h3>
            <canvas id="energyChart" style="max-height: 350px; width: 100%;"></canvas>
        </div>

        <div class="quick-action-card">
            <h3>Quick Launch</h3>
            <p style="color: #777;">Commonly used administrative tasks.</p>
            <div class="btn-group">
                <a href="add_station.php" class="btn btn-dark">+ Register Station</a>
                <a href="manage_vehicles.php" class="btn btn-light">Manage Vehicles</a>
                <a href="manage_sessions.php" class="btn btn-light">Log New Session</a>
                <a href="manage_users.php" class="btn btn-light">User Access</a>
                <a href="report_issue.php" class="btn btn-light" style="border-color: var(--accent-red);">View Issues</a>
                <a href="manage_maintenance.php" class="btn btn-light" style="border-color: var(--accent-red);">Maintenance Log</a>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('energyChart').getContext('2d');
        const energyChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [{
                    label: 'Total Energy Consumed (kWh)',
                    data: <?php echo json_encode($data); ?>,
                    backgroundColor: '#E23E57',
                    borderRadius: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#eee'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
</body>
</html>
