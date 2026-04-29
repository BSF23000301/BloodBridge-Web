<?php
session_start();
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';

require_role(['Admin'], 'login.php');
ensure_csrf_token();

$camps = $conn->query("SELECT * FROM blood_camps ORDER BY camp_date DESC");

include '../includes/header.php';
?>

<div class="container">
    <div class="page-inner">
        <div class="page-header d-flex justify-content-between align-items-center">
            <h3 class="fw-bold mb-3"><i class="fas fa-campground text-danger me-2"></i>Blood Donation Camps</h3>
            <a href="organize_camp.php" class="btn btn-danger btn-round shadow-sm"><i class="fas fa-plus me-2"></i>Schedule Camp</a>
        </div>

        <?php if(isset($_SESSION['success_msg'])): ?>
            <div class="alert alert-success border-0 shadow-sm mb-4">
                <i class="fas fa-check-circle me-2"></i> <?php echo $_SESSION['success_msg']; unset($_SESSION['success_msg']); ?>
            </div>
        <?php endif; ?>

        <?php if(isset($_SESSION['error_msg'])): ?>
            <div class="alert alert-danger border-0 shadow-sm mb-4">
                <i class="fas fa-times-circle me-2"></i> <?php echo $_SESSION['error_msg']; unset($_SESSION['error_msg']); ?>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Camp Name</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th class="text-center pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($camps->num_rows > 0): ?>
                                <?php while($row = $camps->fetch_assoc()): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['camp_name']); ?></div>
                                            <small class="text-muted">Org: <?php echo htmlspecialchars($row['organizer']); ?></small>
                                        </td>
                                        <td><?php echo date('d M Y', strtotime($row['camp_date'])); ?></td>
                                        <td>
                                            <?php 
                                                $today = date('Y-m-d');
                                                if($row['camp_date'] < $today) echo '<span class="badge bg-secondary">Completed</span>';
                                                elseif($row['camp_date'] == $today) echo '<span class="badge bg-success animate-pulse">Active Today</span>';
                                                else echo '<span class="badge bg-info">Upcoming</span>';
                                            ?>
                                        </td>
                                        <td class="text-center pe-4">
                                            <button class="btn btn-link text-info p-2" 
                                                    onclick="viewCamp('<?php echo addslashes($row['camp_name']); ?>', '<?php echo addslashes($row['organizer']); ?>', '<?php echo date('d M Y', strtotime($row['camp_date'])); ?>', '<?php echo addslashes($row['location']); ?>')"
                                                    data-bs-toggle="modal" data-bs-target="#viewCampModal">
                                                <i class="fas fa-eye fa-lg"></i>
                                            </button>

                                            <a href="edit_camp.php?id=<?php echo $row['id']; ?>" class="btn btn-link text-primary p-2">
                                                <i class="fas fa-edit fa-lg"></i>
                                            </a>

                                            <a href="delete_camp.php?id=<?php echo $row['id']; ?>&csrf=<?php echo urlencode($_SESSION['csrf_token']); ?>" class="btn btn-link text-danger p-2" onclick="return confirm('Cancel this camp?');">
                                                <i class="fas fa-trash-alt fa-lg"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center py-5 text-muted">No camps recorded yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="viewCampModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title fw-bold"><i class="fas fa-info-circle me-2"></i>Camp Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <h4 id="vc_name" class="fw-bold text-center text-danger mb-4"></h4>
        <ul class="list-group list-group-flush">
            <li class="list-group-item"><strong>Organizer:</strong> <span id="vc_org" class="float-end"></span></li>
            <li class="list-group-item"><strong>Date:</strong> <span id="vc_date" class="float-end"></span></li>
            <li class="list-group-item border-0"><strong>Location:</strong> <p id="vc_loc" class="mt-2 fw-bold text-muted"></p></li>
        </ul>
      </div>
    </div>
  </div>
</div>

<script>
function viewCamp(name, org, date, loc) {
    document.getElementById('vc_name').innerText = name;
    document.getElementById('vc_org').innerText = org;
    document.getElementById('vc_date').innerText = date;
    document.getElementById('vc_loc').innerText = loc;
}
</script>

<?php include '../includes/footer.php'; ?>