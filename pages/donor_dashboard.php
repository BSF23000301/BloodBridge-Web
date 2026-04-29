<?php
// 1. SESSION & SECURITY
session_start();
date_default_timezone_set('Asia/Karachi');

if(!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

require_once '../includes/db_connection.php';
$user_id = $_SESSION['user_id'];

// 2. FETCH DONOR DATA
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ? AND role = 2");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$donor = $stmt->get_result()->fetch_assoc();

if (!$donor) { session_destroy(); header("Location: login.php"); exit(); }

$bg = $donor['blood_group'];

// 3. ELIGIBILITY LOGIC (90 Days Rule)
$eligible = true;
$days_to_go = 0;
if (!empty($donor['last_donation_date'])) {
    $last_date = new DateTime($donor['last_donation_date']);
    $today = new DateTime();
    if ($last_date < $today) {
        $interval = $today->diff($last_date);
        $diff = $interval->days;
        if ($diff < 90) {
            $eligible = false;
            $days_to_go = 90 - $diff;
        }
    }
}

// 4. SMART MATCHING REQUESTS (Universal Donor O- logic)
// 4. SMART MATCHING REQUESTS (With Table Join)
$req_query = ($bg === 'O-') ? 
    "SELECT br.*, h.name AS hospital_name 
     FROM blood_requests br 
     JOIN hospitals h ON br.hospital_id = h.id 
     WHERE br.status = 'Pending' 
     ORDER BY br.created_at DESC LIMIT 5" : 
    "SELECT br.*, h.name AS hospital_name 
     FROM blood_requests br 
     JOIN hospitals h ON br.hospital_id = h.id 
     WHERE br.blood_group = ? AND br.status = 'Pending' 
     ORDER BY br.created_at DESC LIMIT 5";

$req_stmt = $conn->prepare($req_query);
if ($bg !== 'O-') { 
    $req_stmt->bind_param("s", $bg); 
}
$req_stmt->execute();
$requests = $req_stmt->get_result();

// 5. FETCH IMPACT STATS (Using your specific column: units)
$count_stmt = $conn->prepare("SELECT SUM(units) as total_units, COUNT(*) as donation_count FROM donations WHERE donor_id = ?");
$count_stmt->bind_param("i", $user_id);
$count_stmt->execute();
$impact_data = $count_stmt->get_result()->fetch_assoc();

$total_units = $impact_data['total_units'] ?? 0;
$lives_saved = $total_units * 3; // Standard medical estimation
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Dashboard | BloodBridge</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --primary: #DC2626; --dark: #0F172A; --light: #F8FAFC; }
        body { font-family: 'DM Sans', sans-serif; background-color: var(--light); color: var(--dark); }
        .font-outfit { font-family: 'Outfit', sans-serif; }
        
        .glass-card { background: white; border-radius: 24px; border: none; transition: 0.3s; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .glass-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        
        .action-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 15px; font-size: 20px; }
        .icon-red { background: #FEE2E2; color: #DC2626; }
        .icon-blue { background: #E0F2FE; color: #0EA5E9; }
        .icon-green { background: #DCFCE7; color: #16A34A; }
        
        .blood-badge-large { width: 65px; height: 65px; background: var(--primary); color: white; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 22px; box-shadow: 0 8px 20px rgba(220, 38, 38, 0.3); }
        .btn-log { background: var(--primary); color: white; border-radius: 12px; border: none; font-weight: 600; padding: 10px 20px; }
    </style>
</head>
<body>

    <?php include '../includes/donor_header.php'; ?>

    <div class="container-fluid px-4 px-md-5 py-4 ">
    
        <div class="row align-items-center mb-5 mt-3 pt-5">
            <div class="col-md-8">
                <h1 class="font-outfit fw-bold mb-1">Assalam-o-Alaikum, <?php echo explode(' ', htmlspecialchars($donor['name']))[0]; ?>! 🩸</h1>
                <p class="text-muted">You have donated <span class="text-danger fw-bold"><?php echo $total_units; ?> Units</span> and potentially saved <span class="text-danger fw-bold"><?php echo $lives_saved; ?> lives</span>.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="d-inline-flex align-items-center bg-white p-3 rounded-4 shadow-sm border">
                    <div class="blood-badge-large me-3"><?php echo $bg; ?></div>
                    <div class="text-start">
                        <small class="text-muted d-block">Donor Status</small>
                        <span class="fw-bold text-success"><i class="fas fa-check-circle me-1"></i> Verified</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card glass-card p-4 h-100 border-top border-danger border-4">
                    <h5 class="fw-bold mb-4 font-outfit">Can I Donate?</h5>
                    <div class="text-center py-2">
                        <?php if($eligible): ?>
                            <div class="action-icon icon-green mx-auto mb-3" style="width: 80px; height: 80px; font-size: 35px;">
                                <i class="fas fa-heartbeat"></i>
                            </div>
                            <h4 class="fw-bold text-success">Yes, You Can!</h4>
                            <p class="text-muted small">You have completed your 90-day recovery period.</p>
                            <a href="search_requests.php" class="btn btn-log w-100 mt-2">View Urgent Cases</a>
                        <?php else: ?>
                            <div class="action-icon icon-red mx-auto mb-3" style="width: 80px; height: 80px; font-size: 35px;">
                                <i class="fas fa-clock"></i>
                            </div>
                            <h4 class="fw-bold text-danger">Wait for <?php echo $days_to_go; ?> Days</h4>
                            <p class="text-muted small">Your body needs time to regenerate red blood cells.</p>
                            <div class="progress rounded-pill mt-4" style="height: 10px; background: #eee;">
                                <div class="progress-bar bg-danger" style="width: <?php echo (100 - (($days_to_go/90)*100)); ?>%"></div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="row g-4">
                    <div class="col-md-4">
                        <a href="my_donations.php" class="text-decoration-none">
                            <div class="card glass-card p-4 text-center border-0">
                                <div class="action-icon icon-blue mx-auto"><i class="fas fa-notes-medical"></i></div>
                                <h6 class="fw-bold text-dark mb-1">History</h6>
                                <small class="text-muted">View past deeds</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="my_donor_card.php" class="text-decoration-none">
                            <div class="card glass-card p-4 text-center border-0">
                                <div class="action-icon icon-red mx-auto"><i class="fas fa-id-badge"></i></div>
                                <h6 class="fw-bold text-dark mb-1">Donor ID</h6>
                                <small class="text-muted">Digital Identity</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="update_profile.php" class="text-decoration-none">
                            <div class="card glass-card p-4 text-center border-0">
                                <div class="action-icon icon-green mx-auto"><i class="fas fa-user-edit"></i></div>
                                <h6 class="fw-bold text-dark mb-1">Profile</h6>
                                <small class="text-muted">Update info</small>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="card glass-card p-4 mt-4 bg-dark text-white">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <h5 class="fw-bold mb-1 font-outfit text-white">Log Your Recent Donation</h5>
                            <p class="text-light small opacity-75 mb-0">Help us keep your health timer accurate.</p>
                        </div>
                        <div class="col-md-5 text-md-end mt-3 mt-md-0">
                            <button class="btn btn-outline-light btn-sm rounded-pill px-4" data-bs-toggle="collapse" data-bs-target="#logDonation">
                                <i class="fas fa-plus me-2"></i> Log Now
                            </button>
                        </div>
                    </div>
                    
                    <div class="collapse mt-4" id="logDonation">
                        <form action="log_donation.php" method="POST" class="row g-3">
                            <div class="col-md-5">
                                <label class="small opacity-75">Donation Date</label>
                                <input type="date" name="donation_date" class="form-control border-0 bg-light rounded-3" required>
                            </div>
                            <div class="col-md-4">
                                <label class="small opacity-75">Units Donated</label>
                                <input type="number" name="units" class="form-control border-0 bg-light rounded-3" value="1" min="1" max="2">
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" name="log_it" class="btn btn-danger w-100 rounded-3 py-2 fw-bold">Update Stats</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5 mb-5">
            <div class="col-12">
                <div class="card glass-card p-4 border-0">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h5 class="fw-bold font-outfit mb-0">Emergency Requests For <?php echo $bg; ?></h5>
                            <small class="text-muted">Matching patients who need your help right now.</small>
                        </div>
                        <a href="search_requests.php" class="btn btn-sm btn-light border rounded-pill px-3">View All</a>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="text-muted small">
                                    <th>Patient Details</th>
                                    <th>Hospital / Location</th>
                                    <th>Units Needed</th>
                                    <th>Post Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($requests->num_rows > 0): ?>
                                    <?php while($row = $requests->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold"><?php echo htmlspecialchars($row['patient_name']); ?></div>
                                            <span class="badge bg-danger-subtle text-danger" style="font-size: 10px;"><?php echo $row['blood_group']; ?> Required</span>
                                        </td>
                                        <td>
                                            <div class="small"><i class="fas fa-hospital text-muted me-1"></i> <?php echo htmlspecialchars($row['hospital_name']); ?></div>
                                        </td>
                                        <td><span class="fw-bold"><?php echo $row['units_required']; ?></span> Units</td>
                                        <td class="small"><?php echo date('d M, Y', strtotime($row['created_at'])); ?></td>
                                        <td>
                                            <a href="view_request.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm rounded-pill px-3">
                                                Help Patient
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <div class="text-muted mb-2"><i class="fas fa-info-circle fa-2x"></i></div>
                                            <p class="mb-0">No urgent requests matching your blood group at the moment.</p>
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

    <?php include '../includes/footer.php'; ?>
    
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> -->
</body>
</html>