<?php
require_once 'includes/functions.php';
requireLogin();

if ($_SESSION['role'] !== 'student') {
    redirect('dashboard.php');
}

$user_id = $_SESSION['user_id'];
$flash = '';
$show_success = false;
$payment_info = [];

// === GET CURRENT OUTSTANDING (only approved loans) ===
$stmt = $conn->prepare("SELECT COALESCE(SUM(total_payable), 0) AS due FROM loans WHERE user_id = ? AND status = 'approved'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$outstanding = $stmt->get_result()->fetch_assoc()['due'];
$stmt->close();

if ($outstanding <= 0.01) {
    redirect('dashboard.php');
}

// === HANDLE REPAYMENT ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['repay_amount'])) {
    $paid = floatval(preg_replace('/[^\d.]/', '', $_POST['repay_amount']));

    if ($paid <= 0) {
        $flash = "Please enter a valid amount.";
    } elseif ($paid > $outstanding) {
        $flash = "You cannot pay more than your outstanding balance.";
    } else {
        $conn->autocommit(false);
        try {
            $remaining = $outstanding - $paid;

            $stmt = $conn->prepare("SELECT id, total_payable FROM loans WHERE user_id = ? AND status = 'approved' ORDER BY created_at ASC");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $loans = $stmt->get_result();

            $total_reduced = 0;
            while ($loan = $loans->fetch_assoc()) {
                if ($total_reduced >= $paid) break;

                $reduce_this = min($loan['total_payable'], $paid - $total_reduced);
                $new_payable = $loan['total_payable'] - $reduce_this;

                if ($new_payable <= 0.01) {
                    $update = $conn->prepare("UPDATE loans SET total_payable = 0, status = 'repaid' WHERE id = ?");
                    $update->bind_param("i", $loan['id']);
                } else {
                    $update = $conn->prepare("UPDATE loans SET total_payable = ? WHERE id = ?");
                    $update->bind_param("di", $new_payable, $loan['id']);
                }
                $update->execute();
                $update->close();

                $total_reduced += $reduce_this;
            }
            $stmt->close();

            if ($remaining <= 0.01) {
                $stmt = $conn->prepare("UPDATE loans SET status = 'repaid', total_payable = 0 WHERE user_id = ? AND status = 'approved'");
                $stmt->bind_param("i", $user_id);
                $stmt->execute();
                $stmt->close();
            }

            logAudit($conn, $user_id, "LOAN REPAYMENT", "Paid KSh " . number_format($paid, 2));

            $conn->commit();

            $payment_info = [
                'paid' => $paid,
                'remaining' => $remaining <= 0.01 ? 0 : $remaining,
                'cleared' => $remaining <= 0.01
            ];
            $show_success = true;

        } catch (Exception $e) {
            $conn->rollback();
            $flash = "Payment failed. Please try again.";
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
    <title>Repay Loan - Kabarak Financial Hub</title>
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
            padding: 16px 40px;
            font-weight: 700;
            font-size: 1.1rem;
            box-shadow: 0 12px 35px rgba(244,193,80,0.5);
        }
        .btn-premium:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 25px 50px rgba(244,193,80,0.7);
        }
        .amount-input {
            font-size: 3.5rem;
            font-weight: 800;
            text-align: center;
            background: rgba(244,193,80,0.15);
            border: 2px dashed var(--gold);
            border-radius: 20px;
            color: #fff;
        }
        .quick-btn {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(244,193,80,0.4);
            color: white;
            padding: 12px 24px;
            border-radius: 50px;
            transition: all 0.3s;
        }
        .quick-btn:hover {
            background: var(--gold);
            color: black;
            transform: translateY(-3px);
        }
    </style>
</head>
<body class="pt-4">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <?php if ($show_success): ?>
                <div class="glass p-5 text-center my-5">
                    <i class="fas fa-check-circle fa-7x text-success mb-4"></i>
                    <h1 class="gold-text display-4 mb-3">Payment Successful!</h1>
                    <h2 class="display-5 mb-4 text-white">KSh <?= number_format($payment_info['paid'], 0) ?> Paid</h2>

                    <?php if ($payment_info['cleared']): ?>
                        <div class="alert alert-success glass border-0 p-5 mt-4">
                            <h2 class="mb-3">LOAN FULLY CLEARED!</h2>
                            <p class="fs-4">Congratulations! You can now borrow up to <strong>KSh 20,000</strong> again!</p>
                        </div>
                    <?php else: ?>
                        <div class="mt-4">
                            <p class="fs-4 opacity-90">New Outstanding Balance:</p>
                            <h2 class="text-danger">KSh <?= number_format($payment_info['remaining'], 0) ?></h2>
                            <p class="text-success fs-5 mt-3">Available to borrow increased!</p>
                        </div>
                    <?php endif; ?>

                    <a href="dashboard.php" class="btn btn-premium btn-lg mt-5 px-6">
                        Back to Dashboard
                    </a>
                </div>

            <?php else: ?>
                <div class="glass p-5 mt-4">
                        <div class="text-center mb-5">
                            <h1 class="gold-text display-5 mb-4">Repay Your Loan</h1>
                            
                            <!-- FIXED: NOW 100% VISIBLE & GORGEOUS -->
                            <div class="p-5 rounded-4 glass border border-danger border-3 position-relative overflow-hidden"
                                style="background: linear-gradient(135deg, rgba(220, 38, 38, 0.3), rgba(153, 27, 27, 0.4)); backdrop-filter: blur(15px);">
                                <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10"
                                    style="background: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><defs><pattern id=%22grain%22 width=%22100%22 height=%22100%22 patternUnits=%22userSpaceOnUse%22><circle cx=%2250%22 cy=%2250%22 r=%221%22 fill=%22white%22/></pattern></defs><rect width=%22100%22 height=%22100%22 fill=%22url(%23grain)%22/></svg>');"></div>
                                
                                <p class="mb-3 fs-4 text-white opacity-95 fw-medium">Current Outstanding Balance</p>
                                <h1 class="display-2 text-danger fw-bold mb-2" style="text-shadow: 0 6px 20px rgba(0,0,0,0.7); letter-spacing: -1px;">
                                    KSh <?= number_format($outstanding, 0) ?>
                                </h1>
                                <p class="text-white fs-5 opacity-90 mt-4">
                                    You can repay any amount — even KSh 100
                                </p>
                            </div>
                        </div>

                    <?php if ($flash): ?>
                        <div class="alert alert-danger glass border-danger border-opacity-50 mb-4">
                            <?= htmlspecialchars($flash) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="text-center">
                        <div class="mb-5">
                            <input type="text" name="repay_amount" id="amountInput" 
                                   class="form-control amount-input mb-4" 
                                   placeholder="0" required autocomplete="off">
                            
                            <div class="d-flex justify-content-center gap-3 flex-wrap">
                                <button type="button" class="quick-btn" onclick="add(1000)">+1,000</button>
                                <button type="button" class="quick-btn" onclick="add(2000)">+2,000</button>
                                <button type="button" class="quick-btn" onclick="add(5000)">+5,000</button>
                                <button type="button" class="btn btn-success btn-lg px-4" onclick="payFull()">
                                    Pay Full Amount
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-premium btn-lg px-7 shadow-lg">
                            Confirm Repayment
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="dashboard.php" class="btn btn-outline-light btn-lg px-5">
                            Cancel
                        </a>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<script>
    const input = document.getElementById('amountInput');
    const max = <?= $outstanding ?>;

    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }

    function add(amount) {
        let current = parseInt(input.value.replace(/,/g, '') || '0');
        let total = current + amount;
        if (total > max) total = max;
        input.value = formatNumber(total);
    }

    function payFull() {
        input.value = formatNumber(Math.round(max));
    }

    input.addEventListener('input', function() {
        let val = this.value.replace(/[^\d]/g, '');
        if (!val) return this.value = '';
        let num = parseInt(val, 10);
        if (num > max) {
            num = max;
            alert("Maximum repayment: KSh " + formatNumber(max));
        }
        this.value = formatNumber(num);
    });

    // Auto-focus
    window.onload = () => input.focus();
</script>

<?php include 'footer.php'; ?>