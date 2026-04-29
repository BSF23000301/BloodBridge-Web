<?php
session_start();
require_once '../includes/db_connection.php';
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$u_id = $_SESSION['user_id'];
$query = $conn->prepare("SELECT * FROM users WHERE id = ?");
$query->bind_param("i", $u_id);
$query->execute();
$user = $query->get_result()->fetch_assoc();

include '../includes/donor_header.php';
?>

<div class="container-fluid px-4 px-md-5" style="padding-top: 100px;">
    <div class="page-header mb-4">
        <h3 class="fw-bold"><i class="fas fa-user-circle text-danger me-2"></i>My <span class="text-danger">Profile</span></h3>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 text-center p-4 mb-4">
                <div class="mb-3">
                    <img src="https://ui-avatars.com/api/?name=<?php echo $user['name']; ?>&size=150&background=f8d7da&color=dc3545&bold=true" class="rounded-circle shadow-sm border border-4 border-white">
                </div>
                <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($user['name']); ?></h4>
                <p class="text-muted small mb-3">Member since <?php echo date('M Y', strtotime($user['created_at'])); ?></p>
                <div class="badge bg-danger px-3 py-2 rounded-pill">Verified Donor</div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0 text-dark">Personal Information</h5>
                        <a href="update_profile.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                            <i class="fas fa-edit me-1"></i> Edit Profile
                        </a>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="small text-muted d-block">Full Name</label>
                            <span class="fw-bold"><?php echo htmlspecialchars($user['name']); ?></span>
                        </div>
                        <div class="col-sm-6">
                            <label class="small text-muted d-block">Blood Group</label>
                            <span class="fw-bold text-danger"><?php echo $user['blood_group']; ?></span>
                        </div>
                        <div class="col-sm-6">
                            <label class="small text-muted d-block">Email Address</label>
                            <span class="fw-bold"><?php echo htmlspecialchars($user['email']); ?></span>
                        </div>
                        <div class="col-sm-6">
                            <label class="small text-muted d-block">Phone Number</label>
                            <span class="fw-bold"><?php echo htmlspecialchars($user['phone'] ?? 'Not Provided'); ?></span>
                        </div>
                        <div class="col-sm-12">
                            <hr class="opacity-50">
                            <label class="small text-muted d-block">Registered Address</label>
                            <span class="fw-bold"><?php echo htmlspecialchars($user['address'] ?? 'Update your address for better blood matching.'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>