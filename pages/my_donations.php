<?php
session_start();
require_once '../includes/db_connection.php';
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$u_id = $_SESSION['user_id'];

// Query to fetch accepted requests
$query = "SELECT br.*, h.name as hospital_name FROM blood_requests br 
          JOIN hospitals h ON br.hospital_id = h.id 
          WHERE br.donor_id = '$u_id' ORDER BY br.created_at DESC";
$result = $conn->query($query);

include '../includes/donor_header.php';
?>

<div class="container-fluid px-4 px-md-5" style="padding-top: 100px;">
    
    <div class="page-header mb-4">
        <h3 class="fw-bold"><i class="fas fa-history text-danger me-2"></i>My Donation <span class="text-danger">History</span></h3>
    </div>

    <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 animate__animated animate__fadeInDown">
            <i class="fas fa-check-circle me-2"></i> Thank you! Your donation request has been recorded successfully.
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0"> <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="text-secondary small fw-bold text-uppercase">
                            <th class="px-4 py-3 border-0">Date</th>
                            <th class="py-3 border-0">Hospital & Patient</th>
                            <th class="py-3 border-0 text-center">Units</th>
                            <th class="py-3 border-0">Status</th>
                            <th class="px-4 py-3 border-0 text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="px-4">
                                    <div class="fw-bold text-dark"><?php echo date('d M, Y', strtotime($row['created_at'])); ?></div>
                                    <small class="text-muted"><?php echo date('h:i A', strtotime($row['created_at'])); ?></small>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($row['hospital_name']); ?></div>
                                    <small class="text-danger">Patient: <?php echo htmlspecialchars($row['patient_name']); ?></small>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-danger border border-danger px-3 rounded-pill"><?php echo $row['units_required']; ?> Unit</span>
                                </td>
                                <td>
                                    <span class="badge rounded-pill bg-success px-3 py-2">
                                        <?php echo $row['status']; ?>
                                    </span>
                                </td>
                                <td class="px-4 text-end">
                                    <a href="view_request.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3">Details</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="fas fa-box-open fa-3x text-muted mb-3 d-block"></i>
                                    <h5 class="text-muted">No donation history found yet.</h5>
                                    <p class="small text-muted">Go to 'Request for Blood' to help someone today!</p>
                                    <a href="search_requests.php" class="btn btn-danger btn-sm rounded-pill px-4">Find Requests</a>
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

<?php include '../includes/footer.php'; ?>