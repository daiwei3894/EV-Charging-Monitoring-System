<?php
session_start();
include "../db/db_conn.php";

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'management'])) {
    header("Location: ../auth/login.php?error=Unauthorized access");
    exit();
}

// Call Stored Procedure
if (mysqli_multi_query($conn, "CALL sp_get_analytics_dashboard_stats()")) {
    
    // 1. Station Usage
    $res1 = mysqli_store_result($conn);
    $stations = []; $session_counts = [];
    while($r = mysqli_fetch_assoc($res1)){
        $stations[] = $r['LOCATION'];
        $session_counts[] = $r['session_count'];
    }
    mysqli_free_result($res1);
    
    // 2. Power Output Distribution
    mysqli_next_result($conn);
    $res2 = mysqli_store_result($conn);
    $power_labels = []; $power_counts = [];
    while($r = mysqli_fetch_assoc($res2)){
        $power_labels[] = $r['POWER_OUTPUT'] . ' kW';
        $power_counts[] = (int)$r['unit_count'];
    }
    mysqli_free_result($res2);
    
    // 3. Peak Hours
    mysqli_next_result($conn);
    $res3 = mysqli_store_result($conn);
    $hours = []; $hour_counts = [];
    for($i=0; $i<24; $i++) { $hours[$i] = sprintf("%02d:00", $i); $hour_counts[$i] = 0; }
    while($r = mysqli_fetch_assoc($res3)){
        $hour_counts[(int)$r['hr']] = (int)$r['count'];
    }
    mysqli_free_result($res3);
    
    // 4. Trends (Last 14 days)
    mysqli_next_result($conn);
    $res4 = mysqli_store_result($conn);
    $dates = []; $revenues = []; $energies = [];
    while($r = mysqli_fetch_assoc($res4)){
        $dates[] = date('d M', strtotime($r['dt']));
        $revenues[] = (float)$r['rev'];
        $energies[] = (float)$r['kwh'];
    }
    $dates = array_reverse($dates);
    $revenues = array_reverse($revenues);
    $energies = array_reverse($energies);
    mysqli_free_result($res4);
    
    // 5. Overall Totals
    mysqli_next_result($conn);
    $res5 = mysqli_store_result($conn);
    $totals = mysqli_fetch_assoc($res5);
    $total_rev = number_format($totals['total_rev'] ?? 0, 2);
    $total_kwh = number_format($totals['total_kwh'] ?? 0, 1);
    mysqli_free_result($res5);

    // Clear remaining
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
    <title>EVO | Analytics Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root { --sidebar-bg: #111111; --main-bg: #F8F9FA; --accent-red: #E23E57; }
        body { display: flex; margin: 0; font-family: 'Segoe UI', sans-serif; background: var(--main-bg); }
        .main-content { margin-left: 260px; padding: 40px; width: calc(100% - 280px); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        
        .kpi-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px; }
        .kpi-card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); display: flex; flex-direction: column; justify-content: center; border-left: 5px solid var(--accent-red); }
        .kpi-card h3 { margin: 0 0 10px 0; color: #666; font-size: 0.9rem; text-transform: uppercase; }
        .kpi-card p { margin: 0; font-size: 2.2rem; font-weight: bold; color: #111; }
        
        .chart-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
        .chart-card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .chart-card h3 { margin-top: 0; color: #444; font-size: 1.1rem; margin-bottom: 20px; }
        .chart-wrapper { position: relative; height: 300px; width: 100%; }
        
        /* Make the pie chart wrapper smaller to fit well */
        .pie-wrapper { height: 280px; display: flex; justify-content: center; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <?php include 'breadcrumbs.php'; ?>
        <div class="header">
            <div>
                <h1 style="margin: 0; color: #111;">Analytics & Insights</h1>
                <p style="margin: 5px 0 0 0; color: #666;">High-level overview of station performance and revenue.</p>
            </div>
            <div style="background: white; padding: 10px 20px; border-radius: 8px; font-weight: bold; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                Role: <?php echo strtoupper($_SESSION['role']); ?>
            </div>
        </div>

        <div class="kpi-grid">
            <div class="kpi-card">
                <h3>Total Revenue Generated</h3>
                <p>RM <?php echo $total_rev; ?></p>
            </div>
            <div class="kpi-card" style="border-left-color: #111;">
                <h3>Total Energy Delivered</h3>
                <p><?php echo $total_kwh; ?> <span style="font-size: 1.2rem; color: #666;">kWh</span></p>
            </div>
        </div>

        <div class="chart-grid">
            <!-- Chart 1: Revenue Trends -->
            <div class="chart-card">
                <h3>Revenue Trends (Last 14 Days)</h3>
                <div class="chart-wrapper">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
            
            <!-- Chart 2: Energy Trends -->
            <div class="chart-card">
                <h3>Energy Consumption (Last 14 Days)</h3>
                <div class="chart-wrapper">
                    <canvas id="energyChart"></canvas>
                </div>
            </div>

            <!-- Chart 3: Peak Hours -->
            <div class="chart-card">
                <h3>Peak Usage Hours (24h)</h3>
                <div class="chart-wrapper">
                    <canvas id="peakChart"></canvas>
                </div>
            </div>
            
            <!-- Chart 4: Station Usage -->
            <div class="chart-card">
                <h3>Session Distribution by Station</h3>
                <div class="chart-wrapper">
                    <canvas id="stationChart"></canvas>
                </div>
            </div>

            <!-- Chart 5: Power Output Distribution -->
            <div class="chart-card">
                <h3>Charger Power Output Distribution</h3>
                <div class="chart-wrapper pie-wrapper">
                    <canvas id="powerOutputChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Chart Defaults
        Chart.defaults.font.family = "'Segoe UI', sans-serif";
        Chart.defaults.color = '#666';

        // 1. Revenue Chart (Line)
        new Chart(document.getElementById('revenueChart'), {
            type: 'line',
            data: {
                labels: <?php echo json_encode($dates); ?>,
                datasets: [{
                    label: 'Revenue (RM)',
                    data: <?php echo json_encode($revenues); ?>,
                    borderColor: '#E23E57',
                    backgroundColor: 'rgba(226, 62, 87, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });

        // 2. Energy Chart (Bar)
        new Chart(document.getElementById('energyChart'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($dates); ?>,
                datasets: [{
                    label: 'Energy (kWh)',
                    data: <?php echo json_encode($energies); ?>,
                    backgroundColor: '#111111',
                    borderRadius: 6
                }]
            },
            options: { responsive: true, maintainAspectRatio: false }
        });

        // 3. Peak Hours Chart (Bar)
        new Chart(document.getElementById('peakChart'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_values($hours)); ?>,
                datasets: [{
                    label: 'Number of Sessions',
                    data: <?php echo json_encode(array_values($hour_counts)); ?>,
                    backgroundColor: '#888888',
                    borderRadius: 4
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                scales: { x: { ticks: { maxTicksLimit: 12 } } }
            }
        });

        // 4. Station Usage Chart (Bar)
        new Chart(document.getElementById('stationChart'), {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($stations); ?>,
                datasets: [{
                    label: 'Sessions',
                    data: <?php echo json_encode($session_counts); ?>,
                    backgroundColor: '#E23E57',
                    borderRadius: 4
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false
            }
        });

        // 5. Power Output Chart (Pie)
        new Chart(document.getElementById('powerOutputChart'), {
            type: 'pie',
            data: {
                labels: <?php echo json_encode($power_labels); ?>,
                datasets: [{
                    data: <?php echo json_encode($power_counts); ?>,
                    backgroundColor: [
                        '#3B82F6', // Blue
                        '#14B8A6', // Teal
                        '#10B981', // Green
                        '#F97316', // Orange
                        '#8B5CF6', // Purple
                        '#EAB308', // Yellow
                        '#E23E57', // EVO Red
                        '#64748B', // Slate
                        '#EC4899'  // Pink
                    ],
                    borderWidth: 1,
                    borderColor: '#FFFFFF'
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                plugins: { legend: { position: 'right' } }
            }
        });
    </script>
</body>
</html>

