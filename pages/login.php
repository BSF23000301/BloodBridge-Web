<?php
ob_start();
session_start();
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var(trim((string)($_POST['email'] ?? '')), FILTER_SANITIZE_EMAIL);
    $password = trim((string)($_POST['password'] ?? ''));

    $stmt = $conn->prepare('SELECT id, name, password, role, blood_group, email FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        $isValid = false;
        if (!empty($user['password']) && password_verify($password, $user['password'])) {
            $isValid = true;
        } elseif ($password === $user['password']) {
            $isValid = true;
        }

        if ($isValid) {
            session_regenerate_id(true);
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role']    = $user['role'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['email']   = $user['email'];
            $_SESSION['blood_group'] = $user['blood_group'] ?? '';

            $normalizedRole = $user['role']; 
            $redirects = [
                'admin'    => 'admin_dashboard.php',
                'donor'    => 'donor_dashboard.php',
                'hospital' => 'hospital_dashboard.php',
                'patient'  => 'patient_dashboard.php'
            ];
            
            $destination = isset($redirects[$normalizedRole]) ? $redirects[$normalizedRole] : 'index.php';
            header("Location: " . $destination);
            exit();
        } else {
            $error = "Invalid email or password.";
        }
    } else {
        $error = "Account not found with this email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BloodBridge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --blood-red: #DC2626; }
        
        body { 
            background: radial-gradient(circle at center, #FEF2F2, #f4f7f6); 
            height: 100vh; 
            margin: 0;
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-family: 'Inter', sans-serif;
            overflow: hidden;
        }

        .login-card { 
            width: 90%; 
            max-width: 400px; 
            border: none; 
            border-radius: 15px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1); 
            background: #fff; 
            overflow: hidden;
            position: relative;
        }

        /* Home Icon Styling */
        .home-link {
            position: absolute;
            top: 15px;
            left: 15px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: 0.3s;
            z-index: 10;
        }
        .home-link:hover { color: #fff; transform: scale(1.1); }

        .card-header { 
            background: var(--blood-red); 
            color: white; 
            padding: 1.5rem 1rem; 
            border: none; 
            text-align: center;
        }

        .card-body { padding: 1.5rem 2rem !important; }

        .btn-blood { 
            background: var(--blood-red); 
            color: white; 
            border-radius: 10px; 
            font-weight: 600; 
            padding: 10px;
            transition: 0.3s; 
            border: none; 
        }

        .btn-blood:hover { background: #991B1B; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(220,38,38,0.2); }

        .form-control { border-radius: 8px; padding: 10px; border: 1px solid #e5e7eb; background: #f9fafb; }
        .form-control:focus { border-color: var(--blood-red); box-shadow: none; background: #fff; }
        
        .input-group-text { border-radius: 0 8px 8px 0; background: #f9fafb; border-left: none; }
        .password-input { border-right: none; border-radius: 8px 0 0 8px; }
        
        label { font-size: 0.75rem; letter-spacing: 0.5px; margin-bottom: 5px; }
        .register-link { margin-top: 15px; border-top: 1px solid #f3f4f6; pt: 10px; }
    </style>
</head>
<body>

<div class="card login-card">
    <a href="index.php" class="home-link" title="Go to Home">
        <i class="fas fa-home fa-lg"></i>
    </a>

    <div class="card-header">
        <i class="fas fa-hand-holding-medical fa-2x mb-2"></i>
        <h4 class="fw-bold mb-0">BloodBridge</h4>
        <p class="small mb-0 opacity-75">Saving Lives Daily</p>
    </div>
    <div class="card-body">
        <?php if($error): ?>
            <div class="alert alert-danger py-2 small border-0 mb-3 text-center">
                <i class="fas fa-exclamation-circle me-1"></i><?= $error ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold text-muted">EMAIL ADDRESS</label>
                <input type="email" name="email" class="form-control" placeholder="name@email.com" required autofocus>
            </div>
            
            <div class="mb-3">
                <div class="d-flex justify-content-between">
                    <label class="form-label fw-bold text-muted">PASSWORD</label>
                    <a href="forgot_password.php" class="text-danger text-decoration-none" style="font-size: 0.75rem;">Forgot?</a>
                </div>
                <div class="input-group">
                    <input type="password" name="password" id="passwordField" class="form-control password-input" placeholder="••••••••" required>
                    <span class="input-group-text text-muted" id="togglePassword" style="cursor: pointer;">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
            </div>

            <button type="submit" class="btn btn-blood w-100 mb-3 mt-2">
                Sign In <i class="fas fa-sign-in-alt ms-2"></i>
            </button>
            
            <div class="text-center register-link pt-3">
                <p class="small text-muted mb-0">Don't have an account?</p>
                <a href="signup.php" class="text-danger fw-bold text-decoration-none small">Join BloodBridge</a>
            </div>
        </form>
    </div>
</div>

<script>
    const togglePassword = document.querySelector('#togglePassword');
    const passwordField = document.querySelector('#passwordField');
    const icon = togglePassword.querySelector('i');

    togglePassword.addEventListener('click', function () {
        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordField.setAttribute('type', type);
        icon.classList.toggle('fa-eye');
        icon.classList.toggle('fa-eye-slash');
    });
</script>

</body>
</html>
<?php ob_end_flush(); ?>