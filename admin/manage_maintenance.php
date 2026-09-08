<?php
session_start();
include "../db/db_conn.php";

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'operator'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Fetch Issues joined with Maintenance Logs and Unit Info
$sql = "SELECT i.*, m.FEEDBACK, m.STATUS as maint_status, m.RESOLUTION_DATE, c.CONNECTOR_TYPE
        FROM ISSUE i 
        LEFT JOIN MAINTENANCE_LOG m ON i.ISSUE_ID = m.ISSUE_ID
        JOIN CHARGER_UNIT c ON i.UNIT_ID = c.UNIT_ID
        ORDER BY i.FAULT_DATE DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EVO Admin | Maintenance Log</title>
    <style>
        :root { --sidebar-bg: #111111; --main-bg: #F8F9FA; --accent-red: #E23E57; }
        body { display: flex; margin: 0; font-family: 'Segoe UI', sans-serif; background: var(--main-bg); min-height: 100vh; }
        
        /* Sidebar */
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar-bg); color: white; padding: 30px 20px; position: fixed; }
        .sidebar h2 { color: var(--accent-red); letter-spacing: 2px; margin-bottom: 40px; }
        .nav-item { padding: 15px; margin-bottom: 10px; border-radius: 8px; color: #888; text-decoration: none; display: block; transition: 0.3s; }
        .nav-item:hover, .nav-item.active { background: #222; color: var(--accent-red); }
        .sign-out { color: var(--accent-red); text-decoration: none; font-weight: bold; margin-top: 50px; display: block; padding: 15px; }

        /* Content */
        .main-content { margin-left: 260px; padding: 40px; width: calc(100% - 260px); box-sizing: border-box; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }

        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 15px; border-bottom: 1px solid #eee; }
        th { color: #666; font-size: 0.8rem; text-transform: uppercase; }
        
        .status-pill { padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; }
        .Pending { background: #ffebee; color: #c62828; }
        .Resolved { background: #e8f5e9; color: #2e7d32; }
        .In-Progress { background: #fff3e0; color: #ef6c00; }
        .Deleted { background: #bdbdbd; color: #ffffff; }
        .clickable-row:hover { background: #f0f0f0; transition: background 0.2s; }

        .btn-resolve { color: var(--accent-red); text-decoration: none; font-weight: bold; font-size: 0.85rem; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <?php include 'breadcrumbs.php'; ?>
        <div class="header">
            <h1>Maintenance Activity Log</h1>
            <span style="color: #666;"><?php echo date('l, d F Y'); ?></span>
        </div>

                <div style="display: flex; gap: 15px; margin-bottom: 20px; clear: both;">
            <input type="text" id="searchInput" placeholder="Search Issue Desc or Notes..." style="flex: 1; padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
            <select id="filterStatus" style="padding: 12px; border-radius: 8px; border: 1px solid #ddd; width: 180px;">
                <option value="all">All Status</option>
                <option value="pending">Pending</option>
                <option value="in progress">In Progress</option>
                <option value="resolved">Resolved</option>
            </select>
            <select id="filterPriority" style="padding: 12px; border-radius: 8px; border: 1px solid #ddd; width: 180px;">
                <option value="all">All Priorities</option>
                <option value="critical">Critical</option>
                <option value="high">High</option>
                <option value="medium">Medium</option>
                <option value="low">Low</option>
            </select>
        </div>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Unit</th>
                        <th>Fault Reported</th>
                        <th>Operator Note</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Resolution Feedback</th>
                        <th>Resolved Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { 
                        $status = $row['maint_status'] ?? 'Pending';
                    ?>
                    <tr class="clickable-row" onclick="window.location='issue_details.php?id=<?php echo $row['ISSUE_ID']; ?>'" style="cursor: pointer;">
                        <td>
                            <strong>Unit #<?php echo $row['UNIT_ID']; ?></strong><br>
                            <small><?php echo $row['CONNECTOR_TYPE']; ?></small>
                        </td>
                        <td>
                            <strong><?php echo $row['ISSUE_DESC']; ?></strong><br>
                            <small style="color: #999;"><?php echo $row['FAULT_DATE']; ?></small>
                        </td>
                        <td>
                            <small style="color: #555;">
                                <?php echo !empty($row['OPERATOR_NOTE']) ? htmlspecialchars($row['OPERATOR_NOTE']) : '-'; ?>
                            </small>
                        </td>
                        <td>
                            <?php 
                                $priority = $row['PRIORITY'] ?? 'Unknown';
                                $pColor = '#666';
                                if($priority == 'Critical') $pColor = '#b71c1c';
                                elseif($priority == 'High') $pColor = '#e53935';
                                elseif($priority == 'Medium') $pColor = '#fb8c00';
                                elseif($priority == 'Low') $pColor = '#43a047';
                            ?>
                            <strong style="color: <?php echo $pColor; ?>;"><?php echo htmlspecialchars($priority); ?></strong>
                        </td>
                        <td onclick="event.stopPropagation();">
                            <?php if ($status == 'Resolved' || $status == 'Deleted') { ?>
                                <span class="status-pill <?php echo str_replace(' ', '-', $status); ?>">
                                    <?php echo $status; ?>
                                </span>
                            <?php } else { ?>
                                <select onchange="updateStatus('<?php echo $row['ISSUE_ID']; ?>', this.value, this)" data-original="<?php echo $status; ?>" style="padding: 5px; border-radius: 5px; border: 1px solid #ddd;">
                                    <option value="Pending" <?php echo $status == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="In Progress" <?php echo $status == 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                                    <option value="Resolved">Resolved</option>
                                    <option value="Deleted">Delete</option>
                                </select>
                            <?php } ?>
                        </td>
                        <td>
                            <small style="color: #666;">
                                <?php echo $row['FEEDBACK'] ?? '<em>Waiting for operator...</em>'; ?>
                            </small>
                        </td>
                        <td>
                            <?php echo ($row['RESOLUTION_DATE']) ? date('d M Y', strtotime($row['RESOLUTION_DATE'])) : '-'; ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

            <script>
    function updateStatus(issueId, newStatus, element) {
        if (!confirm('Change status to ' + newStatus + '?')) {
            element.value = element.getAttribute('data-original');
            return;
        }

        const row = element.closest('tr');
        
        fetch('../db/update_maintenance.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'issue_id=' + encodeURIComponent(issueId) + '&status=' + encodeURIComponent(newStatus)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (newStatus === 'Resolved' || newStatus === 'Deleted') {
                    const td = element.parentElement;
                    td.innerHTML = `<span class="status-pill ${newStatus.replace(' ', '-')}">${newStatus}</span>`;
                } else {
                    element.setAttribute('data-original', newStatus);
                }
                
                if (data.resolution_date) {
                    row.cells[6].innerText = data.resolution_date; // Fix: Column 6 is Resolved Date
                }
                filterTable(); // Re-run filter after update
            } else {
                alert('Error updating status: ' + data.message);
                element.value = element.getAttribute('data-original');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating the status.');
            element.value = element.getAttribute('data-original');
        });
    }

    document.getElementById('searchInput').addEventListener('keyup', filterTable);
    document.getElementById('filterStatus').addEventListener('change', filterTable);
    document.getElementById('filterPriority').addEventListener('change', filterTable);

    function filterTable() {
        let search = document.getElementById('searchInput').value.toLowerCase();
        let status = document.getElementById('filterStatus').value.toLowerCase();
        let priority = document.getElementById('filterPriority').value.toLowerCase();
        let rows = document.querySelectorAll('tbody tr');

        rows.forEach(row => {
            if (row.cells.length < 5) return;

            let text = row.textContent.toLowerCase();
            let priorityCell = row.cells[3].textContent.toLowerCase();
            
            // Fix: correctly read the selected value if it's a dropdown
            let statusCell = "";
            let select = row.cells[4].querySelector('select');
            if (select) {
                statusCell = select.value.toLowerCase();
            } else {
                statusCell = row.cells[4].textContent.toLowerCase().trim();
            }
            
            let matchesSearch = text.includes(search);
            let matchesStatus = status === 'all' || statusCell.includes(status) || statusCell === status;
            let matchesPriority = priority === 'all' || priorityCell.includes(priority);

            row.style.display = (matchesSearch && matchesStatus && matchesPriority) ? '' : 'none';
        });
    }
    </script>
</body>
</html>




