<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Normalize stored role values (supports numeric and string role formats).
 */
function normalize_session_role($role): string
{
    $value = strtolower(trim((string)$role));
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

    return $map[$value] ?? 'Guest';
}

function require_login(string $redirect = 'login.php'): void
{
    if (!isset($_SESSION['user_id']) || (int)$_SESSION['user_id'] <= 0) {
        header('Location: ' . $redirect);
        exit();
    }
}

function require_role(array $allowedRoles, string $redirect = 'login.php'): void
{
    require_login($redirect);
    $role = normalize_session_role($_SESSION['role'] ?? '');
    if (!in_array($role, $allowedRoles, true)) {
        header('Location: ' . $redirect);
        exit();
    }
}

function ensure_csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token): bool
{
    if (empty($_SESSION['csrf_token']) || !is_string($token)) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $token);
}

?>