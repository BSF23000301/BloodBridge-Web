<?php
session_start();
require_once '../includes/db_connection.php';

// Fetch Stock Data
$stock = $conn->query("SELECT * FROM blood_inventory");
$inv_labels = [];
$inv_units = [];
$low_stock_alerts = [];

while($row = $stock->fetch_assoc()){
    $inv_labels[] = $row['blood_group'];
    $inv_units[] = $row['total_units'];
    if($row['total_units'] < 10) {
        $low_stock_alerts[] = $row['blood_group'];
    }
}

include '../includes/header.php';
?>

<div class="container">
    <div class="page-inner">
        <h3 class="fw-bold mb-4 text-primary"><i class="fas fa-boxes me-2"></i>Inventory & Stock Reports</h3>

        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h4 class="card-title fw-bold">Live Stock Comparison</h4>
                        <?php if(!empty($low_stock_alerts)): ?>
                            <span class="badge bg-danger animate-pulse">Critical: <?php echo implode(', ', $low_stock_alerts); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <canvas id="inventoryBarChart" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <table class="table table-bordered table-head-bg-primary text-center">
                            <thead>
                                <tr>
                                    <th>Blood Group</th>
                                    <th>Current Units</th>
                                    <th>Status</th>
                                    <th>Action Required</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $stock->data_seek(0);
                                while($r = $stock->fetch_assoc()): ?>
                                <tr>
                                    <td class="fw-bold"><?php echo $r['blood_group']; ?></td>
                                    <td><?php echo $r['total_units']; ?> Units</td>
                                    <td>
                                        <?php 
                                        $u = $r['total_units'];
                                        if($u == 0) echo '<span class="text-danger fw-bold">Out of Stock</span>';
                                        elseif($u < 10) echo '<span class="text-warning">Low</span>';
                                        else echo '<span class="text-success">Sufficient</span>';
                                        ?>
                                    </td>
                                    <td>
                                        <?php if($u < 10) echo '<a href="organize_camp.php" class="btn btn-xs btn-danger">Schedule Camp</a>'; else echo '-'; ?>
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
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById('inventoryBarChart'), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($inv_labels); ?>,
            datasets: [{
                label: 'Available Units',
                data: <?php echo json_encode($inv_units); ?>,
                backgroundColor: 'rgba(29, 122, 243, 0.6)',
                borderColor: '#1d7af3',
                borderWidth: 2
            }]
        },
        options: {
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
<?php include '../includes/footer.php'; ?>