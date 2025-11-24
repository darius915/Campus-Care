<?php
require_once 'includes/functions.php';
requireLogin();

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'guest';

// === FETCH USER & PROFILE PIC FIRST (BEFORE HEADER) ===
$stmt = $conn->prepare("SELECT fullname, wallet, loan_limit, loan_taken, profile_pic FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// === PROFILE PICTURE URL ===
$profile_pic_url = '';
if ($user['profile_pic'] && file_exists($user['profile_pic'])) {
    $file_time = filemtime($user['profile_pic']);
    $profile_pic_url = $user['profile_pic'] . '?t=' . $file_time;
}

// ADMIN LOAN FUND
define('ADMIN_TOTAL_FUND', 1000000);

// === REFRESH ON REDIRECT FROM PROFILE ===
if (isset($_GET['refresh'])) {
    echo "<script>window.location.href = window.location.pathname;</script>";
    exit;
}

// ====================== ADMIN: GLOBAL STATS ======================
$total_loans_disbursed = 0;
$admin_remaining_fund = ADMIN_TOTAL_FUND;

if ($role === 'kabarak_admin') {
    $stmt = $conn->query("SELECT SUM(amount) AS total FROM loans WHERE status = 'approved'");
    $row = $stmt->fetch_assoc();
    $total_loans_disbursed = $row['total'] ?? 0;
    $stmt->close();
    $admin_remaining_fund = ADMIN_TOTAL_FUND - $total_loans_disbursed;
}

// NOW INCLUDE HEADER (VARIABLES ARE READY)
include 'header.php';

// ====================== LOAN APPROVAL HANDLER ======================
$flash_message = '';
if ($role === 'kabarak_admin' && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve_loan'])) {
    $loan_id = (int)$_POST['approve_loan'];
    if ($admin_remaining_fund <= 0) {
        $flash_message = "Admin fund depleted!";
    } else {
        $stmt = $conn->prepare("SELECT user_id, amount FROM loans WHERE id = ? AND status = 'pending'");
        $stmt->bind_param("i", $loan_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($loan = $result->fetch_assoc()) {
            $stmt_check = $conn->prepare("SELECT loan_taken FROM users WHERE id = ?");
            $stmt_check->bind_param("i", $loan['user_id']);
            $stmt_check->execute();
            $user_row = $stmt_check->get_result()->fetch_assoc();
            $new_total = $user_row['loan_taken'] + $loan['amount'];
            $stmt_check->close();
            if ($new_total > 20000) {
                $flash_message = "Student exceeds Ksh 20,000 limit.";
            } elseif ($loan['amount'] > $admin_remaining_fund) {
                $flash_message = "Not enough admin fund.";
            } else {
                $conn->autocommit(false);
                $upd = $conn->prepare("UPDATE loans SET status = 'approved' WHERE id = ?");
                $upd->bind_param("i", $loan_id);
                if ($upd->execute()) {
                    $credit = $conn->prepare("UPDATE users SET wallet = wallet + ?, loan_taken = loan_taken + ? WHERE id = ?");
                    $credit->bind_param("ddi", $loan['amount'], $loan['amount'], $loan['user_id']);
                    if ($credit->execute()) {
                        $conn->commit();
                        logAudit($conn, $user_id, "Loan approved", "ID #$loan_id, Ksh " . number_format($loan['amount'], 2));
                        $flash_message = "Approved! Ksh " . number_format($loan['amount'], 2) . " disbursed.";
                    } else {
                        $conn->rollback();
                        $flash_message = "Failed to credit wallet.";
                    }
                    $credit->close();
                } else {
                    $conn->rollback();
                    $flash_message = "Failed to update loan.";
                }
                $upd->close();
            }
        }
        $stmt->close();
    }
    $conn->autocommit(true);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Kabarak FH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #0d6efd;
            --success: #198754;
            --info: #0dcaf0;
            --warning: #ffc107;
            --danger: #dc3545;
            --dark: #212529;
            --light: #f8f9fa;
            --gray: #6c757d;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }

        .profile-pic {
            width: 130px;
            height: 130px;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            transition: transform 0.3s ease;
        }

        .profile-pic:hover {
            transform: scale(1.08);
        }

        .blank-avatar {
            width: 130px;
            height: 130px;
            border: 4px dashed #adb5bd;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #6c757d;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .stat-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.18);
        }

        .stat-card .card-body {
            padding: 2rem;
            text-align: center;
        }

        .stat-card i {
            font-size: 2.8rem;
            margin-bottom: 1rem;
            opacity: 0.9;
        }

        .stat-card h4 {
            font-weight: 700;
            font-size: 1.8rem;
            margin: 0.5rem 0;
        }

        .stat-card p {
            margin: 0;
            font-size: 1rem;
            opacity: 0.9;
        }

        .action-card {
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.18);
        }

        .action-card .btn {
            font-weight: 600;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-size: 1.1rem;
        }

        .action-card .btn-primary {
            background: linear-gradient(45deg, #0d6efd, #0dcaf0);
            border: none;
        }

        .action-card .btn-success {
            background: linear-gradient(45deg, #198754, #20c997);
            border: none;
        }

        .limit-reached {
            background: linear-gradient(45deg, #dc3545, #fd7e14);
            color: white;
            border-radius: 18px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(220,53,69,0.3);
        }

        .table-card {
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
            backdrop-filter: blur(10px);
        }

        .table-card .card-header {
            background: linear-gradient(45deg, var(--danger), #e74c3c);
            color: white;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .table-card .table {
            margin-bottom: 0;
        }

        .table-card .table th {
            font-weight: 600;
            color: var(--dark);
            border-top: none;
        }

        .badge {
            font-weight: 600;
            padding: 0.4em 0.8em;
        }

        .alert {
            border-radius: 15px;
            font-weight: 500;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .toast-alert {
            border-radius: 15px;
            min-width: 300px;
        }

        @media (max-width: 768px) {
            .stat-card .card-body { padding: 1.5rem; }
            .stat-card h4 { font-size: 1.5rem; }
            .profile-pic, .blank-avatar { width: 100px; height: 100px; }
        }
    </style>
</head>
<body>

<div class="container mt-4 mt-md-5">
    <!-- PROFILE ONLY (NO DROPDOWN - IN NAVBAR) -->
    <div class="text-center mb-5">
        <a href="profile.php">
            <?php if ($profile_pic_url): ?>
                <img src="<?= htmlspecialchars($profile_pic_url) ?>"
                     alt="Profile Picture"
                     class="rounded-circle profile-pic">
            <?php else: ?>
                <div class="blank-avatar rounded-circle d-inline-flex align-items-center justify-content-center">
                    <i class="fas fa-user"></i>
                </div>
            <?php endif; ?>
        </a>
        <h3 class="mt-3 mb-1 fw-bold text-dark"><?= htmlspecialchars($user['fullname']) ?></h3>
        <p class="text-muted text-capitalize fs-5">(<?= $role ?>)</p>
    </div>

    <!-- STUDENT VIEW -->
    <?php if ($role === 'student'): ?>
        <?php $available_to_borrow = max(0, 20000 - $user['loan_taken']); ?>
        <div class="row g-4 mb-5">
            <!-- Wallet -->
            <div class="col-md-3 col-6">
                <div class="stat-card text-white" style="background: linear-gradient(135deg, #1e3c72, #2a5298);">
                    <div class="card-body">
                        <i class="fas fa-wallet"></i>
                        <h4>Ksh <?= number_format($user['wallet'], 2) ?></h4>
                        <p>Wallet Balance</p>
                    </div>
                </div>
            </div>

            <!-- Total Borrowed -->
            <div class="col-md-3 col-6">
                <div class="stat-card text-white" style="background: linear-gradient(135deg, #11998e, #38ef7d);">
                    <div class="card-body">
                        <i class="fas fa-money-bill-wave"></i>
                        <h4>Ksh <?= number_format($user['loan_taken'], 2) ?></h4>
                        <p>Total Borrowed</p>
                    </div>
                </div>
            </div>

            <!-- Available -->
            <div class="col-md-3 col-6">
                <div class="stat-card text-white" style="background: linear-gradient(135deg, #ff512f, #dd2476);">
                    <div class="card-body">
                        <i class="fas fa-chart-line"></i>
                        <h4>Ksh <?= number_format($available_to_borrow, 2) ?></h4>
                        <p>Available to Borrow</p>
                    </div>
                </div>
            </div>

            <!-- Apply Loan -->
            <div class="col-md-3 col-6">
                <?php if ($available_to_borrow >= 1000): ?>
                    <div class="action-card bg-white">
                        <a href="borrow_loan.php" class="btn btn-primary btn-lg shadow-sm">
                            <i class="fas fa-hand-holding-usd me-2"></i>Apply Loan
                        </a>
                    </div>
                <?php else: ?>
                    <div class="limit-reached">
                        <i class="fas fa-ban fa-3x mb-3"></i>
                        <h5 class="fw-bold">Limit Reached</h5>
                        <p class="mb-0">Max Ksh 20,000</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Send Money -->
            <div class="col-md-3 col-6 d-block d-md-none"></div>
            <div class="col-md-3 col-6">
                <div class="action-card bg-white">
                    <a href="send_money.php" class="btn btn-success btn-lg shadow-sm">
                        <i class="fas fa-paper-plane me-2"></i>Send Money
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- ADMIN VIEW -->
    <?php if ($role === 'kabarak_admin'): ?>
        <div class="row g-4 mb-5">
            <!-- Total Disbursed -->
            <div class="col-md-4">
                <div class="stat-card text-white" style="background: linear-gradient(135deg, #8E2DE2, #4A00E0);">
                    <div class="card-body">
                        <i class="fas fa-coins"></i>
                        <h4>Ksh <?= number_format($total_loans_disbursed, 2) ?></h4>
                        <p>Total Disbursed</p>
                    </div>
                </div>
            </div>

            <!-- Fund Available -->
            <div class="col-md-4">
                <div class="stat-card text-white"
                     style="<?= $admin_remaining_fund > 0 ? 'background: linear-gradient(135deg, #11998e, #38ef7d);' : 'background: linear-gradient(135deg, #6c757d, #495057);' ?>">
                    <div class="card-body">
                        <i class="fas fa-wallet"></i>
                        <h4>Ksh <?= number_format($admin_remaining_fund, 2) ?></h4>
                        <p>Fund Available</p>
                    </div>
                </div>
            </div>

            <!-- Total Students -->
            <div class="col-md-4">
                <div class="stat-card text-white" style="background: linear-gradient(135deg, #FF512F, #F09819);">
                    <div class="card-body">
                        <i class="fas fa-users"></i>
                        <h4>
                            <?php
                            $stmt = $conn->query("SELECT COUNT(*) AS cnt FROM users WHERE role = 'student'");
                            echo $stmt->fetch_assoc()['cnt'] ?? 0;
                            $stmt->close();
                            ?>
                        </h4>
                        <p>Total Students</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- PENDING LOANS TABLE -->
        <div class="card table-card mb-5">
            <div class="card-header">
                <h4 class="mb-0">Pending Loan Applications</h4>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Student</th>
                                <th>Reg No</th>
                                <th>Amount</th>
                                <th>Payable</th>
                                <th>Applied</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $conn->prepare("
                                SELECT l.*, u.fullname, u.reg_no, u.loan_taken
                                FROM loans l
                                JOIN users u ON l.user_id = u.id
                                WHERE l.status = 'pending'
                                ORDER BY l.created_at DESC
                            ");
                            $stmt->execute();
                            $result = $stmt->get_result();
                            if ($result->num_rows === 0): ?>
                                <tr><td colspan="7" class="text-center py-5 text-muted">No pending loans.</td></tr>
                            <?php else: while ($loan = $result->fetch_assoc()):
                                $can_approve = ($loan['loan_taken'] + $loan['amount'] <= 20000) && ($loan['amount'] <= $admin_remaining_fund);
                            ?>
                                <tr class="<?= !$can_approve ? 'table-warning' : '' ?>">
                                    <td><span class="badge bg-dark">#<?= $loan['id'] ?></span></td>
                                    <td><strong><?= htmlspecialchars($loan['fullname']) ?></strong></td>
                                    <td><?= htmlspecialchars($loan['reg_no']) ?></td>
                                    <td><span class="text-success fw-bold">Ksh <?= number_format($loan['amount'], 2) ?></span></td>
                                    <td><span class="text-primary fw-bold">Ksh <?= number_format($loan['total_payable'], 2) ?></span></td>
                                    <td><small><?= date('M j, Y g:i A', strtotime($loan['created_at'])) ?></small></td>
                                    <td>
                                        <?php if ($can_approve): ?>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="approve_loan" value="<?= $loan['id'] ?>">
                                                <button type="submit" class="btn btn-success btn-sm rounded-pill px-3">
                                                    Approve
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-danger small fw-bold">
                                                <?= $loan['loan_taken'] + $loan['amount'] > 20000 ? 'Limit Exceeded' : 'Fund Low' ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; endif; $stmt->close(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- STUDENT LOAN HISTORY -->
        <div class="card table-card">
            <div class="card-header" style="background: linear-gradient(45deg, #0d6efd, #0dcaf0);">
                <h4 class="mb-0">Student Loan History</h4>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Student</th>
                                <th>Reg No</th>
                                <th>Total Borrowed</th>
                                <th>Loans Taken</th>
                                <th>Last Borrowed</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $conn->prepare("
                                SELECT u.fullname, u.reg_no, u.loan_taken,
                                       COUNT(l.id) AS loan_count,
                                       MAX(l.created_at) AS last_loan
                                FROM users u
                                LEFT JOIN loans l ON u.id = l.user_id AND l.status = 'approved'
                                WHERE u.role = 'student'
                                GROUP BY u.id
                                ORDER BY u.loan_taken DESC
                            ");
                            $stmt->execute();
                            $result = $stmt->get_result();
                            while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($row['fullname']) ?></strong></td>
                                    <td><?= htmlspecialchars($row['reg_no']) ?></td>
                                    <td><span class="text-success fw-bold">Ksh <?= number_format($row['loan_taken'], 2) ?></span></td>
                                    <td><span class="badge bg-info"><?= $row['loan_count'] ?></span></td>
                                    <td><small><?= $row['last_loan'] ? date('M j, Y', strtotime($row['last_loan'])) : '—' ?></small></td>
                                    <td>
                                        <?php if ($row['loan_taken'] >= 20000): ?>
                                            <span class="badge bg-danger">Maxed Out</span>
                                        <?php elseif ($row['loan_taken'] > 0): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">None</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; $stmt->close(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- STUDENT LATEST LOAN -->
    <?php if ($role === 'student'):
        $stmt = $conn->prepare("SELECT status, amount, created_at FROM loans WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($loan = $result->fetch_assoc()): ?>
            <div class="alert <?= $loan['status']=='pending' ? 'alert-warning' : ($loan['status']=='approved' ? 'alert-success' : 'alert-danger') ?> text-center mt-5 shadow-sm">
                <h5 class="alert-heading"><strong>Latest Loan: <?= ucfirst($loan['status']) ?></strong></h5>
                <p class="mb-1">Ksh <?= number_format($loan['amount'], 2) ?></p>
                <small class="text-muted">Applied: <?= date('M j, Y', strtotime($loan['created_at'])) ?></small>
            </div>
        <?php endif; $stmt->close();
    endif; ?>
</div>

<!-- FLASH TOAST -->
<?php if ($flash_message): ?>
    <div class="position-fixed toast-alert" style="top:20px; right:20px; z-index:9999;">
        <div class="alert <?= strpos($flash_message, 'Error') === 0 || strpos($flash_message, 'Failed') === 0 ? 'alert-danger' : 'alert-success' ?> alert-dismissible fade show shadow-lg">
            <strong><?= $flash_message ?></strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    <script>
        setTimeout(() => {
            document.querySelector('.toast-alert').style.opacity = '0';
            setTimeout(() => location.reload(), 600);
        }, 2000);
    </script>
<?php endif; ?>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include 'footer.php'; ?>