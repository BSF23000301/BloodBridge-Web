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
$otp = trim((string)($input['otp'] ?? ''));

if ($email === '' || $otp === '') {
    echo json_encode(['status' => 'error', 'message' => 'email and otp are required']);
    exit;
}

$stmt = $conn->prepare('SELECT id FROM password_resets WHERE email = ? AND otp = ? AND expiry >= NOW() LIMIT 1');
$stmt->bind_param('ss', $email, $otp);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    echo json_encode(['status' => 'success']);
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Invalid or expired OTP']);
