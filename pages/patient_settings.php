<?php
session_start();
require_once '../includes/db_connection.php';
include '../includes/patient_header.php';

$user_id = (int)$_SESSION['user_id'];
$message = "";

// 1. Profile Update Logic
if (isset($_POST['update_profile'])) {
    $name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $city = trim($_POST['city']);

    $upd = $conn->prepare("UPDATE users SET name = ?, phone = ?, city = ? WHERE id = ?");
    $upd->bind_param("sssi", $name, $phone, $city, $user_id);
    if ($upd->execute()) {
        $message = "<div class='alert alert-success'>Profile updated successfully!</div>";
        $_SESSION['full_name'] = $name; // Update session name
    }
}

// 2. Password Change Logic
if (isset($_POST['change_password'])) {
    $current = $_POST['current_pass'];
    $new = password_hash($_POST['new_pass'], PASSWORD_DEFAULT);

    // Verify current password first (Security check)
    $chk = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $chk->bind_param("i", $user_id);
    $chk->execute();
    $db_pass = $chk->get_result()->fetch_assoc()['password'];

    if (password_verify($current, $db_pass)) {
        $upd_pass = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $upd_pass->bind_param("si", $new, $user_id);
        $upd_pass->execute();
        $message = "<div class='alert alert-success'>Password changed successfully!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Current password is incorrect.</div>";
    }
}

// Fetch latest data for form
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$u = $stmt->get_result()->fetch_assoc();
?>

<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3 text-danger"><i class="fas fa-cog me-2"></i>Account Settings</h3>
        </div>

        <?php echo $message; ?>

        <div class="row">
            <div class="col-md-7">
                <div class="card card-round border-0 shadow-sm">
                    <div class="card-header border-0 bg-light">
                        <div class="card-title fw-bold">General Information</div>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($u['name']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($u['phone']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($u['city']); ?>">
                            </div>
                            <button type="submit" name="update_profile" class="btn btn-danger btn-round shadow-sm px-4">Update Profile</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card card-round border-0 shadow-sm">
                    <div class="card-header border-0 bg-light">
                        <div class="card-title fw-bold">Security</div>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Current Password</label>
                                <input type="password" name="current_pass" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" name="new_pass" class="form-control" required>
                            </div>
                            <button type="submit" name="change_password" class="btn btn-dark btn-round shadow-sm px-4">Change Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>