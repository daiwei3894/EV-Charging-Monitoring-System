<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EVO | System Access</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --dark-bg: #111111;
            --accent-red: #E23E57;
            --card-white: #FFFFFF;
            --text-main: #333333;
            --text-sub: #777777;
            --input-fill: #F0F2F5;
        }

        body, html {
            margin: 0; padding: 0; height: 100%;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
        }

        .split-container { display: flex; height: 100vh; width: 100vw; }

        .left-side {
            flex: 1; background-color: var(--dark-bg);
            display: flex; flex-direction: column;
            justify-content: center; align-items: center;
            padding: 10%; color: #FFFFFF; position: relative;
        }

        .system-logo {
            font-size: 8rem; font-weight: bold; color: var(--accent-red);
            letter-spacing: -5px; margin-bottom: 20px;
        }

        .tagline {
            font-size: 1.1rem; color: #AAAAAA;
            text-transform: uppercase; letter-spacing: 4px;
            text-align: center; line-height: 1.8; max-width: 80%;
        }

        .right-side {
            flex: 1; background-color: var(--accent-red);
            display: flex; justify-content: center; align-items: center;
            position: relative;
        }

        .login-card {
            background-color: var(--card-white);
            width: 450px; padding: 50px 40px;
            border-radius: 20px; box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            position: absolute; left: -100px; z-index: 10;
        }

        .welcome-text { font-size: 2.2rem; font-weight: bold; color: var(--text-main); margin-bottom: 5px; }
        .sub-welcome { font-size: 1rem; color: var(--text-sub); margin-bottom: 35px; }

        .form-group { margin-bottom: 20px; }
        input, select {
            width: 100%; padding: 15px; background-color: var(--input-fill);
            border: 1px solid transparent; border-radius: 10px;
            font-size: 1rem; box-sizing: border-box; transition: all 0.3s ease;
        }

        input:focus, select:focus {
            outline: none; border-color: rgba(226, 62, 87, 0.4); background-color: #FFFFFF;
        }

        .action-row { display: flex; justify-content: space-between; align-items: center; font-size: 0.9rem; margin-bottom: 35px; }
        .remember-me { display: flex; align-items: center; color: var(--text-sub); }
        .remember-me input { width: auto; margin-right: 10px; }
        .forgot-pass { color: var(--accent-red); text-decoration: none; }

        .login-btn {
            width: 100%; padding: 18px; background-color: var(--dark-bg);
            color: #FFFFFF; border: none; border-radius: 12px;
            font-size: 1.1rem; font-weight: bold; cursor: pointer; transition: background-color 0.3s ease;
        }

        .login-btn:hover { background-color: #333333; }

        .card-footer {
            margin-top: 35px; text-align: center; font-size: 0.85rem;
            color: var(--text-sub); border-top: 1px solid #EEEEEE; padding-top: 20px;
        }

        .developer-name { color: var(--text-main); font-weight: bold; }
    </style>
</head>
<body>

    <div class="split-container">
        <div class="left-side">
            <div class="system-logo">EVO</div>
            <div class="tagline">INTEGRATED.. CHARGING.. DATA.. MONITORING.. &amp; REPORTING</div>
        </div>

        <div class="right-side">
            <div class="login-card">
                <div class="welcome-text">System Access</div>
                <div class="sub-welcome">Please enter your credentials to continue.</div>
                
                <?php if (isset($_GET['error'])) { ?>
                    <p style="color: #E23E57; font-size: 0.9rem; margin-bottom: 20px; background-color: #FFF0F1; padding: 10px; border-radius: 8px; border: 1px solid #FFD1D6; text-align: center;">
                        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($_GET['error']); ?>
                    </p>
                <?php } ?>

                <form action="../db/login_process.php" method="POST">
                    <div class="form-group">
                        <input type="text" name="username" placeholder="Username / Matric No" required>
                    </div>
                    
                    <div class="form-group">
                        <input type="password" name="password" placeholder="Password" required>
                    </div>

                    <div class="form-group">
                        <select name="role" required>
                            <option value="" disabled selected>Select System Role</option>
                            <option value="admin">System Administrator</option>
                            <option value="operator">Charging Operator</option>
                            <option value="management">Management/Stakeholder</option>
                        </select>
                    </div>

                    <div class="action-row">
                        <div class="remember-me">
                            <input type="checkbox" id="remember">
                            <label for="remember">Remember me</label>
                        </div>
                        <a href="forgot_password.php" class="forgot-pass">Forgot Password?</a>
                    </div>

                    <button type="submit" class="login-btn">Secure Login</button>
                </form>

                <div class="card-footer">
                    EVO System | Developer: <span class="developer-name">WONG ZHI WEI</span>
                </div>
            </div>
        </div>
    </div>

</body>
</html>