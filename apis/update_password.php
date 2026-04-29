<?php
require_once __DIR__ . '/../includes/db_connection.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Only POST method is allowed']);
    exit;
}

if (!isset($conn) || !($conn instanceof mysqli)) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

$conn->set_charset('utf8mb4');

$input = $_POST;
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
if (stripos($contentType, 'application/json') !== false) {
    $json = json_decode(file_get_contents('php://input'), true);
    if (is_array($json)) {
        $input = $json;
    }
}

$email = trim((string)($input['email'] ?? ''));
$newPassword = (string)($input['new_password'] ?? '');

if ($email === '' || $newPassword === '') {
    echo json_encode(['status' => 'error', 'message' => 'email and new_password are required']);
    exit;
}

$checkStmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$checkStmt->bind_param('s', $email);
$checkStmt->execute();
$checkResult = $checkStmt->get_result();

if (!$checkResult || $checkResult->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Email not found']);
    exit;
}

$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

$updateStmt = $conn->prepare('UPDATE users SET password = ? WHERE email = ?');
$updateStmt->bind_param('ss', $hashedPassword, $email);

if (!$updateStmt->execute()) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Failed to update password']);
    exit;
}

$clearOtpStmt = $conn->prepare('DELETE FROM password_resets WHERE email = ?');
$clearOtpStmt->bind_param('s', $email);
$clearOtpStmt->execute();

echo json_encode(['status' => 'success', 'message' => 'Password updated successfully']);
