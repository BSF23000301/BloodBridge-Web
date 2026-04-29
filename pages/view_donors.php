<?php
session_start();
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';

require_role(['Admin'], 'login.php');
ensure_csrf_token();

// Fetch all donors from the database
$donors = $conn->query("SELECT * FROM donors ORDER BY id DESC");

include '../includes/header.php';
?>

<div class="container">
    <div class="page-inner">
        <div class="page-header d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">Registered Donors</h3>
                <p class="text-muted small">Manage and view all blood donors in the system.</p>
            </div>
            <a href="add_donor.php" class="btn btn-danger btn-round shadow-sm">
                <i class="fas fa-plus me-2"></i>Add New Donor
            </a>
        </div>

        <?php if(isset($_SESSION['success_msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i> <?php echo $_SESSION['success_msg']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['success_msg']); ?>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>Donor Name</th>
                                <th>Blood Group</th>
                                <th>Phone</th>
                                <th>City</th>
                                <th>Status</th>
                                <th class="text-center pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($donors->num_rows > 0): ?>
                                <?php while($row = $donors->fetch_assoc()): ?>
                                    <tr>
                                        <td class="ps-4 text-muted">#<?php echo $row['id']; ?></td>
                                        <td>
                                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['name']); ?></div>
                                            <small class="text-muted"><?php echo htmlspecialchars($row['gender']); ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-danger fs-6 px-3"><?php echo $row['blood_group']; ?></span>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                        <td><?php echo htmlspecialchars($row['city']); ?></td>
                                        <td>
                                            <?php if($row['status'] == 'Eligible'): ?>
                                                <span class="badge badge-success">Eligible</span>
                                            <?php else: ?>
                                                <span class="badge badge-count">Deferred</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center pe-4">
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-link text-info p-2" 
                                                        title="View Profile"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#viewDonorModal"
                                                        onclick="setModalData('<?php echo addslashes($row['name']); ?>', '<?php echo $row['blood_group']; ?>', '<?php echo $row['phone']; ?>', '<?php echo $row['city']; ?>', '<?php echo addslashes($row['address']); ?>', '<?php echo date('d M Y', strtotime($row['dob'])); ?>', '<?php echo $row['gender']; ?>', '<?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?>')">
                                                    <i class="fas fa-eye fa-lg"></i>
                                                </button>

                                                <a href="edit_donor.php?id=<?php echo $row['id']; ?>" class="btn btn-link text-primary p-2" title="Edit Info">
                                                    <i class="fas fa-edit fa-lg"></i>
                                                </a>

                                                                <a href="delete_donors.php?id=<?php echo $row['id']; ?>&csrf=<?php echo urlencode($_SESSION['csrf_token']); ?>" 
                                                   class="btn btn-link text-danger p-2" 
                                                   onclick="return confirm('Are you sure you want to delete this donor?');" 
                                                   title="Delete Record">
                                                    <i class="fas fa-trash-alt fa-lg"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="fas fa-users-slash fa-3x mb-3 d-block"></i>
                                        No donors registered in the system yet.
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

<div class="modal fade" id="viewDonorModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title fw-bold"><i class="fas fa-user-circle me-2"></i>Donor Profile Details</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4 text-center">
        
        <div class="mb-3">
            <span id="m_bg" class="badge rounded-circle bg-light text-danger border border-danger p-3 fs-3 shadow-sm" style="width:70px; height:70px; line-height:35px;">O+</span>
        </div>
        
        <h3 id="m_name" class="fw-bold text-dark mb-1">Donor Name</h3>
        <p id="m_sub" class="text-muted small mb-4">Gender | Date of Birth</p>

        <ul class="list-group list-group-flush text-start">
            <li class="list-group-item d-flex justify-content-between">
                <span class="text-muted"><i class="fas fa-phone-alt me-2"></i> Phone</span>
                <span id="m_phone" class="fw-bold"></span>
            </li>
            <li class="list-group-item d-flex justify-content-between">
                <span class="text-muted"><i class="fas fa-map-marker-alt me-2"></i> City</span>
                <span id="m_city" class="fw-bold"></span>
            </li>
            <li class="list-group-item">
                <p class="text-muted mb-1"><i class="fas fa-home me-2"></i> Full Address</p>
                <p id="m_address" class="fw-bold mb-0 ms-4 small"></p>
            </li>
            <li class="list-group-item d-flex justify-content-between">
                <span class="text-muted"><i class="fas fa-calendar-alt me-2"></i> Registered Date</span>
                <span id="m_reg" class="fw-bold text-dark"></span>
            </li>
        </ul>

      </div>
      <div class="modal-footer bg-light border-0">
        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
function setModalData(name, bg, phone, city, address, dob, gender, reg) {
    document.getElementById('m_name').innerText = name;
    document.getElementById('m_bg').innerText = bg;
    document.getElementById('m_phone').innerText = phone;
    document.getElementById('m_city').innerText = city;
    document.getElementById('m_address').innerText = address ? address : 'Not Provided';
    document.getElementById('m_sub').innerText = gender + " | Born: " + dob;
    document.getElementById('m_reg').innerText = reg;
}
</script>

<?php include '../includes/footer.php'; ?>