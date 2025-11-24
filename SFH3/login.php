<?php
require_once 'includes/functions.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please enter your email and password";
    } else {
        $stmt = $conn->prepare("SELECT id, fullname, password, role FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['role']      = $user['role'];
                $_SESSION['fullname']  = $user['fullname'];
                logAudit($conn, $user['id'], "LOGIN SUCCESS", $_SERVER['REMOTE_ADDR'] ?? 'unknown');
                redirect('dashboard.php');
            } else {
                $error = "Incorrect password";
            }
        } else {
            $error = "Email not found";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login • Kabarak Financial Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold: #f4c150;
            --gold-dark: #e69c2c;
            --purple: #4a148c;
            --dark: #0a001f;
        }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--dark) 0%, #1a0033 50%, var(--purple) 100%);
            background-attachment: fixed;
            font-family: 'Inter', sans-serif;
            color: #e0d6ff;
            overflow: hidden;
        }
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .glass-card {
            background: rgba(20, 0, 50, 0.78);
            backdrop-filter: blur(24px);
            border-radius: 32px;
            border: 1.5px solid rgba(244,193,80,0.45);
            box-shadow: 0 30px 80px rgba(0,0,0,0.85),
                        inset 0 0 60px rgba(244,193,80,0.15);
            max-width: 460px;
            padding: 50px 40px;
            width: 100%;
        }
        .brand-title {
            font-family: 'Playfair Display', serif;
            font-size: 3.8rem;
            background: linear-gradient(135deg, var(--gold), var(--gold-dark), #fff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 8px 25px rgba(0,0,0,0.5);
            margin-bottom: 8px;
        }
        .kabarak-logo {
            width: 120px; height: 120px;
            background: linear-gradient(135deg, var(--gold), var(--gold-dark));
            border-radius: 50%;
            margin: 0 auto 20px;
            box-shadow: 0 18px 45px rgba(244,193,80,0.55);
            animation: float 6s ease-in-out infinite;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        @keyframes float { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-15px)} }

        .subtitle { font-size: 1.5rem; opacity: 0.92; letter-spacing: 0.5px; }

        .form-control {
            background: rgba(255,255,255,0.14) !important;
            border: 2px solid rgba(244,193,80,0.6);
            border-radius: 20px;
            padding: 16px 24px;
            font-size: 1.15rem;
            color: #ffffff !important;
            font-weight: 500;
        }
        .form-control::placeholder { color: rgba(255,255,255,0.7) !important; }
        .form-control:focus {
            background: rgba(244,193,80,0.25) !important;
            border-color: var(--gold) !important;
            box-shadow: 0 0 0 0.35rem rgba(244,193,80,0.4);
        }

        .btn-login {
            background: linear-gradient(135deg, var(--gold), var(--gold-dark));
            color: #000;
            border: none;
            border-radius: 50px;
            padding: 16px 44px;
            font-weight: 800;
            font-size: 1.25rem;
            letter-spacing: 1.2px;
            box-shadow: 0 15px 40px rgba(244,193,80,0.65);
            transition: all 0.4s;
        }
        .btn-login:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 25px 60px rgba(244,193,80,0.85);
        }

        .divider {
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            margin: 32px 0;
            opacity: 0.85;
        }

        .register-link {
            color: var(--gold);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
        }
        .register-link:hover {
            color: white;
            text-shadow: 0 0 15px rgba(244,193,80,0.8);
        }

        .floating-shapes { position: absolute; width: 100%; height: 100%; overflow: hidden; z-index: -1; }
        .shape {
            position: absolute;
            background: linear-gradient(135deg, rgba(244,193,80,0.14), transparent);
            border-radius: 50%;
            animation: floatShape 22s infinite linear;
        }
        @keyframes floatShape {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100px) rotate(360deg); opacity: 0; }
        }
    </style>
</head>
<body>

<div class="floating-shapes">
    <div class="shape" style="width:190px;height:190px;left:10%;animation-delay:0s;"></div>
    <div class="shape" style="width:280px;height:280px;right:15%;animation-delay:5s;"></div>
    <div class="shape" style="width:160px;height:160px;left:70%;animation-delay:10s;"></div>
    <div class="shape" style="width:240px;height:240px;right:30%;animation-delay:15s;"></div>
</div>

<div class="login-container px-4">
    <div class="glass-card text-center">
        <div class="kabarak-logo">
            <i class="fas fa-university fa-3x text-black"></i>
        </div>
        <h1 class="brand-title">Kabarak</h1>
        <p class="subtitle mb-4">Financial Hub</p>

        <div class="divider"></div>

        <?php if ($error): ?>
            <div class="alert alert-danger rounded-4 py-3 mb-4 border border-danger border-opacity-50">
                <i class="fas fa-exclamation-triangle me-2"></i><?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-4">
                <input type="email" name="email" class="form-control form-control-lg" 
                       placeholder="Your School Email" required autofocus>
            </div>
            <div class="mb-4">
                <input type="password" name="password" class="form-control form-control-lg" 
                       placeholder="Password" required>
            </div>

            <button type="submit" class="btn btn-login btn-lg px-5 mt-3">
                ENTER THE HUB
            </button>
        </form>

        <!-- REGISTER LINK ADDED -->
        <div class="mt-4">
            <p class="mb-0 text-white opacity-90">
                Don't have an account? 
                <a href="register.php" class="register-link ms-2">
                    Register Here
                </a>
            </p>
        </div>

        <div class="mt-5 text-muted small">
            © <?= date('Y') ?> Kabarak University • All Rights Reserved
        </div>
    </div>
</div>

</body>
</html>