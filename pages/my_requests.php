<?php
session_start();
require_once '../includes/auth.php';
require_role(['Hospital'], 'login.php');

require_once '../includes/db_connection.php';
include '../includes/hospital_header.php';

$h_id = (int)$_SESSION['user_id'];
$stmt = $conn->prepare('SELECT * FROM blood_requests WHERE hospital_id = ? ORDER BY request_date DESC');
$stmt->bind_param('i', $h_id);
$stmt->execute();
$requests = $stmt->get_result();
?>

<div class="container">
    <div class="page-inner">
        <h3 class="fw-bold mb-4">Request Tracking History</h3>
        <div class="card shadow-sm border-0 card-round">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Patient</th>
                                <th>Group</th>
                                <th>Units</th>
                                <th>Urgency</th>
                                <th>Date</th>
                                <th class="text-center pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $requests->fetch_assoc()): ?>
                            <tr>
                                <td class="ps-4 fw-bold text-dark"><?php echo htmlspecialchars($row['patient_name']); ?></td>
                                <td><span class="badge border border-danger text-danger px-3"><?php echo $row['blood_group']; ?></span></td>
                                <td><?php echo $row['units_required']; ?> Units</td>
                                <td>
                                    <?php 
                                        $urg = $row['urgency'];
                                        $u_cls = ($urg == 'Critical') ? 'text-danger fw-bold' : (($urg == 'Urgent') ? 'text-warning' : 'text-muted');
                                        echo "<span class='$u_cls'><i class='fas fa-circle small me-1'></i> $urg</span>";
                                    ?>
                                </td>
                                <td class="small text-muted"><?php echo date('d M, Y', strtotime($row['request_date'])); ?></td>
                                <td class="text-center pe-4">
                                    <?php 
                                        $s = $row['status'];
                                        $badge = ($s == 'Pending') ? 'bg-warning text-dark' : (($s == 'Approved') ? 'bg-success text-white' : 'bg-danger text-white');
                                        echo "<span class='badge $badge px-3 py-2 rounded-pill shadow-sm'>$s</span>";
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
</div>
<?php include '../includes/footer.php'; ?>