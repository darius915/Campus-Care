<?php
require_once 'includes/functions.php';
requireLogin();

if ($_SESSION['role'] !== 'student') {
    redirect('dashboard.php');
}

$user_id = $_SESSION['user_id'];
$success = $error = '';

// Fetch current wallet
$stmt = $conn->prepare("SELECT wallet FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$wallet = $stmt->get_result()->fetch_assoc()['wallet'];
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = trim($_POST['phone']);
    $amount = (float)$_POST['amount'];

    if (!preg_match('/^0[0-9]{9}$/', $phone)) {
        $error = "Invalid phone number (e.g. 0712345678)";
    } elseif ($amount <= 0) {
        $error = "Amount must be positive";
    } elseif ($amount > $wallet) {
        $error = "Insufficient wallet balance";
    } else {
        // Deduct from wallet
        $new_balance = $wallet - $amount;
        $stmt = $conn->prepare("UPDATE users SET wallet = ? WHERE id = ?");
        $stmt->bind_param("di", $new_balance, $user_id);
        if ($stmt->execute()) {
            logAudit($conn, $user_id, "Sent money", "Ksh $amount to $phone");
            $success = "Ksh " . number_format($amount, 2) . " sent to $phone!";
            $wallet = $new_balance; // Update local
        } else {
            $error = "Transaction failed";
        }
        $stmt->close();
    }
}

include 'header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-success">
                <div class="card-header bg-success text-white text-center py-4">
                    <h3>Send Money</h3>
                </div>
                <div class="card-body p-5">

                    <div class="alert alert-info text-center">
                        <strong>Wallet Balance:</strong> Ksh <?= number_format($wallet, 2) ?>
                    </div>

                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <?= $success ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <?= $error ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" 
                                   placeholder="0712345678" pattern="0[0-9]{9}" required>
                            <div class="invalid-feedback">Valid 10-digit number starting with 0</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Amount (Ksh)</label>
                            <input type="number" name="amount" class="form-control" 
                                   min="50" max="<?= $wallet ?>" step="1" required>
                            <div class="invalid-feedback">Enter amount ≤ your balance</div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg">SEND MONEY</button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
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