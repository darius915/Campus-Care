<?php
require_once 'includes/functions.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$success = $error = '';

// Fetch user safely
$stmt = $conn->prepare("SELECT fullname, email, reg_no, profile_pic FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Safe access to values
$fullname    = $user['fullname'] ?? 'User';
$email       = $user['email'] ?? '';
$reg_no      = $user['reg_no'] ?? 'N/A';  // Prevents warning
$profile_pic = $user['profile_pic'] ?? '';

// Build profile picture URL with cache buster
$pic_url = $profile_pic && file_exists($profile_pic)
    ? $profile_pic . '?t=' . filemtime($profile_pic)
    : 'https://ui-avatars.com/api/?name=' . urlencode($fullname) . '&background=f4c150&color=000&bold=true&size=256';

$upload_dir = 'assets/uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// Handle profile picture upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_pic'])) {
    $file = $_FILES['profile_pic'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = "Upload failed. Try again.";
    } elseif ($file['size'] > 2 * 1024 * 1024) {
        $error = "Image too large. Max 2MB.";
    } elseif (!in_array($file['type'], ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'])) {
        $error = "Only JPG, PNG or GIF allowed.";
    } else {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = $user_id . '_' . time() . '.' . $ext;
        $filepath = $upload_dir . $filename;

        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            // Delete old picture
            if ($profile_pic && file_exists($profile_pic) && strpos($profile_pic, 'ui-avatars') === false) {
                unlink($profile_pic);
            }

            $stmt = $conn->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
            $stmt->bind_param("si", $filepath, $user_id);
            if ($stmt->execute()) {
                logAudit($conn, $user_id, "Profile picture updated", $filename);
                $success = "Profile picture updated!";
                // Refresh picture immediately
                $pic_url = $filepath . '?t=' . time();
            } else {
                $error = "Failed to save to database.";
                unlink($filepath);
            }
            $stmt->close();
        } else {
            $error = "Failed to save image. Check folder permissions.";
        }
    }
}

include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Profile - Kabarak Financial Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold: #f4c150; --gold-dark: #e69c2c; --dark: #0a0e17;
            --card: rgba(20,25,45,0.88); --border: rgba(244,193,80,0.25);
        }
        body {
            background: linear-gradient(135deg, #0a0e17 0%, #1a1f2e 60%, #16213e 100%);
            background-attachment: fixed;
            color: #e0e6ff;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
        }
        .glass {
            background: var(--card);
            backdrop-filter: blur(18px);
            border-radius: 24px;
            border: 1px solid var(--border);
            box-shadow: 0 15px 40px rgba(0,0,0,0.6);
        }
        .gold-text {
            background: linear-gradient(135deg, var(--gold), var(--gold-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
        }
        .profile-glow {
            width: 160px; height: 160px;
            border: 6px solid transparent;
            background: linear-gradient(white, white) padding-box,
                        linear-gradient(135deg, var(--gold), var(--gold-dark)) border-box;
            box-shadow: 0 20px 40px rgba(244,193,80,0.4);
            transition: all 0.3s ease;
        }
        .profile-glow:hover {
            transform: scale(1.05);
            box-shadow: 0 25px 50px rgba(244,193,80,0.6);
        }
        .btn-premium {
            background: linear-gradient(135deg, var(--gold), var(--gold-dark));
            color: #000;
            border: none;
            border-radius: 50px;
            padding: 12px 32px;
            font-weight: 700;
            box-shadow: 0 8px 25px rgba(244,193,80,0.5);
        }
        .btn-premium:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(244,193,80,0.7);
        }
    </style>
</head>
<body class="pt-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="glass p-5 text-center">
                <h2 class="gold-text mb-4">My Profile</h2>

                <?php if ($success): ?>
                    <div class="alert alert-success glass border-0 text-white mb-4">
                        <?= htmlspecialchars($success) ?>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger glass border-0 text-white mb-4">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <div class="mb-5">
                    <img src="<?= htmlspecialchars($pic_url) ?>"
                         alt="Profile Picture"
                         class="rounded-circle profile-glow mb-4">
                    <h3 class="gold-text"><?= htmlspecialchars($fullname) ?></h3>
                    <p class="fs-5 opacity-90">
                        <i class="fas fa-id-card"></i> <?= htmlspecialchars($reg_no) ?>
                    </p>
                    <p class="text-muted">
                        <i class="fas fa-envelope"></i> <?= htmlspecialchars($email) ?>
                    </p>
                </div>

                <hr class="border-secondary opacity-50">

                <form method="POST" enctype="multipart/form-data" class="mt-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-gold">Change Profile Picture</label>
                        <input type="file" name="profile_pic" class="form-control form-control-lg" accept="image/*" required>
                        <small class="text-muted">Max 2MB • JPG, PNG, GIF only</small>
                    </div>
                    <button type="submit" class="btn btn-premium btn-lg px-5">
                        <i class="fas fa-upload"></i> Upload New Picture
                    </button>
                </form>

                <div class="mt-4">
                    <a href="dashboard.php" class="btn btn-outline-light btn-lg px-5">
                        <i class="fas fa-arrow-left"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include 'footer.php'; ?>