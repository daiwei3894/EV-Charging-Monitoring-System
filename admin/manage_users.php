<?php
session_start();
// Path fix: Step out of admin/ to find db folder
include "../db/db_conn.php";

// Path fix: Step out to find auth folder
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php?error=Unauthorized");
    exit();
}

// Fetch all users from database
$sql = "SELECT * FROM USER";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EVO | User Management</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #F8F9FA; margin: 0; display: flex; }
        
        /* Reusing your Sidebar Logic */
        .sidebar { width: 260px; height: 100vh; background: #111; color: white; padding: 20px; position: fixed; }
        .main-content { margin-left: 280px; padding: 40px; width: calc(100% - 280px); }
        
        /* Table Styling */
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        th { background: #E23E57; color: white; padding: 15px; text-align: left; }
        td { padding: 15px; border-bottom: 1px solid #eee; color: #333; }
        tr:hover { background: #f9f9f9; }

        /* Status Badges */
        .badge { padding: 5px 10px; border-radius: 5px; font-size: 0.8rem; font-weight: bold; text-transform: uppercase; }
        .admin { background: #ffebee; color: #E23E57; }
        .operator { background: #e3f2fd; color: #1976d2; }
        .management { background: #f1f8e9; color: #689f38; }

        .btn-add { background: #111; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; float: right; margin-bottom: 20px; }
        .logout-btn { color: #E23E57; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <?php include 'breadcrumbs.php'; ?>
        <h1>User Management</h1>
        <a href="register_user.php" class="btn-add">+ Register New User</a>

        <div style="display: flex; gap: 15px; margin-bottom: 20px; clear: both; padding-top: 20px;">
            <input type="text" id="searchInput" placeholder="Search by Name, Email, or ID..." style="flex: 1; padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
            <select id="filterSelect" style="padding: 12px; border-radius: 8px; border: 1px solid #ddd; width: 250px;">
                <option value="all">All Roles</option>
                <option value="admin">Admin</option>
                <option value="operator">Operator</option>
                <option value="management">Management</option>
            </select>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['USER_ID']; ?></td>
                    <td><?php echo $row['NAME']; ?></td>
                    <td><?php echo $row['EMAIL']; ?></td>
                    <td>
                        <span class="badge <?php echo strtolower($row['ROLE']); ?>">
                            <?php echo $row['ROLE']; ?>
                        </span>
                    </td>
                    <td>
                        <a href="edit_user.php?id=<?php echo $row['USER_ID']; ?>" style="color: #1976d2; margin-right: 10px; text-decoration: none;">Edit</a>
                        <a href="delete_user.php?id=<?php echo $row['USER_ID']; ?>" style="color: #d32f2f; text-decoration: none;" onclick="return confirm('Delete this user?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <script>
        document.getElementById('searchInput').addEventListener('keyup', filterTable);
        document.getElementById('filterSelect').addEventListener('change', filterTable);

        function filterTable() {
            let search = document.getElementById('searchInput').value.toLowerCase();
            let filter = document.getElementById('filterSelect').value.toLowerCase();
            let rows = document.querySelectorAll('tbody tr');

            rows.forEach(row => {
                let text = row.textContent.toLowerCase();
                let roleCell = row.cells[3].textContent.toLowerCase();
                
                let matchesSearch = text.includes(search);
                let matchesFilter = filter === 'all' || roleCell.includes(filter);

                row.style.display = (matchesSearch && matchesFilter) ? '' : 'none';
            });
        }
    </script>
</body>
</html>

