<?php
session_start();
require_once '../includes/db_connection.php';
require_once '../includes/auth.php'; // Ensure this handles role check

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$message = "";

// --- DELETE LOGIC ---
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    // Sirf wahi request delete ho jo is user ki ho aur Pending ho
    $del_stmt = $conn->prepare("DELETE FROM blood_requests WHERE id = ? AND user_id = ? AND (status = 'Pending' OR status IS NULL)");
    $del_stmt->bind_param("ii", $delete_id, $user_id);
    if ($del_stmt->execute() && $del_stmt->affected_rows > 0) {
        $message = "<div class='alert alert-success'>Request deleted successfully.</div>";
    } else {
        $message = "<div class='alert alert-danger'>Cannot delete approved/rejected requests.</div>";
    }
}

// --- FETCH REQUESTS ---
// Jo table structure aapne dikhaya uske mutabiq query
$query = "SELECT r.*, h.name as hospital_name 
          FROM blood_requests r 
          LEFT JOIN hospitals h ON r.hospital_id = h.id 
          WHERE r.user_id = ? 
          ORDER BY r.created_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$requests = $stmt->get_result();

include '../includes/patient_header.php';
?>

<div class="container">
    <div class="page-inner">
        <div class="page-header d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bold mb-3 text-danger"><i class="fas fa-history me-2"></i>My Blood Requests</h3>
                <p class="text-muted">Track the status of your emergency blood applications.</p>
            </div>
            <a href="p_request_blood.php" class="btn btn-danger btn-round shadow-sm">
                <i class="fa fa-plus me-2"></i>New Request
            </a>
        </div>

        <?php echo $message; ?>

        <div class="row">
            <div class="col-md-12">
                <div class="card card-round border-0 shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="thead-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Patient Name</th>
                                        <th>Blood Group</th>
                                        <th>Units</th>
                                        <th>Hospital</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($requests->num_rows > 0): ?>
                                        <?php while($row = $requests->fetch_assoc()): ?>
                                            <tr>
                                                <td>#<?php echo $row['id']; ?></td>
                                                <td class="fw-bold"><?php echo htmlspecialchars($row['patient_name']); ?></td>
                                                <td><span class="badge bg-danger px-3"><?php echo $row['blood_group']; ?></span></td>
                                                <td><?php echo $row['units_required']; ?> Units</td>
                                                <td><?php echo htmlspecialchars($row['hospital_name'] ?? 'N/A'); ?></td>
                                                <td>
                                                    <?php 
                                                    $status = $row['status'] ?? 'Pending';
                                                    $badge_class = ($status == 'Approved') ? 'bg-success' : (($status == 'Rejected') ? 'bg-danger' : 'bg-warning');
                                                    echo "<span class='badge $badge_class py-2 px-3'>$status</span>";
                                                    ?>
                                                </td>
                                                <td class="small"><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                                                <td class="text-end">
                                                    <?php if($status == 'Pending' || empty($row['status'])): ?>
                                                        <a href="edit_request.php?id=<?php echo $row['id']; ?>" class="btn btn-link btn-primary p-2" data-bs-toggle="tooltip" title="Edit">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                        <a href="?delete_id=<?php echo $row['id']; ?>" 
                                                           class="btn btn-link btn-danger p-2" 
                                                           onclick="return confirm('Are you sure you want to delete this pending request?')"
                                                           data-bs-toggle="tooltip" title="Delete">
                                                            <i class="fa fa-times"></i>
                                                        </a>
                                                    <?php else: ?>
                                                        <span class="text-muted small">Locked</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center py-5 text-muted">No blood requests found.</td>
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