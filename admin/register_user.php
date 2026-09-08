<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EVO | Register User</title>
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
        <h1>Register New User</h1>
        <p style="color: #666;">Create a new user account for the system.</p>

        <div class="form-card">
            <form action="../db/add_user_logic.php" method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" required placeholder="e.g. John Doe">
                </div>

                <div class="form-group">
                    <label>Email / Username</label>
                    <input type="email" name="email" required placeholder="e.g. john@example.com">
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="Enter strong password">
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <select name="role" required>
                        <option value="Admin">Admin</option>
                        <option value="Operator">Operator</option>
                        <option value="Management">Management</option>
                    </select>
                </div>

                <button type="submit" class="btn-submit">Register User</button>
            </form>
        </div>
        <a href="manage_users.php" class="back-link">Back to User Management</a>
    </div>

</body>
</html>

