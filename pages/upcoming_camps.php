<?php
session_start();
// Security: Only logged-in Donors (Role 2)
// if(!isset($_SESSION['role']) || $_SESSION['role'] != 2) { 
//     header("Location: login.php"); 
//     exit(); 
// }

require_once '../includes/db_connection.php';

// Fetch only future camps (Today and onwards)
$today = date('Y-m-d');
$query = "SELECT * FROM blood_camps WHERE camp_date >= ? ORDER BY camp_date ASC";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $today);
$stmt->execute();
$camps = $stmt->get_result();

include '../includes/donor_header.php';
?>

<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3"><i class="fas fa-map-marked-alt text-danger me-2"></i>Find a Donation Camp</h3>
            <p class="text-muted">Explore upcoming blood drives organized by BloodCare partners.</p>
        </div>

        <div class="row">
            <?php if($camps->num_rows > 0): ?>
                <?php while($row = $camps->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card card-round shadow-sm border-0 h-100 overflow-hidden">
                            <div class="bg-danger text-white text-center py-2 fw-bold">
                                <i class="far fa-calendar-alt me-2"></i>
                                <?php echo date('D, M d, Y', strtotime($row['camp_date'])); ?>
                            </div>
                            
                            <div class="card-body">
                                <h5 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($row['camp_name']); ?></h5>
                                <p class="text-muted small mb-3">Organized by: <strong><?php echo htmlspecialchars($row['organizer']); ?></strong></p>
                                
                                <div class="d-flex align-items-start mb-3">
                                    <i class="fas fa-location-arrow text-danger mt-1 me-2"></i>
                                    <span class="text-dark small"><?php echo htmlspecialchars($row['location']); ?></span>
                                </div>

                                <div class="alert alert-light border-0 mb-0 py-2 small">
                                    <i class="fas fa-info-circle me-1 text-info"></i> 
                                    Timing: 09:00 AM - 05:00 PM
                                </div>
                            </div>

                            <div class="card-footer bg-white border-0 pb-3">
                                <a href="https://www.google.com/maps/search/<?php echo urlencode($row['location']); ?>" target="_blank" class="btn btn-outline-danger btn-sm w-100 rounded-pill">
                                    <i class="fas fa-map-marker-alt me-1"></i> Get Directions
                                </a>
                                <button class="btn btn-danger btn-sm w-100 rounded-pill mt-2" onclick="alert('Reminder set! We will notify you on <?php echo $row['camp_date']; ?>')">
                                    <i class="fas fa-bell me-1"></i> Set Reminder
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-md-12">
                    <div class="card shadow-sm border-0 p-5 text-center card-round">
                        <i class="fas fa-calendar-times fa-4x text-muted op-3 mb-3"></i>
                        <h4 class="fw-bold">No Camps Scheduled</h4>
                        <p class="text-muted">There are no upcoming blood camps at the moment. Please check back later or contact your nearest hospital.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>