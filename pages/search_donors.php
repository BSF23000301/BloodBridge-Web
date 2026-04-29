<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include '../includes/patient_header.php'; 
require_once '../includes/db_connection.php';
$search_bg = $_GET['bg'] ?? '';
$query = "SELECT name, blood_group, phone, city FROM users WHERE role = 'Donor'";
if($search_bg) { $query .= " AND blood_group = '" . $conn->real_escape_string($search_bg) . "'"; }
$donors = $conn->query($query);
?>
<div class="container py-4">
    <div class="page-inner">
        <h3 class="fw-bold">Find Blood Donors</h3>
        <div class="card p-3 shadow-sm mb-4">
            <form method="GET" class="row g-3 align-items-center">
                <div class="col-md-8">
                    <select name="bg" class="form-select">
                        <option value="">Select Blood Group (All)</option>
                        <option value="A+" <?php if($search_bg == 'A+') echo 'selected'; ?>>A+</option>
                        <option value="B+" <?php if($search_bg == 'B+') echo 'selected'; ?>>B+</option>
                        <option value="O+" <?php if($search_bg == 'O+') echo 'selected'; ?>>O+</option>
                        <option value="AB+" <?php if($search_bg == 'AB+') echo 'selected'; ?>>AB+</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-danger w-100">Search Now</button>
                </div>
            </form>
        </div>
        <div class="row">
            <?php while($d = $donors->fetch_assoc()): ?>
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm text-center p-3">
                    <div class="avatar avatar-lg mx-auto mb-2"><span class="avatar-title rounded-circle border border-white bg-danger"><?php echo $d['blood_group']; ?></span></div>
                    <h5 class="fw-bold mb-1"><?php echo $d['name']; ?></h5>
                    <p class="text-muted small mb-2"><i class="fa fa-map-marker-alt me-1"></i><?php echo $d['city'] ?? 'Punjab, Pakistan'; ?></p>
                    <a href="tel:<?php echo $d['phone']; ?>" class="btn btn-outline-danger btn-sm rounded-pill"><i class="fa fa-phone me-1"></i>Contact</a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>