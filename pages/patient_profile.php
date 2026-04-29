<?php
session_start();
require_once '../includes/db_connection.php';
include '../includes/patient_header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

// Fetch user data from database (assuming 'O+' blood group is stored)
// Yahan apka existing database logic rahega
$user = [
    'full_name' => 'Ali Khan',
    'email' => 'ali@example.com',
    'phone' => '03001234567',
    'city' => 'Lahore',
    'blood_group' => 'O+' // Make sure this comes from DB
];

// Profile initials handle karna professional lagta hai
$initials = strtoupper(substr($user['full_name'], 0, 1));
?>

<div class="container">
    <div class="page-inner">
        <div class="page-header d-flex justify-content-between align-items-center">
            <h3 class="fw-bold mb-3 text-danger"><i class="fas fa-id-card me-2"></i>My Personal Profile</h3>
            <a href="patient_settings.php" class="btn btn-link btn-round btn-sm btn-primary">
                <i class="fa fa-cog me-1"></i> Edit Settings
            </a>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card card-profile card-round border-0 shadow-lg">
                    <div class="card-header bg-danger-gradient" style="height: 120px; border-top-left-radius: 12px; border-top-right-radius: 12px;"></div>
                    
                    <div class="card-body text-center p-4">
                        <div class="user-profile">
                            <div class="avatar avatar-xxl" style="margin-top: -60px; z-index: 1;">
                                <span class="avatar-title rounded-circle border border-white bg-danger fw-bold shadow" style="font-size: 2.2rem; background-color: #8A0303 !important;">
                                    <?php echo $initials; ?>
                                </span>
                            </div>
                            
                            <h3 class="fw-bold mt-3 mb-1"><?php echo htmlspecialchars($user['full_name']); ?></h3>
                            <p class="text-muted small mb-3"><?php echo htmlspecialchars($user['city'] ?? 'Punjab, Pakistan'); ?></p>
                            
                            <span class="badge bg-danger-gradient text-white px-4 py-2 btn-round shadow-sm" style="font-size: 1rem; border-radius: 30px;">
                                <i class="fas fa-tint me-1 text-white"></i> Patient (<?php echo $user['blood_group']; ?>)
                            </span>
                        </div>
                    </div>
                    
                    <!-- <div class="card-footer border-0 bg-light p-3">
                        <div class="row text-center small text-muted">
                            <div class="col-6 border-end">
                                <div>Total Requests</div>
                                <div class="fw-bold text-dark fs-5">05</div>
                            </div>
                            <div class="col-6">
                                <div>Approved</div>
                                <div class="fw-bold text-success fs-5">03</div>
                            </div>
                        </div>
                    </div> -->
                </div>
            </div>

            <div class="col-md-8">
                <div class="card card-round border-0 shadow-sm">
                    <div class="card-header border-0 pb-0">
                        <div class="card-title fw-bold">Account Information</div>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-sm-6 mb-4">
                                <label class="text-muted small d-block">Email Address</label>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-envelope text-danger me-2 op-7"></i>
                                    <p class="fw-bold mb-0 text-dark"><?php echo htmlspecialchars($user['email']); ?></p>
                                </div>
                            </div>
                            <div class="col-sm-6 mb-4">
                                <label class="text-muted small d-block">Phone Number</label>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-phone text-success me-2 op-7"></i>
                                    <p class="fw-bold mb-0 text-dark"><?php echo htmlspecialchars($user['phone']); ?></p>
                                </div>
                            </div>
                            <div class="col-sm-6 mb-4">
                                <label class="text-muted small d-block">Residence City</label>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-map-marker-alt text-warning me-2 op-7"></i>
                                    <p class="fw-bold mb-0 text-dark"><?php echo htmlspecialchars($user['city'] ?? 'Not set'); ?></p>
                                </div>
                            </div>
                            
                            <div class="col-sm-6 mb-4">
                                <label class="text-muted small d-block">Account Status</label>
                                <div class="bg-success-gradient rounded-pill d-inline-flex align-items-center px-3 py-1 text-white shadow-sm" style="font-size: 0.9rem;">
                                    <i class="fa fa-check-circle me-1 text-white"></i> Active
                                </div>
                            </div>
                        </div>
                        
                        <hr class="mt-2 mb-4" style="border-top: 1px solid #f2f2f2;">
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="patient_settings.php" class="btn btn-danger btn-round shadow-sm px-4 fw-bold">
                                <i class="fas fa-cog me-2"></i> Edit All Settings
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info border-0 shadow-sm card-round" role="alert">
                    <i class="fas fa-info-circle me-2"></i> Keep your phone number updated for urgent emergency blood requests.
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling Specific for this profile theme */
    .bg-danger-gradient {
        background: linear-gradient(-45deg, #8A0303, #d32f2f) !important;
    }
    .op-7 {
        opacity: 0.7;
    }
    .card-profile:hover {
        transform: translateY(-5px);
        transition: 0.3s;
    }
    .fs-5 {
        font-size: 1.1rem;
    }
</style>

<?php include '../includes/footer.php'; ?>