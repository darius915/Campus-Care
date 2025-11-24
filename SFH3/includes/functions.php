<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/db_connect.php';

function isLoggedIn(): bool {
    return !empty($_SESSION['user_id']);
}

function redirect(string $url): void {
    header("Location: $url");
    exit;
}

function requireLogin(): void {
    if (!isLoggedIn()) redirect('login.php');
}

function requireAdmin(): void {
    requireLogin();
    if ($_SESSION['role'] ?? '' !== 'kabarak_admin') redirect('dashboard.php');
}

function logAudit(mysqli $conn, ?int $user_id, string $action, string $details = ''): void {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    $details = substr(trim($details), 0, 500);

    $stmt = $conn->prepare(
        "INSERT INTO audit_logs (user_id, action, details, ip_address, user_agent) 
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("issss", $user_id, $action, $details, $ip, $ua);
    $stmt->execute();
    $stmt->close();
}

function getAvatarUrl(string $fullname, ?string $path = null): string {
    $uploadDir = __DIR__ . '/../assets/uploads/';
    if ($path && file_exists($uploadDir . $path)) {
        return 'assets/uploads/' . htmlspecialchars($path);
    }
    return 'https://ui-avatars.com/api/?name=' . urlencode($fullname) .
           '&background=0D6EFD&color=fff&size=64';
}
?>