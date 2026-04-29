<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/helpers/response.php';
require_once __DIR__ . '/helpers/auth.php';

allow_cors(['POST', 'OPTIONS']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(405, ['success' => false, 'message' => 'Only POST method is allowed.']);
}

$input = read_request_body();
$email = filter_var(trim((string)($input['email'] ?? '')), FILTER_SANITIZE_EMAIL);
$password = (string)($input['password'] ?? '');

if ($email === '' || $password === '') {
    send_json(422, ['success' => false, 'message' => 'email and password are required.']);
}

$stmt = $conn->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    send_json(401, ['success' => false, 'message' => 'Invalid credentials.']);
}

$user = $result->fetch_assoc();
$storedPassword = (string)($user['password'] ?? '');
$role = normalize_role($user['role'] ?? '');

$isVerified = false;
if ($storedPassword !== '' && password_verify($password, $storedPassword)) {
    $isVerified = true;
} elseif ($password === $storedPassword) {
    $isVerified = true;
}

if (!$isVerified) {
    send_json(401, ['success' => false, 'message' => 'Invalid credentials.']);
}

if ($role === null) {
    $role = 'Patient';
}

$city = '';
if (isset($user['city']) && trim((string)$user['city']) !== '') {
    $city = (string)$user['city'];
} elseif (isset($user['address'])) {
    $city = (string)$user['address'];
}

send_json(200, [
    'success' => true,
    'message' => 'Login successful.',
    'data' => [
        'id' => (int)($user['id'] ?? 0),
        'name' => (string)($user['name'] ?? ''),
        'email' => (string)($user['email'] ?? ''),
        'role' => $role,
        'blood_group' => (string)($user['blood_group'] ?? ''),
        'phone' => (string)($user['phone'] ?? ''),
        'city' => $city,
        'token' => generate_token((int)($user['id'] ?? 0))
    ]
]);
