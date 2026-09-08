<?php
session_start();
include "../db/db_conn.php";

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'operator'])) {
    header("Location: ../auth/login.php");
    exit();
}

// 1. Fetch Units with Power Output and Rate, Vehicles, and Stations
$units_res = mysqli_query($conn, "SELECT UNIT_ID, CONNECTOR_TYPE, UNIT_RATE, POWER_OUTPUT FROM CHARGER_UNIT WHERE UNIT_STATUS = 'Available'");
$vehicles_res = mysqli_query($conn, "SELECT PLATE_NO, BRAND FROM VEHICLE");
$stations_res = mysqli_query($conn, "SELECT STATION_ID, LOCATION FROM STATION");

// 2. Fetch history with calculated data
$sql = "SELECT s.*, e.KWH_CONSUMED, e.COST_PER_KWH, e.TOTAL_FEE, v.BRAND, c.CONNECTOR_TYPE, st.LOCATION
        FROM CHARGING_SESSION s
        LEFT JOIN ENERGY_LOG e ON s.SESSION_ID = e.SESSION_ID
        JOIN VEHICLE v ON s.PLATE_NO = v.PLATE_NO
        JOIN CHARGER_UNIT c ON s.UNIT_ID = c.UNIT_ID
        LEFT JOIN STATION st ON s.STATION_ID = st.STATION_ID
        ORDER BY s.START_TIME DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EVO | Session Control</title>
    <style>
        :root { --accent-red: #E23E57; --dark-bg: #111111; }
        body { font-family: 'Segoe UI', sans-serif; background: #F8F9FA; display: flex; margin: 0; }
        .sidebar { width: 260px; height: 100vh; background: var(--dark-bg); color: white; padding: 20px; position: fixed; }
        .main-content { margin-left: 280px; padding: 40px; width: calc(100% - 280px); }
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-bottom: 30px; }
        .grid-form { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .form-group { display: flex; flex-direction: column; }
        label { font-size: 0.8rem; font-weight: bold; margin-bottom: 5px; color: #555; }
        input, select { padding: 12px; border: 1px solid #ddd; border-radius: 8px; background: white; }
        input[readonly] { background: #f9f9f9; border-color: #eee; color: #777; font-weight: bold; }
        .btn-save { background: var(--dark-bg); color: white; padding: 15px; border: none; border-radius: 8px; cursor: pointer; grid-column: span 3; font-weight: bold; margin-top: 10px; }
        .btn-save:hover { background: var(--accent-red); }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 15px; border-bottom: 1px solid #eee; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 0.7rem; font-weight: bold; text-transform: uppercase; }
        .dc { background: #FFF3E0; color: #E65100; }
        .ac { background: #E3F2FD; color: #1976D2; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <?php include 'breadcrumbs.php'; ?>
        <h1>Charging Session Manager</h1>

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

        <div class="card">
            <h3>Log Historical Session</h3>
            <form action="../db/session_crud_logic.php?action=create" method="POST" class="grid-form" onsubmit="return validateForm()">
                
                <div class="form-group">
                    <label>Station</label>
                    <select name="station_id" id="station_select" required onchange="fetchUnits()">
                        <option value="">-- Select --</option>
                        <?php while($st = mysqli_fetch_assoc($stations_res)) echo "<option value='".$st['STATION_ID']."'>".$st['LOCATION']."</option>"; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Vehicle</label>
                    <input type="text" name="plate_no" id="plate_input" list="vehicle_list" placeholder="Type to search plate..." required autocomplete="off">
                    <datalist id="vehicle_list">
                        <?php while($v = mysqli_fetch_assoc($vehicles_res)) echo "<option value='".$v['PLATE_NO']."'>".$v['PLATE_NO']."</option>"; ?>
                    </datalist>
                </div>

                <div class="form-group">
                    <label>Charger Unit</label>
                    <select name="unit_id" id="unit_select" required onchange="calculateEnergy()">
                        <option value="">-- Select Station First --</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Rate (RM/kWh)</label>
                    <input type="text" name="rate" id="rate_input" readonly placeholder="Auto-fills">
                </div>

                <div class="form-group">
                    <label>Start Date & Time</label>
                    <input type="datetime-local" name="start_time" id="start_time" required onchange="calculateEnergy()">
                </div>

                <div class="form-group">
                    <label>End Date & Time</label>
                    <input type="datetime-local" name="end_time" id="end_time" required onchange="calculateEnergy()">
                </div>

                <div class="form-group">
                    <label>Auto-Calculated Energy (kWh)</label>
                    <input type="number" step="0.01" name="kwh" id="kwh_input" readonly placeholder="Calculated from time">
                </div>

                <button type="submit" class="btn-save">Log Session & Energy Record</button>
            </form>
        </div>

        <div class="card">
            <h3>Recent Data Activity</h3>
        <div style="display: flex; gap: 15px; margin-bottom: 20px; clear: both;">
            <input type="text" id="searchInput" placeholder="Search Location or Plate No..." style="flex: 1; padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
            <select id="filterConnector" style="padding: 12px; border-radius: 8px; border: 1px solid #ddd; width: 180px;">
                <option value="all">All Connectors</option>
                <option value="dc">DC Fast</option>
                <option value="ac">AC Charging</option>
            </select>
        </div>
            <table>
                <thead>
                    <tr>
                        <th>Location Name</th>
                        <th>Vehicle</th>
                        <th>Connector</th>
                        <th>Duration</th>
                        <th>Load (kWh)</th>
                        <th>Revenue</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { 
                        $start = new DateTime($row['START_TIME']);
                        $end = new DateTime($row['END_TIME']);
                        $diff = $start->diff($end);
                        $duration = $diff->h . " hours " . $diff->i . " minutes";
                        if ($diff->days > 0) {
                            $duration = ($diff->days * 24 + $diff->h) . " hours " . $diff->i . " minutes";
                        }
                    ?>
                    <tr>
                        <td><?php echo $row['LOCATION'] ?? 'N/A'; ?></td>
                        <td><strong><?php echo $row['PLATE_NO']; ?></strong></td>
                        <td>
                            <span class="badge <?php echo (strpos($row['CONNECTOR_TYPE'], 'DC') !== false) ? 'dc' : 'ac'; ?>">
                                <?php echo $row['CONNECTOR_TYPE']; ?>
                            </span>
                        </td>
                        <td style="font-size: 0.8rem;">
                            <?php echo $duration; ?>
                        </td>
                        <td><strong><?php echo $row['KWH_CONSUMED']; ?></strong></td>
                        <td>RM <?php echo number_format($row['TOTAL_FEE'] ?? 0, 2); ?></td>
                        <td>
                            <a href="../db/session_crud_logic.php?action=delete&id=<?php echo $row['SESSION_ID']; ?>" 
                               style="color: var(--accent-red); font-size: 0.8rem; text-decoration: none;"
                               onclick="return confirm('Delete this record?')">Remove</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

        <script>
        document.getElementById('searchInput').addEventListener('keyup', filterTable);
        document.getElementById('filterConnector').addEventListener('change', filterTable);

        function filterTable() {
            let search = document.getElementById('searchInput').value.toLowerCase();
            let connector = document.getElementById('filterConnector').value.toLowerCase();
            let rows = document.querySelectorAll('tbody tr');

            rows.forEach(row => {
                if (row.cells.length < 3) return;

                let text = row.textContent.toLowerCase();
                let connectorCell = row.cells[2].textContent.toLowerCase();
                
                let matchesSearch = text.includes(search);
                let matchesConnector = connector === 'all' || connectorCell.includes(connector);

                row.style.display = (matchesSearch && matchesConnector) ? '' : 'none';
            });
        }
    function validateForm() {
        const startTime = new Date(document.getElementById('start_time').value);
        const endTime = new Date(document.getElementById('end_time').value);
        if (endTime <= startTime) {
            alert('Error: End Date & Time must be after Start Date & Time.');
            return false;
        }

        const durationMs = endTime - startTime;
        if (durationMs > 12 * 60 * 60 * 1000) {
            alert('Error: Session duration cannot exceed 12 hours.');
            return false;
        }
        
        const plateInput = document.getElementById('plate_input').value;
        const datalist = document.getElementById('vehicle_list');
        const options = Array.from(datalist.options).map(opt => opt.value);
        
        if (!options.includes(plateInput)) {
            alert('Error: Please select a valid existing vehicle plate number.');
            return false;
        }
        return true;
    }

    async function fetchUnits() {
        const stationId = document.getElementById('station_select').value;
        const unitSelect = document.getElementById('unit_select');
        
        unitSelect.innerHTML = '<option value="">-- Select --</option>';
        document.getElementById('rate_input').value = '';
        calculateEnergy();
        
        if (!stationId) {
            unitSelect.innerHTML = '<option value="">-- Select Station First --</option>';
            return;
        }
        
        try {
            const response = await fetch(`../db/get_units.php?station_id=${stationId}`);
            const units = await response.json();
            
            units.forEach(u => {
                const option = document.createElement('option');
                option.value = u.id;
                option.setAttribute('data-rate', u.rate);
                option.setAttribute('data-power', u.power);
                option.textContent = `Unit #${u.id} (${u.type})`;
                unitSelect.appendChild(option);
            });
        } catch (error) {
            console.error('Error fetching units:', error);
        }
    }

    function calculateEnergy() {
        const unitSelect = document.getElementById('unit_select');
        const startTime = document.getElementById('start_time').value;
        const endTime = document.getElementById('end_time').value;
        const rateInput = document.getElementById('rate_input');
        const kwhInput = document.getElementById('kwh_input');

        const selected = unitSelect.options[unitSelect.selectedIndex];
        
        if(selected.value !== "") {
            rateInput.value = selected.getAttribute('data-rate');
            
            if (startTime && endTime) {
                const start = new Date(startTime);
                const end = new Date(endTime);
                const power = parseFloat(selected.getAttribute('data-power'));

                const diffMs = end - start;
                const diffHrs = diffMs / (1000 * 60 * 60);

                if (diffHrs > 0) {
                    kwhInput.value = (diffHrs * power).toFixed(2);
                } else {
                    kwhInput.value = "0.00";
                }
            }
        }
    }
    </script>
</body>
</html>

