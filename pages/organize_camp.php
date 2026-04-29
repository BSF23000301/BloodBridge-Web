<?php
session_start();
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';

require_role(['Admin'], 'login.php');
ensure_csrf_token();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $_SESSION['error_msg'] = 'Invalid request token.';
    } else {
    $camp_name = trim((string)($_POST['camp_name'] ?? ''));
    $organizer = trim((string)($_POST['organizer'] ?? ''));
    $location = trim((string)($_POST['location'] ?? ''));
    $camp_date = trim((string)($_POST['camp_date'] ?? ''));

    $stmt = $conn->prepare("INSERT INTO blood_camps (camp_name, organizer, location, camp_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $camp_name, $organizer, $location, $camp_date);

    if ($stmt->execute()) {
        $_SESSION['success_msg'] = "Blood Camp scheduled successfully!";
        header("Location: camp_history.php");
        exit();
    }
    $stmt->close();
    }
}

include '../includes/header.php';
?>

<div class="container">
    <div class="page-inner">
        <h3 class="fw-bold mb-4">Schedule a Blood Donation Camp</h3>
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white"><h4 class="card-title text-danger fw-bold"><i class="fas fa-campground me-2"></i>Camp Details</h4></div>
            <form action="" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                <div class="card-body row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-dark">Camp Name</label>
                        <input type="text" name="camp_name" class="form-control" required placeholder="e.g. Annual University Drive">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-dark">Organizing Body/Partner</label>
                        <input type="text" name="organizer" class="form-control" required placeholder="e.g. Red Crescent / Rotary Club">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-dark">Date of Camp</label>
                        <input type="date" name="camp_date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-dark">Full Location/Venue</label>
                        <input type="text" name="location" class="form-control" required placeholder="Full address of the camp venue">
                    </div>
                </div>
                <div class="card-footer text-end bg-light">
                    <button type="submit" class="btn btn-danger px-5">Publish Camp</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>