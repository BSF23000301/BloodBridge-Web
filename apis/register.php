<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/helpers/response.php';

allow_cors(['POST', 'OPTIONS']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(405, ['success' => false, 'message' => 'Only POST method is allowed.']);
}

$input = read_request_body();

$name = trim((string)($input['name'] ?? ''));
$email = filter_var(trim((string)($input['email'] ?? '')), FILTER_SANITIZE_EMAIL);
$password = (string)($input['password'] ?? '');
$role = normalize_role($input['role'] ?? '');
$bloodGroup = trim((string)($input['blood_group'] ?? ''));
$phone = trim((string)($input['phone'] ?? ''));
$city = trim((string)($input['city'] ?? ''));

if ($name === '' || $email === '' || $password === '' || $role === null) {
    send_json(422, [
        'success' => false,
        'message' => 'name, email, password and valid role are required.'
    ]);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    send_json(422, ['success' => false, 'message' => 'Invalid email address.']);
}

if (!in_array($role, ['Patient', 'Donor', 'Hospital', 'Admin'], true)) {
    send_json(422, ['success' => false, 'message' => 'Unsupported role.']);
}

$checkStmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$checkStmt->bind_param('s', $email);
$checkStmt->execute();
$exists = $checkStmt->get_result();

if ($exists && $exists->num_rows > 0) {
    send_json(409, ['success' => false, 'message' => 'Email is already registered.']);
}

$columns = get_table_columns($conn, 'users');
if (empty($columns)) {
    send_json(500, ['success' => false, 'message' => 'users table not found.']);
}

$roleDbValue = $role;
if (in_array('role', $columns, true)) {
    $roleMetaQuery = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
    if ($roleMetaQuery && $roleMetaQuery->num_rows === 1) {
        $roleMeta = $roleMetaQuery->fetch_assoc();
        $roleType = strtolower((string)($roleMeta['Type'] ?? ''));
        if (str_contains($roleType, 'int')) {
            $roleMap = [
                'Admin' => 1,
                'Donor' => 2,
                'Hospital' => 3,
                'Patient' => 4
            ];
            $roleDbValue = $roleMap[$role] ?? 4;
        }
    }
}

$data = [];
$data['name'] = $name;
$data['email'] = $email;
$data['password'] = password_hash($password, PASSWORD_DEFAULT);

if (in_array('role', $columns, true)) {
    $data['role'] = $roleDbValue;
}
if (in_array('phone', $columns, true)) {
    $data['phone'] = $phone;
}
if (in_array('blood_group', $columns, true) && $bloodGroup !== '') {
    $data['blood_group'] = $bloodGroup;
}
if (in_array('city', $columns, true) && $city !== '') {
    $data['city'] = $city;
} elseif (in_array('address', $columns, true) && $city !== '') {
    $data['address'] = $city;
}

$fieldNames = array_keys($data);
$placeholders = implode(', ', array_fill(0, count($fieldNames), '?'));
$types = '';
$values = [];

foreach ($fieldNames as $field) {
    if ($field === 'role' && is_int($data[$field])) {
        $types .= 'i';
        $values[] = (int)$data[$field];
    } else {
        $types .= 's';
        $values[] = (string)$data[$field];
    }
}

$sql = 'INSERT INTO users (' . implode(', ', $fieldNames) . ') VALUES (' . $placeholders . ')';
$stmt = $conn->prepare($sql);

if (!$stmt) {
    send_json(500, ['success' => false, 'message' => 'Failed to prepare user insert.']);
}

$stmt->bind_param($types, ...$values);
if (!$stmt->execute()) {
    send_json(500, ['success' => false, 'message' => 'Failed to register user.', 'error' => $conn->error]);
}

$userId = $stmt->insert_id;

if ($role === 'Donor' && table_exists($conn, 'donors')) {
    $donorColumns = get_table_columns($conn, 'donors');
    $donorData = [];

    if (in_array('id', $donorColumns, true)) {
        $donorData['id'] = $userId;
    }
    if (in_array('name', $donorColumns, true)) {
        $donorData['name'] = $name;
    }
    if (in_array('email', $donorColumns, true)) {
        $donorData['email'] = $email;
    }
    if (in_array('phone', $donorColumns, true)) {
        $donorData['phone'] = $phone;
    }
    if (in_array('blood_group', $donorColumns, true) && $bloodGroup !== '') {
        $donorData['blood_group'] = $bloodGroup;
    }
    if (in_array('city', $donorColumns, true) && $city !== '') {
        $donorData['city'] = $city;
    }
    if (in_array('status', $donorColumns, true)) {
        $donorData['status'] = 'Eligible';
    }

    if (!empty($donorData)) {
        $dNames = array_keys($donorData);
        $dPlaceholders = implode(', ', array_fill(0, count($dNames), '?'));
        $dTypes = '';
        $dValues = [];

        foreach ($donorData as $key => $value) {
            if ($key === 'id') {
                $dTypes .= 'i';
                $dValues[] = (int)$value;
            } else {
                $dTypes .= 's';
                $dValues[] = (string)$value;
            }
        }

        $dSql = 'INSERT INTO donors (' . implode(', ', $dNames) . ') VALUES (' . $dPlaceholders . ')';
        $dStmt = $conn->prepare($dSql);
        if ($dStmt) {
            $dStmt->bind_param($dTypes, ...$dValues);
            $dStmt->execute();
        }
    }
}

send_json(201, [
    'success' => true,
    'message' => 'User registered successfully.',
    'data' => [
        'id' => $userId,
        'name' => $name,
        'email' => $email,
        'role' => $role
    ]
]);
