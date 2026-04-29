<?php 
// 1. CONFIGURATION
$sys_phone = "+92-343-8897337";
$sys_email = "support@bloodbridge.pk";
$sys_location = "UE Campus, Jauharabad";

// 2. GET CURRENT PAGE FOR ACTIVE STATE
$current_page = basename($_SERVER['PHP_SELF']); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="BloodBridge - Pakistan's digital blood donation network.">
    <title>BloodBridge | Pakistan's Digital Blood Network</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --primary: #DC2626; 
            --primary-dark: #991B1B;
            --dark-bg: #0F172A; 
            --glass: rgba(255, 255, 255, 0.95); 
        }
        body { font-family: 'DM Sans', sans-serif; background: #fff; color: #333; }
        
        /* TICKER STYLING */
        .ticker-wrap { width: 100%; overflow: hidden; background-color: var(--primary-dark); color: white; padding: 10px 0; font-size: 14px; }
        .ticker-move { display: inline-block; white-space: nowrap; padding-right: 100%; animation: ticker 25s linear infinite; }
        @keyframes ticker { 0% { transform: translate3d(0, 0, 0); } 100% { transform: translate3d(-100%, 0, 0); } }
        
        /* NAVBAR STYLING */
        .navbar-custom { position: sticky; top: 0; background: var(--glass); backdrop-filter: blur(15px); z-index: 1000; border-bottom: 1px solid rgba(0,0,0,0.05); }
        
        /* MENU ITEMS: BOLD BLACK */
        .nav-link { 
            color: #000000 !important; 
            font-weight: 800 !important; 
            transition: 0.3s ease; 
            margin: 0 10px; 
            font-size: 15px;
            letter-spacing: 0.5px;
        }

        /* HOVER & ACTIVE STATE: RED */
        .nav-link:hover, 
        .nav-link.active { 
            color: var(--primary) !important; 
        }
         .footer-bg { background-color: var(--dark-bg); color: white; }
        .footer-link { color: rgba(255,255,255,0.6); text-decoration: none; transition: 0.3s; display: inline-block; margin-bottom: 10px; }
        .footer-link:hover { color: white; padding-left: 5px; }
        .footer-text { color: rgba(255,255,255,0.7); }

        .text-gradient { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    </style>
</head>
<body>

    <div class="ticker-wrap" role="alert" aria-live="polite">
        <div class="ticker-move">
            🩸 <strong>DONATE BLOOD, SAVE LIVES!</strong> Current Urgent Need: <strong>O- Negative</strong> at District Hospital. | Report Fraud: <?php echo htmlspecialchars($sys_phone); ?>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-custom py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-danger fs-3" href="index.php"><i class="fas fa-link me-2"></i>BloodBridge</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>" href="about.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'search_results.php') ? 'active' : ''; ?>" href="search_results.php">Find Donors</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php #requests">Live Needs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>" href="contact.php">Contact Us</a>
                    </li>
                </ul>
            </div>
            
            <div class="ms-auto d-flex gap-3 align-items-center">
                <a href="login.php" class="text-dark fw-bold text-decoration-none d-none d-md-block me-2">Portal Login</a>
                <a href="signup.php" class="btn btn-danger rounded-pill px-4 py-2 fw-bold shadow-sm">Become a Donor</a>
            </div>
        </div>
    </nav>
</body>
</html>