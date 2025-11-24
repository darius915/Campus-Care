<?php
require_once 'includes/functions.php';
requireLogin();

if ($_SESSION['role'] !== 'student') {
    header("Location: dashboard.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get current outstanding loan balance
$stmt = $conn->prepare("SELECT loan_taken FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$outstanding = $user['loan_taken'] ?? 0;

if ($outstanding <= 0) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Repay Loan with Card - Kabarak FH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .pay-card { border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .amount-display { font-size: 2.8rem; font-weight: 800; color: #0d6efd; }
    </style>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card pay-card border-0">
                <div class="card-header bg-gradient text-white text-center py-4" style="background: linear-gradient(45deg, #667eea, #764ba2); border-radius: 20px 20px 0 0 !important;">
                    <h3 class="mb-0"><i class="fas fa-credit-card me-2"></i> Repay Loan with Card</h3>
                </div>
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <p class="text-muted">Amount to Repay</p>
                        <div class="amount-display">KSh <?= number_format($outstanding, 2) ?></div>
                        <small class="text-danger">* Includes all interest & fees</small>
                    </div>

                    <form id="cardPaymentForm" action="process_card_payment.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Card Number</label>
                            <input type="text" class="form-control form-control-lg text-center" placeholder="1234 5678 9012 3456" maxlength="19" required>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <label class="form-label fw-bold">Expiry Date</label>
                                <input type="text" class="form-control form-control-lg text-center" placeholder="MM/YY" maxlength="5" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold">CVV</label>
                                <input type="password" class="form-control form-control-lg text-center" placeholder="123" maxlength="4" required>
                            </div>
                        </div>
                        <div class="mb-4 mt-3">
                            <label class="form-label fw-bold">Cardholder Name</label>
                            <input type="text" class="form-control form-control-lg" placeholder="John Doe" required>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">
                            <i class="fas fa-lock me-2"></i> Pay KSh <?= number_format($outstanding, 2) ?> Securely
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt text-success"></i>
                            Secured by 256-bit SSL • PCI DSS Compliant
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Use Pesapal / Flutterwave / Stripe / DPO / Your Preferred Gateway -->
<script>
    // Auto-format card number
    document.querySelector('input[placeholder*="1234"]').addEventListener('input', function (e) {
        let v = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
        let matches = v.match(/\d{4,16}/g);
        let match = matches && matches[0] || '';
        let parts = [];
        for (let i = 0, len = match.length; i < len; i += 4) {
            parts.push(match.substring(i, i + 4));
        }
        if (parts.length) {
            e.target.value = parts.join(' ');
        } else {
            e.target.value = v;
        }
    });

    // Expiry MM/YY
    document.querySelector('input[placeholder="MM/YY"]').addEventListener('input', function (e) {
        let v = e.target.value.replace(/\D/g, '').slice(0, 4);
        if (v.length >= 2) {
            e.target.value = v.slice(0, 2) + '/' + v.slice(2);
        } else {
            e.target.value = v;
        }
    });
</script>
</body>
</html>