<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/helpers/response.php';

allow_cors(['GET', 'OPTIONS']);

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    send_json(405, ['success' => false, 'message' => 'Only GET method is allowed.']);
}

$bloodGroup = trim((string)($_GET['blood_group'] ?? ''));
$city = trim((string)($_GET['city'] ?? ''));
$limit = (int)($_GET['limit'] ?? 50);

if ($limit < 1 || $limit > 200) {
    $limit = 50;
}

$columns = get_table_columns($conn, 'users');
if (empty($columns)) {
    send_json(500, ['success' => false, 'message' => 'users table not found.']);
}

$cityColumn = in_array('city', $columns, true) ? 'city' : (in_array('address', $columns, true) ? 'address' : '');

$selectColumns = ['id', 'name', 'email', 'phone', 'blood_group', 'role'];
if ($cityColumn !== '') {
    $selectColumns[] = $cityColumn;
}

$where = [];
$params = [];
$types = '';

$where[] = "(role = 'Donor' OR role = 'Staff' OR role = 2)";

if ($bloodGroup !== '') {
    $where[] = 'blood_group = ?';
    $params[] = $bloodGroup;
    $types .= 's';
}

if ($city !== '' && $cityColumn !== '') {
    $where[] = $cityColumn . ' LIKE ?';
    $params[] = '%' . $city . '%';
    $types .= 's';
}

$sql = 'SELECT ' . implode(', ', $selectColumns) . ' FROM users';
if (!empty($where)) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY id DESC LIMIT ?';

$params[] = $limit;
$types .= 'i';

$stmt = $conn->prepare($sql);
if (!$stmt) {
    send_json(500, ['success' => false, 'message' => 'Failed to prepare donor search query.']);
}

$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$donors = [];
while ($row = $result->fetch_assoc()) {
    $donors[] = [
        'id' => (int)($row['id'] ?? 0),
        'name' => (string)($row['name'] ?? ''),
        'email' => (string)($row['email'] ?? ''),
        'phone' => (string)($row['phone'] ?? ''),
        'blood_group' => (string)($row['blood_group'] ?? ''),
        'city' => (string)($row[$cityColumn] ?? ''),
        'role' => normalize_role($row['role'] ?? 'Donor') ?? 'Donor'
    ];
}

send_json(200, [
    'success' => true,
    'message' => 'Donors fetched successfully.',
    'count' => count($donors),
    'data' => $donors
]);
