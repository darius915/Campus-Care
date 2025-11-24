<?php
require_once 'includes/functions.php';
requireAdmin();
include 'header.php';
?>

<div class="container mt-5">
    
    
    <div class="card shadow border-dark">
        <div class="card-header bg-dark text-white text-center py-4">
            <h2><i class="fas fa-crown"></i> Admin Control Panel</h2>
        </div>
        <div class="card-body text-center py-5">
            <h4>Welcome, <?= htmlspecialchars($_SESSION['fullname']) ?></h4>
            <p class="lead">You have full admin access.</p>

            <div class="row g-3 mt-4">
                <div class="col-md-4">
                    <form action="admin_approve_loans.php" method="GET">
                        <button type="submit" class="btn btn-danger w-100 py-3">
                            <i class="fas fa-check-circle"></i> Review Loans
                        </button>
                    </form>
                </div>
                <div class="col-md-4">
                    <form action="dashboard.php" method="GET">
                        <button type="submit" class="btn btn-secondary w-100 py-3">
                            <i class="fas fa-home"></i> Dashboard
                        </button>
                    </form>
                </div>
                <div class="col-md-4">
                    <form action="profile.php" method="GET">
                        <button type="submit" class="btn btn-primary w-100 py-3">
                            <i class="fas fa-user"></i> My Profile
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>