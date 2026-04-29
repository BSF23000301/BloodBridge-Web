<?php
session_start();
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';

// Admin Security Check
require_role(['Admin'], 'login.php');

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
}

$success = '';
$error = '';

if(isset($_POST['register_hospital'])) {
    if (!hash_equals($_SESSION['csrf_token'], (string)($_POST['csrf_token'] ?? ''))) {
        $error = 'Invalid form token. Please refresh and try again.';
    } else {
    $h_name = trim((string)($_POST['h_name'] ?? ''));
    $h_email = filter_var(trim((string)($_POST['h_email'] ?? '')), FILTER_SANITIZE_EMAIL);
    $h_phone = trim((string)($_POST['h_phone'] ?? ''));
    $h_city = trim((string)($_POST['h_city'] ?? ''));
    $h_address = trim((string)($_POST['h_address'] ?? ''));

    if ($h_name === '' || $h_email === '' || $h_phone === '' || $h_city === '' || $h_address === '' || !filter_var($h_email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please provide valid hospital data.';
    } else {
        // Create a basic temporary password for the hospital login account.
        $tempPassword = bin2hex(random_bytes(4));
        $hashedPassword = password_hash($tempPassword, PASSWORD_DEFAULT);
        $roleValue = 3; // Hospital

        // 1. Insert into users table
        $stmt1 = $conn->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
        if ($stmt1) {
            $stmt1->bind_param('sssi', $h_name, $h_email, $hashedPassword, $roleValue);
            if ($stmt1->execute()) {
                $user_id = $stmt1->insert_id;

                // 2. Insert into hospitals table
                $stmt2 = $conn->prepare('INSERT INTO hospitals (id, name, email, phone, address, city) VALUES (?, ?, ?, ?, ?, ?)');
                if ($stmt2) {
                    $stmt2->bind_param('isssss', $user_id, $h_name, $h_email, $h_phone, $h_address, $h_city);
                    if ($stmt2->execute()) {
                        $success = 'Hospital registered successfully. Temporary password: ' . htmlspecialchars($tempPassword);
                    } else {
                        $error = 'Failed to save hospital profile.';
                    }
                } else {
                    $error = 'Failed to prepare hospital profile query.';
                }
            } else {
                $error = 'Failed to create hospital account.';
            }
        } else {
            $error = 'Failed to prepare user query.';
        }
    }
    }
}
include '../includes/header.php';
?>

<div class="container-fluid py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-danger text-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-plus-circle me-2"></i> Register New Hospital</h5>
                </div>
                <div class="card-body p-4">
                    <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
                    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Hospital Name</label>
                                <input type="text" name="h_name" class="form-control rounded-pill" placeholder="e.g. Mayo Hospital" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Contact Email</label>
                                <input type="email" name="h_email" class="form-control rounded-pill" placeholder="hospital@domain.com" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Phone Number</label>
                                <input type="text" name="h_phone" class="form-control rounded-pill" placeholder="+92 300 0000000" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">City</label>
                                <select name="h_city" class="form-select rounded-pill" required>
                                    <option value="">Select City</option>
                                    <option value="Lahore">Lahore</option>
                                    <option value="Faisalabad">Faisalabad</option>
                                    <option value="Pir Mahal">Pir Mahal</option>
                                    <option value="Karachi">Karachi</option>
                                    <option value="Islamabad">Islamabad</option>
                                </select>
                            </div>
                            <div class="col-12 mb-4">
                                <label class="form-label small fw-bold">Full Address (for Google Maps)</label>
                                <textarea name="h_address" class="form-control" rows="3" placeholder="Enter complete building address..." required></textarea>
                            </div>
                        </div>
                        <div class="text-center">
                            <button type="submit" name="register_hospital" class="btn btn-danger px-5 rounded-pill fw-bold">
                                Save Hospital Details
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>