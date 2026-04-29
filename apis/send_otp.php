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

if ($email === '') {
    echo json_encode(['status' => 'error', 'message' => 'Email is required']);
    exit;
}

$checkUserStmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$checkUserStmt->bind_param('s', $email);
$checkUserStmt->execute();
$userResult = $checkUserStmt->get_result();

if (!$userResult || $userResult->num_rows === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Email not found']);
    exit;
}

$createTableSql = "CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    otp VARCHAR(6) NOT NULL,
    expiry DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_expiry (expiry)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (!$conn->query($createTableSql)) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Failed to initialize password reset table']);
    exit;
}

$otp = (string)random_int(100000, 999999);
$expiry = date('Y-m-d H:i:s', strtotime('+5 minutes'));

$deleteStmt = $conn->prepare('DELETE FROM password_resets WHERE email = ?');
$deleteStmt->bind_param('s', $email);
$deleteStmt->execute();

$insertStmt = $conn->prepare('INSERT INTO password_resets (email, otp, expiry) VALUES (?, ?, ?)');
$insertStmt->bind_param('sss', $email, $otp, $expiry);

if (!$insertStmt->execute()) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Failed to store OTP']);
    exit;
}

echo json_encode(['status' => 'success', 'message' => 'OTP sent']);
