<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/auth.php';

// Patient role check - Secure logic
if (normalize_session_role($_SESSION['role'] ?? '') !== 'Patient') {
    header("Location: login.php");
    exit();
}

// User details fetch
$user_name = isset($_SESSION['full_name']) ? htmlspecialchars($_SESSION['full_name']) : 'Patient';
$user_email = isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : 'patient@bloodbridge.com';

// Profile Image logic with Fallback to UI-Avatars
$filePath = (isset($_SESSION['file']) && !empty($_SESSION['file'])) ? '../images/' . $_SESSION['file'] : '';
$defaultAvatar = "https://ui-avatars.com/api/?name=" . urlencode($user_name) . "&background=8A0303&color=fff";
$displayImg = (!empty($filePath) && file_exists($filePath)) ? $filePath : $defaultAvatar;

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>SAuditor | BloodBridge</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/css/plugins.min.css" />
    <link rel="stylesheet" href="../assets/css/kaiadmin.min.css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/simple-line-icons/2.5.5/css/simple-line-icons.min.css">

    <style>
        /* Sidebar active link aur icons ki coloring */
        .sidebar[data-background-color="dark"] .nav-item.active > a i { color: #ffffff !important; }
        .sidebar[data-background-color="dark"] .nav-item a i { color: rgba(255, 255, 255, 0.6); margin-right: 15px; width: 25px; text-align: center; }
        .sidebar[data-background-color="dark"] .nav-item.active > a { background: #8A0303 !important; }
        .bg-danger { background-color: #8A0303 !important; }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="sidebar" data-background-color="dark">
            <div class="sidebar-logo">
                <div class="logo-header" data-background-color="dark">
                    <a href="patient_dashboard.php" class="logo text-white fw-bold">
                        <i class="fas fa-tint text-danger me-2"></i> BloodBridge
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
                        <li class="nav-item <?php echo ($current_page == 'patient_dashboard.php') ? 'active' : ''; ?>">
                            <a href="patient_dashboard.php">
                                <i class="fas fa-home"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-section">
                            <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
                            <h4 class="text-section">Medical Services</h4>
                        </li>
                        <li class="nav-item <?php echo (strpos($current_page, 'request') !== false) ? 'active' : ''; ?>">
                            <a data-bs-toggle="collapse" href="#requests">
                                <i class="fas fa-hand-holding-medical"></i>
                                <p>Blood Requests</p>
                                <span class="caret"></span>
                            </a>
                            <div class="collapse <?php echo (strpos($current_page, 'request') !== false) ? 'show' : ''; ?>" id="requests">
                                <ul class="nav nav-collapse">
                                    <li><a href="p_request_blood.php"><span class="sub-item">New Request</span></a></li>
                                    <li><a href="p_requests_list.php"><span class="sub-item">Track History</span></a></li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item <?php echo ($current_page == 'search_donors.php') ? 'active' : ''; ?>">
                            <a href="search_donors.php">
                                <i class="fas fa-search-location"></i>
                                <p>Find Live Donors</p>
                            </a>
                        </li>
                        <li class="nav-item <?php echo ($current_page == 'nearby_hospitals.php') ? 'active' : ''; ?>">
                            <a href="nearby_hospitals.php">
                                <i class="fas fa-hospital-alt"></i>
                                <p>Hospitals & Banks</p>
                            </a>
                        </li>
                        <li class="nav-item <?php echo ($current_page == 'compatibility.php') ? 'active' : ''; ?>">
                            <a href="compatibility.php">
                                <i class="fas fa-book-medical"></i>
                                <p>Compatibility Guide</p>
                            </a>
                        </li>
                        <li class="nav-section">
                            <span class="sidebar-mini-icon"><i class="fa fa-ellipsis-h"></i></span>
                            <h4 class="text-section">Account</h4>
                        </li>
                        <li class="nav-item <?php echo (strpos($current_page, 'profile') !== false || strpos($current_page, 'settings') !== false) ? 'active' : ''; ?>">
                            <a data-bs-toggle="collapse" href="#settings">
                                <i class="fas fa-user-cog"></i>
                                <p>Settings</p>
                                <span class="caret"></span>
                            </a>
                            <div class="collapse <?php echo (strpos($current_page, 'profile') !== false || strpos($current_page, 'settings') !== false) ? 'show' : ''; ?>" id="settings">
                                <ul class="nav nav-collapse">
                                    <li><a href="patient_profile.php"><span class="sub-item">My Profile</span></a></li>
                                    <li><a href="patient_settings.php"><span class="sub-item">Privacy Settings</span></a></li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item mt-3">
                            <a href="logout.php" class="bg-danger-gradient text-white mx-2 rounded">
                                <i class="fas fa-sign-out-alt text-white"></i>
                                <p>Logout</p>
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
                        <a href="patient_dashboard.php" class="logo">
                            <i class="fas fa-tint text-danger"></i>
                        </a>
                    </div>
                </div>
                <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
                    <div class="container-fluid">
                        <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                            <li class="nav-item dropdown hidden-caret d-flex d-lg-none">
                                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#"><i class="fa fa-search"></i></a>
                                <ul class="dropdown-menu dropdown-search animated fadeIn">
                                    <form class="navbar-left navbar-form nav-search">
                                        <div class="input-group">
                                            <input type="text" placeholder="Search..." class="form-control">
                                        </div>
                                    </form>
                                </ul>
                            </li>
                            
                            <li class="nav-item topbar-user dropdown hidden-caret">
                                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                                    <div class="avatar-sm">
                                        <img src="<?php echo $displayImg; ?>" alt="User" class="avatar-img rounded-circle shadow-sm">
                                    </div>
                                    <span class="profile-username">
                                        <span class="op-7">Hi,</span>
                                        <span class="fw-bold"><?php echo explode(' ', $user_name)[0]; ?></span>
                                    </span>
                                </a>
                                <ul class="dropdown-menu dropdown-user animated fadeIn">
                                    <div class="dropdown-user-scroll scrollbar-outer">
                                        <li>
                                            <div class="user-box">
                                                <div class="avatar-lg">
                                                    <img src="<?php echo $displayImg; ?>" alt="Profile" class="avatar-img rounded">
                                                </div>
                                                <div class="u-text">
                                                    <h4><?php echo $user_name; ?></h4>
                                                    <p class="text-muted small"><?php echo $user_email; ?></p>
                                                    <a href="patient_profile.php" class="btn btn-xs btn-danger btn-round">View Profile</a>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="patient_settings.php">Account Settings</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item text-danger fw-bold" href="logout.php"><i class="fas fa-power-off me-2"></i> Logout</a>
                                        </li>
                                    </div>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>