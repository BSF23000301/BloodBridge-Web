<?php
session_start();
require_once '../includes/db_connection.php';
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$u_id = $_SESSION['user_id'];
$success_msg = "";

// Update Logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    $update = $conn->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?");
    $update->bind_param("sssi", $name, $phone, $address, $u_id);

    if ($update->execute()) {
        $success_msg = "Profile updated successfully!";
    }
}

// Fetch current data
$query = $conn->prepare("SELECT * FROM users WHERE id = ?");
$query->bind_param("i", $u_id);
$query->execute();
$user = $query->get_result()->fetch_assoc();

include '../includes/donor_header.php';
?>

<div class="container-fluid px-4 px-md-5" style="padding-top: 100px;">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white p-4 border-0">
                    <h4 class="fw-bold mb-0 text-danger"><i class="fas fa-user-edit me-2"></i>Update Profile</h4>
                </div>
                <div class="card-body p-4">
                    <?php if($success_msg): ?>
                        <div class="alert alert-success border-0 shadow-sm mb-4">
                            <i class="fas fa-check-circle me-2"></i> <?php echo $success_msg; ?>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Full Name</label>
                                <input type="text" name="name" class="form-control rounded-3" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Email (Cannot Change)</label>
                                <input type="email" class="form-control rounded-3 bg-light" value="<?php echo $user['email']; ?>" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Phone Number</label>
                                <input type="text" name="phone" class="form-control rounded-3" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="e.g. 0300-1234567">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Blood Group</label>
                                <input type="text" class="form-control rounded-3 bg-light" value="<?php echo $user['blood_group']; ?>" readonly>
                                <small class="text-muted">Contact admin to change blood group.</small>
                            </div>
                            <div class="col-12 mb-4">
                                <label class="form-label fw-bold small">Residential Address</label>
                                <textarea name="address" class="form-control rounded-3" rows="3"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-danger px-4 rounded-pill fw-bold">Save Changes</button>
                            <a href="donor_profile.php" class="btn btn-outline-secondary px-4 rounded-pill">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>