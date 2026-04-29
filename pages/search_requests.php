<?php
session_start();
require_once '../includes/db_connection.php';
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$search = $_GET['search'] ?? '';
$bg_filter = $_GET['bg'] ?? '';

// Query building based on filters
$query_str = "SELECT br.*, h.name as hospital_name FROM blood_requests br LEFT JOIN hospitals h ON br.hospital_id = h.id WHERE br.status = 'Pending'";

if($search) { $query_str .= " AND (br.patient_name LIKE '%$search%' OR h.name LIKE '%$search%')"; }
if($bg_filter) { $query_str .= " AND br.blood_group = '$bg_filter'"; }

$query_str .= " ORDER BY br.created_at DESC";
$result = $conn->query($query_str);

include '../includes/donor_header.php';
?>

<div class="container-fluid px-4 px-md-5" style="padding-top: 100px;">
    <div class="page-header mb-4">
        <h3 class="fw-bold text-dark">Search <span class="text-danger">Blood Requests</span></h3>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="GET" class="row g-2">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control rounded-pill border-0 bg-light px-3" placeholder="Search by patient or hospital..." value="<?php echo $search; ?>">
                </div>
                <div class="col-md-3">
                    <select name="bg" class="form-select rounded-pill border-0 bg-light">
                        <option value="">All Blood Groups</option>
                        <?php $bgs = ['A+','A-','B+','B-','O+','O-','AB+','AB-']; 
                        foreach($bgs as $b) { echo "<option ".($bg_filter==$b?'selected':'')." value='$b'>$b</option>"; } ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-danger w-100 rounded-pill fw-bold">Search</button>
                </div>
                <div class="col-md-2">
                    <a href="search_requests.php" class="btn btn-outline-secondary w-100 rounded-pill">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3">
        <?php if($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge bg-danger rounded-pill px-3"><?php echo $row['blood_group']; ?></span>
                            <small class="text-muted"><?php echo date('d M, Y', strtotime($row['created_at'])); ?></small>
                        </div>
                        <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($row['patient_name']); ?></h5>
                        <p class="small text-muted mb-3"><i class="fas fa-hospital me-1"></i> <?php echo htmlspecialchars($row['hospital_name']); ?></p>
                        <a href="view_request.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger w-100 rounded-pill">View Details</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">No requests found matching your criteria.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
 </div>

<?php include '../includes/footer.php'; ?>
       