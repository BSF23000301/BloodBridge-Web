<?php
session_start();
require_once '../includes/db_connection.php';

// --- DYNAMIC STATS FETCHING ---
$total_donors = 0;
$lives_impacted = 0;
$total_hospitals = 0;

try {
    // 1. Count Real Donors from users table
    $res1 = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'Donor'");
    $total_donors = $res1->fetch_assoc()['count'] ?? 0;

    // 2. Count Approved/Completed Requests as 'Lives Impacted'
    $res2 = $conn->query("SELECT COUNT(*) as count FROM blood_requests WHERE status = 'Approved' OR status = 'Completed'");
    $lives_impacted = $res2->fetch_assoc()['count'] ?? 0;

    // 3. Count Hospitals
    $res3 = $conn->query("SELECT COUNT(*) as count FROM hospitals");
    $total_hospitals = $res3->fetch_assoc()['count'] ?? 0;
} catch (Exception $e) {
    // Error handling (optional)
}

$sys_location = "UE Campus, Jauharabad";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | BloodBridge</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --primary: #DC2626; --primary-dark: #991B1B; }
        body { font-family: 'DM Sans', sans-serif; background: #fff; overflow-x: hidden; }
        h1, h2, h3 { font-family: 'Outfit', sans-serif; }
        
        /* Hero Section */
        .about-hero { 
            background: linear-gradient(135deg, #FEF2F2 0%, #ffffff 100%); 
            padding: 100px 0; 
            position: relative;
        }
        .info-pill { background: #fee2e2; color: var(--primary); padding: 8px 20px; border-radius: 50px; font-weight: bold; margin-bottom: 20px; display: inline-block; }
        
        /* Mission & Vision Cards */
        .feature-card {
            border: none;
            padding: 40px;
            border-radius: 24px;
            background: #fff;
            box-shadow: 0 10px 40px rgba(0,0,0,0.04);
            transition: 0.3s;
            height: 100%;
            border: 1px solid #f3f4f6;
        }
        .feature-card:hover { transform: translateY(-10px); border-color: var(--primary); }
        .icon-box {
            width: 60px; height: 60px;
            background: var(--primary);
            color: white;
            display: flex; align-items: center; justify-content: center;
            border-radius: 15px;
            margin-bottom: 20px;
            font-size: 24px;
        }

        /* Stats Section */
        .stats-section { background: var(--primary); padding: 60px 0; color: white; border-radius: 40px; margin: 50px 20px; }
        .stat-item h2 { font-size: 3rem; font-weight: 800; margin-bottom: 0; }

        /* Story Section */
        .story-img { border-radius: 30px; box-shadow: 20px 20px 0px #fee2e2; }
    </style>
</head>
<body>

    <?php include('../includes/frontend_header.php'); ?>

    <section class="about-hero">
        <div class="container text-center">
            <span class="info-pill">OUR STORY</span>
            <h1 class="display-3 fw-bold">Bridging the Gap Between <br><span class="text-danger">Life and Hope</span></h1>
            <p class="lead text-muted mx-auto mt-4" style="max-width: 700px;">
                BloodBridge is a digital initiative dedicated to automating and streamlining blood donation management in Jauharabad and beyond.
            </p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="feature-card">
                        <div class="icon-box"><i class="fas fa-bullseye"></i></div>
                        <h3 class="fw-bold">Our Mission</h3>
                        <p class="text-muted">To ensure that no life is lost due to the unavailability of blood by creating a real-time, transparent, and accessible platform for donors and hospitals.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="feature-card">
                        <div class="icon-box"><i class="fas fa-eye"></i></div>
                        <h3 class="fw-bold">Our Vision</h3>
                        <p class="text-muted">To become Pakistan's most trusted digital blood network, leveraging technology to foster a culture of voluntary blood donation in every community.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
    <section class="stats-section shadow-lg">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-4 stat-item">
                    <h2><?php echo number_format($total_donors); ?></h2>
                    <p class="mb-0 opacity-75">Registered Donors</p>
                </div>
                
                <div class="col-md-4 stat-item">
                    <h2><?php echo number_format($lives_impacted); ?></h2>
                    <p class="mb-0 opacity-75">Lives Impacted</p>
                </div>
                
                <div class="col-md-4 stat-item">
                    <h2><?php echo number_format($total_hospitals); ?></h2>
                    <p class="mb-0 opacity-75">Partner Hospitals</p>
                </div>
            </div>
        </div>
    </section>
</div>

    <section class="py-5 my-5">
        <div class="container">
            <div class="row align-items: center; g-5">
                <div class="col-lg-6">
    <div class="p-5 text-center position-relative" style="background: #FEF2F2; border-radius: 30px; border: 2px dashed #DC2626;">
        <div class="py-5">
            <i class="fas fa-heartbeat fa-5x text-danger mb-4 animate-pulse"></i>
            <h2 class="fw-bold text-dark">BloodBridge</h2>
            <p class="text-muted">Connecting Donors & Hospitals <br> at UE Jauharabad</p>
        </div>
        
        <i class="fas fa-tint position-absolute text-danger opacity-25" style="top: 20px; left: 30px; font-size: 2rem;"></i>
        <i class="fas fa-plus position-absolute text-danger opacity-25" style="bottom: 40px; right: 40px; font-size: 2.5rem;"></i>
    </div>
</div>

<style>
/* Heartbeat animation for the icon */
.animate-pulse {
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.1); opacity: 0.8; }
    100% { transform: scale(1); opacity: 1; }
}
</style>
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-4">Why We Started <span class="text-danger">BloodBridge</span></h2>
                    <p class="text-muted mb-4">
                        At the University of Education, Jauharabad, we recognized a critical challenge: the lack of a centralized system to connect urgent blood seekers with available donors. Traditional methods were slow and often unreliable.
                    </p>
                    <ul class="list-unstyled">
                        <li class="mb-3"><i class="fas fa-check-circle text-danger me-2"></i> Real-time notification for urgent requests.</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-danger me-2"></i> Secure and verified donor database.</li>
                        <li class="mb-3"><i class="fas fa-check-circle text-danger me-2"></i> Seamless hospital-donor coordination.</li>
                    </ul>
                    <a href="contact.php" class="btn btn-danger btn-lg px-5 rounded-pill mt-3">Contact Us</a>
                </div>
            </div>
        </div>
    </section>

    <?php include('../includes/frontend_footer.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>