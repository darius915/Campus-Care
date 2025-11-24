<?php
require_once 'includes/functions.php';
$success = $error = '';
$fullname = $reg_no = $email = $entry_year = $course_category = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $reg_no = trim($_POST['reg_no'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $entry_year = (int)($_POST['entry_year'] ?? 0);
    $course_category = $_POST['course_category'] ?? '';

    // Current year
    $current_year = date('Y');
    $max_allowed_year = $current_year - 4; // e.g. 2025 → 2021 is the earliest allowed

    // Validation
    if (empty($fullname) || empty($reg_no) || empty($email) || empty($password) || empty($entry_year) || empty($course_category)) {
        $error = "All fields are required!";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || !str_ends_with($email, '@kabarak.ac.ke')) {
        $error = "Use your official Kabarak email (ends with @kabarak.ac.ke)";
    } elseif ($entry_year < 2015 || $entry_year > $current_year) {
        $error = "Invalid entry year!";
    } 
    // 4-YEAR RULE: Only students within 4 years of entry allowed
    elseif ($entry_year < $max_allowed_year) {
        $error = "Sorry! Only students within their 4-year program can register. Your entry year ($entry_year) is too old.";
    }
    else {
        // Check if email or reg_no exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR reg_no = ?");
        $stmt->bind_param("ss", $email, $reg_no);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $error = "Email or Registration Number already registered!";
        } else {
            // Register student
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (fullname, reg_no, email, password, role, wallet, loan_limit, entry_year, course_category) VALUES (?, ?, ?, ?, 'student', 0.00, 20000.00, ?, ?)");
            $stmt->bind_param("ssssis", $fullname, $reg_no, $email, $hash, $entry_year, $course_category);
            if ($stmt->execute()) {
                $new_user_id = $stmt->insert_id;
                logAudit($conn, $new_user_id, "Student registered", "$fullname ($reg_no) | Entry: $entry_year | Course: $course_category");
                $success = "Registration successful! <a href='login.php' class='alert-link'>Login now</a>";
            } else {
                $error = "Registration failed. Try again.";
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Registration - Kabarak FH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; font-family: 'Segoe UI', sans-serif; }
        .card { border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.15); }
        .form-control:focus, .form-select:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25); }
        .btn-register { border-radius: 25px; padding: 12px; font-weight: bold; }
        .strength-meter { height: 5px; margin-top: 5px; border-radius: 3px; background: #eee; }
        .strength-weak { background: #ff4d4d; }
        .strength-medium { background: #ffa500; }
        .strength-strong { background: #28a745; }
    </style>
</head>
<body class="d-flex align-items-center py-4">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card">
                <div class="card-header bg-primary text-white text-center py-4" style="border-radius: 20px 20px 0 0;">
                    <h3 class="mb-0"><i class="fas fa-user-graduate"></i> Student Registration</h3>
                    <p class="mb-0 small">Kabarak University Financial Hub</p>
                </div>
                <div class="card-body p-5">

                    <?php if ($success): ?>
                        <div class="alert alert-success text-center">
                            <i class="fas fa-check-circle fa-2x mb-3"></i><br>
                            <?= $success ?>
                        </div>
                        <div class="text-center">
                            <a href="login.php" class="btn btn-primary btn-lg px-5">Login Now</a>
                        </div>
                        <?php exit; ?>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-exclamation-triangle"></i> <?= $error ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" id="registerForm" novalidate>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Full Name *</label>
                                <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($fullname) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Registration Number *</label>
                                <input type="text" name="reg_no" class="form-control" value="<?= htmlspecialchars($reg_no) ?>" placeholder="C026-01-1234/2023" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Kabarak Email *</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>" placeholder="john.doe@kabarak.ac.ke" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Year of Entry *</label>
                                <select name="entry_year" class="form-select" required>
                                    <option value="">Select Year</option>
                                    <?php for ($y = date('Y'); $y >= date('Y')-5; $y--): ?>
                                        <option value="<?= $y ?>" <?= $entry_year == $y ? 'selected' : '' ?>><?= $y ?></option>
                                    <?php endfor; ?>
                                </select>
                                <small class="text-muted">e.g. 2023 if you joined in 2023</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Course Category *</label>
                                <select name="course_category" class="form-select" required>
                                    <option value="">Select Category</option>
                                    <option value="Computer Science & IT" <?= $course_category === 'Computer Science & IT' ? 'selected' : '' ?>>Computer Science, IT, Forensics</option>
                                    <option value="Medicine & Health Sciences" <?= $course_category === 'Medicine & Health Sciences' ? 'selected' : '' ?>>Medicine, Nursing, Pharmacy, Clinical Med</option>
                                    <option value="Law" <?= $course_category === 'Law' ? 'selected' : '' ?>>Law</option>
                                    <option value="Education" <?= $course_category === 'Education' ? 'selected' : '' ?>>Education (Teaching)</option>
                                    <option value="Business & Economics" <?= $course_category === 'Business & Economics' ? 'selected' : '' ?>>Business, Accounting, Finance</option>
                                    <option value="Engineering" <?= $course_category === 'Engineering' ? 'selected' : '' ?>>Engineering</option>
                                    <option value="Theology & Ministry" <?= $course_category === 'Theology & Ministry' ? 'selected' : '' ?>>Theology</option>
                                    <option value="Other" <?= $course_category === 'Other' ? 'selected' : '' ?>>Other Courses</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Password *</label>
                                <input type="password" name="password" id="password" class="form-control" required>
                                <div class="strength-meter" id="strengthMeter"></div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Confirm Password *</label>
                                <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                                <div class="invalid-feedback" id="matchError" style="display:none;">Passwords do not match!</div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 btn-register">
                            <i class="fas fa-user-plus"></i> REGISTER AS STUDENT
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <p>Already registered? <a href="login.php" class="fw-bold text-primary">Login here</a></p>
                    </div>
                </div>
            </div>
            <div class="text-center text-white mt-3">
                <small>Only active students within 4-year programs can register • Current Year: <?= date('Y') ?></small>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const password = document.getElementById('password');
    const confirm = document.getElementById('confirm_password');
    const matchError = document.getElementById('matchError');
    const strengthMeter = document.getElementById('strengthMeter');

    confirm.addEventListener('input', () => {
        if (password.value && confirm.value && password.value !== confirm.value) {
            matchError.style.display = 'block';
            confirm.classList.add('is-invalid');
        } else {
            matchError.style.display = 'none';
            confirm.classList.remove('is-invalid');
        }
    });

    password.addEventListener('input', () => {
        const val = password.value;
        let strength = 0;
        if (val.length >= 6) strength++;
        if (val.match(/[a-z]/) && val.match(/[A-Z]/)) strength++;
        if (val.match(/[0-9]/)) strength++;
        if (val.match(/[^a-zA-Z0-9]/)) strength++;
        strengthMeter.className = 'strength-meter';
        if (strength <= 1) strengthMeter.classList.add('strength-weak');
        else if (strength <= 2) strengthMeter.classList.add('strength-medium');
        else strengthMeter.classList.add('strength-strong');
    });
});
</script>
</body>
</html>