<?php
require_once 'includes/functions.php';
requireAdmin();

$success = $error = '';

// Handle loan approval
if (isset($_GET['approve'])) {
    $loan_id = (int)$_GET['approve'];
    $stmt = $conn->prepare("SELECT user_id, amount FROM loans WHERE id = ? AND status = 'pending'");
    $stmt->bind_param("i", $loan_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($loan = $result->fetch_assoc()) {
        $conn->autocommit(false);
        $upd = $conn->prepare("UPDATE loans SET status = 'approved' WHERE id = ?");
        $upd->bind_param("i", $loan_id);
        if ($upd->execute()) {
            $credit = $conn->prepare("UPDATE users SET wallet = wallet + ?, loan_taken = loan_taken + ? WHERE id = ?");
            $credit->bind_param("ddi", $loan['amount'], $loan['amount'], $loan['user_id']);
            if ($credit->execute()) {
                $conn->commit();
                logAudit($conn, $_SESSION['user_id'], "Loan approved", "ID #$loan_id, Ksh " . number_format($loan['amount'], 2));
                $_SESSION['flash_success'] = "Loan approved! Ksh " . number_format($loan['amount'], 2) . " credited.";
            } else {
                $error = "Failed to credit wallet.";
                $conn->rollback();
            }
            $credit->close();
        } else {
            $error = "Failed to update loan.";
            $conn->rollback();
        }
        $upd->close();
    } else {
        $error = "Loan not found or already processed.";
    }
    $stmt->close();
    $conn->autocommit(true);
    redirect('admin_approve_loans.php');
}

include 'header.php';
?>

<div class="container mt-5">
    <h2 class="text-center mb-4 text-danger">Pending Loan Applications</h2>

    <?php if (isset($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $_SESSION['flash_success'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr><th>ID</th><th>Student</th><th>Reg No</th><th>Amount</th><th>Total Payable</th><th>Date</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php
                $stmt = $conn->prepare("SELECT l.*, u.fullname, u.reg_no FROM loans l JOIN users u ON l.user_id = u.id WHERE l.status = 'pending' ORDER BY l.created_at DESC");
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows === 0): ?>
                    <tr><td colspan="7" class="text-center text-info py-4">No pending loans.</td></tr>
                <?php else: while ($loan = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $loan['id'] ?></td>
                        <td><?= htmlspecialchars($loan['fullname']) ?></td>
                        <td><?= htmlspecialchars($loan['reg_no']) ?></td>
                        <td>Ksh <?= number_format($loan['amount'], 2) ?></td>
                        <td>Ksh <?= number_format($loan['total_payable'], 2) ?></td>
                        <td><?= date('M j, Y g:i A', strtotime($loan['created_at'])) ?></td>
                        <td>
                            <form action="admin_approve_loans.php" method="GET" style="display:inline;">
                                <input type="hidden" name="approve" value="<?= $loan['id'] ?>">
                                <button type="submit" class="btn btn-success btn-sm">Approve</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; endif; $stmt->close(); ?>
            </tbody>
        </table>
    </div>

    <div class="text-center mt-4">
        <a href="dashboard.php" class="btn btn-secondary btn-lg">Back to Dashboard</a>
    </div>
</div>

<?php include 'footer.php'; ?>