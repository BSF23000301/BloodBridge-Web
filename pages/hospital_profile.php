<?php
session_start();
require_once '../includes/auth.php';
require_role(['Hospital'], 'login.php');
require_once '../includes/db_connection.php';
include '../includes/hospital_header.php';

$h_id = (int)$_SESSION['user_id'];
// Fetch current hospital data
$hospitalStmt = $conn->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
$hospitalStmt->bind_param('i', $h_id);
$hospitalStmt->execute();
$hospital = $hospitalStmt->get_result()->fetch_assoc();

$message = "";
if(isset($_POST['update_profile'])) {
    $email = filter_var(trim((string)($_POST['email'] ?? '')), FILTER_SANITIZE_EMAIL);
    // Update logic
    $updateStmt = $conn->prepare('UPDATE users SET email = ? WHERE id = ?');
    $updateStmt->bind_param('si', $email, $h_id);
    if($updateStmt->execute()) { $message = "<div class='alert alert-success'>Profile updated!</div>"; }
}
?>

<div class="container">
    <div class="page-inner">
        <h3 class="fw-bold mb-4">Hospital Settings</h3>
        <?php echo $message; ?>
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h4 class="card-title fw-bold">Update Information</h4>
                    </div>
                    <div class="card-body p-4">
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Hospital Name</label>
                                <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($hospital['name']); ?>" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email Address</label>
                                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($hospital['email']); ?>" required>
                            </div>
                            <div class="mb-3 text-muted small">
                                <i class="fas fa-info-circle"></i> To change hospital name or location, please contact the Central Admin.
                            </div>
                            <button type="submit" name="update_profile" class="btn btn-maroon px-4">Save Changes</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0 bg-maroon text-white">
                    <div class="card-body text-center py-5">
                        <div class="avatar avatar-xxl mb-3">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($hospital['name']); ?>&background=fff&color=8A0303&size=128" class="avatar-img rounded-circle border border-4 border-white">
                        </div>
                        <h4 class="fw-bold"><?php echo htmlspecialchars($hospital['name']); ?></h4>
                        <p class="mb-0 op-8">Registered Hospital</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>