<?php
session_start();
require_once '../includes/auth.php';
require_role(['Hospital'], 'login.php');

require_once '../includes/db_connection.php';
include '../includes/hospital_header.php';

$message = "";
ensure_csrf_token();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $message = "<div class='alert alert-danger border-0 shadow-sm'>Invalid request token. Please refresh and try again.</div>";
    } else {
        $patient = trim((string)($_POST['patient_name'] ?? ''));
        $bg = trim((string)($_POST['blood_group'] ?? ''));
        $units = (int)($_POST['units'] ?? 0);
        $urgency = trim((string)($_POST['urgency'] ?? 'Normal'));
        $reason = trim((string)($_POST['reason'] ?? ''));
        $h_id = (int)$_SESSION['user_id'];

        if ($patient === '' || $bg === '' || $reason === '' || $units < 1) {
            $message = "<div class='alert alert-danger border-0 shadow-sm'>Please fill required fields correctly.</div>";
        } else {
            $stmt = $conn->prepare("INSERT INTO blood_requests (patient_name, blood_group, units_required, hospital_id, reason, status, urgency, user_id) VALUES (?, ?, ?, ?, ?, 'Pending', ?, ?)");
            $stmt->bind_param("ssiissi", $patient, $bg, $units, $h_id, $reason, $urgency, $h_id);

            if ($stmt->execute()) {
                $message = "<div class='alert alert-success border-0 shadow-sm bg-success text-white'>Request submitted successfully! Admin will review it shortly.</div>";
            }
        }
    }
}
?>

<div class="container">
    <div class="page-inner">
        <h3 class="fw-bold mb-4 text-dark"><i class="fas fa-plus-circle text-maroon me-2"></i>New Blood Request</h3>
        <?php echo $message; ?>
        
        <div class="card shadow-sm border-0 card-round">
            <div class="card-body p-4">
                <form action="" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Patient Full Name</label>
                            <input type="text" name="patient_name" class="form-control" placeholder="e.g. Ahmad Khan" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Blood Group</label>
                            <select name="blood_group" class="form-select" required>
                                <option value="A+">A+</option><option value="A-">A-</option>
                                <option value="B+">B+</option><option value="B-">B-</option>
                                <option value="O+">O+</option><option value="O-">O-</option>
                                <option value="AB+">AB+</option><option value="AB-">AB-</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Urgency Level</label>
                            <select name="urgency" class="form-select border-danger" required>
                                <option value="Normal">Normal</option>
                                <option value="Urgent">Urgent</option>
                                <option value="Critical">Critical (Emergency)</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Units Needed</label>
                            <input type="number" name="units" class="form-control" min="1" max="10" value="1" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Medical Reason</label>
                            <textarea name="reason" class="form-control" rows="3" placeholder="Describe the medical emergency..." required></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-maroon px-5 py-2 mt-2 shadow-sm">Submit Procurement Request</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>