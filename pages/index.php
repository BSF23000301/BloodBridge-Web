<?php
// 1. SESSION & CSRF PROTECTION
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// 2. DATABASE CONNECTION CHECK
require_once '../includes/db_connection.php';

if (!isset($conn) || $conn->connect_error) {
    error_log("DB Connection Failed: " . ($conn->connect_error ?? 'Unknown error'));
    die("<div style='text-align:center; padding:50px; font-family:sans-serif;'><h3>System Maintenance</h3><p>We are currently upgrading our servers. Please check back in a few minutes.</p></div>");
}

// 3. CONFIGURATION
$sys_phone = "+92-343-8897337";
$sys_email = "support@bloodbridge.pk";

$stats = ['donors' => 0, 'saved' => 0, 'hospitals' => 0];
$live_requests = false; 

try {
    // 4. STATS QUERIES
    $stats['donors'] = $conn->query("SELECT COUNT(id) FROM users WHERE role = 'Donor'")->fetch_row()[0] ?? 0;
    $stats['saved'] = $conn->query("SELECT COUNT(id) FROM blood_requests WHERE status = 'Approved'")->fetch_row()[0] ?? 0;
    $stats['hospitals'] = $conn->query("SELECT COUNT(id) FROM users WHERE role = 'Hospital'")->fetch_row()[0] ?? 0;
// 5. FETCH PENDING REQUESTS (Final Fixed Version)
    // Final Fixed Query for your specific database structure
    $query = "SELECT r.patient_name, r.blood_group, h.name AS hospital_name 
              FROM blood_requests r 
              JOIN hospitals h ON r.hospital_id = h.id 
              WHERE r.status = 'Pending' 
              ORDER BY r.request_date DESC LIMIT 8";
              
    $live_requests = $conn->query($query);

    if (!$live_requests) {
        $debug_message = "Query Error: " . $conn->error;
    } elseif ($live_requests->num_rows == 0) {
        $debug_message = "Database mein 'Pending' status wali koi request nahi mili.";
    }

} catch (Exception $e) {
    $debug_message = "System Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BloodBridge | Save a Life Today</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --primary-red: #e63946; 
            --dark-blue: #1d3557;
            --light-bg: #f8f9fa;
        }
        body { font-family: 'Poppins', sans-serif; overflow-x: hidden; }
        
        /* Sections Styling */
        .section-padding { padding: 80px 0; }
        .bg-dark-custom { background-color: var(--dark-blue); color: white; }
        .text-red { color: var(--primary-red); }
        
        /* Hero Section */
        .hero-section { 
            background: linear-gradient(rgba(255,255,255,0.9), rgba(255,255,255,0.9)), url('https://img.freepik.com/free-vector/abstract-medical-wallpaper-design_53876-61661.jpg');
            background-size: cover;
            padding: 100px 0;
        }

        /* Search Bar */
        .search-box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }

        /* Card Hover Effects */
        .feature-card {
            padding: 30px;
            border-radius: 15px;
            background: white;
            transition: 0.3s;
            border-bottom: 4px solid transparent;
            height: 100%;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            border-bottom: 4px solid var(--primary-red);
            box-shadow: 0 15px 30px rgba(0,0,0,0.05);
        }

        /* Step Circle */
        .step-number {
            width: 60px;
            height: 60px;
            background: var(--primary-red);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            margin: 0 auto 20px;
        }

        /* Testimonial Card */
        .testi-card {
            background: rgba(255,255,255,0.05);
            padding: 30px;
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.1);
        }
    </style>
</head>
<body>

<?php include('../includes/frontend_header.php'); ?>

    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Your One Drop Can Be <span class="text-red">Someone's Last Hope</span></h1>
            <p class="lead text-muted mb-5">Pakistan's most trusted digital blood connection network.</p>
        </div>
    </section>

    <div class="container">
        <div class="search-box">
            <form action="search_results.php" method="GET" class="row g-3 align-items-end">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div class="col-md-5">
                    <label class="form-label fw-bold">Blood Group Needed</label>
                    <select name="blood_group" class="form-select form-select-lg" required>
                        <option value="">Select Group...</option>
                        <option value="A+">A+</option><option value="A-">A-</option>
                        <option value="B+">B+</option><option value="B-">B-</option>
                        <option value="O+">O+</option><option value="O-">O-</option>
                        <option value="AB+">AB+</option><option value="AB-">AB-</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-bold">Your City</label>
                    <select name="city" class="form-select form-select-lg" required>
                        <option value="">Select City...</option>
                        <option value="Jauharabad">Jauharabad</option>
                        <option value="Sargodha">Sargodha</option>
                        <option value="Lahore">Lahore</option>
                        <option value="Islamabad">Islamabad</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-danger btn-lg w-100 py-3 fw-bold">SEARCH</button>
                </div>
            </form>
        </div>
    </div>

    <section class="section-padding bg-dark-custom text-center">
        <div class="container">
            <h2 class="fw-bold mb-5">How It Works</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="step-number">1</div>
                    <h4>Register</h4>
                    <p class="text-white-50">Join as a donor by providing your blood group and location.</p>
                </div>
                <div class="col-md-4">
                    <div class="step-number">2</div>
                    <h4>Get Notified</h4>
                    <p class="text-white-50">Receive an SMS or alert when someone nearby needs your help.</p>
                </div>
                <div class="col-md-4">
                    <div class="step-number">3</div>
                    <h4>Save a Life</h4>
                    <p class="text-white-50">Visit the hospital, donate blood, and become a real-life hero.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold">Urgent Blood <span class="text-red">Requests</span></h2>
                <input type="text" id="tableSearch" class="form-control w-25" placeholder="Filter City/Group...">
            </div>
            <div class="table-responsive shadow rounded">
                <table class="table table-hover align-middle mb-0" id="requestsTable">
                    <thead class="table-danger">
                        <tr>
                            <th>Patient Name</th>
                            <th>Group</th>
                            <th>Hospital</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    
                       <tbody>
                        <?php if($live_requests && $live_requests->num_rows > 0): ?>
                            <?php while($req = $live_requests->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold"><?php echo htmlspecialchars($req['patient_name']); ?></td>
                                <td>
                                    <span class="badge bg-danger fs-6">
                                        <?php echo htmlspecialchars($req['blood_group']); ?>
                                    </span>
                                </td>
                                <td>
                                    <i class="fas fa-hospital me-2"></i>
                                    <?php echo htmlspecialchars($req['hospital_name']); ?>
                                </td>
                                <td>
                                    <a href="login.php" class="btn btn-sm btn-outline-danger px-4 rounded-pill">Help Now</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    No urgent requests found at the moment.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section class="section-padding bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center">
                    <img src="https://eblood.com.pk/wp-content/themes/eblood-app-website-theme/img/app-guide.jpeg" class="img-fluid rounded shadow" alt="Guide">
                </div>
                <div class="col-md-6">
                    <h2 class="fw-bold mb-4">Can You Donate?</h2>
                    <ul class="list-group list-group-flush bg-transparent">
                        <li class="list-group-item bg-transparent border-0"><i class="fas fa-check-circle text-success me-2"></i> Age must be between 18 - 65</li>
                        <li class="list-group-item bg-transparent border-0"><i class="fas fa-check-circle text-success me-2"></i> Weight should be 50kg or above</li>
                        <li class="list-group-item bg-transparent border-0"><i class="fas fa-check-circle text-success me-2"></i> No major surgery in last 6 months</li>
                        <li class="list-group-item bg-transparent border-0"><i class="fas fa-check-circle text-success me-2"></i> Minimum 3 months gap from last donation</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-dark-custom">
        <div class="container text-center">
            <h2 class="fw-bold mb-5">What People Say</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="testi-card text-start">
                        <p class="fst-italic">"BloodBridge help me find O negative blood in just 30 minutes for my sister's surgery. Truly a blessing!"</p>
                        <h6 class="mb-0 text-red">- Ali Khan, Lahore</h6>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="testi-card text-start">
                        <p class="fst-italic">"I have donated blood twice through this app. The process is so simple and rewarding."</p>
                        <h6 class="mb-0 text-red">- Sara Ahmed, Jauharabad</h6>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-danger text-white text-center">
        <div class="container">
            <div class="row">
                <div class="col-md-4"><h3><?php echo $stats['donors']; ?>+</h3><p>Registered Donors</p></div>
                <div class="col-md-4"><h3><?php echo $stats['saved']; ?>+</h3><p>Lives Saved</p></div>
                <div class="col-md-4"><h3><?php echo $stats['hospitals']; ?>+</h3><p>Partner Hospitals</p></div>
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="container" style="max-width: 800px;">
            <h2 class="text-center fw-bold mb-5">Common Questions</h2>
            <div class="accordion" id="faq">
                <div class="accordion-item">
                    <h2 class="accordion-header"><button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#q1">Is my data safe?</button></h2>
                    <div id="q1" class="accordion-collapse collapse show" data-bs-parent="#faq">
                        <div class="accordion-body">Yes, we never share your phone number publicly. It's only shown after your approval.</div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header"><button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#q2">How often can I donate?</button></h2>
                    <div id="q2" class="accordion-collapse collapse" data-bs-parent="#faq">
                        <div class="accordion-body">A healthy person can donate blood every 3 months (90 days).</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="bg-light py-5 text-center">
        <h3 class="fw-bold mb-3">Ready to save a life?</h3>
        <a href="signup.php" class="btn btn-danger btn-lg px-5 rounded-pill">Join Us Now</a>
    </div>

<?php include('../includes/frontend_footer.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Live Filter for Table
        document.getElementById('tableSearch').addEventListener('keyup', function() {
            let val = this.value.toLowerCase();
            let rows = document.querySelectorAll("#requestsTable tbody tr");
            rows.forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(val) ? "" : "none";
            });
        });
    </script>
</body>
</html>