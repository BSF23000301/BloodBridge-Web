<?php
// Database connection aur session pehle se include honi chahiye
require_once __DIR__ . '/auth.php';
$user_bg = $_SESSION['blood_group'] ?? '';
$u_id = $_SESSION['user_id'];

// Count pending requests matching donor's blood group
$notif_count = 0;
if (!empty($user_bg)) {
  $stmt = $conn->prepare("SELECT COUNT(*) as total FROM blood_requests WHERE blood_group = ? AND status = 'Pending'");
  $stmt->bind_param('s', $user_bg);
  $stmt->execute();
  $n_result = $stmt->get_result();
  if ($n_result && $n_result->num_rows > 0) {
    $n_data = $n_result->fetch_assoc();
        $notif_count = $n_data['total'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Donor Dashboard - BloodCare Pakistan</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="../assets/img/kaiadmin/favicon.ico" type="image/x-icon" />

    <script src="../assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["../assets/css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="../assets/css/plugins.min.css" />
    <link rel="stylesheet" href="../assets/css/kaiadmin.min.css" />
    
    <style>
        /* Donor Theme: Keeping the Blood Red consistency */
        .sidebar[data-background-color="dark"] .nav-item.active > a {
            background: #8A0303 !important;
        }
        .bg-danger { background-color: #8A0303 !important; }
        .text-danger { color: #8A0303 !important; }
        
        .sidebar[data-background-color="dark"] .nav-item .logout-text {
            color: #e2e8f0 !important; 
            font-weight: 500;
        }
        .sidebar[data-background-color="dark"] .nav-item a:hover .logout-text {
            color: #ffffff !important;
        }
    </style>
  </head>
  <body>
    <div class="wrapper">
      <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
          <div class="logo-header" data-background-color="dark">
            <a href="donor_dashboard.php" class="logo text-white fw-bold text-decoration-none" style="font-size: 18px;">
               <i class="fas fa-hand-holding-heart text-danger me-2"></i> Donor Portal
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
          </div>
        </div>
        
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          <div class="sidebar-content">
            <ul class="nav nav-secondary">

              <li class="nav-item active">
                <a href="donor_dashboard.php">
                  <i class="fas fa-home"></i>
                  <p>Donor Dashboard</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="donation_history.php">
                  <i class="fas fa-history"></i>
                  <p>My Donation History</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="upcoming_camps.php">
                  <i class="fas fa-campground"></i>
                  <p>Available Camps</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="request_blood.php">
                  <i class="fas fa-ambulance"></i>
                  <p>Request for Blood</p>
                </a>
              </li>

              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#profileSettings">
                  <i class="fas fa-user-cog"></i>
                  <p>My Profile</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="profileSettings">
                  <ul class="nav nav-collapse">
                    <li><a href="donor_profile.php"><span class="sub-item">View Profile</span></a></li>
                    <li><a href="update_profile.php"><span class="sub-item">Update Details</span></a></li>
                  </ul>
                </div>
              </li>

              <li class="nav-item">
                <a href="health_tips.php">
                  <i class="fas fa-heartbeat"></i>
                  <p>Health & Eligibility</p>
                </a>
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
  <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
    <div class="container-fluid">
      
      <nav class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex">
        <div class="input-group">
          <div class="input-group-prepend">
            <button type="submit" class="btn btn-search pe-1">
              <i class="fa fa-search search-icon"></i>
            </button>
          </div>
          <input type="text" placeholder="Search camps or hospitals..." class="form-control" />
        </div>
      </nav>

      <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
        
        <li class="nav-item topbar-icon dropdown hidden-caret">
          <a class="nav-link dropdown-toggle" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fa fa-bell"></i>
            <?php if($notif_count > 0): ?>
                <span class="notification bg-danger"><?php echo $notif_count; ?></span>
            <?php endif; ?>
          </a>
          <ul class="dropdown-menu notif-box animated fadeIn" aria-labelledby="notifDropdown">
            <li>
              <div class="dropdown-title">
                <?php echo ($notif_count > 0) ? "You have $notif_count pending requests" : "No new notifications"; ?>
              </div>
            </li>
            <li>
              <div class="notif-scroll scrollbar-outer">
                <div class="notif-center">
                  <?php if($notif_count > 0): ?>
                  <a href="search_requests.php?bg=<?php echo urlencode($user_bg); ?>">
                    <div class="notif-icon notif-danger">
                      <i class="fas fa-heartbeat"></i>
                    </div>
                    <div class="notif-content">
                      <span class="block fw-bold"> Urgent: <?php echo $user_bg; ?> Needed! </span>
                      <span class="block small text-muted">Click to view matching requests near you.</span>
                    </div>
                  </a>
                  <?php else: ?>
                  <div class="p-3 text-center text-muted small">Everything is up to date!</div>
                  <?php endif; ?>
                </div>
              </div>
            </li>
            <li>
              <a class="see-all text-danger fw-bold" href="search_requests.php">
                View All Requests <i class="fa fa-angle-right"></i>
              </a>
            </li>
          </ul>
        </li>

        <li class="nav-item topbar-user dropdown hidden-caret">
          <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
            <div class="avatar-sm">
              <?php
                $filePath = isset($_SESSION['file']) ? '../images/' . $_SESSION['file'] : '';
                if (!empty($filePath) && file_exists($filePath)) {
                    echo "<img src='$filePath' alt='Profile' class='avatar-img rounded-circle shadow-sm'>";
                } else {
                    echo "<img src='https://ui-avatars.com/api/?name=" . urlencode($_SESSION['name'] ?? 'Donor') . "&background=8A0303&color=fff&bold=true' alt='Default' class='avatar-img rounded-circle'>";
                }
              ?>
            </div>
            <span class="profile-username ms-2">
              <span class="op-7">Hello,</span>
              <span class="fw-bold"><?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : 'Donor'; ?></span>
            </span>
          </a>
          <ul class="dropdown-menu dropdown-user animated fadeIn">
            <li>
              <div class="user-box p-3">
                <div class="u-text">
                  <h4 class="fw-bold"><?php echo htmlspecialchars($_SESSION['name'] ?? 'Life Saver'); ?></h4>
                  <p class="text-muted small mb-2"><?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?></p>
                  <a href="donor_profile.php" class="btn btn-xs btn-danger btn-sm rounded-pill">View Profile</a>
                </div>
              </div>
            </li>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="update_profile.php"><i class="fas fa-edit me-2 small"></i> Edit Profile</a>
            <a class="dropdown-item" href="my_donations.php"><i class="fas fa-history me-2 small"></i> Donation History</a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item text-danger fw-bold" href="logout.php"><i class="fas fa-sign-out-alt me-2 small"></i> Logout</a>
          </ul>
        </li>
      </ul>
    </div>
  </nav>
</div>