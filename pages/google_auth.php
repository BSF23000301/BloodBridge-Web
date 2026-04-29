<?php
session_start();
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';

// Google OAuth settings (prefer environment values in production)
$client_id = getenv('GOOGLE_CLIENT_ID') ?: 'REPLACE_GOOGLE_CLIENT_ID';
$client_secret = getenv('GOOGLE_CLIENT_SECRET') ?: 'REPLACE_GOOGLE_CLIENT_SECRET';
$redirect_uri = getenv('GOOGLE_REDIRECT_URI') ?: 'http://localhost/blood_bank/pages/google_auth.php';

if ($client_id === 'REPLACE_GOOGLE_CLIENT_ID' || $client_secret === 'REPLACE_GOOGLE_CLIENT_SECRET') {
    http_response_code(500);
    echo 'Google OAuth is not configured. Set GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET.';
    exit();
}

// Step 1: User ko Google ke login page par bhejna
if (!isset($_GET['code'])) {
    $auth_url = "https://accounts.google.com/o/oauth2/v2/auth?" . http_build_query([
        'response_type' => 'code',
        'client_id'     => $client_id,
        'redirect_uri'  => $redirect_uri,
        'scope'         => 'email profile',
        'access_type'   => 'online'
    ]);
    header("Location: " . $auth_url);
    exit();
}

// Step 2: Google se wapis aane wala 'code' use karke user info lena
$code = trim((string)($_GET['code'] ?? ''));
if ($code === '') {
    header('Location: login.php');
    exit();
}

// cURL ke zariye Token mangwana (Simplest way)
$ch = curl_init('https://oauth2.googleapis.com/token');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'code'          => $code,
    'client_id'     => $client_id,
    'client_secret' => $client_secret,
    'redirect_uri'  => $redirect_uri,
    'grant_type'    => 'authorization_code'
]));
$response = json_decode(curl_exec($ch), true);
if (!is_array($response) || empty($response['access_token'])) {
    header('Location: login.php?error=google_auth_failed');
    exit();
}
$access_token = $response['access_token'];

// User ki details (Email aur Name) hasil karna
$user_info = json_decode(file_get_contents("https://www.googleapis.com/oauth2/v3/userinfo?access_token={$access_token}"), true);

$google_id = trim((string)($user_info['sub'] ?? ''));
$email     = filter_var(trim((string)($user_info['email'] ?? '')), FILTER_SANITIZE_EMAIL);
$name      = trim((string)($user_info['name'] ?? ''));

if ($google_id === '' || $email === '') {
    header('Location: login.php?error=google_profile_invalid');
    exit();
}

// Step 3: Database mein user check karna
$stmt = $conn->prepare('SELECT * FROM users WHERE google_id = ? OR email = ? LIMIT 1');
$stmt->bind_param('ss', $google_id, $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result && ($user = $result->fetch_assoc())) {
    // User pehle se maujood hai -> Login karwa dein
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['name']    = $user['name'];
    $_SESSION['role']    = $user['role'];
    $_SESSION['email']   = $user['email'] ?? '';

    $role = normalize_session_role($user['role'] ?? '');
    $redirects = [
        'Admin' => 'admin_dashboard.php',
        'Donor' => 'donor_dashboard.php',
        'Hospital' => 'hospital_dashboard.php',
        'Patient' => 'patient_dashboard.php'
    ];
    header('Location: ' . ($redirects[$role] ?? 'index.php'));
    exit();
} else {
    // Naya user hai -> Register karein (Default role Donor)
    $roleValue = 2;
    $insert = $conn->prepare('INSERT INTO users (name, email, google_id, role) VALUES (?, ?, ?, ?)');
    $insert->bind_param('sssi', $name, $email, $google_id, $roleValue);
    if ($insert->execute()) {
        $_SESSION['user_id'] = $insert->insert_id;
        $_SESSION['name']    = $name;
        $_SESSION['role']    = $roleValue;
        $_SESSION['email']   = $email;
        header('Location: update_profile.php?msg=complete_profile');
        exit();
    }
}
?>