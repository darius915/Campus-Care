<?php
include 'includes/db_connect.php';

// Check if admin already exists
$result = $conn->query("SELECT id FROM users WHERE email = 'admin@kabarak.ac.ke'");
if ($result->num_rows > 0) {
    echo "<h2>⚠️ Admin already exists!</h2>";
    echo "<p>Use email: admin@kabarak.ac.ke / Password: admin123</p>";
    echo "<a href='login.php' class='btn btn-primary'>Go to Login</a>";
    exit();
}

// Create admin
$password_hash = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (fullname, email, password, role, wallet, loan_limit, reg_no) VALUES (?, ?, ?, 'kabarak_admin', 0.00, 100000.00, NULL)");
$stmt->bind_param("sss", 'Kabarak Admin', 'admin@kabarak.ac.ke', $password_hash);
$stmt->execute();

echo "<h2>✅ Kabarak Admin Created!</h2>";
echo "<p><strong>Email:</strong> admin@kabarak.ac.ke</p>";
echo "<p><strong>Password:</strong> admin123</p>";
echo "<p><a href='login.php' class='btn btn-success'>Login as Admin</a></p>";
echo "<p><small>Delete this file after use!</small></p>";
?>