<?php
session_start();
require_once '../includes/db_connection.php';

// Total Stats for Donations
$total_donors = $conn->query("SELECT COUNT(*) as total FROM donors")->fetch_assoc()['total'];
$eligible_donors = $conn->query("SELECT COUNT(*) as total FROM donors WHERE status='Eligible'")->fetch_assoc()['total'];

// Data for Chart: Donations by Blood Group
$group_query = $conn->query("SELECT blood_group, COUNT(*) as count FROM donors GROUP BY blood_group");
$bg_labels = [];
$bg_counts = [];
while($row = $group_query->fetch_assoc()){
    $bg_labels[] = $row['blood_group'];
    $bg_counts[] = $row['count'];
}

include '../includes/header.php';
?>

<div class="container">
    <div class="page-inner">
        <h3 class="fw-bold mb-4 text-danger"><i class="fas fa-file-medical me-2"></i>Donation Analytics</h3>

        <div class="row">
            <div class="col-md-4">
                <div class="card card-stats card-round shadow-sm">
                    <div class="card-body">
                        <div class="numbers">
                            <p class="card-category">Total Registered Donors</p>
                            <h4 class="card-title text-danger"><?php echo $total_donors; ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-stats card-round shadow-sm">
                    <div class="card-body">
                        <div class="numbers">
                            <p class="card-category">Eligible Donors</p>
                            <h4 class="card-title text-success"><?php echo $eligible_donors; ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-7">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white"><h4 class="card-title fw-bold">Donors by Blood Group</h4></div>
                    <div class="card-body">
                        <canvas id="donationChart" height="250"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white"><h4 class="card-title fw-bold">Donation Insights</h4></div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">Rare Groups: <span class="badge bg-warning">AB-, O-</span></li>
                            <li class="list-group-item d-flex justify-content-between">Most Active City: <span class="fw-bold">Jauharabad</span></li>
                        </ul>
                        <button class="btn btn-danger w-100 mt-4" onclick="window.print()"><i class="fas fa-download me-2"></i>Export PDF</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById('donationChart'), {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($bg_labels); ?>,
            datasets: [{
                data: <?php echo json_encode($bg_counts); ?>,
                backgroundColor: ['#f3545d', '#fdaf4b', '#1d7af3', '#59d05d', '#177dff', '#716aca', '#212529', '#ffc107']
            }]
        }
    });
</script>
<?php include '../includes/footer.php'; ?>