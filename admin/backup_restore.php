<?php
session_start();
include "../db/db_conn.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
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
            <p style="color: #555; font-size: 0.9rem; margin-bottom: 20px;">Download a complete SQL dump of the current system data (all stations, chargers, sessions, users, etc).</p>
            <a href="../db/backup_db.php" class="btn btn-backup">Download Backup (.sql)</a>
        </div>

        <div class="card">
            <h2 style="margin-top: 0; color: var(--accent-red);">Restore Database</h2>
            <p style="color: #555; font-size: 0.9rem; margin-bottom: 20px;">Upload a previously downloaded <b>.sql</b> file. <br><strong style="color: var(--accent-red);">Warning:</strong> This will completely overwrite the existing database!</p>
            
            <form action="../db/restore_db.php" method="POST" enctype="multipart/form-data">
                <input type="file" name="backup_file" accept=".sql" required>
                <button type="submit" class="btn btn-restore" onclick="return confirm('WARNING: Are you absolutely sure you want to overwrite the entire database? This action cannot be undone.')">Upload & Restore</button>
            </form>
        </div>
    </div>

</body>
</html>
