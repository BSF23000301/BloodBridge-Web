<?php
session_start();
// Using your required link structure
require_once '../includes/db_connection.php';

// Fetch all blood groups
$query = "SELECT * FROM blood_inventory ORDER BY blood_group ASC";
$result = $conn->query($query);

// Using your required link structure
include '../includes/header.php';
?>

<div class="container">
    <div class="page-inner">
        <div class="page-header d-flex justify-content-between">
            <h3 class="fw-bold mb-3"><i class="fas fa-tint text-danger me-2"></i>Live Blood Inventory</h3>
        </div>

        <?php if(isset($_SESSION['success_msg'])): ?>
            <div class="alert alert-success shadow-sm border-0 alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i> <?php echo $_SESSION['success_msg']; unset($_SESSION['success_msg']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(isset($_SESSION['error_msg'])): ?>
            <div class="alert alert-danger shadow-sm border-start border-danger border-4 alert-dismissible fade show">
                <i class="fas fa-exclamation-triangle me-2"></i> <?php echo $_SESSION['error_msg']; unset($_SESSION['error_msg']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <?php 
            if($result->num_rows > 0): 
                while($row = $result->fetch_assoc()): 
                    $units = $row['total_units'];
                    $bar_color = "bg-success";
                    if($units <= 0) $bar_color = "bg-dark"; // Completely Out of Stock
                    elseif($units < 10) $bar_color = "bg-danger"; 
                    elseif($units < 25) $bar_color = "bg-warning"; 
            ?>
            <div class="col-md-3 mb-4">
                <div class="card card-round shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h2 class="fw-bold text-danger mb-0"><?php echo $row['blood_group']; ?></h2>
                            <span class="badge <?php echo $bar_color; ?>"><?php echo $units; ?> Units</span>
                        </div>
                        <div class="progress mb-3" style="height: 8px;">
                            <div class="progress-bar <?php echo $bar_color; ?>" role="progressbar" 
                                 style="width: <?php echo min(($units/50)*100, 100); ?>%"></div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-muted">Stock Level</small>
                            <button class="btn btn-sm btn-link text-primary p-0" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#updateStockModal"
                                    onclick="setStockData('<?php echo $row['blood_group']; ?>')">
                                <i class="fas fa-edit"></i> Adjust
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; endif; ?>
        </div>
    </div>
</div>

<div class="modal fade" id="updateStockModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title">Adjust Stock (<span id="bg_label"></span>)</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="update_inventory.php" method="POST">
        <div class="modal-body">
            <input type="hidden" name="blood_group" id="bg_input">
            <div class="mb-3">
                <label class="form-label text-dark">Action</label>
                <select name="action_type" class="form-select">
                    <option value="add">Add Units (+)</option>
                    <option value="remove">Remove Units (-)</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label text-dark">Number of Units</label>
                <input type="number" name="unit_count" class="form-control" min="1" required>
            </div>
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-danger w-100">Apply Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function setStockData(bg) {
    document.getElementById('bg_label').innerText = bg;
    document.getElementById('bg_input').value = bg;
}
</script>

<?php include '../includes/footer.php'; ?>