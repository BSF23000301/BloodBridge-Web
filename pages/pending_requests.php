<?php
session_start();
// Using your required link structure
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';

require_role(['Admin'], 'login.php');
ensure_csrf_token();

// Fetch Pending requests and JOIN with hospitals table to get the name
$query = "SELECT br.*, h.name as hospital_name 
          FROM blood_requests br 
          LEFT JOIN hospitals h ON br.hospital_id = h.id 
          WHERE br.status = 'Pending' 
          ORDER BY br.request_date ASC";
$requests = $conn->query($query);

include '../includes/header.php';
?>

<div class="container">
    <div class="page-inner">
        <div class="page-header d-flex justify-content-between">
            <h3 class="fw-bold mb-3 text-warning"><i class="fas fa-clock me-2"></i>Pending Blood Requests</h3>
            <p class="text-muted">Total Pending: <?php echo $requests->num_rows; ?></p>
        </div>

        <?php if(isset($_SESSION['msg'])): ?>
            <div class="alert alert-info shadow-sm border-0 alert-dismissible fade show">
                <i class="fas fa-info-circle me-2"></i> <?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Patient Name</th>
                                <th>Hospital / Clinic</th>
                                <th>Blood Group</th>
                                <th>Units</th>
                                <th>Date Requested</th>
                                <th class="text-center pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($requests->num_rows > 0): ?>
                                <?php while($row = $requests->fetch_assoc()): ?>
                                    <tr>
                                        <td class="ps-4 fw-bold text-dark"><?php echo htmlspecialchars($row['patient_name']); ?></td>
                                        <td>
                                            <?php echo $row['hospital_name'] ? htmlspecialchars($row['hospital_name']) : '<span class="text-muted small italic">Direct/Other</span>'; ?>
                                        </td>
                                        <td><span class="badge bg-danger fs-6"><?php echo $row['blood_group']; ?></span></td>
                                        <td><?php echo $row['units_required']; ?> Units</td>
                                        <td class="small text-muted"><?php echo date('d M, h:i A', strtotime($row['request_date'])); ?></td>
                                        <td class="text-center pe-4">
                                            <div class="btn-group">
                                                                <a href="update_request.php?id=<?php echo $row['id']; ?>&status=Approved&csrf=<?php echo urlencode($_SESSION['csrf_token']); ?>" 
                                                   class="btn btn-sm btn-success shadow-sm me-2" 
                                                   onclick="return confirm('Approve this request? This will deduct units from inventory.');">
                                                    <i class="fas fa-check me-1"></i> Approve
                                                </a>
                                                                <a href="update_request.php?id=<?php echo $row['id']; ?>&status=Rejected&csrf=<?php echo urlencode($_SESSION['csrf_token']); ?>" 
                                                   class="btn btn-sm btn-outline-danger" 
                                                   onclick="return confirm('Are you sure you want to reject this request?');">
                                                    <i class="fas fa-times me-1"></i> Reject
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center py-5 text-muted">No pending requests found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>