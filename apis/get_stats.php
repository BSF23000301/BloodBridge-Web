<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/helpers/response.php';

allow_cors(['GET', 'OPTIONS']);

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
	send_json(405, ['success' => false, 'message' => 'Only GET method is allowed.']);
}

$response = [];

// Total donors (role id 2 or role text Donor)
$donorStmt = $conn->prepare("SELECT COUNT(*) AS total FROM users WHERE role = 2 OR role = 'Donor'");
$donorStmt->execute();
$donorResult = $donorStmt->get_result()->fetch_assoc();
$response['total_donors'] = (int)($donorResult['total'] ?? 0);

// Pending requests count
$pendingStmt = $conn->prepare("SELECT COUNT(*) AS total FROM blood_requests WHERE status = 'Pending'");
$pendingStmt->execute();
$pendingResult = $pendingStmt->get_result()->fetch_assoc();
$response['pending_requests'] = (int)($pendingResult['total'] ?? 0);

// Completed matches count
$matchStmt = $conn->prepare("SELECT COUNT(*) AS total FROM blood_requests WHERE status = 'Completed'");
$matchStmt->execute();
$matchResult = $matchStmt->get_result()->fetch_assoc();
$response['matches'] = (int)($matchResult['total'] ?? 0);

send_json(200, ['success' => true, 'data' => $response]);
?>