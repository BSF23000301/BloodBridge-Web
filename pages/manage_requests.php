<?php
session_start();
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';

// Admin Security Check
require_role(['Admin'], 'login.php');
ensure_csrf_token();

// Logic to Update Status (Pending -> Completed / Rejected)
if(isset($_POST['update_status'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $msg = 'Invalid request token.';
    } else {
    $req_id = (int)$_POST['request_id'];
    $new_status = trim((string)$_POST['new_status']);
    if (!in_array($new_status, ['Pending', 'Completed', 'Rejected'], true)) {
        $msg = 'Invalid status value.';
    } else {
    
    $update_query = "UPDATE blood_requests SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("si", $new_status, $req_id);
    if($stmt->execute()) {
        $msg = "Status updated successfully!";
    }
    }
    }
}

// Fetch all requests with Hospital and Donor details
$query = "SELECT br.*, h.name as hospital_name, u.name as donor_name 
          FROM blood_requests br 
          LEFT JOIN hospitals h ON br.hospital_id = h.id 
          LEFT JOIN users u ON br.donor_id = u.id 
          ORDER BY br.created_at DESC";
$result = $conn->query($query);

include '../includes/header.php';
?>
<div>
<div class="container-fluid px-4 py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Manage <span class="text-danger">Blood Requests</span></h3>
        <?php if(isset($msg)) echo "<div class='alert alert-success py-2 px-4 rounded-pill small'>$msg</div>"; ?>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="small text-uppercase fw-bold">
                            <th class="px-4">Patient & Blood</th>
                            <th>Hospital</th>
                            <th>Donor (Assigned)</th>
                            <th>Status</th>
                            <th class="text-end px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td class="px-4">
                                <div class="fw-bold"><?php echo htmlspecialchars($row['patient_name']); ?></div>
                                <span class="badge bg-danger-soft text-danger px-2"><?php echo $row['blood_group']; ?></span>
                                <small class="text-muted ms-2"><?php echo $row['units_required']; ?> Units</small>
                            </td>
                            <td>
                                <div class="small fw-bold text-dark"><?php echo htmlspecialchars($row['hospital_name']); ?></div>
                                <small class="text-muted"><?php echo date('d M, Y', strtotime($row['created_at'])); ?></small>
                            </td>
                            <td>
                                <?php if($row['donor_name']): ?>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success-soft p-1 rounded-circle me-2"><i class="fas fa-user-check text-success small"></i></div>
                                        <span class="small fw-bold"><?php echo htmlspecialchars($row['donor_name']); ?></span>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted small italic">Not assigned yet</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php 
                                    $status_class = match($row['status']) {
                                        'Pending' => 'bg-warning',
                                        'Accepted' => 'bg-info',
                                        'Completed' => 'bg-success',
                                        'Rejected' => 'bg-secondary',
                                        default => 'bg-dark'
                                    };
                                ?>
                                <span class="badge rounded-pill <?php echo $status_class; ?> px-3">
                                    <?php echo $row['status']; ?>
                                </span>
                            </td>
                            <td class="px-4 text-end">
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                                    <input type="hidden" name="request_id" value="<?php echo $row['id']; ?>">
                                    <select name="new_status" class="form-select form-select-sm d-inline-block w-auto rounded-pill border-0 bg-light me-2">
                                        <option value="Pending" <?php if($row['status']=='Pending') echo 'selected'; ?>>Pending</option>
                                        <option value="Completed" <?php if($row['status']=='Completed') echo 'selected'; ?>>Completed</option>
                                        <option value="Rejected" <?php if($row['status']=='Rejected') echo 'selected'; ?>>Rejected</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn btn-sm btn-dark rounded-circle">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-danger-soft { background: #fff5f5; }
    .bg-success-soft { background: #f0fff4; }
    .table thead th { border-top: 0; }
</style>

<?php include '../includes/footer.php'; ?>