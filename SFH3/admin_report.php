<?php
require_once 'includes/functions.php';
requireAdmin();

$success = $error = '';

// Handle approval
if (isset($_GET['approve'])) {
    $loan_id = (int)$_GET['approve'];
    $user_id = 0;
    $amount = 0;

    $stmt = $conn->prepare("SELECT user_id, amount FROM loans WHERE id = ? AND status = 'pending'");
    $stmt->bind_param("i", $loan_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($loan = $result->fetch_assoc()) {
        $user_id = $loan['user_id'];
        $amount = $loan['amount'];
    }
    $stmt->close();

    if ($user_id) {
        // Approve loan
        $stmt = $conn->prepare("UPDATE loans SET status = 'approved' WHERE id = ?");
        $stmt->bind_param("i", $loan_id);
        $stmt->execute();
        $stmt->close();

        // Credit wallet
        $stmt = $conn->prepare("UPDATE users SET wallet = wallet + ?, loan_taken = loan_taken + ? WHERE id = ?");
        $stmt->bind_param("ddi", $amount, $amount, $user_id);
        $stmt->execute();
        $stmt->close();

        logAudit($conn, $_SESSION['user_id'], "Loan approved", "ID #$loan_id, Ksh $amount");
        $success = "Loan approved and wallet credited!";
    } else {
        $error = "Invalid loan.";
    }
}

include 'header.php';
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg">
                <div class="card-header bg-danger text-white text-center py-4">
                    <h3>Pending Loan Applications</h3>
                </div>
                <div class="card-body">

                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= $success ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Student</th>
                                    <th>Reg No</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $conn->prepare("
                                    SELECT l.id, l.amount, l.created_at, u.fullname, u.reg_no
                                    FROM loans l
                                    JOIN users u ON l.user_id = u.id
                                    WHERE l.status = 'pending'
                                    ORDER BY l.created_at DESC
                                ");
                                $stmt->execute();
                                $result = $stmt->get_result();
                                while ($loan = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($loan['fullname']) ?></td>
                                    <td><?= htmlspecialchars($loan['reg_no']) ?></td>
                                    <td>Ksh <?= number_format($loan['amount'], 2) ?></td>
                                    <td><?= date('M j, Y g:i A', strtotime($loan['created_at'])) ?></td>
                                    <td>
                                        <a href="admin_report.php?approve=<?= $loan['id'] ?>" 
                                           class="btn btn-success btn-sm" 
                                           onclick="return confirm('Approve this loan?')">
                                            Approve
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; $stmt->close(); ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="text-center mt-4">
                        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>