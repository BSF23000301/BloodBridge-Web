<?php
session_start();
require_once '../includes/auth.php';
// Security Check for Hospital role
require_role(['Hospital'], 'login.php');

require_once '../includes/db_connection.php';
include '../includes/hospital_header.php';

$user_id = $_SESSION['user_id'];
$hospital_name = htmlspecialchars($_SESSION['name']);

// Fetch Statistics
$totalStmt = $conn->prepare("SELECT COUNT(*) as total FROM blood_requests WHERE hospital_id = ?");
$totalStmt->bind_param('i', $user_id);
$totalStmt->execute();
$total_req = $totalStmt->get_result()->fetch_assoc()['total'];

$approvedStmt = $conn->prepare("SELECT COUNT(*) as total FROM blood_requests WHERE hospital_id = ? AND status='Approved'");
$approvedStmt->bind_param('i', $user_id);
$approvedStmt->execute();
$approved  = $approvedStmt->get_result()->fetch_assoc()['total'];

$pendingStmt = $conn->prepare("SELECT COUNT(*) as total FROM blood_requests WHERE hospital_id = ? AND status='Pending'");
$pendingStmt->bind_param('i', $user_id);
$pendingStmt->execute();
$pending   = $pendingStmt->get_result()->fetch_assoc()['total'];

// Recent Requests
$reqStmt = $conn->prepare("SELECT * FROM blood_requests WHERE hospital_id = ? ORDER BY request_date DESC LIMIT 5");
$reqStmt->bind_param('i', $user_id);
$reqStmt->execute();
$my_requests = $reqStmt->get_result();
?>

<style>
    /* Professional Styling for BloodCare Theme */
    .card-stats { border-radius: 15px; border: none; transition: all 0.3s ease; }
    .card-stats:hover { transform: translateY(-8px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
    .icon-box { width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
    .bg-maroon-light { background: rgba(138, 3, 3, 0.1); color: #8A0303; }
    .btn-maroon { background: #8A0303 !important; color: white !important; border-radius: 8px; padding: 10px 20px; font-weight: 600; border: none; }
    .btn-maroon:hover { background: #a50404 !important; }
    .status-dot { height: 10px; width: 10px; border-radius: 50%; display: inline-block; margin-right: 5px; }
    .table-card { border-radius: 15px; border: none; }
</style>

<div class="container">
    <div class="page-inner">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4 border-bottom mb-4">
            <div>
                <h2 class="fw-bold mb-1" style="color: #2c3e50;">Dashboard Overview</h2>
                <p class="text-muted mb-0">Welcome back, <strong><?php echo $hospital_name; ?></strong></p>
            </div>
            <div class="ms-md-auto py-2 py-md-0">
                <a href="request_blood_form.php" class="btn btn-maroon shadow-sm">
                    <i class="fas fa-plus-circle me-2"></i> New Blood Request
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card card-stats bg-white shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-maroon-light shadow-sm">
                                <i class="fas fa-file-medical"></i>
                            </div>
                            <div class="ms-3">
                                <h6 class="text-uppercase text-muted small fw-bold mb-0">Total Requests</h6>
                                <h2 class="fw-bold mb-0"><?php echo $total_req; ?></h2>
                            </div>
                        </div>
                        <div class="progress mt-3" style="height: 5px;">
                            <div class="progress-bar" style="width: 100%; background: #8A0303;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-stats bg-white shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-success-light text-success shadow-sm" style="background: rgba(40,167,69,0.1);">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="ms-3">
                                <h6 class="text-uppercase text-muted small fw-bold mb-0">Approved Units</h6>
                                <h2 class="fw-bold mb-0 text-success"><?php echo $approved; ?></h2>
                            </div>
                        </div>
                        <div class="progress mt-3" style="height: 5px;">
                            <div class="progress-bar bg-success" style="width: <?php echo ($total_req > 0) ? ($approved/$total_req)*100 : 0; ?>%;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-stats bg-white shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-warning-light text-warning shadow-sm" style="background: rgba(255,193,7,0.1);">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="ms-3">
                                <h6 class="text-uppercase text-muted small fw-bold mb-0">Pending Processing</h6>
                                <h2 class="fw-bold mb-0 text-warning"><?php echo $pending; ?></h2>
                            </div>
                        </div>
                        <div class="progress mt-3" style="height: 5px;">
                            <div class="progress-bar bg-warning" style="width: <?php echo ($total_req > 0) ? ($pending/$total_req)*100 : 0; ?>%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card table-card shadow-sm">
                    <div class="card-header bg-white d-flex align-items-center border-0 pt-4 px-4">
                        <h4 class="card-title fw-bold mb-0">Request History</h4>
                        <div class="ms-auto">
                            <button class="btn btn-sm btn-outline-secondary rounded-pill px-3">Filter List</button>
                        </div>
                    </div>
                    <div class="card-body px-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="bg-light text-muted">
                                    <tr>
                                        <th class="ps-4">Patient Details</th>
                                        <th>Blood Group</th>
                                        <th>Requested Units</th>
                                        <th>Date</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($my_requests->num_rows > 0): ?>
                                        <?php while($row = $my_requests->fetch_assoc()): ?>
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-xs me-2">
                                                            <span class="avatar-title rounded-circle bg-light text-dark fw-bold" style="font-size: 10px;">
                                                                <?php echo strtoupper(substr($row['patient_name'], 0, 1)); ?>
                                                            </span>
                                                        </div>
                                                        <span class="fw-bold text-dark"><?php echo htmlspecialchars($row['patient_name']); ?></span>
                                                    </div>
                                                </td>
                                                <td><span class="badge rounded-pill" style="border: 1px solid #8A0303; color: #8A0303;"><?php echo $row['blood_group']; ?></span></td>
                                                <td class="fw-bold"><?php echo $row['units_required']; ?> Units</td>
                                                <td class="text-muted small"><?php echo date('M d, Y', strtotime($row['request_date'])); ?></td>
                                                <td class="text-center">
                                                    <?php 
                                                        $s = $row['status'];
                                                        $color = ($s == 'Pending') ? '#ffc107' : (($s == 'Approved') ? '#28a745' : '#dc3545');
                                                        $bg = ($s == 'Pending') ? 'rgba(255,193,7,0.1)' : (($s == 'Approved') ? 'rgba(40,167,69,0.1)' : 'rgba(220,53,69,0.1)');
                                                    ?>
                                                    <span class="px-3 py-1 rounded-pill fw-bold" style="background: <?php echo $bg; ?>; color: <?php echo $color; ?>; font-size: 11px;">
                                                        <span class="status-dot" style="background: <?php echo $color; ?>;"></span> <?php echo $s; ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-5">
                                                <i class="fas fa-folder-open text-muted mb-2" style="font-size: 40px;"></i>
                                                <p class="text-muted">No requests found. Create your first request above!</p>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>