<?php
session_start();
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';

require_role(['Admin'], 'login.php');
ensure_csrf_token();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error_msg = 'Invalid request token. Please refresh and try again.';
    } else {
    $name = trim((string)($_POST['name'] ?? ''));
    $email = filter_var(trim((string)($_POST['email'] ?? '')), FILTER_SANITIZE_EMAIL);
    $phone = trim((string)($_POST['phone'] ?? ''));
    $dob = trim((string)($_POST['dob'] ?? ''));
    $gender = trim((string)($_POST['gender'] ?? ''));
    $blood_group = trim((string)($_POST['blood_group'] ?? ''));
    $city = trim((string)($_POST['city'] ?? ''));
    $address = trim((string)($_POST['address'] ?? ''));

    // Prepared statement to prevent SQL Injection
    $stmt = $conn->prepare("INSERT INTO donors (name, email, phone, dob, gender, blood_group, city, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $name, $email, $phone, $dob, $gender, $blood_group, $city, $address);

    if ($stmt->execute()) {
        $_SESSION['success_msg'] = "Donor added successfully!";
        header("Location: view_donors.php");
        exit();
    } else {
        $error_msg = "Error adding donor: " . $conn->error;
    }
    $stmt->close();
    }
}

include '../includes/header.php';
?>

<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3">Add New Donor</h3>
            <ul class="breadcrumbs mb-3">
                <li class="nav-home"><a href="admin_dashboard.php"><i class="fas fa-home"></i></a></li>
                <li class="separator"><i class="fas fa-angle-right"></i></li>
                <li class="nav-item"><a href="view_donors.php">Manage Donors</a></li>
                <li class="separator"><i class="fas fa-angle-right"></i></li>
                <li class="nav-item"><a href="#">Add Donor</a></li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <div class="card-title text-danger"><i class="fas fa-user-plus me-2"></i>Donor Registration Form</div>
                    </div>
                    <form action="" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                        <div class="card-body">
                            <?php if(isset($error_msg)): ?>
                                <div class="alert alert-danger"><?php echo $error_msg; ?></div>
                            <?php endif; ?>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" required placeholder="Enter full name">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" name="email" class="form-control" placeholder="Enter email (optional)">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                    <input type="text" name="phone" class="form-control" required placeholder="e.g., 03001234567">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                    <input type="date" name="dob" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Gender <span class="text-danger">*</span></label>
                                    <select name="gender" class="form-select" required>
                                        <option value="" disabled selected>Select Gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Blood Group <span class="text-danger">*</span></label>
                                    <select name="blood_group" class="form-select" required>
                                        <option value="" disabled selected>Select Blood Group</option>
                                        <option value="A+">A+</option>
                                        <option value="A-">A-</option>
                                        <option value="B+">B+</option>
                                        <option value="B-">B-</option>
                                        <option value="AB+">AB+</option>
                                        <option value="AB-">AB-</option>
                                        <option value="O+">O+</option>
                                        <option value="O-">O-</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">City <span class="text-danger">*</span></label>
                                    <input type="text" name="city" class="form-control" required placeholder="Enter city">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Address</label>
                                    <textarea name="address" class="form-control" rows="2" placeholder="Enter detailed address"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="card-action text-end">
                            <button type="reset" class="btn btn-outline-secondary me-2">Clear</button>
                            <button type="submit" class="btn btn-danger">Save Donor</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>