<?php
require_once 'includes/functions.php';
requireLogin();

if ($_SESSION['role'] !== 'student') {
    redirect('dashboard.php');
}

$user_id = $_SESSION['user_id'];
$success = $error = '';

// === FETCH STUDENT DATA ===
$stmt = $conn->prepare("SELECT fullname, reg_no, email, loan_taken FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

// === CURRENT OUTSTANDING (CORRECT) ===
$stmt = $conn->prepare("SELECT COALESCE(SUM(total_payable), 0) AS outstanding FROM loans WHERE user_id = ? AND status = 'approved'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$outstanding = $stmt->get_result()->fetch_assoc()['outstanding'];
$stmt->close();

$max_total = 20000;
$available_to_borrow = max(0, $max_total - $outstanding);
$can_apply = $available_to_borrow >= 1000;

// === FORM SUBMISSION (UNCHANGED & PERFECT) ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $can_apply) {
    $fullname = htmlspecialchars(trim($_POST['fullname'] ?? $student['fullname']), ENT_QUOTES);
    $reg_no   = preg_replace('/[^\w\-\/]/u', '', trim($_POST['reg_no'] ?? $student['reg_no']));
    $amount   = round((float)preg_replace('/[^\d]/', '', $_POST['amount'] ?? '0') / 100) * 100;
    $id_number = trim($_POST['id_number'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $parent_name = trim($_POST['parent_name'] ?? '');
    $parent_phone = trim($_POST['parent_phone'] ?? '');
    $parent_email = trim($_POST['parent_email'] ?? '');

    if ($amount < 1000) $error = "Minimum loan is KSh 1,000";
    elseif ($amount > $available_to_borrow) $error = "Max you can borrow: KSh " . number_format($available_to_borrow);
    elseif (!preg_match('/^\d{8}$/', $id_number)) $error = "ID must be 8 digits";
    elseif (!preg_match('/^0[0-9]{9}$/', $phone)) $error = "Your phone must be 10 digits (e.g. 0712345678)";
    elseif (!preg_match('/^0[0-9]{9}$/', $parent_phone)) $error = "Parent phone must be 10 digits";
    elseif (empty($parent_name) || empty($parent_email)) $error = "Parent name & email required";
    elseif (!filter_var($parent_email, FILTER_VALIDATE_EMAIL)) $error = "Invalid parent email";
    else {
        $total_payable = $amount * 1.03;
        $conn->autocommit(false);
        try {
            $stmt = $conn->prepare("
                INSERT INTO loans 
                (user_id, amount, total_payable, fullname, reg_no, id_number, school_email, phone,
                 parent_name, parent_email, parent_phone, status, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())
            ");
            $stmt->bind_param("iddssssssss", $user_id, $amount, $total_payable, $fullname, $reg_no, $id_number, $student['email'], $phone, $parent_name, $parent_email, $parent_phone);
            $stmt->execute();
            $conn->commit();
            logAudit($conn, $user_id, "Loan Application", "KSh " . number_format($amount));
            $success = true;
            $applied_amount = $amount;
        } catch (Exception $e) {
            $conn->rollback();
            $error = "Submission failed. Try again.";
        }
        $conn->autocommit(true);
    }
}

include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Apply for Loan - Kabarak Financial Hub</title>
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
            backdrop-filter: blur(20px);
            border-radius: 28px;
            border: 1px solid var(--border);
            box-shadow: 0 20px 50px rgba(0,0,0,0.6);
            transition: all 0.4s ease;
        }
        .glass:hover { transform: translateY(-10px); border-color: var(--gold); }
        .gold-text {
            background: linear-gradient(135deg, var(--gold), var(--gold-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
        }
        .btn-premium {
            background: linear-gradient(135deg, var(--gold), var(--gold-dark));
            color: #000;
            border: none;
            border-radius: 50px;
            padding: 14px 36px;
            font-weight: 700;
            font-size: 1.1rem;
            box-shadow: 0 10px 30px rgba(244,193,80,0.5);
            transition: all 0.3s;
        }
        .btn-premium:hover {
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 20px 40px rgba(244,193,80,0.7);
        }
        .form-control, .form-select {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(244,193,80,0.3);
            color: white;
            border-radius: 16px;
            padding: 14px 20px;
        }
        .form-control:focus {
            background: rgba(244,193,80,0.15);
            border-color: var(--gold);
            box-shadow: 0 0 0 0.25rem rgba(244,193,80,0.3);
            color: white;
        }
        .amount-display {
            font-size: 4rem;
            font-weight: 800;
            background: linear-gradient(135deg, #00d4ff, #667eea);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="pt-4">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">

            <!-- SUCCESS SCREEN -->
            <?php if ($success): ?>
                <div class="glass p-5 text-center my-5">
                    <i class="fas fa-check-circle fa-6x text-success mb-4"></i>
                    <h1 class="gold-text display-4 mb-3">Application Submitted!</h1>
                    <h2 class="display-5 mb-4">KSh <?= number_format($applied_amount, 0) ?></h2>
                    <p class="lead opacity-90">Your loan request is now <strong class="text-warning">PENDING APPROVAL</strong></p>
                    <p class="fs-5">You'll be notified instantly when approved.</p>
                    <a href="dashboard.php" class="btn btn-premium btn-lg mt-4 px-5">
                        Back to Dashboard
                    </a>
                </div>
                <?php include 'footer.php'; return; ?>
            <?php endif; ?>

            <!-- LIMIT REACHED -->
            <?php if (!$can_apply): ?>
                <div class="glass p-5 text-center my-5">
                    <i class="fas fa-ban fa-6x text-danger mb-4"></i>
                    <h1 class="display-5 mb-3">Loan Limit Reached</h1>
                    <p class="lead">Outstanding Balance:</p>
                    <h2 class="text-danger">KSh <?= number_format($outstanding, 0) ?></h2>
                    <p class="opacity-80">Repay some amount to unlock borrowing.</p>
                    <a href="dashboard.php" class="btn btn-premium btn-lg mt-4">Back</a>
                </div>
                <?php include 'footer.php'; return; ?>
            <?php endif; ?>

            <!-- MAIN APPLICATION FORM -->
            <div class="glass p-5 mt-4">
                <div class="text-center mb-5">
                    <h1 class="gold-text display-5 mb-3">Apply for Loan</h1>
                    <div class="p-4 rounded-4 bg-primary bg-opacity-20 border border-primary">
                        <p class="mb-2 fs-5">You can borrow up to</p>
                        <h1 class="amount-display">KSh <?= number_format($available_to_borrow, 0) ?></h1>
                        <small class="opacity-75">Outstanding: KSh <?= number_format($outstanding, 0) ?></small>
                    </div>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger glass border-danger border-opacity-50 text-white mb-4">
                        <strong>Error:</strong> <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="needs-validation" novalidate>
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-gold fw-bold">Full Name</label>
                            <input type="text" name="fullname" class="form-control form-control-lg" 
                                   value="<?= htmlspecialchars($student['fullname']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-gold fw-bold">Registration Number</label>
                            <input type="text" name="reg_no" class="form-control form-control-lg" 
                                   value="<?= htmlspecialchars($student['reg_no']) ?>" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-primary fs-4 fw-bold">Amount to Borrow (KSh)</label>
                        <input type="number" name="amount" id="amountInput" class="form-control form-control-lg text-center fs-1 fw-bold" 
                               placeholder="5000" min="1000" max="<?= $available_to_borrow ?>" step="100" required>
                        <div class="text-center mt-3 text-muted">
                            Min: <strong>KSh 1,000</strong> | Max: <strong>KSh <?= number_format($available_to_borrow, 0) ?></strong>
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-gold fw-bold">National ID</label>
                            <input type="text" name="id_number" class="form-control form-control-lg" maxlength="8" pattern="\d{8}" placeholder="12345678" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-gold fw-bold">Your Phone</label>
                            <input type="text" name="phone" class="form-control form-control-lg" maxlength="10" pattern="0[0-9]{9}" placeholder="0712345678" required>
                        </div>
                    </div>

                    <div class="glass p-4 rounded-4 mb-4 border border-warning border-opacity-30">
                        <h4 class="text-warning mb-4">
                            <i class="fas fa-user-shield"></i> Parent / Guardian Details
                        </h4>
                        <div class="row g-4">
                            <div class="col-md-4">
                                <input type="text" name="parent_name" class="form-control form-control-lg" placeholder="Parent Name" required>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="parent_phone" class="form-control form-control-lg" maxlength="10" pattern="0[0-9]{9}" placeholder="Parent Phone" required>
                            </div>
                            <div class="col-md-4">
                                <input type="email" name="parent_email" class="form-control form-control-lg" placeholder="parent@email.com" required>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <button type="submit" class="btn btn-premium btn-lg px-7 shadow-lg">
                            <i class="fas fa-paper-plane"></i> SUBMIT APPLICATION
                        </button>
                        <a href="dashboard.php" class="btn btn-outline-light btn-lg px-5 ms-3">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Your perfect amount validation script (unchanged)
    const amountInput = document.getElementById('amountInput');
    const maxAllowed = <?= $available_to_borrow ?>;
    amountInput?.addEventListener('blur', function() {
        let val = parseInt(this.value.replace(/\D/g,'')) || 1000;
        val = Math.round(val / 100) * 100;
        if (val < 1000) val = 1000;
        if (val > maxAllowed) val = maxAllowed;
        this.value = val;
    });
    document.querySelector('form')?.addEventListener('submit', function(e) {
        const val = parseInt(amountInput.value) || 0;
        if (val < 1000 || val > maxAllowed) {
            e.preventDefault();
            alert(`Amount must be between KSh 1,000 and KSh ${maxAllowed.toLocaleString()}`);
        }
    });
</script>

<?php include 'footer.php'; ?>