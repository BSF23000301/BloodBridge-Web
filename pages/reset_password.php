<?php
ob_start();
session_start();
date_default_timezone_set('Asia/Karachi');
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';

if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit();
}

$error = "";
$email = $_SESSION['reset_email'];

if (function_exists('ensure_csrf_token')) {
    ensure_csrf_token();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (function_exists('verify_csrf_token') && !verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request token.';
    } else {
        $otp_input = trim((string)($_POST['otp'] ?? ''));
        $new_pass = (string)($_POST['new_password'] ?? '');
        $confirm_pass = (string)($_POST['confirm_password'] ?? '');

        if ($new_pass !== $confirm_pass) {
            $error = "Passwords do not match!";
        } elseif (strlen($new_pass) < 6) {
            $error = "Password too short (min 6 chars).";
        } else {
            $now = date("Y-m-d H:i:s");
            // Direct comparison with PHP Time
            $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? AND otp = ? AND otp_expiry >= ? LIMIT 1');
            $stmt->bind_param('sss', $email, $otp_input, $now);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                $hashed_password = password_hash($new_pass, PASSWORD_DEFAULT);
                $updateStmt = $conn->prepare('UPDATE users SET password = ?, otp = NULL, otp_expiry = NULL WHERE email = ?');
                $updateStmt->bind_param('ss', $hashed_password, $email);
                
                if ($updateStmt->execute()) {
                    unset($_SESSION['reset_email']);
                    header("Location: login.php?reset=success");
                    exit();
                }
            } else {
                $error = "Invalid or expired OTP. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - BloodBridge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --blood-red: #8A0303; }
        body { background: radial-gradient(circle at center, #FEF2F2, #f4f7f6); height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Inter', sans-serif; }
        .reset-card { width: 100%; max-width: 400px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); background: #fff; border:none; overflow: hidden; }
        .card-header { background: var(--blood-red); color: white; padding: 2rem 1rem; text-align: center; position: relative; }
        .btn-blood { background: var(--blood-red); color: white; border-radius: 10px; font-weight: 600; border: none; padding: 12px; }
        .form-control { border-radius: 10px; padding: 12px; background: #f9fafb; text-align: center; }
    </style>
</head>
<body>
<div class="card reset-card">
    <div class="card-header">
        <h4 class="mb-0 fw-bold">New Password</h4>
        <p class="small mb-0 opacity-75"><?= htmlspecialchars($email) ?></p>
    </div>
    <div class="card-body p-4 p-md-5">
        <?php if($error): ?>
            <div class="alert alert-danger py-2 small border-0 shadow-sm mb-4"><?= $error ?></div>
        <?php endif; ?>
        <form action="" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
            <div class="mb-3">
                <label class="form-label small fw-bold">6-DIGIT OTP</label>
                <input type="text" name="otp" class="form-control fw-bold fs-4" placeholder="000000" maxlength="6" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">NEW PASSWORD</label>
                <input type="password" name="new_password" class="form-control" style="text-align:left" placeholder="••••••••" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold">CONFIRM PASSWORD</label>
                <input type="password" name="confirm_password" class="form-control" style="text-align:left" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-blood w-100">Update Password</button>
        </form>
    </div>
</div>
</body>
</html>
<?php ob_end_flush(); ?>