<?php
session_start();
include "../db/db_conn.php";

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'operator'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Fetch Issues joined with User/Unit info
$sql = "SELECT i.*, m.FEEDBACK, m.STATUS as maint_status, u.NAME as op_name 
        FROM ISSUE i 
        LEFT JOIN MAINTENANCE_LOG m ON i.ISSUE_ID = m.ISSUE_ID
        JOIN USER u ON i.OPERATOR_ID = u.USER_ID
        ORDER BY i.FAULT_DATE DESC, i.FAULT_TIME DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EVO Admin | Fault Reports</title>
    <style>
        :root { --sidebar-bg: #111111; --main-bg: #F8F9FA; --accent-red: #E23E57; }
        body { display: flex; margin: 0; font-family: 'Segoe UI', sans-serif; background: var(--main-bg); min-height: 100vh; }
        
        /* SIDEBAR SECTION */
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar-bg); color: white; padding: 30px 20px; position: fixed; }
        .sidebar h2 { color: var(--accent-red); letter-spacing: 2px; margin-bottom: 40px; }
        .nav-item { padding: 15px; margin-bottom: 10px; border-radius: 8px; color: #888; text-decoration: none; display: block; transition: 0.3s; }
        .nav-item:hover, .nav-item.active { background: #222; color: var(--accent-red); }
        .sign-out { color: var(--accent-red); text-decoration: none; font-weight: bold; margin-top: 50px; display: block; padding: 15px; }

        /* MAIN CONTENT SECTION */
        .main-content { margin-left: 260px; padding: 40px; width: calc(100% - 280px); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        
        /* YOUR ORIGINAL ISSUE CARD DESIGN */
        .issue-card { background: white; padding: 25px; border-radius: 12px; margin-bottom: 25px; border-left: 6px solid #ccc; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .High { border-left-color: var(--accent-red); }
        .Medium { border-left-color: #f39c12; }
        .Low { border-left-color: #27ae60; }
        .Critical { border-left-color: #000; }
        
        .log-form { background: #fdfdfd; padding: 20px; border-radius: 10px; margin-top: 20px; border: 1px solid #eee; }
        textarea { width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #ddd; margin-top: 10px; box-sizing: border-box; }
        .btn-resolve { background: var(--sidebar-bg); color: white; border: none; padding: 10px 25px; border-radius: 8px; cursor: pointer; margin-top: 10px; font-weight: bold; }
        .btn-resolve:hover { background: var(--accent-red); }
        
        .status-resolved { background: #e8f5e9; padding: 15px; border-radius: 10px; color: #2e7d32; font-weight: 500; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <?php include 'breadcrumbs.php'; ?>
        <div class="header">
            <h1>Fault Reports</h1>
            <span style="color: #666;"><?php echo date('l, d F Y'); ?></span>
        </div>

                <div style="display: flex; gap: 15px; margin-bottom: 25px; clear: both;">
            <input type="text" id="searchInput" placeholder="Search Issue Title or Notes..." style="flex: 1; padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
            <select id="filterPriority" style="padding: 12px; border-radius: 8px; border: 1px solid #ddd; width: 180px;">
                <option value="all">All Priorities</option>
                <option value="critical">Critical</option>
                <option value="high">High</option>
                <option value="medium">Medium</option>
                <option value="low">Low</option>
            </select>
        </div>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <div class="issue-card <?php echo $row['PRIORITY']; ?>">
                <div style="float: right; text-align: right;">
                    <span style="font-weight: bold; color: #444;"><?php echo $row['PRIORITY']; ?> Priority</span><br>
                    <small style="color: #999;"><?php echo $row['FAULT_DATE']; ?> | <?php echo $row['FAULT_TIME']; ?></small>
                </div>
                
                <h3 style="margin-top: 0;">Unit #<?php echo $row['UNIT_ID']; ?>: <?php echo $row['ISSUE_DESC']; ?></h3>
                <p style="color: #555; margin-bottom: 5px;"><strong>Operator Observations:</strong></p>
                <p style="color: #666; background: #f9f9f9; padding: 10px; border-radius: 5px;"><?php echo $row['OPERATOR_NOTE']; ?></p>
                <p style="font-size: 0.85rem; color: #888;">Reported by: <strong><?php echo $row['op_name']; ?></strong></p>

                <?php if (!$row['maint_status'] || $row['maint_status'] != 'Resolved') { ?>
                    <form action="../db/maintenance_logic.php" method="POST" class="log-form">
                        <input type="hidden" name="issue_id" value="<?php echo $row['ISSUE_ID']; ?>">
                        <label style="font-weight: bold; font-size: 0.9rem;">Maintenance Resolution Note:</label>
                        <textarea name="feedback" placeholder="Describe the repairs or resolution steps..." required></textarea>
                        
                        <div style="display: flex; gap: 15px; align-items: center; margin-top: 15px;">
                            <select name="status" style="padding: 10px; border-radius: 8px; border: 1px solid #ddd;">
                                <option value="In Progress">In Progress</option>
                                <option value="Resolved">Mark as Resolved</option>
                            </select>
                            <button type="submit" class="btn-resolve">Update Status</button>
                        </div>
                    </form>
                <?php } else { ?>
                    <div class="status-resolved">
                        <strong>âœ“ Resolved:</strong> <?php echo $row['FEEDBACK']; ?>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>

    <script>
        document.getElementById('searchInput').addEventListener('keyup', filterCards);
        document.getElementById('filterPriority').addEventListener('change', filterCards);

        function filterCards() {
            let search = document.getElementById('searchInput').value.toLowerCase();
            let priority = document.getElementById('filterPriority').value.toLowerCase();
            let cards = document.querySelectorAll('.issue-card');

            cards.forEach(card => {
                let text = card.textContent.toLowerCase();
                // Check if card has the class corresponding to priority
                let hasPriorityClass = false;
                if (priority === 'all') {
                    hasPriorityClass = true;
                } else if (priority === 'critical' && card.classList.contains('Critical')) {
                    hasPriorityClass = true;
                } else if (priority === 'high' && card.classList.contains('High')) {
                    hasPriorityClass = true;
                } else if (priority === 'medium' && card.classList.contains('Medium')) {
                    hasPriorityClass = true;
                } else if (priority === 'low' && card.classList.contains('Low')) {
                    hasPriorityClass = true;
                }
                
                let matchesSearch = text.includes(search);

                card.style.display = (matchesSearch && hasPriorityClass) ? '' : 'none';
            });
        }
    </script>
</body>
</html>


