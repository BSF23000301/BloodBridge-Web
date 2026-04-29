<?php
session_start();
require_once '../includes/db_connection.php';

// Fetch only Approved requests
$query = "SELECT * FROM blood_requests WHERE status = 'Approved' ORDER BY request_date DESC";
$requests = $conn->query($query);

include '../includes/header.php';
?>

<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3 text-success"><i class="fas fa-check-circle me-2"></i>Approved Requests History</h3>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-success">
                            <tr>
                                <th class="ps-4">Patient Name</th>
                                <th>Blood Group</th>
                                <th>Units</th>
                                <th>Hospital</th>
                                <th>Status</th>
                                <th class="pe-4">Approved Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($requests->num_rows > 0): ?>
                                <?php while($row = $requests->fetch_assoc()): ?>
                                    <tr>
                                        <td class="ps-4 fw-bold"><?php echo htmlspecialchars($row['patient_name']); ?></td>
                                        <td><span class="badge bg-danger fs-6"><?php echo $row['blood_group']; ?></span></td>
                                        <td><?php echo $row['units_required']; ?> Units</td>
                                        <td><?php echo htmlspecialchars($row['reason']); ?></td>
                                        <td><span class="badge bg-success">Approved</span></td>
                                        <td class="pe-4"><?php echo date('d M Y', strtotime($row['request_date'])); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">No approved requests found.</td>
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