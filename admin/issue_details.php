<?php
session_start();
include "../db/db_conn.php";

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'operator'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: manage_maintenance.php");
    exit();
}

$issue_id = mysqli_real_escape_string($conn, $_GET['id']);

$sql = "SELECT i.*, u.NAME as reporter_name, c.CONNECTOR_TYPE, st.LOCATION as station_name, m.FEEDBACK, m.STATUS as maint_status, m.RESOLUTION_DATE
        FROM ISSUE i
        LEFT JOIN MAINTENANCE_LOG m ON i.ISSUE_ID = m.ISSUE_ID
        JOIN CHARGER_UNIT c ON i.UNIT_ID = c.UNIT_ID
        LEFT JOIN STATION st ON i.STATION_ID = st.STATION_ID
        LEFT JOIN USER u ON i.OPERATOR_ID = u.USER_ID
        WHERE i.ISSUE_ID = '$issue_id'";

$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    die("Issue not found.");
}

$issue = mysqli_fetch_assoc($result);
$status = $issue['maint_status'] ?? 'Pending';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EVO | Issue Details #<?php echo $issue_id; ?></title>
    <style>
        :root { --sidebar-bg: #111111; --main-bg: #F8F9FA; --accent-red: #E23E57; }
        body { display: flex; margin: 0; font-family: 'Segoe UI', sans-serif; background: var(--main-bg); min-height: 100vh; }
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar-bg); color: white; padding: 30px 20px; position: fixed; }
        .main-content { margin-left: 260px; padding: 40px; width: calc(100% - 260px); box-sizing: border-box; }
        .card { background: white; padding: 35px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); max-width: 800px; }
        
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 25px; border-bottom: 2px solid #f0f0f0; padding-bottom: 20px; }
        .header h1 { margin: 0 0 10px 0; color: #111; }
        .status-badge { padding: 8px 16px; border-radius: 20px; font-weight: bold; font-size: 0.9rem; }
        .Pending { background: #ffebee; color: #c62828; }
        .Resolved { background: #e8f5e9; color: #2e7d32; }

        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        .detail-item { background: #f9f9f9; padding: 15px; border-radius: 10px; }
        .detail-item label { display: block; font-size: 0.8rem; color: #666; text-transform: uppercase; font-weight: bold; margin-bottom: 5px; }
        .detail-item div { font-size: 1.1rem; color: #111; font-weight: 500; }
        
        .full-width { grid-column: span 2; }
        .note-box { background: #f5f5f5; padding: 20px; border-left: 4px solid #888; border-radius: 4px; font-family: monospace; white-space: pre-wrap; font-size: 0.95rem; line-height: 1.5; color: #333; }
        
        .btn-back { display: inline-block; padding: 10px 20px; background: #eee; color: #333; text-decoration: none; border-radius: 8px; font-weight: bold; margin-top: 20px; transition: 0.2s; }
        .btn-back:hover { background: #ddd; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <?php include 'breadcrumbs.php'; ?>
        <div class="card">
            <div class="header">
                <div>
                    <h1>Issue #<?php echo str_pad($issue['ISSUE_ID'], 4, '0', STR_PAD_LEFT); ?></h1>
                    <span style="color: #666; font-size: 0.9rem;">Reported on <?php echo date('d M Y', strtotime($issue['FAULT_DATE'])) . ' at ' . date('H:i', strtotime($issue['FAULT_TIME'])); ?></span>
                </div>
                <div class="status-badge <?php echo $status; ?>"><?php echo $status; ?></div>
            </div>

            <div class="detail-grid">
                <div class="detail-item">
                    <label>Station Location</label>
                    <div><?php echo htmlspecialchars($issue['station_name'] ?? 'Unknown'); ?></div>
                </div>
                <div class="detail-item">
                    <label>Charger Unit</label>
                    <div>Unit #<?php echo $issue['UNIT_ID']; ?> (<?php echo $issue['CONNECTOR_TYPE']; ?>)</div>
                </div>
                
                <div class="detail-item full-width">
                    <label>Issue Title</label>
                    <div style="font-size: 1.25rem; font-weight: bold;"><?php echo htmlspecialchars($issue['ISSUE_DESC']); ?></div>
                </div>

                <div class="detail-item">
                    <label>Priority Level</label>
                    <div style="color: <?php echo ($issue['PRIORITY']=='Critical') ? '#c62828' : (($issue['PRIORITY']=='High') ? '#ef6c00' : '#111'); ?>;">
                        <?php echo $issue['PRIORITY']; ?>
                    </div>
                </div>
                <div class="detail-item">
                    <label>Reported By</label>
                    <div><?php echo htmlspecialchars($issue['reporter_name'] ?? 'Unknown Operator'); ?></div>
                </div>

                <div class="detail-item full-width">
                    <label>Observation / Operator Notes</label>
                    <div class="note-box"><?php echo htmlspecialchars($issue['OPERATOR_NOTE'] ?? 'No additional details provided.'); ?></div>
                </div>
                
                <?php if ($status === 'Resolved'): ?>
                <div class="detail-item full-width" style="background: #e8f5e9; border: 1px solid #c8e6c9;">
                    <label style="color: #2e7d32;">Resolution Details</label>
                    <div><strong>Date:</strong> <?php echo date('d M Y H:i', strtotime($issue['RESOLUTION_DATE'])); ?></div>
                    <div style="margin-top: 10px;"><strong>Feedback:</strong> <?php echo htmlspecialchars($issue['FEEDBACK']); ?></div>
                </div>
                <?php endif; ?>
            </div>

            <a href="manage_maintenance.php" class="btn-back">&larr; Back to Log</a>
        </div>
    </div>

</body>
</html>

