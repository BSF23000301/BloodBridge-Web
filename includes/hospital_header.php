<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/auth.php';
// Role check to ensure only hospitals access this
if (normalize_session_role($_SESSION['role'] ?? '') !== 'Hospital') {
    header("Location: ../pages/login.php");
    exit();
}
$hospital_name = isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : 'Hospital';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Hospital Portal - BloodCare System</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="../assets/img/kaiadmin/favicon.ico" type="image/x-icon" />

    <script src="../assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ["../assets/css/fonts.min.css"],
            },
            active: function () { sessionStorage.fonts = true; },
        });
    </script>

    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/css/plugins.min.css" />
    <link rel="stylesheet" href="../assets/css/kaiadmin.min.css" />
    
    <style>
        :root { --blood-maroon: #8A0303; }
        .sidebar[data-background-color="dark"] .nav-item.active > a { background: var(--blood-maroon) !important; }
        .text-maroon { color: var(--blood-maroon) !important; }
        .bg-maroon { background-color: var(--blood-maroon) !important; }
        .btn-maroon { background: var(--blood-maroon) !important; color: white !important; border-radius: 8px; }
        .nav-item.active p, .nav-item.active i { color: #fff !important; }
        
        /* Smooth Sidebar Hover */
        .sidebar .nav-item a:hover { background: rgba(138, 3, 3, 0.1) !important; }
        .navbar-header { background: #ffffff !important; box-shadow: 0 2px 10px rgba(0,0,0,0.05) !important; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="sidebar" data-background-color="dark">
            <div class="sidebar-logo">
                <div class="logo-header" data-background-color="dark">
                    <a href="hospital_dashboard.php" class="logo text-white fw-bold text-decoration-none" style="font-size: 19px; letter-spacing: 1px;">
                        <span class="text-maroon"><i class="fas fa-drop"></i> Blood</span>Care
                    </a>
                    <div class="nav-toggle">
                        <button class="btn btn-toggle toggle-sidebar"><i class="gg-menu-right"></i></button>
                        <button class="btn btn-toggle sidenav-toggler"><i class="gg-menu-left"></i></button>
                    </div>
                </div>
            </div>
            
            <div class="sidebar-wrapper scrollbar scrollbar-inner">
                <div class="sidebar-content">
                    <ul class="nav nav-secondary">
                        <li class="nav-item <?php echo ($current_page == 'hospital_dashboard.php') ? 'active' : ''; ?>">
                            <a href="hospital_dashboard.php">
                                <i class="fas fa-desktop"></i>
                                <p>Overview</p>
                            </a>
                        </li>
                        <li class="nav-section">
                            <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
                            <h4 class="text-section">Management</h4>
                        </li>
                        <li class="nav-item <?php echo ($current_page == 'request_blood_form.php') ? 'active' : ''; ?>">
                            <a href="request_blood_form.php">
                                <i class="fas fa-hand-holding-medical"></i>
                                <p>Request Blood Units</p>
                            </a>
                        </li>
                        <li class="nav-item <?php echo ($current_page == 'my_requests.php') ? 'active' : ''; ?>">
                            <a href="my_requests.php">
                                <i class="fas fa-history"></i>
                                <p>Track My Requests</p>
                            </a>
                        </li>
                        <li class="nav-item <?php echo ($current_page == 'stock_view.php') ? 'active' : ''; ?>">
                            <a href="stock_view.php">
                                <i class="fas fa-database"></i>
                                <p>Bank Stock Status</p>
                            </a>
                        </li>
                        
                        <li class="nav-item mt-3">
                             <hr style="background-color: rgba(255,255,255,0.1); height: 1px; border: none; margin: 0 20px;">
                        </li>
                        
                        <li class="nav-item">
                            <a href="../pages/logout.php" class="text-danger">
                                <i class="fas fa-power-off"></i>
                                <p>Logout</p>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="main-panel">
            <div class="main-header">
                <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
                    <div class="container-fluid">
                        <div class="navbar-nav topbar-nav ms-md-auto align-items-center">
                            
                            <li class="nav-item dropdown hidden-caret me-3">
                                <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-bell"></i>
                                    <span class="notification bg-maroon">!</span>
                                </a>
                            </li>

                            <li class="nav-item dropdown hidden-caret">
                                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                                    <div class="avatar-sm">
                                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($hospital_name); ?>&background=8A0303&color=fff&bold=true" alt="Profile" class="avatar-img rounded-circle border border-2 border-white shadow-sm">
                                    </div>
                                    <span class="profile-username">
                                        <span class="op-7 d-none d-md-inline">Welcome,</span>
                                        <span class="fw-bold text-dark"><?php echo $hospital_name; ?></span>
                                    </span>
                                </a>
                                <ul class="dropdown-menu dropdown-user animated fadeIn">
                                    <div class="dropdown-user-scroll scrollbar-outer">
                                        <li>
                                            <div class="user-box">
                                                <div class="avatar-lg">
                                                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($hospital_name); ?>&background=8A0303&color=fff" alt="image profile" class="avatar-img rounded">
                                                </div>
                                                <div class="u-text mt-2">
                                                    <h4><?php echo $hospital_name; ?></h4>
                                                    <p class="text-muted small">Hospital Portal Access</p>
                                                    <a href="hospital_profile.php" class="btn btn-xs btn-maroon btn-sm mt-1">View Profile</a>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="my_requests.php">My Active Requests</a>
                                            <a class="dropdown-item" href="stock_view.php">Check Inventory</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item text-danger" href="../pages/logout.php">Logout</a>
                                        </li>
                                    </div>
                                </ul>
                            </li>
                        </div>
                    </div>
                </nav>
            </div>