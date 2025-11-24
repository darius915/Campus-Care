<?php
require_once 'includes/functions.php';
requireLogin();

if ($_SESSION['role'] !== 'student') {
    redirect('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id       = $_SESSION['user_id'];
    $amount        = (float)$_POST['amount'];
    $id_number     = trim($_POST['id_number']);
    $phone         = trim($_POST['phone']);
    $parent_name   = trim($_POST['parent_name']);
    $parent_phone  = trim($_POST['parent_phone']);
    $parent_email  = trim($_POST['parent_email']);

    // Validation
    if ($amount < 1000 || $amount > 20000) {
        $_SESSION['error'] = "Amount must be Ksh 1,000 – 20,000";
    } elseif (!preg_match('/^\d{8}$/', $id_number)) {
        $_SESSION['error'] = "ID number must be 8 digits";
    } elseif (!preg_match('/^0[0-9]{9}$/', $phone) || !preg_match('/^0[0-9]{9}$/', $parent_phone)) {
        $_SESSION['error'] = "Invalid phone format";
    } else {
        // Get student info
        $stmt = $conn->prepare("SELECT fullname, reg_no, email FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $total_payable = $amount * 1.03;

        $stmt = $conn->prepare("
            INSERT INTO loans 
            (user_id, amount, total_payable, fullname, reg_no, id_number, school_email, phone, 
             parent_name, parent_email, parent_phone, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
        ");
        $stmt->bind_param(
            "iddssssssss",
            $user_id, $amount, $total_payable,
            $user['fullname'], $user['reg_no'], $id_number, $user['email'], $phone,
            $parent_name, $parent_email, $parent_phone
        );

        if ($stmt->execute()) {
            logAudit($conn, $user_id, "Loan applied", "Ksh $amount by {$user['fullname']}");
            $_SESSION['success'] = "Application submitted!";
        } else {
            $_SESSION['error'] = "Failed. Try again.";
        }
        $stmt->close();
    }
    redirect('dashboard.php');
}
?>