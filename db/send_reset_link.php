<?php
// Path fix: Since this file is already in the db/ folder, remove 'db/'
include "db_conn.php";

if (isset($_POST['email'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // 1. Check if user exists
    $user_check = mysqli_query($conn, "SELECT * FROM USER WHERE EMAIL='$email'");
    
    if (mysqli_num_rows($user_check) > 0) {
        $user_row = mysqli_fetch_assoc($user_check);
        $user_id = $user_row['USER_ID'];

        // 2. Generate secure token & expiry (30 mins from now)
        $token = bin2hex(random_bytes(32)); 
        $expiry = date("Y-m-d H:i:s", strtotime("+30 minutes"));

        // 3. Store in PASSWORD_RESET table using USER_ID
        $sql = "INSERT INTO PASSWORD_RESET (USER_ID, TOKEN, EXPIRY) VALUES ('$user_id', '$token', '$expiry')";
        
        if (mysqli_query($conn, $sql)) {
            // 4. PATH FIX: The reset link is now inside the auth/ folder
            // Simulation: Instead of mail(), we show the link on screen
            $reset_link = "http://localhost/evo/auth/reset_password.php?token=" . $token;
            
            echo "<div style='font-family:sans-serif; padding:20px; background:#f4f4f4; border-radius:10px; margin:20px;'>";
            echo "<h2 style='color:#E23E57;'>EVO System: Email Sent (Simulated)</h2>";
            echo "<p>To reset your password, click the link below:</p>";
            echo "<a href='$reset_link' style='color:#111; font-weight:bold;'>$reset_link</a>";
            echo "<p style='margin-top:20px; font-size:0.8rem; color:#666;'>If the link doesn't work, make sure your folder is named 'evo' in htdocs.</p>";
            echo "</div>";
        }
    } else {
        // PATH FIX: Send back to forgot_password.php inside the auth/ folder
        header("Location: ../auth/forgot_password.php?error=Email not found in system");
        exit();
    }
}
?>