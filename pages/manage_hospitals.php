<?php
session_start();
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';

require_role(['Admin'], 'login.php');
ensure_csrf_token();

// Fetch all hospitals
$hospitals = $conn->query("SELECT * FROM hospitals ORDER BY name ASC");

include '../includes/header.php';
?>

<div class="container">
    <div class="page-inner">
        <div class="page-header d-flex justify-content-between">
            <h3 class="fw-bold mb-3"><i class="fas fa-hospital-alt me-2"></i>Manage Hospitals</h3>
            <a href="add_hospital.php" class="btn btn-danger btn-round shadow-sm"><i class="fas fa-plus me-2"></i>Register New</a>
        </div>

        <?php if(isset($_SESSION['success_msg'])): ?>
            <div class="alert alert-success border-0 shadow-sm mb-4">
                <i class="fas fa-check-circle me-2"></i> <?php echo $_SESSION['success_msg']; unset($_SESSION['success_msg']); ?>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Hospital Name</th>
                                <th>Contact Number</th>
                                <th>City</th>
                                <th class="text-center pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($hospitals->num_rows > 0): ?>
                                <?php while($row = $hospitals->fetch_assoc()): ?>
                                    <tr>
                                        <td class="ps-4 fw-bold text-dark"><?php echo htmlspecialchars($row['name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                        <td><span class="badge bg-info"><?php echo htmlspecialchars($row['city']); ?></span></td>
                                        <td class="text-center pe-4">
                                            <button class="btn btn-link text-info p-2" 
                                                    onclick="viewHospital('<?php echo addslashes($row['name']); ?>', '<?php echo $row['email']; ?>', '<?php echo $row['phone']; ?>', '<?php echo $row['city']; ?>', '<?php echo addslashes($row['address']); ?>', '<?php echo $row['created_at']; ?>')"
                                                    data-bs-toggle="modal" data-bs-target="#viewHospitalModal">
                                                <i class="fas fa-eye fa-lg"></i>
                                            </button>
                                            
                                            <a href="edit_hospital.php?id=<?php echo $row['id']; ?>" class="btn btn-link text-primary p-2">
                                                <i class="fas fa-edit fa-lg"></i>
                                            </a>
                                            
                                            <a href="delete_hospital.php?id=<?php echo $row['id']; ?>&csrf=<?php echo urlencode($_SESSION['csrf_token']); ?>" class="btn btn-link text-danger p-2" onclick="return confirm('Remove this hospital?');">
                                                <i class="fas fa-trash-alt fa-lg"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center py-4">No facilities registered.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="viewHospitalModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title fw-bold"><i class="fas fa-hospital me-2"></i>Hospital Profile</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <h4 id="vh_name" class="fw-bold text-center mb-4 text-danger"></h4>
        <ul class="list-group list-group-flush">
            <li class="list-group-item d-flex justify-content-between"><span>Email:</span> <span id="vh_email" class="fw-bold"></span></li>
            <li class="list-group-item d-flex justify-content-between"><span>Phone:</span> <span id="vh_phone" class="fw-bold"></span></li>
            <li class="list-group-item d-flex justify-content-between"><span>City:</span> <span id="vh_city" class="fw-bold"></span></li>
            <li class="list-group-item"><span>Address:</span> <p id="vh_address" class="fw-bold mb-0 mt-1"></p></li>
            <li class="list-group-item d-flex justify-content-between"><small>Registered On:</small> <small id="vh_date"></small></li>
        </ul>
      </div>
    </div>
  </div>
</div>

<script>
function viewHospital(name, email, phone, city, address, date) {
    document.getElementById('vh_name').innerText = name;
    document.getElementById('vh_email').innerText = email ? email : 'N/A';
    document.getElementById('vh_phone').innerText = phone;
    document.getElementById('vh_city').innerText = city;
    document.getElementById('vh_address').innerText = address;
    document.getElementById('vh_date').innerText = date;
}
</script>

<?php include '../includes/footer.php'; ?>