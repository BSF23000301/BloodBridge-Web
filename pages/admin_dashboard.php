<?php
session_start();
require_once '../includes/auth.php';
require_role(['Admin'], 'login.php');

require_once '../includes/db_connection.php';

// --- DYNAMIC DATA ---
$total_donors = $conn->query("SELECT COUNT(*) as t FROM users WHERE role=2")->fetch_assoc()['t'];
$pending_req = $conn->query("SELECT COUNT(*) as t FROM blood_requests WHERE status='Pending'")->fetch_assoc()['t'];
$accepted_req = $conn->query("SELECT COUNT(*) as t FROM blood_requests WHERE status='Accepted'")->fetch_assoc()['t'];
$hospitals_count = $conn->query("SELECT COUNT(*) as t FROM hospitals")->fetch_assoc()['t'];

// Recent Pending Requests for the Table
$recent_requests = $conn->query("SELECT br.*, h.name as hospital_name FROM blood_requests br 
                                JOIN hospitals h ON br.hospital_id = h.id 
                                WHERE br.status='Pending' ORDER BY br.created_at DESC LIMIT 5");

include '../includes/header.php';
?>

<div class="container-fluid">
    <div class="page-inner mt-5" >
        
        <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Admin Command Center</h3>
                <p class="text-muted small">Real-time control over the blood donation network</p>
            </div>
            <div class="d-flex gap-2 mt-3 mt-md-0">
                <a href="manage_requests.php" class="btn btn-danger btn-round shadow-sm"><i class="fa fa-tasks me-2"></i> Manage Requests</a>
                <a href="add_hospital.php" class="btn btn-outline-danger btn-round shadow-sm"><i class="fa fa-plus me-2"></i> Register Hospital</a>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-6 col-md-3">
                <a href="view_donors.php" class="text-decoration-none">
                    <div class="card card-stats card-round border-0 shadow-sm admin-card">
                        <div class="card-body text-center py-4">
                            <div class="icon-big text-primary mb-2"><i class="fas fa-users"></i></div>
                            <h4 class="card-title mb-0"><?php echo $total_donors; ?></h4>
                            <p class="card-category text-muted small">Total Donors</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-md-3">
                <a href="manage_requests.php?status=Pending" class="text-decoration-none">
                    <div class="card card-stats card-round border-0 shadow-sm admin-card">
                        <div class="card-body text-center py-4">
                            <div class="icon-big text-danger mb-2"><i class="fas fa-heartbeat"></i></div>
                            <h4 class="card-title mb-0"><?php echo $pending_req; ?></h4>
                            <p class="card-category text-muted small">Pending Requests</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round border-0 shadow-sm">
                    <div class="card-body text-center py-4">
                        <div class="icon-big text-warning mb-2"><i class="fas fa-check-circle"></i></div>
                        <h4 class="card-title mb-0"><?php echo $accepted_req; ?></h4>
                        <p class="card-category text-muted small">Active Donations</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <a href="manage_hospitals.php" class="text-decoration-none">
                    <div class="card card-stats card-round border-0 shadow-sm admin-card">
                        <div class="card-body text-center py-4">
                            <div class="icon-big text-info mb-2"><i class="fas fa-hospital"></i></div>
                            <h4 class="card-title mb-0"><?php echo $hospitals_count; ?></h4>
                            <p class="card-category text-muted small">Hospitals</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0 text-danger"><i class="fas fa-clock me-2"></i> Recent Blood Requests</h6>
                        <a href="manage_requests.php" class="btn btn-link text-muted btn-sm text-decoration-none">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr class="small text-muted">
                                        <th class="px-4">Patient</th>
                                        <th>Blood Group</th>
                                        <th>Hospital</th>
                                        <th>Time</th>
                                        <th class="text-end px-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($req = $recent_requests->fetch_assoc()): ?>
                                    <tr>
                                        <td class="px-4 fw-bold"><?php echo htmlspecialchars($req['patient_name']); ?></td>
                                        <td><span class="badge bg-danger px-3 rounded-pill"><?php echo $req['blood_group']; ?></span></td>
                                        <td class="small"><?php echo htmlspecialchars($req['hospital_name']); ?></td>
                                        <td class="text-muted small"><?php echo date('h:i A', strtotime($req['created_at'])); ?></td>
                                        <td class="text-end px-4">
                                            <a href="manage_requests.php?id=<?php echo $req['id']; ?>" class="btn btn-sm btn-dark rounded-pill">Approve</a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    .admin-card { transition: all 0.3s ease; }
    .admin-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; cursor: pointer; }
    .icon-big { font-size: 2rem; }
    .page-inner { background: #f8f9fa; min-height: 100vh; }
</style>

<?php include '../includes/footer.php'; ?>