<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/auth.php';
if (normalize_session_role($_SESSION['role'] ?? '') !== 'Admin') {
    header("Location: login.php");
    exit();
}

// User details for profile pic and name
$admin_name = isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : 'Admin';
$admin_email = isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : 'admin@bloodcare.com';
$filePath = (isset($_SESSION['file']) && !empty($_SESSION['file'])) ? '../images/' . $_SESSION['file'] : '';
$defaultAvatar = "https://ui-avatars.com/api/?name=" . urlencode($admin_name) . "&background=8A0303&color=fff";
$displayImg = (!empty($filePath) && file_exists($filePath)) ? $filePath : $defaultAvatar;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Admin Dashboard - Blood Donation System</title>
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
        /* BloodCare Theme Overrides */
        .sidebar[data-background-color="dark"] .nav-item.active > a { background: #8A0303 !important; }
        .bg-danger, .btn-danger, .notif-danger { background-color: #8A0303 !important; border-color: #8A0303 !important; }
        .text-danger { color: #8A0303 !important; }
        
        /* Logout & UI Polish */
        .sidebar[data-background-color="dark"] .nav-item .logout-text { color: #e2e8f0 !important; font-weight: 500; }
        .sidebar[data-background-color="dark"] .nav-item a:hover .logout-text { color: #ffffff !important; }
        
        /* Navbar Mobile Fix */
        @media (max-width: 991px) {
            .logo-header .nav-toggle .btn-toggle i { color: #fff !important; font-size: 22px; }
            .main-header-logo { display: block !important; }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="sidebar" data-background-color="dark">
            <div class="sidebar-logo">
                <div class="logo-header" data-background-color="dark">
                    <a href="admin_dashboard.php" class="logo text-white fw-bold text-decoration-none" style="font-size: 18px;">
                        <i class="fas fa-tint text-danger me-2"></i> BloodCare Admin
                    </a>
                    <div class="nav-toggle">
                        <button class="btn btn-toggle toggle-sidebar"><i class="gg-menu-right"></i></button>
                        <button class="btn btn-toggle sidenav-toggler"><i class="gg-menu-left"></i></button>
                    </div>
                    <button class="topbar-toggler more"><i class="gg-more-vertical-alt"></i></button>
                </div>
            </div>

           <div class="sidebar-wrapper scrollbar scrollbar-inner">
    <div class="sidebar-content">
        <ul class="nav nav-secondary">
            
            <li class="nav-item active">
                <a href="admin_dashboard.php">
                    <i class="fas fa-home"></i>
                    <p>Dashboard</p>
                </a>
            </li>

            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#donors">
                    <i class="fas fa-users"></i>
                    <p>Manage Donors</p>
                    <span class="caret"></span>
                </a>
                <div class="collapse" id="donors">
                    <ul class="nav nav-collapse">
                        <li><a href="add_donor.php"><span class="sub-item">Add New Donor</span></a></li>
                        <li><a href="view_donors.php"><span class="sub-item">View All Donors</span></a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#requests">
                    <i class="fas fa-clipboard-list"></i>
                    <p>Blood Requests</p>
                    <span class="caret"></span>
                </a>
                <div class="collapse" id="requests">
                    <ul class="nav nav-collapse">
                        <li><a href="manage_requests.php"><span class="sub-item">Manage/Track Requests</span></a></li>
                        <li><a href="pending_requests.php"><span class="sub-item">Pending Requests</span></a></li>
                        <li><a href="approved_requests.php"><span class="sub-item">Approved Requests</span></a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a href="inventory.php">
                    <i class="fas fa-boxes"></i>
                    <p>Blood Stock / Inventory</p>
                </a>
            </li>

            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#hospitals">
                    <i class="fas fa-hospital"></i>
                    <p>Hospitals & Clinics</p>
                    <span class="caret"></span>
                </a>
                <div class="collapse" id="hospitals">
                    <ul class="nav nav-collapse">
                        <li><a href="add_hospital.php"><span class="sub-item">Register Hospital</span></a></li>
                        <li><a href="manage_hospitals.php"><span class="sub-item">Manage Hospitals</span></a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#camps">
                    <i class="fas fa-campground"></i>
                    <p>Blood Camps</p>
                    <span class="caret"></span>
                </a>
                <div class="collapse" id="camps">
                    <ul class="nav nav-collapse">
                        <li><a href="organize_camp.php"><span class="sub-item">Organize New Camp</span></a></li>
                        <li><a href="camp_history.php"><span class="sub-item">Camp History</span></a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#reports">
                    <i class="fas fa-chart-bar"></i>
                    <p>Reports & Analytics</p>
                    <span class="caret"></span>
                </a>
                <div class="collapse" id="reports">
                    <ul class="nav nav-collapse">
                        <li><a href="donation_reports.php"><span class="sub-item">Donation Reports</span></a></li>
                        <li><a href="inventory_reports.php"><span class="sub-item">Inventory Reports</span></a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#personalDetails">
                    <i class="fas fa-user-shield"></i>
                    <p>Admin Settings</p>
                    <span class="caret"></span>
                </a>
                <div class="collapse" id="personalDetails">
                    <ul class="nav nav-collapse">
                        <li><a href="admin_profile.php"><span class="sub-item">View Profile</span></a></li>
                        <li><a href="admin_settings.php"><span class="sub-item">Account Settings</span></a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-item mt-4">
                <hr style="background-color: rgba(255,255,255,0.1); height: 1px; border: none;">
            </li>
            <li class="nav-item">
                <a href="logout.php">
                    <i class="fas fa-sign-out-alt text-danger"></i>
                    <p class="logout-text">Logout</p>
                </a>
            </li>

        </ul>
    </div>
</div>
        </div>
        <div class="main-panel">
            <div class="main-header">
                <div class="main-header-logo">
                    <div class="logo-header" data-background-color="dark">
                        <a href="admin_dashboard.php" class="logo text-white fw-bold">
                            <i class="fas fa-tint text-danger me-2"></i> BloodCare
                        </a>
                        <div class="nav-toggle">
                            <button class="btn btn-toggle toggle-sidebar"><i class="gg-menu-right"></i></button>
                            <button class="btn btn-toggle sidenav-toggler"><i class="gg-menu-left"></i></button>
                        </div>
                        <button class="topbar-toggler more"><i class="gg-more-vertical-alt"></i></button>
                    </div>
                </div>

                <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
                    <div class="container-fluid">
                        <nav class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <button type="submit" class="btn btn-search pe-1"><i class="fa fa-search search-icon"></i></button>
                                </div>
                                <input type="text" placeholder="Search donors..." class="form-control" id="customSearchInput" />
                            </div>
                        </nav>

                        <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                            <li class="nav-item topbar-icon dropdown hidden-caret">
                                <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" data-bs-toggle="dropdown">
                                    <i class="fa fa-bell"></i>
                                    <span class="notification bg-danger">2</span>
                                </a>
                                <ul class="dropdown-menu notif-box animated fadeIn" aria-labelledby="notifDropdown">
                                    <li><div class="dropdown-title">Recent Alerts</div></li>
                                    <li><div class="notif-center"><a href="#"><div class="notif-icon notif-danger"><i class="fas fa-procedures"></i></div><div class="notif-content"><span class="block">URGENT: O- Blood Request</span><span class="time">10m ago</span></div></a></div></li>
                                    <li><a class="see-all" href="pending_requests.php">See all<i class="fa fa-angle-right"></i></a></li>
                                </ul>
                            </li>

                            <li class="nav-item topbar-user dropdown hidden-caret">
                                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#">
                                    <div class="avatar-sm">
                                        <img src="<?php echo $displayImg; ?>" alt="Admin Profile" class="avatar-img rounded-circle" style="width:40px; height:40px; object-fit:cover;">
                                    </div>
                                    <span class="profile-username ms-2 d-none d-sm-inline">
                                        <span class="op-7">Hi,</span> <span class="fw-bold"><?php echo $admin_name; ?></span>
                                    </span>
                                </a>
                                <ul class="dropdown-menu dropdown-user animated fadeIn">
                                    <li>
                                        <div class="user-box">
                                            <div class="avatar-lg"><img src="<?php echo $displayImg; ?>" alt="Admin Profile" class="avatar-img rounded shadow-sm"></div>
                                            <div class="u-text">
                                                <h4><?php echo $admin_name; ?></h4>
                                                <p class="text-muted"><?php echo $admin_email; ?></p>
                                                <a href="admin_profile.php" class="btn btn-xs btn-danger btn-sm">View Profile</a>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="admin_profile.php">My Profile</a>
                                        <a class="dropdown-item" href="admin_settings.php">Account Settings</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item text-danger" href="logout.php">Logout</a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>