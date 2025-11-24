<?php
// includes/db_connect.php
$host = 'localhost';
$db   = 'student_finance_db';
$user = 'root';
$pass = '';

try {
    $conn = new mysqli($host, $user, $pass, $db);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Database error. Please try again later.");
}
?>