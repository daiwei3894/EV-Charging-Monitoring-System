<?php
session_start();
include "../db/db_conn.php";

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'operator'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Fetch Stations for the dropdown
$stations = mysqli_query($conn, "SELECT STATION_ID, LOCATION FROM STATION");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EVO Admin | Report Issue</title>
    <style>
        :root { --sidebar-bg: #111111; --main-bg: #F8F9FA; --accent-red: #E23E57; }
        body { display: flex; margin: 0; font-family: 'Segoe UI', sans-serif; background: var(--main-bg); min-height: 100vh; overflow-x: hidden; }
        
        /* Sidebar Styling */
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar-bg); color: white; padding: 30px 20px; position: fixed; left: 0; top: 0; }
        .sidebar h2 { color: var(--accent-red); letter-spacing: 2px; margin-bottom: 40px; }
        .nav-item { padding: 15px; margin-bottom: 10px; border-radius: 8px; color: #888; text-decoration: none; display: block; transition: 0.3s; }
        .nav-item:hover, .nav-item.active { background: #222; color: var(--accent-red); }
        .sign-out { color: var(--accent-red); text-decoration: none; font-weight: bold; margin-top: 50px; display: block; padding: 15px; }

        /* Main Content - Pushed by fixed sidebar */
        .main-content { margin-left: 260px; padding: 40px; width: calc(100% - 260px); box-sizing: border-box; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        
        /* Form Card Styling */
        .card { 
            background: white; 
            padding: 40px; 
            border-radius: 15px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.05); 
            max-width: 800px; 
            width: 100%;
        }
        
        .form-group { margin-bottom: 25px; }
        label { display: block; font-weight: bold; margin-bottom: 10px; color: #333; font-size: 0.95rem; }
        input, select, textarea { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ddd; 
            border-radius: 8px; 
            box-sizing: border-box; 
            background-color: #fff;
            font-size: 0.95rem;
        }
        textarea { height: 150px; resize: none; font-family: inherit; }
        
        .btn-submit { 
            background: var(--sidebar-bg); 
            color: white; 
            border: none; 
            padding: 18px; 
            width: 100%; 
            border-radius: 10px; 
            font-weight: bold; 
            cursor: pointer; 
            font-size: 1rem;
            transition: 0.3s; 
        }
        .btn-submit:hover { background: var(--accent-red); }

        .msg-alert { padding: 15px; background: #e8f5e9; color: #2e7d32; border-radius: 8px; margin-bottom: 25px; font-weight: bold; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <?php include 'breadcrumbs.php'; ?>
        <div class="header">
            <h1>Report New Issue</h1>
            <span style="color: #666;"><?php echo date('l, d F Y'); ?></span>
        </div>

        <?php if(isset($_GET['error'])): ?>
            <div class="msg-alert" style="background: #ffebee; color: #c62828;"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>
        <?php if(isset($_GET['msg'])): ?>
            <div class="msg-alert"><?php echo htmlspecialchars($_GET['msg']); ?></div>
        <?php endif; ?>

        <div class="card">
            <form action="../db/issue_logic.php" method="POST">
                <div class="form-group">
                    <label>Station</label>
                    <select name="station_id" id="stationSelect" required onchange="fetchUnits()">
                        <option value="">-- Select Station --</option>
                        <?php while($s = mysqli_fetch_assoc($stations)): ?>
                            <option value="<?php echo $s['STATION_ID']; ?>">
                                <?php echo htmlspecialchars($s['LOCATION']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Affected Charger Unit</label>
                    <select name="unit_id" id="unitSelect" required>
                        <option value="">-- Select Station First --</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Issue Title</label>
                    <input type="text" name="issue_desc" placeholder="Brief title of the problem" required>
                </div>

                <div class="form-group">
                    <label>Priority Level</label>
                    <select name="priority">
                        <option value="Low">Low</option>
                        <option value="Medium" selected>Medium</option>
                        <option value="High">High</option>
                        <option value="Critical">Critical</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Fault Date</label>
                    <input type="date" name="fault_date" required value="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="form-group">
                    <label>Fault Time</label>
                    <input type="time" name="fault_time" required value="<?php echo date('H:i'); ?>">
                </div>

                <div class="form-group">
                    <label>Observation Details</label>
                    <textarea name="operator_note" placeholder="Describe the fault in detail (e.g., error codes, visual damage)..."></textarea>
                </div>

                <button type="submit" class="btn-submit">Submit Fault Report</button>
            </form>
        </div>
    </div>

    <script>
    function fetchUnits() {
        const stationId = document.getElementById('stationSelect').value;
        const unitSelect = document.getElementById('unitSelect');
        
        // Reset Unit Dropdown
        unitSelect.innerHTML = '<option value="">-- Select Station First --</option>';
        
        if(stationId) {
            unitSelect.innerHTML = '<option value="">Loading units...</option>';
            
            fetch('../db/get_units.php?station_id=' + stationId)
            .then(response => response.json())
            .then(data => {
                unitSelect.innerHTML = '<option value="">-- Select Unit --</option>';
                if(data.length > 0) {
                    data.forEach(unit => {
                        const option = document.createElement('option');
                        option.value = unit.id;
                        option.textContent = 'Unit #' + unit.id + ' (' + unit.type + ')';
                        unitSelect.appendChild(option);
                    });
                } else {
                    unitSelect.innerHTML = '<option value="">-- No units available --</option>';
                }
            })
            .catch(err => {
                console.error(err);
                unitSelect.innerHTML = '<option value="">-- Error loading units --</option>';
            });
        }
    }
    </script>
</body>
</html>

