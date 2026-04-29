<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit; // Preflight request ko handle karne ke liye
}
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/helpers/response.php';

allow_cors(['POST', 'OPTIONS']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(405, ['success' => false, 'message' => 'Only POST method is allowed.']);
}

$input = read_request_body();
$idToken = trim((string)($input['id_token'] ?? ''));
$requestedRole = normalize_role($input['role'] ?? 'Donor') ?? 'Donor';

if ($idToken === '') {
    send_json(422, ['success' => false, 'message' => 'id_token is required.']);
}

$tokenInfoUrl = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($idToken);
$ch = curl_init($tokenInfoUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 15);
$googleResponseRaw = curl_exec($ch);
$curlErr = curl_error($ch);
$httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($googleResponseRaw === false || $curlErr !== '' || $httpCode !== 200) {
    send_json(401, ['success' => false, 'message' => 'Invalid Google token.']);
}

$googleInfo = json_decode($googleResponseRaw, true);
if (!is_array($googleInfo)) {
    send_json(401, ['success' => false, 'message' => 'Invalid Google token response.']);
}

$googleId = trim((string)($googleInfo['sub'] ?? ''));
$email = filter_var(trim((string)($googleInfo['email'] ?? '')), FILTER_SANITIZE_EMAIL);
$name = trim((string)($googleInfo['name'] ?? ($input['name'] ?? 'Google User')));
$avatar = trim((string)($googleInfo['picture'] ?? ''));
$emailVerified = strtolower((string)($googleInfo['email_verified'] ?? 'false'));

if ($googleId === '' || $email === '' || $emailVerified !== 'true') {
    send_json(401, ['success' => false, 'message' => 'Google account verification failed.']);
}

$columns = get_table_columns($conn, 'users');
if (empty($columns)) {
    send_json(500, ['success' => false, 'message' => 'users table not found.']);
}

$findUserSql = 'SELECT * FROM users WHERE email = ? LIMIT 1';
$findUserTypes = 's';
$findUserParams = [$email];

if (in_array('google_id', $columns, true)) {
    $findUserSql = 'SELECT * FROM users WHERE google_id = ? OR email = ? LIMIT 1';
    $findUserTypes = 'ss';
    $findUserParams = [$googleId, $email];
}

$findUserStmt = $conn->prepare($findUserSql);
if (!$findUserStmt) {
    send_json(500, ['success' => false, 'message' => 'Failed to prepare user lookup.']);
}

$findUserStmt->bind_param($findUserTypes, ...$findUserParams);
$findUserStmt->execute();
$findUserResult = $findUserStmt->get_result();
$existingUser = ($findUserResult && $findUserResult->num_rows > 0) ? $findUserResult->fetch_assoc() : null;

if ($existingUser) {
    $userId = (int)($existingUser['id'] ?? 0);
    $updates = [];
    $updateValues = [];
    $updateTypes = '';

    if (in_array('google_id', $columns, true) && trim((string)($existingUser['google_id'] ?? '')) === '') {
        $updates[] = 'google_id = ?';
        $updateTypes .= 's';
        $updateValues[] = $googleId;
    }

    if (in_array('name', $columns, true) && trim((string)($existingUser['name'] ?? '')) === '' && $name !== '') {
        $updates[] = 'name = ?';
        $updateTypes .= 's';
        $updateValues[] = $name;
    }

    if (!empty($updates) && $userId > 0) {
        $updateSql = 'UPDATE users SET ' . implode(', ', $updates) . ' WHERE id = ?';
        $updateStmt = $conn->prepare($updateSql);
        if ($updateStmt) {
            $updateTypes .= 'i';
            $updateValues[] = $userId;
            $updateStmt->bind_param($updateTypes, ...$updateValues);
            $updateStmt->execute();
        }
    }

    $role = normalize_role($existingUser['role'] ?? '') ?? 'Patient';
    $city = '';
    if (isset($existingUser['city']) && trim((string)$existingUser['city']) !== '') {
        $city = (string)$existingUser['city'];
    } elseif (isset($existingUser['address'])) {
        $city = (string)$existingUser['address'];
    }

    send_json(200, [
        'success' => true,
        'message' => 'Google login successful.',
        'data' => [
            'id' => $userId,
            'name' => (string)($existingUser['name'] ?? $name),
            'email' => (string)($existingUser['email'] ?? $email),
            'role' => $role,
            'blood_group' => (string)($existingUser['blood_group'] ?? ''),
            'phone' => (string)($existingUser['phone'] ?? ''),
            'city' => $city,
            'avatar' => $avatar,
            'token' => base64_encode(((string)$userId) . '|' . time()),
            'is_new_user' => false
        ]
    ]);
}

$roleDbValue = $requestedRole;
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
            $roleDbValue = $roleMap[$requestedRole] ?? 2;
        }
    }
}

$phone = trim((string)($input['phone'] ?? ''));
$bloodGroup = trim((string)($input['blood_group'] ?? ''));
$city = trim((string)($input['city'] ?? ''));

$insertData = [];
if (in_array('name', $columns, true)) {
    $insertData['name'] = ($name !== '') ? $name : 'Google User';
}
if (in_array('email', $columns, true)) {
    $insertData['email'] = $email;
}
if (in_array('google_id', $columns, true)) {
    $insertData['google_id'] = $googleId;
}
if (in_array('password', $columns, true)) {
    $insertData['password'] = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
}
if (in_array('role', $columns, true)) {
    $insertData['role'] = $roleDbValue;
}
if (in_array('phone', $columns, true) && $phone !== '') {
    $insertData['phone'] = $phone;
}
if (in_array('blood_group', $columns, true) && $bloodGroup !== '') {
    $insertData['blood_group'] = $bloodGroup;
}
if (in_array('city', $columns, true) && $city !== '') {
    $insertData['city'] = $city;
} elseif (in_array('address', $columns, true) && $city !== '') {
    $insertData['address'] = $city;
}

if (empty($insertData)) {
    send_json(500, ['success' => false, 'message' => 'Unable to map users table columns.']);
}

$insertFields = array_keys($insertData);
$insertPlaceholders = implode(', ', array_fill(0, count($insertFields), '?'));
$insertTypes = '';
$insertValues = [];

foreach ($insertData as $field => $value) {
    if ($field === 'role' && is_int($value)) {
        $insertTypes .= 'i';
        $insertValues[] = (int)$value;
    } else {
        $insertTypes .= 's';
        $insertValues[] = (string)$value;
    }
}

$insertSql = 'INSERT INTO users (' . implode(', ', $insertFields) . ') VALUES (' . $insertPlaceholders . ')';
$insertStmt = $conn->prepare($insertSql);

if (!$insertStmt) {
    send_json(500, ['success' => false, 'message' => 'Failed to prepare Google user insert.']);
}

$insertStmt->bind_param($insertTypes, ...$insertValues);
if (!$insertStmt->execute()) {
    send_json(500, ['success' => false, 'message' => 'Failed to create Google user.', 'error' => $conn->error]);
}

$newUserId = (int)$insertStmt->insert_id;

if ($requestedRole === 'Donor' && table_exists($conn, 'donors')) {
    $donorColumns = get_table_columns($conn, 'donors');
    $donorData = [];

    if (in_array('id', $donorColumns, true)) {
        $donorData['id'] = $newUserId;
    }
    if (in_array('name', $donorColumns, true) && isset($insertData['name'])) {
        $donorData['name'] = $insertData['name'];
    }
    if (in_array('email', $donorColumns, true)) {
        $donorData['email'] = $email;
    }
    if (in_array('phone', $donorColumns, true) && $phone !== '') {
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
    'message' => 'Google login successful.',
    'data' => [
        'id' => $newUserId,
        'name' => (string)($insertData['name'] ?? $name),
        'email' => $email,
        'role' => $requestedRole,
        'blood_group' => $bloodGroup,
        'phone' => $phone,
        'city' => $city,
        'avatar' => $avatar,
        'token' => base64_encode(((string)$newUserId) . '|' . time()),
        'is_new_user' => true
    ]
]);
