<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$pageTitle = "";
$parentLink = "";
$parentTitle = "";
$grandparentLink = "";
$grandparentTitle = "";

switch ($currentPage) {
    case 'admin_dashboard.php':
        $pageTitle = "Dashboard";
        break;
    case 'manage_stations.php':
        $pageTitle = "Station Management";
        break;
    case 'add_station.php':
        $pageTitle = "Add Station";
        $parentTitle = "Station Management";
        $parentLink = "manage_stations.php";
        break;
    case 'edit_station.php':
        $pageTitle = "Edit Station";
        $parentTitle = "Station Management";
        $parentLink = "manage_stations.php";
        break;
    case 'manage_units.php':
        $pageTitle = "Charging Units";
        $parentTitle = "Station Management";
        $parentLink = "manage_stations.php";
        break;
    case 'add_unit.php':
        $pageTitle = "Add Unit";
        $parentTitle = "Charging Units";
        $parentLink = "javascript:history.back()"; 
        $grandparentTitle = "Station Management";
        $grandparentLink = "manage_stations.php";
        break;
    case 'edit_unit.php':
        $pageTitle = "Edit Unit";
        $parentTitle = "Charging Units";
        $parentLink = "javascript:history.back()";
        $grandparentTitle = "Station Management";
        $grandparentLink = "manage_stations.php";
        break;
    case 'manage_users.php':
        $pageTitle = "User Management";
        break;
    case 'register_user.php':
    case 'add_user.php':
        $pageTitle = "Register User";
        $parentTitle = "User Management";
        $parentLink = "manage_users.php";
        break;
    case 'edit_user.php':
        $pageTitle = "Edit User";
        $parentTitle = "User Management";
        $parentLink = "manage_users.php";
        break;
    case 'manage_vehicles.php':
        $pageTitle = "Vehicle Registry";
        break;
    case 'vehicle_form.php':
        $pageTitle = "Vehicle Form";
        $parentTitle = "Vehicle Registry";
        $parentLink = "manage_vehicles.php";
        break;
    case 'manage_issues.php':
        $pageTitle = "Fault Reports";
        break;
    case 'report_issue.php':
        $pageTitle = "Log a Fault";
        $parentTitle = "Fault Reports";
        $parentLink = "manage_issues.php";
        break;
    case 'manage_maintenance.php':
        $pageTitle = "Maintenance Log";
        break;
    case 'issue_details.php':
        $pageTitle = "Issue Details";
        $parentTitle = "Maintenance Log";
        $parentLink = "manage_maintenance.php";
        break;
    case 'manage_sessions.php':
        $pageTitle = "Charging Sessions";
        break;
    default:
        $pageTitle = ucfirst(str_replace('_', ' ', str_replace('.php', '', $currentPage)));
        break;
}
?>

<div class="breadcrumbs" style="font-size: 0.9rem; margin-bottom: 20px; color: #666; font-family: 'Segoe UI', sans-serif;">
    <a href="admin_dashboard.php" style="color: #E23E57; text-decoration: none;">Dashboard</a>
    
    <?php if ($grandparentLink): ?>
        > <a href="<?php echo $grandparentLink; ?>" style="color: #E23E57; text-decoration: none;"><?php echo $grandparentTitle; ?></a>
    <?php endif; ?>
    
    <?php if ($parentLink): ?>
        > <a href="<?php echo $parentLink; ?>" style="color: #E23E57; text-decoration: none;"><?php echo $parentTitle; ?></a>
    <?php endif; ?>
    
    <?php if ($currentPage !== 'admin_dashboard.php'): ?>
        > <span style="color: #333; font-weight: bold;"><?php echo $pageTitle; ?></span>
    <?php endif; ?>
</div>
