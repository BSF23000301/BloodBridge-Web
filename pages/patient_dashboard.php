<?php
session_start();
require_once '../includes/db_connection.php';
include '../includes/patient_header.php';

$user_id = $_SESSION['user_id'];

// 1. Total Requests by this Patient
$req_count = $conn->query("SELECT COUNT(*) as total FROM blood_requests WHERE patient_id = $user_id")->fetch_assoc()['total'];

// 2. Total Available Donors (Live)
$donor_count = $conn->query("SELECT COUNT(*) as total FROM users WHERE role = 'donor'")->fetch_assoc()['total'];

// 3. Approved Requests (Success)
$approved_count = $conn->query("SELECT COUNT(*) as total FROM blood_requests WHERE patient_id = $user_id AND status = 'Approved'")->fetch_assoc()['total'];

// 4. Nearby Hospitals Count
$hosp_count = $conn->query("SELECT COUNT(*) as total FROM hospitals")->fetch_assoc()['total'];

// Recent Requests for the Table
$recent_reqs = $conn->query("SELECT * FROM blood_requests WHERE patient_id = $user_id ORDER BY created_at DESC LIMIT 5");
?>

<div class="container">
    <div class="page-inner">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-3">Welcome Back, <?php echo $_SESSION['full_name']; ?>!</h3>
                <h6 class="op-7 mb-2">BloodBridge Patient Dashboard - SAuditor System</h6>
            </div>
            <div class="ms-md-auto py-2 py-md-0">
                <a href="p_request_blood.php" class="btn btn-danger btn-round shadow-sm px-4">
                    <i class="fas fa-plus-circle me-2"></i> New Blood Request
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-primary bubble-shadow-small">
                                    <i class="fas fa-file-medical"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">My Requests</p>
                                    <h4 class="card-title"><?php echo $req_count; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-success bubble-shadow-small">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Live Donors</p>
                                    <h4 class="card-title"><?php echo $donor_count; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-info bubble-shadow-small">
                                    <i class="fas fa-check-double"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Approved</p>
                                    <h4 class="card-title"><?php echo $approved_count; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card card-stats card-round border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-icon">
                                <div class="icon-big text-center icon-secondary bubble-shadow-small">
                                    <i class="fas fa-hospital"></i>
                                </div>
                            </div>
                            <div class="col col-stats ms-3 ms-sm-0">
                                <div class="numbers">
                                    <p class="card-category">Facilities</p>
                                    <h4 class="card-title"><?php echo $hosp_count; ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card card-round border-0 shadow-sm">
                    <div class="card-header">
                        <div class="card-head-row">
                            <div class="card-title fw-bold">Recent Blood Requests</div>
                            <div class="card-tools">
                                <a href="p_requests_list.php" class="btn btn-label-danger btn-round btn-sm">View All</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-items-center mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Case/Reason</th>
                                        <th>Blood Group</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = $recent_reqs->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $row['reason']; ?></td>
                                        <td><span class="badge bg-danger"><?php echo $row['blood_group']; ?></span></td>
                                        <td><?php echo date('d M, Y', strtotime($row['created_at'])); ?></td>
                                        <td>
                                            <?php 
                                                $s = $row['status'];
                                                $badge = ($s == 'Pending') ? 'warning' : (($s == 'Approved') ? 'success' : 'danger');
                                                echo "<span class='badge badge-$badge'>$s</span>";
                                            ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-round border-0 shadow-sm bg-danger-gradient text-white">
                    <div class="card-body p-4 text-center">
                        <i class="fas fa-heartbeat fa-3x mb-3"></i>
                        <h4 class="fw-bold">Need Help?</h4>
                        <p class="small op-8 mb-4">Check which blood groups are compatible with yours before requesting.</p>
                        <a href="compatibility.php" class="btn btn-white btn-round shadow-sm px-4 text-danger fw-bold">Check Chart</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-danger-gradient {
        background: linear-gradient(-45deg, #8A0303, #d32f2f) !important;
    }
    .icon-primary { background: #5867dd !important; color: white !important; }
    .icon-success { background: #10b759 !important; color: white !important; }
    .icon-info { background: #17a2b8 !important; color: white !important; }
    .icon-secondary { background: #6861ce !important; color: white !important; }
    .card-stats:hover { transform: scale(1.02); transition: 0.3s; }
</style>

<?php include '../includes/footer.php'; ?>