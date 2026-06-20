<?php
// Path fix: Step out of auth/ to find the db folder
include "../db/db_conn.php";

$token_valid = false;
$email_to_reset = "";

if (isset($_GET['token'])) {
    $token = mysqli_real_escape_string($conn, $_GET['token']);
    $current_time = date("Y-m-d H:i:s");

    // Check if token exists and hasn't expired, joining with USER to get email for display
    $query = "SELECT p.USER_ID, u.EMAIL FROM PASSWORD_RESET p JOIN USER u ON p.USER_ID = u.USER_ID WHERE p.TOKEN='$token' AND p.EXPIRY > '$current_time'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $data = mysqli_fetch_assoc($result);
        $user_id_to_reset = $data['USER_ID'];
        $email_to_reset = $data['EMAIL'];
        $token_valid = true;
    }
}

if (!$token_valid) {
    // Path fix: login.php is in the same folder
    die("<div style='text-align:center; margin-top:50px; font-family:sans-serif; color:white;'>
            <h2>Invalid or Expired Link</h2>
            <p>Please request a new password reset link.</p>
            <a href='login.php' style='color:#E23E57;'>Back to Login</a>
         </div>");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EVO | New Password</title>
    <style>
        :root { --dark-bg: #111111; --accent-red: #E23E57; }
        body { background: var(--dark-bg); display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; font-family: 'Segoe UI', sans-serif; }
        .reset-card { background: white; padding: 40px; border-radius: 20px; width: 400px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        h2 { color: #333; margin-top: 0; }
        input { width: 100%; padding: 15px; margin: 10px 0; border: 1px solid #ddd; border-radius: 10px; box-sizing: border-box; }
        .btn { width: 100%; padding: 15px; background: var(--accent-red); color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; margin-top: 10px; }
    </style>
</head>
<body>

    <div class="reset-card">
        <h2>New Password</h2>
        <p style="color: #666; font-size: 0.9rem;">Resetting password for: <b><?php echo $email_to_reset; ?></b></p>
        
        <form action="../db/update_password_logic.php" method="POST">
            <input type="hidden" name="user_id" value="<?php echo $user_id_to_reset ?? ''; ?>">
            <input type="hidden" name="token" value="<?php echo $token; ?>">
            
            <input type="password" name="new_password" placeholder="Enter New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
            
            <button type="submit" class="btn">Update Password</button>
        </form>
    </div>

</body>
</html>