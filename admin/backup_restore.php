<?php
session_start();
include "../db/db_conn.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$tables = [];
$res = mysqli_query($conn, "SHOW TABLES");
while ($r = mysqli_fetch_row($res)) {
    $tables[] = $r[0];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EVO | Backup & Restore</title>
    <style>
        :root { --sidebar-bg: #111111; --main-bg: #F8F9FA; --accent-red: #E23E57; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--main-bg); margin: 0; display: flex; }
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar-bg); color: white; padding: 20px; position: fixed; }
        .main-content { margin-left: 280px; padding: 40px; width: calc(100% - 280px); }
        .card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-bottom: 30px; max-width: 600px; }
        
        .header { margin-bottom: 30px; }
        .header h1 { margin: 0 0 5px 0; color: #111; }
        
        .btn { padding: 15px 20px; border-radius: 8px; font-weight: bold; cursor: pointer; text-decoration: none; border: none; display: inline-block; font-size: 1rem; transition: 0.3s; }
        .btn-backup { background: #111; color: white; }
        .btn-backup:hover { background: #333; }
        .btn-restore { background: var(--accent-red); color: white; margin-top: 15px; }
        .btn-restore:hover { background: #c82333; }
        
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; }
        .alert-success { background: #e8f5e9; color: #2e7d32; }
        .alert-error { background: #ffebee; color: #c62828; }
        
        input[type="file"] { padding: 15px; border: 1px solid #ddd; border-radius: 8px; width: 100%; box-sizing: border-box; margin-bottom: 15px; background: #fafafa; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <?php include 'breadcrumbs.php'; ?>
        <div class="header">
            <h1>System Backup & Restore</h1>
            <p style="color: #666; margin:0;">Safeguard the database or recover from a previous backup.</p>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_GET['msg']); ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>

        <div class="card">
            <h2 style="margin-top: 0;">Export Database</h2>
            <p style="color: #555; font-size: 0.9rem; margin-bottom: 20px;">Select tables and download a SQL dump.</p>
            <form action="../db/backup_db.php" method="POST">
                <div style="margin-bottom: 15px;">
                    <label style="font-weight: bold; cursor: pointer;"><input type="checkbox" id="selectAllBackup" checked> Select All Tables</label>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px;">
                    <?php foreach ($tables as $t): ?>
                        <label><input type="checkbox" name="backup_tables[]" class="backup-cb" value="<?php echo htmlspecialchars($t); ?>" checked> <?php echo htmlspecialchars($t); ?></label>
                    <?php endforeach; ?>
                </div>
                <button type="submit" class="btn btn-backup">Download Backup (.sql)</button>
            </form>
        </div>

        <div class="card">
            <h2 style="margin-top: 0; color: var(--accent-red);">Restore Database</h2>
            <p style="color: #555; font-size: 0.9rem; margin-bottom: 20px;">Upload a previously downloaded <b>.sql</b> file. <br><strong style="color: var(--accent-red);">Warning:</strong> This will execute the uploaded SQL file and overwrite corresponding data!</p>
            
            <form action="../db/restore_db.php" method="POST" enctype="multipart/form-data">
                <input type="file" name="backup_file" accept=".sql" required>
                <button type="submit" class="btn btn-restore" onclick="return confirm('WARNING: Are you absolutely sure you want to restore from this file? This action cannot be undone.')">Upload & Restore</button>
            </form>
        </div>
        <div class="card">
            <h2 style="margin-top: 0; color: #d32f2f;">Drop Tables</h2>
            <p style="color: #555; font-size: 0.9rem; margin-bottom: 20px;">Select tables to completely drop (delete) from the database. <br><strong style="color: #d32f2f;">Critical Warning:</strong> This will permanently delete the selected tables and ALL their data!</p>
            
            <form action="../db/drop_db.php" method="POST">
                <div style="margin-bottom: 15px;">
                    <label style="font-weight: bold; cursor: pointer;"><input type="checkbox" id="selectAllDrop"> Select All Tables</label>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px;">
                    <?php foreach ($tables as $t): ?>
                        <label><input type="checkbox" name="drop_tables[]" class="drop-cb" value="<?php echo htmlspecialchars($t); ?>"> <?php echo htmlspecialchars($t); ?></label>
                    <?php endforeach; ?>
                </div>
                <button type="submit" class="btn" style="background: #d32f2f; color: white;" onclick="return confirm('CRITICAL WARNING: Are you absolutely sure you want to PERMANENTLY DROP the selected tables? This action cannot be undone.')">Drop Selected Tables</button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('selectAllBackup').addEventListener('change', function() {
            let cbs = document.querySelectorAll('.backup-cb');
            cbs.forEach(cb => cb.checked = this.checked);
        });
        document.getElementById('selectAllDrop').addEventListener('change', function() {
            let cbs = document.querySelectorAll('.drop-cb');
            cbs.forEach(cb => cb.checked = this.checked);
        });
    </script>
</body>
</html>

