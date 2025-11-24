<?php
// check_unique.php
require_once 'includes/functions.php';

header('Content-Type: application/json');

$field = $_POST['email'] ?? $_POST['reg_no'] ?? '';
$value = trim($_POST[$field] ?? '');

if (!$value || !$field) {
    echo json_encode(['exists' => false]);
    exit();
}

$stmt = $conn->prepare("SELECT id FROM users WHERE $field = ?");
$stmt->bind_param("s", $value);
$stmt->execute();
$result = $stmt->get_result();

echo json_encode([
    'exists' => $result->num_rows > 0,
    'message' => ucfirst($field) . " already in use!"
]);
$stmt->close();
?>