<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EVO | Forgot Password</title>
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
            font-family: 'Segoe UI', sans-serif;
            overflow: hidden;
        }

        .split-container { display: flex; height: 100vh; width: 100vw; }

        .left-side {
            flex: 1; background-color: var(--dark-bg);
            display: flex; flex-direction: column;
            justify-content: center; align-items: center;
            color: #FFFFFF;
        }

        .system-logo {
            font-size: 8rem; font-weight: bold; color: var(--accent-red);
            letter-spacing: -5px; margin-bottom: 20px;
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

        .welcome-text { font-size: 2rem; font-weight: bold; color: var(--text-main); margin-bottom: 5px; }
        .sub-welcome { font-size: 0.95rem; color: var(--text-sub); margin-bottom: 30px; line-height: 1.5; }

        .form-group { margin-bottom: 25px; }
        input {
            width: 100%; padding: 15px; background-color: var(--input-fill);
            border: 1px solid transparent; border-radius: 10px;
            font-size: 1rem; box-sizing: border-box;
        }

        .reset-btn {
            width: 100%; padding: 18px; background-color: var(--dark-bg);
            color: #FFFFFF; border: none; border-radius: 12px;
            font-size: 1.1rem; font-weight: bold; cursor: pointer;
        }

        .back-link {
            display: block; margin-top: 25px; text-align: center;
            color: var(--accent-red); text-decoration: none; font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <div class="split-container">
        <div class="left-side">
            <div class="system-logo">EVO</div>
        </div>

        <div class="right-side">
            <div class="login-card">
                <div class="welcome-text">Reset Access</div>
                <div class="sub-welcome">
                    Enter the email associated with your account and we'll simulate a secure reset link.
                </div>

                <?php if (isset($_GET['error'])) { ?>
                    <p style="color: #E23E57; font-size: 0.85rem; margin-bottom: 20px; text-align: center;">
                        <?php echo htmlspecialchars($_GET['error']); ?>
                    </p>
                <?php } ?>

                <form action="../db/send_reset_link.php" method="POST">
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Registered Email Address" required>
                    </div>
                    <button type="submit" class="reset-btn">Request Reset Link</button>
                </form>

                <a href="login.php" class="back-link">← Back to Login</a>
            </div>
        </div>
    </div>

</body>
</html>