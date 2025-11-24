<?php
// admin_login.php - HIDDEN ADMIN LOGIN
require_once 'includes/functions.php';
requireAdmin(); // Will redirect non-admins

// If already logged in as admin → go to panel
header("Location: admin_dashboard.php");
exit();
?>