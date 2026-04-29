<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/helpers/response.php';

// Allow CORS for API usage
allow_cors(['POST', 'OPTIONS']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(405, ['success' => false, 'message' => 'Only POST method is allowed.']);
}

$input = read_request_body();

// Simple token validation: expects the same token format produced by `login.php` (base64("<userId>|<ts>"))
$authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? ($_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '');
$token = '';
if ($authHeader !== '') {
    if (stripos($authHeader, 'Bearer ') === 0) {
        $token = trim(substr($authHeader, 7));
    } else {
        $token = trim($authHeader);
    }
}

// Fallback: allow token inside body for simple clients
if ($token === '' && isset($input['token'])) {
    $token = (string)$input['token'];
}

if ($token === '') {
    send_json(401, ['success' => false, 'message' => 'Authorization token required.']);
}

$decoded = base64_decode($token, true);
if ($decoded === false || strpos($decoded, '|') === false) {
    send_json(401, ['success' => false, 'message' => 'Invalid token format.']);
}

[$userIdStr, $ts] = explode('|', $decoded, 2);
$userId = is_numeric($userIdStr) ? (int)$userIdStr : 0;
// Validate token timestamp (simple expiry: 30 days)
if (!ctype_digit($ts)) {
    send_json(401, ['success' => false, 'message' => 'Invalid token timestamp.']);
}
$issued = (int)$ts;
$maxAge = 30 * 24 * 60 * 60; // 30 days
if ($issued < 0 || (time() - $issued) > $maxAge) {
    send_json(401, ['success' => false, 'message' => 'Token expired. Please login again.']);
}
if ($userId <= 0) {
    send_json(401, ['success' => false, 'message' => 'Invalid token user.']);
}

// Verify user exists and role
$uStmt = $conn->prepare('SELECT id, role FROM users WHERE id = ? LIMIT 1');
$uStmt->bind_param('i', $userId);
$uStmt->execute();
$uRes = $uStmt->get_result();
if (!$uRes || $uRes->num_rows === 0) {
    send_json(401, ['success' => false, 'message' => 'User not found.']);
}
$user = $uRes->fetch_assoc();
$role = normalize_role($user['role'] ?? '');
if ($role === null) {
    $role = 'Patient';
}

// Only patients are allowed to post blood requests in this simplified RBAC
if ($role !== 'Patient') {
    send_json(403, ['success' => false, 'message' => 'Only patients can post blood requests.']);
}

// Validate inputs
$patient = trim((string)($input['patient_name'] ?? ''));
$blood_group = trim((string)($input['blood_group'] ?? ''));
$hospital = trim((string)($input['hospital'] ?? ''));
$contact = trim((string)($input['contact'] ?? ''));
$units = isset($input['units']) ? (int)$input['units'] : 0;
$urgency = trim((string)($input['urgency'] ?? ''));

if ($patient === '' || $blood_group === '' || $hospital === '' || $contact === '' || $units <= 0 || $urgency === '') {
    send_json(422, ['success' => false, 'message' => 'All fields are required and units must be a positive number.']);
}

$allowedUrgency = ['Low', 'Medium', 'High', 'Critical'];
if (!in_array($urgency, $allowedUrgency, true)) {
    send_json(422, ['success' => false, 'message' => 'Invalid urgency value. Allowed: ' . implode(', ', $allowedUrgency)]);
}

$status = 'Pending';

$stmt = $conn->prepare('INSERT INTO blood_requests (patient_name, blood_group, hospital, contact, units, urgency, status, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
if (!$stmt) {
    send_json(500, ['success' => false, 'message' => 'DB prepare failed.', 'error' => $conn->error]);
}

$stmt->bind_param('ssssiisi', $patient, $blood_group, $hospital, $contact, $units, $urgency, $status, $userId);

if ($stmt->execute()) {
    $insertId = $stmt->insert_id;
    send_json(201, ['success' => true, 'message' => 'Request Posted!', 'id' => $insertId]);
} else {
    send_json(500, ['success' => false, 'message' => 'DB Error', 'error' => $stmt->error]);
}

?>