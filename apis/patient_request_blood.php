<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/helpers/response.php';
require_once __DIR__ . '/helpers/auth.php';

allow_cors(['POST', 'OPTIONS']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(405, ['success' => false, 'message' => 'Only POST method is allowed.']);
}

// Simple auth: token from Authorization header or body
$authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? ($_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '');
$token = '';
if ($authHeader !== '') {
    if (stripos($authHeader, 'Bearer ') === 0) {
        $token = trim(substr($authHeader, 7));
    } else {
        $token = trim($authHeader);
    }
}

$input = read_request_body();
if ($token === '' && isset($input['token'])) {
    $token = (string)$input['token'];
}

if ($token === '') {
    send_json(401, ['success' => false, 'message' => 'Authorization token required.']);
}

$verify = verify_token($token, true);
if (!$verify['ok']) {
    send_json(401, ['success' => false, 'message' => $verify['error'] ?? 'Invalid token']);
}
$user = $verify['user'];
$role = normalize_role($user['role'] ?? '');
if ($role === null) { $role = 'Patient'; }
if ($role !== 'Patient') {
    send_json(403, ['success' => false, 'message' => 'Only patients can create requests.']);
}

if (!table_exists($conn, 'blood_requests')) {
    send_json(500, ['success' => false, 'message' => 'blood_requests table not found.']);
}

$input = read_request_body();
$patientId = (int)($input['patient_id'] ?? 0);
$patientName = trim((string)($input['patient_name'] ?? ''));
$bloodGroup = trim((string)($input['blood_group'] ?? ''));
$unitsRequired = (int)($input['units_required'] ?? 1);
$reason = trim((string)($input['reason'] ?? ''));
$urgency = trim((string)($input['urgency'] ?? 'Normal'));
$city = trim((string)($input['city'] ?? ''));
$hospitalId = (int)($input['hospital_id'] ?? 0);

if ($patientName === '' && $patientId > 0) {
    $userStmt = $conn->prepare('SELECT name FROM users WHERE id = ? LIMIT 1');
    $userStmt->bind_param('i', $patientId);
    $userStmt->execute();
    $userResult = $userStmt->get_result();
    if ($userResult && $userResult->num_rows === 1) {
        $patientName = (string)$userResult->fetch_assoc()['name'];
    }
}

if ($patientName === '' || $bloodGroup === '' || $reason === '') {
    send_json(422, [
        'success' => false,
        'message' => 'patient_name, blood_group and reason are required.'
    ]);
}

if ($unitsRequired < 1) {
    $unitsRequired = 1;
}

$allowedUrgency = ['Normal', 'Urgent', 'Critical'];
if (!in_array($urgency, $allowedUrgency, true)) {
    $urgency = 'Normal';
}

$columns = get_table_columns($conn, 'blood_requests');

$data = [];
if (in_array('patient_name', $columns, true)) {
    $data['patient_name'] = $patientName;
}
if (in_array('blood_group', $columns, true)) {
    $data['blood_group'] = $bloodGroup;
}
if (in_array('units_required', $columns, true)) {
    $data['units_required'] = $unitsRequired;
}
if (in_array('hospital_id', $columns, true) && $hospitalId > 0) {
    $data['hospital_id'] = $hospitalId;
}
if (in_array('reason', $columns, true)) {
    $data['reason'] = $reason;
}
if (in_array('urgency', $columns, true)) {
    $data['urgency'] = $urgency;
}
if (in_array('status', $columns, true)) {
    $data['status'] = 'Pending';
}
if (in_array('city', $columns, true) && $city !== '') {
    $data['city'] = $city;
}
// attach user id if column exists
if (in_array('user_id', $columns, true)) {
    $data['user_id'] = (int)$user['id'];
}

if (empty($data)) {
    send_json(500, ['success' => false, 'message' => 'No compatible blood_requests columns found.']);
}

$fields = array_keys($data);
$placeholders = implode(', ', array_fill(0, count($fields), '?'));
$sql = 'INSERT INTO blood_requests (' . implode(', ', $fields) . ') VALUES (' . $placeholders . ')';
$stmt = $conn->prepare($sql);

if (!$stmt) {
    send_json(500, ['success' => false, 'message' => 'Failed to prepare blood request insert.']);
}

$types = '';
$values = [];
foreach ($fields as $field) {
    if (in_array($field, ['units_required', 'hospital_id'], true)) {
        $types .= 'i';
        $values[] = (int)$data[$field];
    } else {
        $types .= 's';
        $values[] = (string)$data[$field];
    }
}

$stmt->bind_param($types, ...$values);
if (!$stmt->execute()) {
    send_json(500, ['success' => false, 'message' => 'Failed to create blood request.', 'error' => $conn->error]);
}

send_json(201, [
    'success' => true,
    'message' => 'Blood request posted successfully.',
    'data' => [
        'request_id' => $stmt->insert_id,
        'patient_name' => $patientName,
        'blood_group' => $bloodGroup,
        'status' => 'Pending'
    ]
]);
