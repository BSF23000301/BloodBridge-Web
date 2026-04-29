<?php
session_start();
require_once '../includes/auth.php';
require_role(['Hospital'], 'login.php');

require_once '../includes/db_connection.php';
include '../includes/hospital_header.php';

$inventory = $conn->query("SELECT * FROM blood_inventory");
?>

<div class="container">
    <div class="page-inner">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Central Blood Bank Inventory</h3>
            <span class="badge bg-maroon-light text-maroon border border-maroon px-3 py-2">Live Status</span>
        </div>

        <div class="row">
            <?php while($row = $inventory->fetch_assoc()): 
                $units = $row['total_units'];
                $bar_color = ($units < 5) ? 'bg-danger' : (($units < 10) ? 'bg-warning' : 'bg-maroon');
            ?>
            <div class="col-md-3 mb-4">
                <div class="card shadow-sm border-0 card-round text-center">
                    <div class="card-body py-4">
                        <div class="display-4 fw-bold text-dark mb-1"><?php echo $row['blood_group']; ?></div>
                        <h4 class="<?php echo ($units < 5) ? 'text-danger' : 'text-maroon'; ?> fw-bold"><?php echo $units; ?> Units</h4>
                        <div class="progress mt-3" style="height: 6px; border-radius: 10px;">
                            <div class="progress-bar <?php echo $bar_color; ?>" style="width: <?php echo min(($units/30)*100, 100); ?>%"></div>
                        </div>
                        <?php if($units < 5): ?>
                            <p class="text-danger small mt-2 fw-bold"><i class="fas fa-exclamation-triangle"></i> Low Stock</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        
        <div class="alert bg-white border-0 shadow-sm mt-2 card-round">
            <div class="d-flex align-items-center">
                <i class="fas fa-info-circle text-maroon fa-2x me-3"></i>
                <p class="mb-0 text-muted"><strong>Note:</strong> Stocks are updated in real-time. Please prioritize critical patients for groups marked as <strong>Low Stock</strong>.</p>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>