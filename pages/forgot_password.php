<?php
ob_start();
session_start();
date_default_timezone_set('Asia/Karachi'); // Pakistan Timezone
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';

$error = "";
$show_toast = false;
$temp_otp = "";

if (function_exists('ensure_csrf_token')) {
    ensure_csrf_token();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (function_exists('verify_csrf_token') && !verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request token. Please refresh and try again.';
    } else {
        $email = filter_var(trim((string)($_POST['email'] ?? '')), FILTER_SANITIZE_EMAIL);
        
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            // OTP and Expiry Generation
            $otp = (string)rand(100000, 999999);
            $expiry = date("Y-m-d H:i:s", strtotime("+15 minutes"));
            
            // Save to DB
            $updateStmt = $conn->prepare("UPDATE users SET otp = ?, otp_expiry = ? WHERE email = ?");
            $updateStmt->bind_param('sss', $otp, $expiry, $email);
            
            if($updateStmt->execute()) {
                $_SESSION['reset_email'] = $email; // Bohat zaroori line
                $temp_otp = $otp; 
                $show_toast = true;
            } else {
                $error = "Database Error: OTP could not be saved.";
            }
        } else {
            $error = "No account found with this email.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - BloodBridge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --blood-red: #8A0303; }
        body { background: radial-gradient(circle at center, #FEF2F2, #f4f7f6); height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Inter', sans-serif; }
        .reset-card { width: 100%; max-width: 400px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); background: #fff; border: none; overflow: hidden; }
        .card-header { background: var(--blood-red); color: white; text-align: center; padding: 2rem 1rem; position: relative; }
        .back-icon { position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: white; opacity: 0.8; }
        .btn-blood { background: var(--blood-red); color: white; font-weight: 600; border: none; padding: 12px; border-radius: 10px; transition: 0.3s; }
        .btn-blood:disabled { background: #ccc; cursor: not-allowed; }
        .form-control { border-radius: 10px; padding: 12px; background: #f9fafb; }
    </style>
</head>
<body>
<div class="card reset-card">
    <div class="card-header">
        <a href="login.php" class="back-icon"><i class="fas fa-chevron-left fa-lg"></i></a>
        <i class="fas fa-envelope-open-text fa-2x mb-2"></i>
        <h4 class="mb-0 fw-bold">Verification</h4>
    </div>
    <div class="card-body p-4 p-md-5">
        <?php if($error): ?>
            <div class="alert alert-danger py-2 small border-0 mb-4"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?></div>
        <?php endif; ?>
        <form action="" method="POST" id="forgotForm">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? ''); ?>">
            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">REGISTERED EMAIL</label>
                <input type="email" name="email" id="emailInput" class="form-control" placeholder="Enter your email" required autofocus>
            </div>
            <button type="submit" id="submitBtn" class="btn btn-blood w-100 mb-3" disabled>Send OTP <i class="fas fa-paper-plane ms-2"></i></button>
        </form>
        <div class="text-center mt-2"><a href="login.php" class="text-decoration-none small fw-bold" style="color: var(--blood-red);">Back to Login</a></div>
    </div>
</div>
<script>
    const emailInput = document.getElementById('emailInput');
    const submitBtn = document.getElementById('submitBtn');
    emailInput.addEventListener('input', function() {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        submitBtn.disabled = !re.test(this.value.trim());
    });
    <?php if($show_toast): ?>
    Swal.fire({ icon: 'success', title: 'OTP Generated!', text: 'Testing Mode: Your OTP is <?= $temp_otp ?>', timer: 3000, showConfirmButton: false }).then(() => { window.location.href = 'reset_password.php'; });
    <?php endif; ?>
</script>
</body>
</html>