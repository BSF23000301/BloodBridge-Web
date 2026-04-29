<?php
// 1. Session MUST be the very first line
session_start();
require_once '../includes/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']); 

    // We fetch the password and role to verify
    $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify password (support hashed and legacy plain text)
        $isValid = false;
        if (!empty($user['password']) && password_verify($password, $user['password'])) {
            $isValid = true;
        } elseif ($password === $user['password']) {
            $isValid = true;
        }

        if ($isValid) {
            // Set Universal Session Keys
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on normalized role
            switch ((int)$user['role']) {
                case 1:
                    header("Location: admin_dashboard.php");
                    exit();
                case 2:
                    header("Location: donor_dashboard.php");
                    exit();
                case 3:
                    header("Location: hospital_dashboard.php");
                    exit();
                case 4:
                    header("Location: patient_dashboard.php");
                    exit();
                default:
                    header("Location: index.php");
                    exit();
            }
        }
    }
    
    // If we reach here, login failed
    header("Location: login.php?error=1");
    exit();
}
?>