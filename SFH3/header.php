<?php
// header.php — FINAL VERSION THAT WORKS WITH YOUR REAL STRUCTURE
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ONLY include the DB connection if we're on a page that needs it (like dashboard)
// On public pages (index.php, about.php) we don't need $conn at all → no error
if (isset($_SESSION['user_id'])) {
    // Safely include db_connect.php only when user is logged in
    if (!isset($conn)) {
        require_once 'includes/db_connect.php';  // ← THIS IS YOUR REAL FILE
    }
}

$profile_pic = 'assets/img/default-avatar.jpg';
$fullname    = 'Guest';

if (isset($_SESSION['user_id']) && isset($conn)) {
    $stmt = $conn->prepare("SELECT fullname, profile_pic FROM users WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($user = $result->fetch_assoc()) {
        $fullname = htmlspecialchars($user['fullname'] ?? 'Student');
        if (!empty($user['profile_pic']) && file_exists($user['profile_pic'])) {
            $profile_pic = $user['profile_pic'] . '?t=' . filemtime($user['profile_pic']);
        }
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Kabarak Financial Hub') ?></title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root { --primary: #1e40af; --success: #16a34a; }
        body { font-family: 'Inter', sans-serif; }

        .navbar {
            background: rgba(255,255,255,0.97) !important;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 8px 32px rgba(0,0,0,0.08);
        }
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 800;
            font-size: 1.9rem;
            color: var(--primary) !important;
        }
        .navbar-brand i { color: var(--success); font-size: 2.1rem; }

        .nav-link {
            color: #64748b !important;
            font-weight: 600;
            padding: 0.6rem 1.3rem !important;
            border-radius: 50px;
            transition: all 0.3s;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--primary) !important;
            background: rgba(30,64,175,0.1);
        }

        /* SIGN IN BUTTON — NOW PERFECT */
        .btn-signin {
            background: linear-gradient(135deg, #16a34a, #15803d) !important;
            color: white !important;
            padding: 0.85rem 2.6rem !important;
            border-radius: 50px !important;
            font-weight: 700 !important;
            font-size: 1.1rem !important;
            box-shadow: 0 10px 30px rgba(22,163,74,0.45) !important;
            transition: all 0.3s ease !important;
        }
        .btn-signin:hover {
            transform: translateY(-5px) scale(1.05) !important;
            box-shadow: 0 20px 40px rgba(22,163,74,0.55) !important;
        }

        .profile-img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--success);
            box-shadow: 0 4px 15px rgba(22,163,74,0.3);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid px-4">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= isset($_SESSION['user_id']) ? 'dashboard.php' : 'index.php' ?>">
            Wallet Icon Kabarak <span style="color:var(--success);">FH</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>" href="dashboard.php">Dashboard</a>
                    </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='about.php'?'active':'' ?>" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='contact.php'?'active':'' ?>" href="contact.php">Contact</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="dropdown">
                        <a class="dropdown-toggle d-flex align-items-center gap-2 text-decoration-none" href="#" data-bs-toggle="dropdown">
                            <img src="<?= htmlspecialchars($profile_pic) ?>" alt="Profile" class="profile-img">
                            <span class="d-none d-lg-inline fw-semibold text-dark"><?= $fullname ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0">
                            <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger fw-bold" href="logout.php">Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="btn btn-signin">
                        <i class="fas fa-sign-in-alt me-2"></i>Sign In
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>