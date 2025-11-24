<?php
require_once 'includes/functions.php';
requireAdmin(); // Only admin

$user_id = $_SESSION['user_id'];
$success = $error = '';

// Fetch current admin
$stmt = $conn->prepare("SELECT fullname, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_name = trim($_POST['fullname']);
    $new_email = trim($_POST['email']);
    $new_pass = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (empty($new_name) || empty($new_email)) {
        $error = "Name and email required!";
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email!";
    } elseif ($new_pass && strlen($new_pass) < 6) {
        $error = "Password too short!";
    } elseif ($new_pass !== $confirm) {
        $error = "Passwords don't match!";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->bind_param("si", $new_email, $user_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = "Email already in use!";
        } else {
            $fields = []; $params = []; $types = '';
            if ($new_name !== $admin['fullname']) { $fields[] = "fullname=?"; $params[] = $new_name; $types .= 's'; }
            if ($new_email !== $admin['email']) { $fields[] = "email=?"; $params[] = $new_email; $types .= 's'; }
            if ($new_pass) { $hash = password_hash($new_pass, PASSWORD_DEFAULT); $fields[] = "password=?"; $params[] = $hash; $types .= 's'; }

            if ($fields) {
                $params[] = $user_id; $types .= 'i';
                $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param($types, ...$params);
                if ($stmt->execute()) {
                    $success = "Admin updated!";
                    $_SESSION['email'] = $new_email;
                    $_SESSION['fullname'] = $new_name;
                    $admin = ['fullname' => $new_name, 'email' => $new_email];
                    logAudit($conn, $user_id, "Admin profile updated");
                } else {
                    $error = "Update failed!";
                }
            } else {
                $success = "No changes.";
            }
        }
        $stmt->close();
    }
}

include 'header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card border-danger shadow-lg">
                <div class="card-header bg-danger text-white text-center py-4">
                    <h2 class="mb-0"><i class="fas fa-crown"></i> ADMIN PANEL</h2>
                    <p class="mb-0">All Administrative Settings</p>
                </div>

                <div class="card-body p-5">

                    <!-- Alerts -->
                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <?= $success ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?= $error ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Update Form -->
                    <form method="POST" class="row g-3 needs-validation" novalidate>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Full Name</label>
                            <input type="text" name="fullname" class="form-control form-control-lg" 
                                   value="<?= htmlspecialchars($admin['fullname']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" class="form-control form-control-lg" 
                                   value="<?= htmlspecialchars($admin['email']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">New Password (optional)</label>
                            <input type="password" name="password" class="form-control form-control-lg" 
                                   placeholder="Leave blank to keep">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control form-control-lg" 
                                   placeholder="Re-type new password">
                        </div>

                        <div class="col-12 text-center mt-4">
                            <button type="submit" class="btn btn-danger btn-lg px-5">
                                UPDATE ADMIN ACCOUNT
                            </button>
                        </div>
                    </form>

                    <hr class="my-5">

                    <!-- Audit Logs -->
                    <h5><i class="fas fa-history"></i> Recent Admin Actions</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Time</th>
                                    <th>Action</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $conn->prepare("
                                    SELECT created_at, action, details 
                                    FROM audit_logs 
                                    WHERE user_id = ? 
                                    ORDER BY created_at DESC 
                                    LIMIT 5
                                ");
                                $stmt->bind_param("i", $user_id);
                                $stmt->execute();
                                $logs = $stmt->get_result();
                                while ($log = $logs->fetch_assoc()): ?>
                                <tr>
                                    <td><?= date('M j, Y g:i A', strtotime($log['created_at'])) ?></td>
                                    <td><?= htmlspecialchars($log['action']) ?></td>
                                    <td><small><?= htmlspecialchars($log['details']) ?></small></td>
                                </tr>
                                <?php endwhile; $stmt->close(); ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Quick Links -->
                    <div class="row text-center mt-4">
                        <div class="col-md-6 mb-3">
                            <a href="admin_report.php" class="btn btn-outline-danger w-100 py-3">
                                Loan Reports
                            </a>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="dashboard.php" class="btn btn-outline-secondary w-100 py-3">
                                Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelector('.needs-validation').addEventListener('submit', function(e) {
    if (!this.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
    }
    this.classList.add('was-validated');
});
</script>

<?php include 'footer.php'; ?>