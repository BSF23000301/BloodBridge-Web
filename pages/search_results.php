<?php
// 1. SESSION START
session_start();

// 2. DATABASE CONNECTION
require_once '../includes/db_connection.php'; 

// 3. SEARCH LOGIC
$blood_group = $_GET['blood_group'] ?? '';
$city = $_GET['city'] ?? '';

// Prepared Statement Logic (Enhanced for security)
if ($blood_group != '' && $city != '') {
    $stmt = $conn->prepare("SELECT name, phone, address, blood_group, created_at FROM users WHERE role = 2 AND blood_group = ? AND address LIKE ? ORDER BY id DESC");
    $city_param = "%" . $city . "%";
    $stmt->bind_param("ss", $blood_group, $city_param);
} elseif ($blood_group != '') {
    $stmt = $conn->prepare("SELECT name, phone, address, blood_group, created_at FROM users WHERE role = 2 AND blood_group = ? ORDER BY id DESC");
    $stmt->bind_param("s", $blood_group);
} elseif ($city != '') {
    $stmt = $conn->prepare("SELECT name, phone, address, blood_group, created_at FROM users WHERE role = 2 AND address LIKE ? ORDER BY id DESC");
    $city_param = "%" . $city . "%";
    $stmt->bind_param("s", $city_param);
} else {
    $stmt = $conn->prepare("SELECT name, phone, address, blood_group, created_at FROM users WHERE role = 2 ORDER BY id DESC LIMIT 50");
}

$stmt->execute();
$results = $stmt->get_result();

// Dynamic Heading Logic
$heading = "Registered Donors";
if($blood_group || $city) {
    $heading = "Results for <span class='text-danger'>".($blood_group ?: 'Any')."</span> in <span class='text-danger'>".($city ?: 'All Cities')."</span>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Donors | BloodBridge</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --primary: #DC2626; --primary-dark: #991B1B; --dark: #0F172A; --soft-bg: #F8FAFC; }
        body { font-family: 'DM Sans', sans-serif; background-color: var(--soft-bg); color: var(--dark); overflow-x: hidden; }
        h1, h2, h3, h4 { font-family: 'Outfit', sans-serif; }

        /* Premium Search Banner */
        .search-banner { 
            background: linear-gradient(rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.9)), 
                        url('https://img.freepik.com/free-vector/abstract-red-white-medical-background_1017-31654.jpg');
            background-size: cover; background-position: center;
            padding: 80px 0; border-bottom: 5px solid var(--primary); 
        }
        
        .search-container { 
            background: rgba(255, 255, 255, 0.1); 
            backdrop-filter: blur(10px);
            border-radius: 24px; padding: 20px; 
            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
        }

        .search-input-group { background: white; border-radius: 15px; padding: 5px 15px; display: flex; align-items: center; }
        
        /* Donor Card Styling */
        .donor-card { 
            border: none; border-radius: 28px; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
            background: white; position: relative; margin-top: 40px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.02);
        }
        .donor-card:hover { transform: translateY(-12px); box-shadow: 0 25px 50px rgba(0,0,0,0.08); }
        
        .blood-badge { 
            width: 80px; height: 80px; margin: -55px auto 15px;
            display: flex; align-items: center; justify-content: center; 
            font-size: 26px; font-weight: 800; border-radius: 22px; 
            background: var(--primary); color: white; 
            box-shadow: 0 15px 30px rgba(220, 38, 38, 0.3);
            border: 4px solid white;
        }

        .btn-whatsapp { background-color: #25D366; color: white; border: none; transition: 0.3s; }
        .btn-whatsapp:hover { background-color: #128C7E; color: white; transform: scale(1.05); }
        
        .btn-call { background-color: var(--primary); color: white; border: none; transition: 0.3s; }
        .btn-call:hover { background-color: var(--primary-dark); color: white; transform: scale(1.05); }

        .verified-icon { color: #0EA5E9; font-size: 16px; margin-left: 5px; }
        
        /* Skeleton/Empty State */
        .empty-state { padding: 100px 0; }
        .empty-icon { font-size: 80px; color: #E2E8F0; margin-bottom: 20px; }

        .login-overlay {
            background: #F1F5F9; border-radius: 15px; padding: 20px; text-align: center;
        }
    </style>
</head>
<body>

    <?php include('../includes/frontend_header.php'); ?>

    <div class="search-banner">
        <div class="container">
            <div class="text-center mb-4">
                <h1 class="text-white fw-bold">Find a Life-Saving <span class="text-danger">Hero</span></h1>
                <p class="text-white-50">Search from thousands of verified blood donors across Pakistan</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <form action="search_results.php" method="GET" class="search-container">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="search-input-group">
                                    <i class="fas fa-droplet text-danger me-2"></i>
                                    <select name="blood_group" class="form-select border-0 fw-bold shadow-none">
                                        <option value="">Any Blood Group</option>
                                        <?php 
                                        $groups = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];
                                        foreach($groups as $g) {
                                            echo "<option value='$g' ".($blood_group==$g ? 'selected' : '').">$g</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="search-input-group">
                                    <i class="fas fa-location-dot text-danger me-2"></i>
                                    <input type="text" name="city" class="form-control border-0 fw-bold shadow-none" placeholder="Enter City (e.g. Lahore)" value="<?php echo htmlspecialchars($city); ?>">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-danger w-100 py-3 rounded-3 fw-bold shadow">
                                    <i class="fas fa-search me-2"></i> Find Now
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-5 min-vh-100">
        <div class="row mb-5 align-items-center">
            <div class="col-md-7">
                <h2 class="fw-800 mb-1"><?php echo $heading; ?></h2>
                <p class="text-muted mb-0"><i class="fas fa-circle-check text-success"></i> All donors are verified through our 2-step process.</p>
            </div>
            <div class="col-md-5 text-md-end mt-3 mt-md-0">
                <div class="d-inline-flex align-items-center bg-white border px-4 py-2 rounded-pill shadow-sm">
                    <div class="spinner-grow spinner-grow-sm text-danger me-2" role="status"></div>
                    <span class="text-dark fw-bold"><?php echo $results->num_rows; ?> Heroes Available</span>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <?php if($results->num_rows > 0): ?>
                <?php while($donor = $results->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="card donor-card h-100 p-3">
                        <div class="card-body text-center">
                            <div class="blood-badge">
                                <?php echo htmlspecialchars($donor['blood_group']); ?>
                            </div>
                            <h5 class="fw-bold mb-1">
                                <?php echo htmlspecialchars($donor['name']); ?>
                                <i class="fas fa-check-circle verified-icon" title="Verified Donor"></i>
                            </h5>
                            <p class="text-muted small mb-4">
                                <i class="fas fa-map-marker-alt text-danger me-1"></i> 
                                <?php echo htmlspecialchars($donor['address']); ?>
                            </p>
                            
                            <hr class="my-4 opacity-25">

                            <div class="d-grid gap-2">
                                <?php if(isset($_SESSION['user_id'])): ?>
                                    <a href="tel:<?php echo $donor['phone']; ?>" class="btn btn-call py-2 fw-bold rounded-3">
                                        <i class="fas fa-phone-alt me-2"></i> Call Now
                                    </a>
                                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $donor['phone']); ?>" target="_blank" class="btn btn-whatsapp py-2 fw-bold rounded-3">
                                        <i class="fab fa-whatsapp me-2"></i> WhatsApp
                                    </a>
                                <?php else: ?>
                                    <div class="login-overlay">
                                        <p class="small fw-bold mb-2 text-muted">Contact Info Locked</p>
                                        <a href="login.php" class="btn btn-dark btn-sm w-100 rounded-pill">
                                            <i class="fas fa-lock me-2"></i> Login to View
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 empty-state text-center">
                    <div class="empty-icon"><i class="fas fa-heart-crack"></i></div>
                    <h2 class="fw-bold">No Heroes Found</h2>
                    <p class="text-muted mb-4 mx-auto" style="max-width: 400px;">Humein is city ya blood group ke liye filhaal koi donor nahi mila. Aap broad search try kar sakte hain.</p>
                    <a href="search_results.php" class="btn btn-danger px-5 py-3 rounded-pill fw-bold">
                        View All Registered Donors
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php include('../includes/frontend_footer.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>