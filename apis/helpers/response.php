<?php
function send_json(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload);
    exit;
}

function read_request_body(): array
{
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

    if (stripos($contentType, 'application/json') !== false) {
        $raw = file_get_contents('php://input');
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    return $_POST;
}

function allow_cors(array $methods = ['GET', 'POST', 'OPTIONS']): void
{
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    header('Access-Control-Allow-Methods: ' . implode(', ', $methods));

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
}

function normalize_role($role): ?string
{
    $value = strtolower(trim((string) $role));

    $map = [
        '1' => 'Admin',
        '2' => 'Donor',
        '3' => 'Hospital',
        '4' => 'Patient',
        'admin' => 'Admin',
        'donor' => 'Donor',
        'staff' => 'Donor',
        'hospital' => 'Hospital',
        'patient' => 'Patient'
    ];

    return $map[$value] ?? null;
}

function get_table_columns(mysqli $conn, string $tableName): array
{
    $columns = [];
    $safeTable = preg_replace('/[^a-zA-Z0-9_]/', '', $tableName);
    $result = $conn->query("SHOW COLUMNS FROM {$safeTable}");

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $columns[] = $row['Field'];
        }
    }

    return $columns;
}

function table_exists(mysqli $conn, string $tableName): bool
{
    $safeTable = preg_replace('/[^a-zA-Z0-9_]/', '', $tableName);
    $query = "SHOW TABLES LIKE '{$safeTable}'";
    $result = $conn->query($query);
    return $result && $result->num_rows > 0;
}
