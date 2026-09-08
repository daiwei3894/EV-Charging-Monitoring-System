<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<style>
    :root { --sidebar-bg: #111111; --main-bg: #F8F9FA; --accent-red: #E23E57; }
    .sidebar { width: 260px; height: 100vh; background: var(--sidebar-bg); color: white; padding: 30px 20px; position: fixed; top: 0; left: 0; z-index: 1000; box-sizing: border-box; overflow-y: auto; }
    .sidebar h2 { color: var(--accent-red); letter-spacing: 2px; margin-bottom: 40px; margin-top: 0; }
    .nav-item { padding: 15px; margin-bottom: 10px; border-radius: 8px; color: #888; text-decoration: none; display: block; transition: 0.3s; }
    .nav-item:hover, .nav-item.active { background: #222; color: var(--accent-red); }
    .nav-item:not(.active) { border-left: 3px solid var(--accent-red); }
</style>
<div class="sidebar">
    <div style="text-align: center; margin-bottom: 40px;">
        <h2 style="font-size: 2.8rem; margin-bottom: 5px; letter-spacing: 4px;">EVO</h2>
        <div style="color: #888; font-size: 0.95rem;">
            Welcome, <span style="color: white; font-weight: bold;"><?= htmlspecialchars($_SESSION['name'] ?? 'User') ?></span>
        </div>
    </div>
    <a href="admin_dashboard.php" class="nav-item <?= $current_page == 'admin_dashboard.php' ? 'active' : '' ?>">Dashboard</a>
    
    <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'management'])): ?>
    <a href="analytics_dashboard.php" class="nav-item <?= $current_page == 'analytics_dashboard.php' ? 'active' : '' ?>">Analytics</a>
    <?php endif; ?>

    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <a href="manage_users.php" class="nav-item <?= $current_page == 'manage_users.php' || $current_page == 'register_user.php' || $current_page == 'edit_user.php' ? 'active' : '' ?>">User Management</a>
    <a href="manage_stations.php" class="nav-item <?= in_array($current_page, ['manage_stations.php', 'add_station.php', 'edit_station.php', 'manage_units.php', 'add_unit.php', 'edit_unit.php']) ? 'active' : '' ?>">Station Setup</a>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] !== 'management'): ?>
    <a href="manage_vehicles.php" class="nav-item <?= in_array($current_page, ['manage_vehicles.php', 'vehicle_form.php']) ? 'active' : '' ?>">Vehicle Registry</a>
    <a href="manage_sessions.php" class="nav-item <?= $current_page == 'manage_sessions.php' ? 'active' : '' ?>">Charging Sessions</a>
    <a href="report_issue.php" class="nav-item <?= in_array($current_page, ['report_issue.php', 'manage_issues.php']) ? 'active' : '' ?>">Fault Reports</a>
    <a href="manage_maintenance.php" class="nav-item <?= $current_page == 'manage_maintenance.php' ? 'active' : '' ?>">Maintenance Log</a>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <a href="backup_restore.php" class="nav-item <?= $current_page == 'backup_restore.php' ? 'active' : '' ?>">Backup & Restore</a>
    <?php endif; ?>
    
    <br><br>
    <a href="../auth/logout.php" style="color: var(--accent-red); text-decoration: none; font-weight: bold; padding: 15px; display: block; margin-bottom: 20px;">Sign Out</a>
</div>
