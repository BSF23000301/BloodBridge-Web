<?php
session_start();
require_once '../includes/auth.php';
require_role(['Admin'], 'login.php');

require_once '../includes/db_connection.php';
include '../includes/header.php'; // Header jis mein sidebar aur topbar hai

$msg = "";
ensure_csrf_token();
if(isset($_POST['update_pass'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $msg = "<div class='alert alert-danger border-0 shadow-sm'>Invalid request token.</div>";
    } else {
    $new_pass = (string)($_POST['new_password'] ?? '');
    $confirm_pass = (string)($_POST['confirm_password'] ?? '');
    $admin_id = $_SESSION['user_id'];
    
    if($new_pass !== $confirm_pass) {
        $msg = "<div class='alert alert-danger border-0 shadow-sm'>Passwords do not match!</div>";
    } else {
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashed, $admin_id);
        if($stmt->execute()) {
            $msg = "<div class='alert alert-success border-0 shadow-sm'>Password updated successfully!</div>";
        }
    }
    }
}
?>

<div class="container-fluid py-4" style="background: #f8f9fa; min-height: 80vh;">
    <div class="page-inner mt-5">
        <div class="d-flex align-items-center mb-4">
            <i class="fas fa-user-cog fa-2x text-danger me-3"></i>
            <h3 class="fw-bold mb-0 text-dark">System Settings</h3>
        </div>
        
        <?php echo $msg; ?>
        
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="nav flex-column nav-pills shadow-sm bg-white rounded-4 p-3 border-0">
                    <button class="nav-link active text-start mb-2 py-3 fw-bold shadow-sm border-0" 
                            data-bs-toggle="pill" data-bs-target="#security" 
                            style="background: #e63946; color: white !important;">
                        <i class="fas fa-shield-alt me-2"></i> Security Settings
                    </button>
                    <button class="nav-link text-start mb-2 py-3 fw-bold text-dark border-bottom border-light" 
                            data-bs-toggle="pill" data-bs-target="#system">
                        <i class="fas fa-tools me-2"></i> General Config
                    </button>
                    <button class="nav-link text-start py-3 text-danger fw-bold mt-2" 
                            onclick="window.location.href='logout.php'">
                        <i class="fas fa-power-off me-2"></i> Terminate Session
                    </button>
                </div>
            </div>

            <div class="col-md-9">
                <div class="tab-content shadow-sm rounded-4">
                    
                    <div class="tab-pane fade show active" id="security">
                        <div class="card border-0 rounded-4 overflow-hidden">
                            <div class="card-header bg-white py-3 border-bottom border-light">
                                <h6 class="fw-bold mb-0"><i class="fas fa-key text-danger me-2"></i> Change Admin Password</h6>
                            </div>
                            <div class="card-body p-4">
                                <form method="POST">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                                    <div class="mb-3">
                                        <label class="small fw-bold text-muted mb-1">New Password</label>
                                        <input type="password" name="new_password" class="form-control bg-light border-0 py-2" placeholder="Enter new password" required>
                                    </div>
                                    <div class="mb-4">
                                        <label class="small fw-bold text-muted mb-1">Confirm New Password</label>
                                        <input type="password" name="confirm_password" class="form-control bg-light border-0 py-2" placeholder="Repeat new password" required>
                                    </div>
                                    <button type="submit" name="update_pass" class="btn btn-danger px-5 py-2 rounded-pill fw-bold shadow-sm border-0" style="background: #e63946;">
                                        Save Changes
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="system">
                        <div class="card border-0 rounded-4">
                            <div class="card-header bg-white py-3 border-bottom border-light">
                                <h6 class="fw-bold mb-0"><i class="fas fa-hospital-alt text-danger me-2"></i> Blood Bank Control</h6>
                            </div>
                            <div class="card-body p-4">
                                <div class="form-check form-switch mb-4">
                                    <input class="form-check-input" type="checkbox" id="regSwitch" checked>
                                    <label class="form-check-label fw-bold" for="regSwitch">Allow Public Registrations</label>
                                </div>
                                <div class="mb-3 mt-2">
                                    <label class="small fw-bold text-muted d-block mb-2">Critical Stock Warning Threshold</label>
                                    <input type="number" class="form-control bg-light border-0" value="5" style="max-width: 150px;">
                                    <small class="text-muted italic">System will highlight blood groups below this unit.</small>
                                </div>
                                <button class="btn btn-dark px-5 py-2 rounded-pill fw-bold mt-3 shadow-sm">Save Config</button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>