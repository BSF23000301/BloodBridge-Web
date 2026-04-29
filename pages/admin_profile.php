<?php
session_start();
require_once '../includes/auth.php';
require_role(['Admin'], 'login.php');

require_once '../includes/db_connection.php';
include '../includes/header.php';

// Prepared Statement for Security
$admin_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();

// Dynamic Avatar Logic: If no image, generate one using Admin's Name
$user_img = !empty($admin['file']) ? "../images/".$admin['file'] : "https://ui-avatars.com/api/?name=".urlencode($admin['name'])."&background=e63946&color=fff&size=128";
?>

<div class="container-fluid py-4" style="background: #f4f7f6; min-height: 90vh;">
    <div class="page-inner mt-5">
        <div class="row">
            
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header border-0" style="background: linear-gradient(135deg, #8b0000 0%, #e63946 100%); height: 100px;"></div>
                    
                    <div class="card-body text-center" style="margin-top: -55px;">
                        <div class="mb-3">
                            <img src="<?php echo $user_img; ?>" 
                                 class="rounded-circle border border-white border-4 shadow" 
                                 style="width: 110px; height: 110px; object-fit: cover; background: #fff;">
                        </div>
                        
                        <h4 class="fw-bold mb-0 text-dark"><?php echo htmlspecialchars($admin['name']); ?></h4>
                        <p class="text-muted small mb-4">System Administrator</p>
                        
                        <div class="d-inline-block px-3 py-1 rounded-pill small fw-bold mb-4" style="background: #ffe5e5; color: #d9534f;">
                            <i class="fas fa-shield-alt me-1"></i> Super Admin Access
                        </div>
                        
                        <div class="row pt-4  pb-3 border-top">
                            <div class="col-6 border-end text-center">
                                <span class="text-muted d-block small text-uppercase fw-bold">Role</span>
                                <span class="fw-bold text-dark">Level 1</span>
                            </div>
                            <div class="col-6 text-center">
                                <span class="text-muted d-block small text-uppercase fw-bold">Status</span>
                                <span class="text-success fw-bold">● Active</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white py-3 border-bottom-0">
                        <h5 class="fw-bold mb-0 text-dark">
                            <i class="fas fa-info-circle text-danger me-2"></i> Account Details
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="text-muted small fw-bold text-uppercase mb-1">Full Name</label>
                                <div class="p-2 border-bottom fw-bold fs-6 text-dark">
                                    <?php echo htmlspecialchars($admin['name']); ?>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="text-muted small fw-bold text-uppercase mb-1">Email Address</label>
                                <div class="p-2 border-bottom fw-bold fs-6 text-dark">
                                    <?php echo htmlspecialchars($admin['email']); ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted small fw-bold text-uppercase mb-1">Phone Number</label>
                                <div class="p-2 border-bottom fw-bold fs-6 text-dark">
                                    <?php echo !empty($admin['phone']) ? $admin['phone'] : 'Not Provided'; ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="text-muted small fw-bold text-uppercase mb-1">Permissions</label>
                                <div class="p-2 border-bottom fw-bold fs-6 text-primary">
                                    Full System Access
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="text-muted small fw-bold text-uppercase mb-1">Member Since</label>
                                <div class="p-2 border-bottom fw-bold fs-6 text-dark">
                                    Jan 2026
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 d-flex gap-2">
                            <a href="admin_settings.php" class="btn btn-danger btn-round px-4 shadow-sm fw-bold">
                                <i class="fas fa-key me-2"></i> Change Password
                            </a>
                            <a href="admin_settings.php#system" class="btn btn-outline-dark btn-round px-4 fw-bold">
                                <i class="fas fa-sliders-h me-2"></i> System Config
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<style>
    .btn-round { border-radius: 50px; }
    .card { transition: transform 0.2s ease; }
    .border-bottom { border-color: #eee !important; }
</style>

<?php include '../includes/footer.php'; ?>