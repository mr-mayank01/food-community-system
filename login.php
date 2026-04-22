<?php
session_start();
include "config/db.php";

$message = "";

// Generate simple captcha
if (!isset($_SESSION['captcha'])) {
    $_SESSION['captcha'] = rand(1000, 9999);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);
    $captcha = $_POST["captcha"];

    // CAPTCHA CHECK
    if ($captcha != $_SESSION['captcha']) {
        $message = "Invalid CAPTCHA!";
    } else {
        // Fetch user
        $sql = "SELECT * FROM users WHERE email='$email' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);

            // Verify password
            if (password_verify($password, $user['password'])) {
                // ADMIN
                if ($user['role'] == 'admin') {
                    $_SESSION['admin_id'] = $user['id'];
                    $_SESSION['name'] = $user['name'];
                    header("Location: admin/admin_dashboard.php");
                    exit;
                }
                // DONOR
                if ($user['role'] == 'donor') {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['role'] = "donor";
                    $_SESSION['name'] = $user['name'];
                    header("Location: donor/donor_dashboard.php");
                    exit;
                }
                // RECEIVER
                if ($user['role'] == 'receiver') {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['role'] = "receiver";
                    $_SESSION['name'] = $user['name'];
                    header("Location: receiver/receiver_dashboard.php");
                    exit;
                }
                $message = "Unknown role found!";
            } else {
                $message = "Incorrect password!";
            }
        } else {
            $message = "Email not found!";
        }
    }
    // regenerate captcha after submit
    $_SESSION['captcha'] = rand(1000, 9999);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Secure Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --text-dark: #1e293b;
            --bg-gradient: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            --white: #ffffff;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-gradient);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        /* Animated Background Elements */
        .bg-circle {
            position: absolute;
            z-index: -1;
            border-radius: 50%;
            background: linear-gradient(to right, #4361ee, #4cc9f0);
            filter: blur(80px);
            opacity: 0.15;
        }

        /* Glass Login Card */
        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 40px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            border: 1px solid rgba(255,255,255,0.7);
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header { text-align: center; margin-bottom: 30px; }
        .header h2 { margin: 0; color: var(--text-dark); font-size: 28px; font-weight: 700; }
        .header p { color: #64748b; margin-top: 8px; font-size: 14px; }

        /* Form Styling */
        .input-group { position: relative; margin-bottom: 20px; }
        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 18px;
        }

        input {
            width: 100%;
            padding: 14px 14px 14px 45px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 15px;
            color: var(--text-dark);
            transition: all 0.3s;
            background: #fdfdfd;
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
            background: var(--white);
        }

        /* Captcha Styling */
        .captcha-container {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .captcha-display {
            background: #f1f5f9;
            padding: 12px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 20px;
            letter-spacing: 5px;
            color: var(--primary);
            flex: 1;
            text-align: center;
            border: 1px dashed var(--primary);
            user-select: none;
        }

        .captcha-input { flex: 1.5; margin-bottom: 0; }
        .captcha-input input { padding-left: 15px; }

        button {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            color: var(--white);
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2);
        }

        button:hover { background: var(--secondary); transform: translateY(-1px); }
        button:active { transform: translateY(0); }

        .error-box {
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .links { margin-top: 25px; text-align: center; border-top: 1px solid #f1f5f9; padding-top: 20px; }
        .links a {
            color: var(--primary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            margin: 0 10px;
            transition: color 0.2s;
        }
        .links a:hover { color: var(--secondary); }
    </style>
</head>
<body>

    <div class="bg-circle" style="width: 400px; height: 400px; top: -100px; right: -100px;"></div>
    <div class="bg-circle" style="width: 300px; height: 300px; bottom: -50px; left: -50px;"></div>

    <div class="login-card">
        <div class="header">
            <h2>Welcome Back</h2>
            <p>Please enter your details to sign in</p>
        </div>

        <?php if (!empty($message)): ?>
            <div class="error-box">
                <i class="fas fa-exclamation-circle"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email Address" required>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <div class="captcha-container">
                <div class="captcha-display">
                    <?php echo $_SESSION['captcha']; ?>
                </div>
                <div class="captcha-input">
                    <input type="text" name="captcha" placeholder="Enter Code" required>
                </div>
            </div>

            <button type="submit">Sign In</button>
        </form>

        <div class="links">
            <a href="forgot_password.php">Forgot Password?</a>
            <span style="color: #cbd5e1;">|</span>
            <a href="auth/email_input.php">Create Account</a>
        </div>
    </div>

</body>
</html>