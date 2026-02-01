<?php
// public/admin/login.php
require_once '../../config/db.php';
require_once '../../includes/functions.php';

// If already logged in as super_admin, go to dashboard
if (is_super_admin()) {
    redirect('dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $csrf_token = $_POST['csrf_token'];

    if (!check_csrf_token($csrf_token)) {
        $error = 'Invalid CSRF token.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM super_admins WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['email']; // Using email for session username display
            $_SESSION['user_role'] = 'super_admin'; // Hardcode role for session check
            redirect('dashboard.php');
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Portal - Gourmet Haven</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-container {
            background: #fff;
            width: 900px;
            max-width: 90%;
            height: 550px;
            display: flex;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .login-left {
            flex: 1;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right {
            flex: 1;
            background: url('https://images.unsplash.com/photo-1546069901-ba9599a7e63c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80') center/cover no-repeat;
            position: relative;
        }

        /* Overlay text on image if needed, or just specific styling */
        .login-right::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.1);
        }

        .brand-logo {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .brand-logo i {
            color: #6f4e37;
            font-size: 36px;
        }

        /* Coffee color */
        }

        h2 {
            font-size: 28px;
            margin-bottom: 10px;
            color: #333;
        }

        p.subtitle {
            font-size: 14px;
            color: #888;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #eee;
            border-radius: 8px;
            font-size: 14px;
            color: #333;
            outline: none;
            transition: 0.3s;
            box-sizing: border-box;
            /* Important for width */
        }

        .form-group input:focus {
            border-color: #6f4e37;
            box-shadow: 0 0 0 3px rgba(111, 78, 55, 0.1);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: #6f4e37;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: #4b3621;
        }

        .footer-links {
            margin-top: 20px;
            text-align: center;
            font-size: 13px;
            color: #888;
        }

        .footer-links a {
            color: #6f4e37;
            text-decoration: none;
            font-weight: 600;
        }

        /* Error styling */
        .error-msg {
            background: #ffebee;
            color: #c62828;
            padding: 10px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 20px;
            text-align: center;
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
                height: auto;
                width: 100%;
                border-radius: 0;
                box-shadow: none;
            }

            .login-right {
                height: 200px;
                order: -1;
                /* Image on top mobile */
            }

            .login-left {
                padding: 30px;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <!-- Left Side: Form -->
        <div class="login-left">
            <div class="brand-logo">
                <i class="fas fa-utensils"></i> Gourmet Haven
            </div>

            <h2>Welcome Back</h2>
            <p class="subtitle">Sign in with your email address and password.</p>

            <?php if ($error): ?>
                <div class="error-msg">
                    <?= escape($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter super admin email" required autofocus>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-login">Sign In</button>

                <div class="footer-links">
                    <a href="../login.php">Not an admin? Standard Login</a>
                </div>
            </form>
        </div>

        <!-- Right Side: Image -->
        <div class="login-right"></div>
    </div>
</body>

</html>