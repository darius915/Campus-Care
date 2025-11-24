<?php
ob_start();
require_once 'includes/functions.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$role    = $_SESSION['role'] ?? 'guest';

// ELIMINATE CACHING — 100% FRESH EVERY TIME
header("Cache-Control: no-cache, no-store, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// === USER DATA ===
$stmt = $conn->prepare("SELECT fullname, wallet, loan_taken, profile_pic, reg_no FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

$fullname      = $user['fullname'] ?? 'Student';
$wallet        = (float)($user['wallet'] ?? 0);
$profile_pic   = $user['profile_pic'] ?? '';
$profile_pic_url = $profile_pic && file_exists($profile_pic)
    ? $profile_pic . '?v=' . time()
    : 'assets/img/default-avatar.png';

define('ADMIN_TOTAL_FUND', 1000000);

// === CSV DOWNLOAD ===
if (isset($_GET['download_csv']) && $role === 'student') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="Kabarak_Loan_History_' . date('d-m-Y') . '.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Date Applied', 'Amount (KSh)', 'Total Payable (KSh)', 'Status', 'Time']);
    $stmt = $conn->prepare("SELECT amount, total_payable, status, created_at FROM loans WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            date('d M Y', strtotime($row['created_at'])),
            number_format($row['amount'], 0),
            number_format($row['total_payable'], 2),
            ucfirst($row['status']),
            date('g:i A', strtotime($row['created_at']))
        ]);
    }
    $stmt->close();
    exit;
}

// === ADMIN: APPROVE / REJECT ===
if ($role === 'kabarak_admin' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn->autocommit(FALSE);
    $message = '';

    if (isset($_POST['approve_loan'])) {
        $loan_id = (int)$_POST['approve_loan'];
        $stmt = $conn->prepare("SELECT user_id, amount FROM loans WHERE id = ? AND status = 'pending'");
        $stmt->bind_param("i", $loan_id);
        $stmt->execute();
        $loan = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($loan) {
            $upd = $conn->prepare("UPDATE loans SET status = 'approved' WHERE id = ?");
            $upd->bind_param("i", $loan_id);
            $upd->execute();

            $credit = $conn->prepare("UPDATE users SET wallet = wallet + ?, loan_taken = loan_taken + ? WHERE id = ?");
            $credit->bind_param("ddi", $loan['amount'], $loan['amount'], $loan['user_id']);
            $credit->execute();

            if ($upd->affected_rows && $credit->affected_rows) {
                $conn->commit();
                $message = "SUCCESS! Loan #$loan_id approved. KSh " . number_format($loan['amount']) . " disbursed.";
            } else {
                $conn->rollback();
                $message = "Approval failed.";
            }
        } else {
            $message = "Loan not found.";
        }
    }

    if (isset($_POST['reject_loan'])) {
        $loan_id = (int)$_POST['reject_loan'];
        $stmt = $conn->prepare("UPDATE loans SET status = 'rejected' WHERE id = ? AND status = 'pending'");
        $stmt->bind_param("i", $loan_id);
        $stmt->execute();
        $message = $stmt->affected_rows ? "Loan #$loan_id REJECTED." : "Already processed.";
        $stmt->close();
        $conn->commit();
    }

    $conn->autocommit(TRUE);
    $_SESSION['flash'] = $message;
    header("Location: dashboard.php?t=" . time());
    exit;
}

$flash_message = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

// ===============================================
// FINAL REVOLVING FUND CALCULATIONS
// ===============================================
$total_ever_disbursed   = 0;
$total_recovered        = 0;
$currently_outstanding  = 0;
$admin_remaining_fund   = ADMIN_TOTAL_FUND;

if ($role === 'kabarak_admin') {
    $total_ever_disbursed = (float)$conn->query("SELECT COALESCE(SUM(amount), 0) FROM loans WHERE status IN ('approved', 'repaid')")->fetch_row()[0];

    $total_recovered = (float)$conn->query("SELECT COALESCE(SUM(amount - total_payable), 0) FROM loans WHERE status IN ('approved', 'repaid')")->fetch_row()[0];
    $total_recovered = $total_recovered > 0 ? $total_recovered : 0;

    $currently_outstanding = (float)$conn->query("SELECT COALESCE(SUM(total_payable), 0) FROM loans WHERE status = 'approved'")->fetch_row()[0];

    $admin_remaining_fund = ADMIN_TOTAL_FUND + $total_recovered - $currently_outstanding;
}

include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kabarak Financial Hub • Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { --gold: #f4c150; --gold-dark: #e69c2c; --dark: #0a0e17; --card: rgba(20,25,45,0.85); --border: rgba(244,193,80,0.25); }
        body { background: linear-gradient(135deg, #0a0e17 0%, #1a1f2e 60%, #16213e 100%); background-attachment: fixed; color: #e0e6ff; font-family: 'Inter', sans-serif; min-height: 100vh; }
        .glass { background: var(--card); backdrop-filter: blur(18px); border-radius: 20px; border: 1px solid var(--border); box-shadow: 0 12px 32px rgba(0,0,0,0.5); transition: all 0.4s ease; }
        .glass:hover { transform: translateY(-10px); box-shadow: 0 25px 50px rgba(244,193,80,0.3); border-color: var(--gold); }
        .gold-text { background: linear-gradient(135deg, var(--gold), var(--gold-dark)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 800; }
        .btn-premium { background: linear-gradient(135deg, var(--gold), var(--gold-dark)); color: #000; border: none; border-radius: 50px; padding: 10px 24px; font-weight: 700; box-shadow: 0 8px 20px rgba(244,193,80,0.5); }
        .btn-premium:hover { transform: scale(1.05); box-shadow: 0 12px 30px rgba(244,193,80,0.7); }
        .profile-glow { width: 130px; height: 130px; border: 6px solid transparent; background: linear-gradient(white, white) padding-box, linear-gradient(135deg, var(--gold), var(--gold-dark)) border-box; box-shadow: 0 15px 35px rgba(244,193,80,0.4); border-radius: 50%; }
        .icon-lg { font-size: 2.2rem; }
        .value { font-size: 1.8rem; margin: 8px 0; }
        .label { font-size: 0.9rem; opacity: 0.9; }
    </style>
</head>
<body class="pt-4">

<div class="container">
    <div class="text-center mb-5">
        <img src="<?= htmlspecialchars($profile_pic_url) ?>" class="rounded-circle profile-glow" alt="Profile">
        <h1 class="mt-4 display-5 gold-text"><?= htmlspecialchars($fullname) ?></h1>
        <p class="fs-4 opacity-90"><?= ucfirst($role) ?> Dashboard</p>
    </div>

    <?php if ($flash_message): ?>
    <div class="position-fixed top-0 end-0 p-4" style="z-index:9999">
        <div class="alert <?= strpos($flash_message,'SUCCESS') !== false ? 'alert-success' : 'alert-warning' ?> border-0 shadow-lg glass text-white p-4">
            <strong><?= htmlspecialchars($flash_message) ?></strong>
            <button class="btn-close text-white" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <?php endif; ?>

    <!-- ADMIN DASHBOARD — FINAL REVOLVING FUND VERSION -->
    <?php if ($role === 'kabarak_admin'): ?>
        <div class="row g-4 mb-5">
            <div class="col-md-3 col-6">
                <div class="glass p-4 text-center">
                    <i class="fas fa-hand-holding-usd icon-lg gold-text mb-2"></i>
                    <div class="value gold-text">KSh <?= number_format($total_ever_disbursed, 0) ?></div>
                    <div class="label">Total Ever Disbursed</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="glass p-4 text-center <?= $admin_remaining_fund <= 100000 ? 'border-danger' : '' ?>">
                    <i class="fas fa-wallet icon-lg <?= $admin_remaining_fund > 500000 ? 'text-success' : 'text-warning' ?> mb-2"></i>
                    <div class="value <?= $admin_remaining_fund > 500000 ? 'text-success' : 'text-warning' ?>">KSh <?= number_format($admin_remaining_fund, 0) ?></div>
                    <div class="label">Available to Lend Now</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="glass p-4 text-center">
                    <i class="fas fa-recycle icon-lg text-success mb-2"></i>
                    <div class="value text-success">KSh <?= number_format($total_recovered, 0) ?></div>
                    <div class="label">Total Recovered</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="glass p-4 text-center">
                    <i class="fas fa-exclamation-triangle icon-lg text-danger mb-2"></i>
                    <div class="value text-danger">KSh <?= number_format($currently_outstanding, 0) ?></div>
                    <div class="label">Currently Outstanding</div>
                </div>
            </div>
        </div>

        <!-- Pending Loans Table -->
        <div class="glass p-4 mb-4">
            <h4 class="gold-text mb-3">Pending Loan Applications</h4>
            <div class="table-responsive">
                <table class="table table-dark table-hover text-light small">
                    <thead class="text-gold"><tr><th>#</th><th>Student</th><th>Reg No</th><th>Amount</th><th>Payable</th><th>Applied</th><th>Action</th></tr></thead>
                    <tbody>
                        <?php
                        $stmt = $conn->prepare("SELECT l.id, l.amount, l.total_payable, l.created_at, u.fullname, u.reg_no FROM loans l JOIN users u ON l.user_id = u.id WHERE l.status = 'pending' ORDER BY l.created_at DESC");
                        $stmt->execute();
                        $res = $stmt->get_result();
                        while ($l = $res->fetch_assoc()): ?>
                        <tr>
                            <td><strong>#<?= $l['id'] ?></strong></td>
                            <td><?= htmlspecialchars($l['fullname']) ?></td>
                            <td><?= htmlspecialchars($l['reg_no']) ?></td>
                            <td class="text-success">KSh <?= number_format($l['amount']) ?></td>
                            <td>KSh <?= number_format($l['total_payable'], 2) ?></td>
                            <td><?= date('d M Y<br>g:i A', strtotime($l['created_at'])) ?></td>
                            <td>
                                <form method="POST" class="d-inline">
                                    <button name="approve_loan" value="<?= $l['id'] ?>" class="btn btn-success btn-sm rounded-pill px-3">Approve</button>
                                    <button name="reject_loan" value="<?= $l['id'] ?>" class="btn btn-danger btn-sm rounded-pill px-3 ms-1">Reject</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; $stmt->close(); ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Student Summary -->
        <div class="glass p-4">
            <h4 class="gold-text mb-3">Student Loan Summary</h4>
            <div class="table-responsive">
                <table class="table table-dark table-hover text-light small">
                    <thead class="text-info"><tr><th>Student</th><th>Reg No</th><th>Borrowed</th><th>Outstanding</th><th>Loans</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php
                        $stmt = $conn->prepare("SELECT u.fullname, u.reg_no, u.loan_taken, COALESCE(SUM(l.total_payable),0) AS outstanding, COUNT(l.id) AS cnt FROM users u LEFT JOIN loans l ON u.id=l.user_id AND l.status IN ('approved','repaid') WHERE u.role='student' GROUP BY u.id ORDER BY outstanding DESC");
                        $stmt->execute();
                        $res = $stmt->get_result();
                        while ($r = $res->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['fullname']) ?></td>
                            <td><?= $r['reg_no'] ?></td>
                            <td class="text-success">KSh <?= number_format($r['loan_taken']) ?></td>
                            <td class="text-danger">KSh <?= number_format($r['outstanding'], 0) ?></td>
                            <td><span class="badge bg-info"><?= $r['cnt'] ?></span></td>
                            <td>
                                <?php if ($r['outstanding'] <= 0): ?>
                                    <span class="badge bg-success">Cleared</span>
                                <?php elseif ($r['loan_taken'] >= 20000): ?>
                                    <span class="badge bg-danger">Maxed</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Active</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; $stmt->close(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- FULL STUDENT DASHBOARD — 100% INTACT -->
    <?php if ($role === 'student'):
        $stmt = $conn->prepare("SELECT COALESCE(SUM(total_payable),0) AS outstanding FROM loans WHERE user_id=? AND status='approved'");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $outstanding = $stmt->get_result()->fetch_assoc()['outstanding'] ?? 0;
        $stmt->close();
        $available = max(0, 20000 - $outstanding);
        $can_borrow = $available >= 1000;
    ?>
        <div class="row g-4 mb-5">
            <div class="col-md-3 col-6">
                <div class="glass p-4 text-center">
                    <i class="fas fa-wallet icon-lg text-info mb-2"></i>
                    <div class="value gold-text">KSh <?= number_format($wallet, 0) ?></div>
                    <div class="label">Wallet Balance</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="glass p-4 text-center">
                    <i class="fas fa-exclamation-triangle icon-lg text-danger mb-2"></i>
                    <div class="value text-danger">KSh <?= number_format($outstanding, 0) ?></div>
                    <div class="label">Outstanding Loan</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="glass p-4 text-center">
                    <i class="fas fa-piggy-bank icon-lg text-success mb-2"></i>
                    <div class="value text-success">KSh <?= number_format($available, 0) ?></div>
                    <div class="label">Available to Borrow</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <?php if ($can_borrow): ?>
                    <div class="glass p-4 text-center d-flex align-items-center justify-content-center">
                        <a href="borrow_loan.php" class="btn btn-premium">Apply Loan</a>
                    </div>
                <?php else: ?>
                    <div class="glass p-4 text-center">
                        <i class="fas fa-ban icon-lg text-danger mb-2"></i>
                        <div class="value text-danger">Limit Reached</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="row g-4 justify-content-center mb-5">
            <div class="col-md-3 col-6">
                <a href="send_money.php" class="text-decoration-none">
                    <div class="glass p-4 text-center">
                        <i class="fas fa-paper-plane icon-lg text-primary mb-2"></i>
                        <h6 class="mb-0">Send Money</h6>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="payloan.php" class="text-decoration-none">
                    <div class="glass p-4 text-center">
                        <i class="fas fa-money-bill-wave icon-lg text-warning mb-2"></i>
                        <h6 class="mb-0">Repay Loan</h6>
                    </div>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="profile.php" class="text-decoration-none">
                    <div class="glass p-4 text-center">
                        <i class="fas fa-user-cog icon-lg text-info mb-2"></i>
                        <h6 class="mb-0">My Profile</h6>
                    </div>
                </a>
            </div>
        </div>

        <div class="glass p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="gold-text mb-0">Loan History</h4>
                <a href="?download_csv=1" class="btn btn-premium btn-sm">CSV</a>
            </div>
            <div class="table-responsive">
                <table class="table table-dark table-hover text-light mb-0">
                    <thead class="text-gold small"><tr><th>Date</th><th>Amount</th><th>Payable</th><th>Status</th></tr></thead>
                    <tbody class="small">
                        <?php
                        $stmt = $conn->prepare("SELECT * FROM loans WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
                        $stmt->bind_param("i", $user_id);
                        $stmt->execute();
                        $loans = $stmt->get_result();
                        while ($l = $loans->fetch_assoc()):
                            $status_class = match($l['status']) {
                                'approved' => 'bg-success',
                                'pending'  => 'bg-warning text-dark',
                                'repaid'   => 'bg-info',
                                default    => 'bg-danger'
                            };
                        ?>
                        <tr>
                            <td><?= date('d M Y', strtotime($l['created_at'])) ?><br><small><?= date('g:i A', strtotime($l['created_at'])) ?></small></td>
                            <td class="text-success">KSh <?= number_format($l['amount'], 0) ?></td>
                            <td>KSh <?= number_format($l['total_payable'], 2) ?></td>
                            <td><span class="badge <?= $status_class ?>"><?= ucfirst($l['status']) ?></span></td>
                        </tr>
                        <?php endwhile; $stmt->close(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include 'footer.php'; ob_end_flush(); ?>