<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

include "../db/db_conn.php";

if (!isset($_GET['id'])) {
    header("Location: manage_users.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$sql = "SELECT * FROM USER WHERE USER_ID = '$id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) === 0) {
    header("Location: manage_users.php");
    exit();
}

$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EVO | Edit User</title>
    <style>
        :root { --accent-red: #E23E57; --dark-bg: #111111; }
        body { font-family: 'Segoe UI', sans-serif; background: #F8F9FA; display: flex; margin: 0; }
        .sidebar { width: 260px; height: 100vh; background: var(--dark-bg); color: white; padding: 20px; position: fixed; }
        .main-content { margin-left: 280px; padding: 40px; width: 100%; max-width: 800px; }
        
        .form-card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; color: #333; }
        input, select { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        
        .btn-submit { background: var(--dark-bg); color: white; padding: 15px 30px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        .btn-submit:hover { background: var(--accent-red); }
        .back-link { color: var(--accent-red); text-decoration: none; font-size: 0.9rem; display: inline-block; margin-top: 20px; }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <?php include 'breadcrumbs.php'; ?>
        <h1>Edit User</h1>
        <p style="color: #666;">Modify user account details.</p>

        <div class="form-card">
            <form action="../db/edit_user_logic.php" method="POST">
                <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user['USER_ID']); ?>">
                
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" required value="<?php echo htmlspecialchars($user['NAME']); ?>">
                </div>

                <div class="form-group">
                    <label>Email / Username</label>
                    <input type="email" name="email" required value="<?php echo htmlspecialchars($user['EMAIL']); ?>">
                </div>

                <div class="form-group">
                    <label>Password (Leave blank to keep unchanged)</label>
                    <input type="password" name="password" placeholder="Enter new password">
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <select name="role" required>
                        <option value="Admin" <?php if(strtolower($user['ROLE']) == 'admin') echo 'selected'; ?>>Admin</option>
                        <option value="Operator" <?php if(strtolower($user['ROLE']) == 'operator') echo 'selected'; ?>>Operator</option>
                        <option value="Management" <?php if(strtolower($user['ROLE']) == 'management') echo 'selected'; ?>>Management</option>
                    </select>
                </div>

                <button type="submit" class="btn-submit">Update User</button>
            </form>
        </div>
        <a href="manage_users.php" class="back-link">Back to User Management</a>
    </div>

</body>
</html>

