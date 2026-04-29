<?php
session_start();
// Security: Only Donors (Role 2) can see this
// if(!isset($_SESSION['role']) || $_SESSION['role'] != 2) { 
//     header("Location: login.php"); 
//     exit(); 
// }

require_once '../includes/db_connection.php';
$donor_id = $_SESSION['user_id'];

// Fetch the donor's name and blood group for the header
$stmt = $conn->prepare("SELECT name, blood_group FROM donors WHERE id = ?");
$stmt->bind_param("i", $donor_id);
$stmt->execute();
$donor_info = $stmt->get_result()->fetch_assoc();

// Fetch donation records (Assuming you have a 'donations' table)
// If you don't have this table yet, I will provide the SQL below
$query = $conn->prepare("SELECT * FROM donations WHERE donor_id = ? ORDER BY donation_date DESC");
$query->bind_param("i", $donor_id);
$query->execute();
$history = $query->get_result();

include '../includes/donor_header.php';
?>

<div class="container">
    <div class="page-inner">
        <div class="page-header d-flex justify-content-between align-items-center">
            <h3 class="fw-bold mb-3"><i class="fas fa-history text-danger me-2"></i>My Donation Journey</h3>
            <span class="badge bg-danger px-3 py-2">Total Donations: <?php echo $history->num_rows; ?></span>
        </div>

        <div class="row">
            <div class="col-md-12">
                <?php if($history->num_rows > 0): ?>
                    <div class="card shadow-sm border-0 card-round">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Date</th>
                                            <th>Location / Hospital</th>
                                            <th>Units Donated</th>
                                            <th>Status</th>
                                            <th>Certificate</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row = $history->fetch_assoc()): ?>
                                            <tr>
                                                <td class="fw-bold"><?php echo date('d M, Y', strtotime($row['donation_date'])); ?></td>
                                                <td><?php echo htmlspecialchars($row['location']); ?></td>
                                                <td><span class="badge badge-count"><?php echo $row['units']; ?> Unit</span></td>
                                                <td>
                                                    <span class="badge bg-success">Successful</span>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-danger rounded-pill">
                                                        <i class="fas fa-download me-1"></i> Get E-Cert
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="card shadow-sm border-0 p-5 text-center card-round">
                        <div class="mb-4">
                            <i class="fas fa-heart-broken fa-4x text-muted op-3"></i>
                        </div>
                        <h4 class="fw-bold">No Donations Yet</h4>
                        <p class="text-muted">Your donation history is empty. Schedule your first donation today to start saving lives!</p>
                        <a href="upcoming_camps.php" class="btn btn-danger btn-round px-4 mt-2">Find a Blood Camp</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card bg-danger-gradient text-white border-0 card-round shadow">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="fw-bold mb-1">Your Contribution Matters</h4>
                            <p class="mb-0 op-8">Every single donation can save up to 3 lives. You are a local hero!</p>
                        </div>
                        <div class="fs-1 op-5">
                            <i class="fas fa-award"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>