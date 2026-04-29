<?php
session_start();
// Require user to be logged in
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// CSRF protection for the form
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
}

require_once '../includes/db_connection.php';

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate CSRF
    $posted_csrf = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], (string)$posted_csrf)) {
        $message = "<div class='alert alert-danger'>Invalid request token. Please refresh the page and try again.</div>";
    } else {
    $patient_name = trim($_POST['patient_name']);
    $blood_group = $_POST['blood_group'];
    $units = (int)$_POST['units'];
    $hospital_id = $_POST['hospital_id']; // Dropdown from your hospitals table
    $reason = trim($_POST['reason']);
    $urgency = $_POST['urgency'];
    $status = "Pending";
    // Basic validation
    if ($patient_name === '' || $blood_group === '' || $units < 1) {
        $message = "<div class='alert alert-danger'>Please fill required fields correctly.</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO blood_requests (patient_name, blood_group, units_required, hospital_id, reason, status, user_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $userId = (int)$_SESSION['user_id'];
            $stmt->bind_param("ssiissi", $patient_name, $blood_group, $units, $hospital_id, $reason, $status, $userId);
            if ($stmt->execute()) {
                $message = "<div class='alert alert-success border-0 shadow-sm'><i class='fas fa-check-circle me-2'></i>Request submitted successfully! The Admin will review it shortly.</div>";
            } else {
                $message = "<div class='alert alert-danger'>Error submitting request. Please try again.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Server error. Please try later.</div>";
        }
    }
    }
}

// Fetch registered hospitals for the dropdown
$hospitals = $conn->query("SELECT id, name FROM hospitals ORDER BY name ASC");

include '../includes/patient_header.php';
?>

<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3 text-danger"><i class="fas fa-ambulance me-2"></i>Emergency Blood Request</h3>
            <p class="text-muted">Fill out this form if you or a family member needs an urgent blood supply.</p>
        </div>

        <?php echo $message; ?>

        <div class="row">
            <div class="col-md-8">
                <div class="card card-round shadow-sm border-0">
                    <div class="card-body p-4">
                        <form action="" method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Patient Name</label>
                                    <input type="text" name="patient_name" class="form-control" placeholder="Enter Patient Full Name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Required Blood Group</label>
                                    <select name="blood_group" class="form-select" required>
                                        <option value="" disabled selected>Select Group</option>
                                        <option value="A+">A+</option><option value="A-">A-</option>
                                        <option value="B+">B+</option><option value="B-">B-</option>
                                        <option value="O+">O+</option><option value="O-">O-</option>
                                        <option value="AB+">AB+</option><option value="AB-">AB-</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Units Required</label>
                                    <input type="number" name="units" class="form-control" min="1" max="10" value="1" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Select Hospital/Clinic</label>
                                    <select name="hospital_id" class="form-select" required>
                                        <option value="" disabled selected>Choose Hospital</option>
                                        <?php while($h = $hospitals->fetch_assoc()): ?>
                                            <option value="<?php echo $h['id']; ?>"><?php echo htmlspecialchars($h['name']); ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label fw-bold">Urgency Level</label>
                                    <div class="d-flex gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="urgency" value="Normal" id="u1" checked>
                                            <label class="form-check-label" for="u1">Normal</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="urgency" value="Urgent" id="u2">
                                            <label class="form-check-label" for="u2" class="text-warning">Urgent</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="urgency" value="Critical" id="u3">
                                            <label class="form-check-label" for="u3" class="text-danger fw-bold">Critical (Immediate)</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 mb-4">
                                    <label class="form-label fw-bold">Reason / Medical Condition</label>
                                    <textarea name="reason" class="form-control" rows="3" placeholder="e.g. Scheduled Surgery, Accident, Anemia..." required></textarea>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-danger btn-round px-5 fw-bold w-100">Submit Emergency Request</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-round bg-danger-gradient text-white border-0">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="fas fa-info-circle me-2"></i>What Happens Next?</h5>
                        <ul class="list-unstyled small op-8">
                            <li class="mb-2">1. Your request is sent to the Central Admin.</li>
                            <li class="mb-2">2. We check live stock in the Blood Inventory.</li>
                            <li class="mb-2">3. Nearby donors of the same group are notified.</li>
                            <li class="mb-0">4. You will receive an update here once approved.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>