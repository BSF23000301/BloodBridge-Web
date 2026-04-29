<?php
// Simple auth helper functions used by the APIs.
// Tokens are basic: base64("<userId>|<timestamp>") to remain compatible with existing login.php output.
// This file centralizes token creation and verification (expiry + user existence).

require_once __DIR__ . '/response.php';
require_once __DIR__ . '/../config/db.php';

function generate_token(int $userId): string
{
    return base64_encode((string)$userId . '|' . (string)time());
}

/**
 * Verify a token and optionally return the user row from DB.
 * @param string $token
 * @param bool $fetchUserRow
 * @return array ['ok'=>bool, 'userId'=>int, 'error'=>string|null, 'user'=>array|null]
 */
function verify_token(string $token, bool $fetchUserRow = true): array
{
    if ($token === '') {
        return ['ok' => false, 'userId' => 0, 'error' => 'Empty token', 'user' => null];
    }

    $decoded = base64_decode($token, true);
    if ($decoded === false || strpos($decoded, '|') === false) {
        return ['ok' => false, 'userId' => 0, 'error' => 'Invalid token format', 'user' => null];
    }

    [$userIdStr, $ts] = explode('|', $decoded, 2);
    if (!ctype_digit($userIdStr) || !ctype_digit($ts)) {
        return ['ok' => false, 'userId' => 0, 'error' => 'Invalid token parts', 'user' => null];
    }

    $userId = (int)$userIdStr;
    $issued = (int)$ts;
    $maxAge = 30 * 24 * 60 * 60; // 30 days
    if ($issued < 0 || (time() - $issued) > $maxAge) {
        return ['ok' => false, 'userId' => 0, 'error' => 'Token expired', 'user' => null];
    }

    if ($fetchUserRow) {
        global $conn;
        $stmt = $conn->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        if (!$stmt) {
            return ['ok' => false, 'userId' => 0, 'error' => 'DB error', 'user' => null];
        }
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $res = $stmt->get_result();
        if (!$res || $res->num_rows === 0) {
            return ['ok' => false, 'userId' => 0, 'error' => 'User not found', 'user' => null];
        }
        $user = $res->fetch_assoc();
        return ['ok' => true, 'userId' => $userId, 'error' => null, 'user' => $user];
    }

    return ['ok' => true, 'userId' => $userId, 'error' => null, 'user' => null];
}

?>