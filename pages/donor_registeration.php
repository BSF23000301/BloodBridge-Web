<?php
session_start();
require_once '../includes/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $phone = trim($_POST['phone']);
    $blood_group = $_POST['blood_group'];
    $city = trim($_POST['city']);
    $gender = $_POST['gender'];
    $role = 2; // Fixed Role for Donors

    // 1. Check if Email already exists
    $check_email = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check_email->bind_param("s", $email);
    $check_email->execute();
    if ($check_email->get_result()->num_rows > 0) {
        $error = "This email is already registered!";
    } else {
        // 2. Insert into Users Table (For Login)
        $stmt1 = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt1->bind_param("sssi", $name, $email, $password, $role);
        
        if ($stmt1->execute()) {
            $user_id = $stmt1->insert_id;

            // 3. Insert into Donors Table (For Profile/Inventory)
            $stmt2 = $conn->prepare("INSERT INTO donors (id, name, email, phone, blood_group, city, gender, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Eligible')");
            $stmt2->bind_param("issssss", $user_id, $name, $email, $phone, $blood_group, $city, $gender);
            $stmt2->execute();

            $_SESSION['success_reg'] = "Registration successful! You can now login.";
            header("Location: login.php");
            exit();
        } else {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Join BloodCare - Donor Registration</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f4f7f6; font-family: 'Public Sans', sans-serif; }
        .reg-card { max-width: 600px; margin: 50px auto; border: none; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .btn-danger { background: #8A0303 !important; border: none; padding: 12px; }
        .form-label { font-weight: 600; color: #444; }
    </style>
</head>
<body>

<div class="container">
    <div class="card reg-card">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <i class="fas fa-heartbeat text-danger fa-3x mb-3"></i>
                <h2 class="fw-bold">Become a Life Saver</h2>
                <p class="text-muted">Register today and help those in need of blood.</p>
            </div>

            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Sidra Jutt" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" placeholder="03001234567" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Create Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Blood Group</label>
                        <select name="blood_group" class="form-select" required>
                            <option value="" disabled selected>Select Group</option>
                            <option value="A+">A+</option><option value="A-">A-</option>
                            <option value="B+">B+</option><option value="B-">B-</option>
                            <option value="O+">O+</option><option value="O-">O-</option>
                            <option value="AB+">AB+</option><option value="AB-">AB-</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gender</label>
                        <select name="gender" class="form-select" required>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" placeholder="Jauharabad" required>
                    </div>
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn btn-danger w-100 rounded-pill fw-bold">Register as Donor</button>
                </div>
                <div class="text-center mt-3">
                    <p class="small">Already have an account? <a href="login.php" class="text-danger fw-bold">Login here</a></p>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>