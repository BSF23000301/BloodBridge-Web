<?php
session_start();
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';

require_role(['Admin'], 'login.php');
ensure_csrf_token();

// 1. Check if an ID was passed in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: view_donors.php");
    exit();
}
$id = $_GET['id'];
$id = (int)$id;

// 2. Handle the form submission when the admin clicks "Update Donor"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error_msg = 'Invalid request token. Please refresh and try again.';
    } else {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $blood_group = $_POST['blood_group'];
    $city = trim($_POST['city']);
    $status = $_POST['status'];

    // Prepared statement to securely update the database
    $stmt = $conn->prepare("UPDATE donors SET name=?, phone=?, blood_group=?, city=?, status=? WHERE id=?");
    $stmt->bind_param("sssssi", $name, $phone, $blood_group, $city, $status, $id);

    if ($stmt->execute()) {
        $_SESSION['success_msg'] = "Donor details updated successfully!";
        header("Location: view_donors.php");
        exit();
    } else {
        $error_msg = "Error updating donor: " . $conn->error;
    }
    $stmt->close();
    }
}

// 3. Fetch the current donor's data to pre-fill the form inputs
$donor_stmt = $conn->prepare('SELECT * FROM donors WHERE id = ?');
$donor_stmt->bind_param('i', $id);
$donor_stmt->execute();
$donor_query = $donor_stmt->get_result();

// If someone types a random ID in the URL that doesn't exist, send them back
if ($donor_query->num_rows == 0) {
    header("Location: view_donors.php");
    exit();
}
$donor = $donor_query->fetch_assoc();

// Include the layout header
include '../includes/header.php';
?>

<div class="container">
    <div class="page-inner">
        
        <div class="page-header d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Edit Donor: <?php echo htmlspecialchars($donor['name']); ?></h3>
            <a href="view_donors.php" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to List
            </a>
        </div>
        
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom">
                <div class="card-title text-danger fw-bold">
                    <i class="fas fa-user-edit me-2"></i>Update Donor Information
                </div>
            </div>
            
            <form action="" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                <div class="card-body">
                    
                    <?php if(isset($error_msg)): ?>
                        <div class="alert alert-danger border-start border-danger border-4">
                            <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_msg; ?>
                        </div>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($donor['name']); ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($donor['phone']); ?>" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Blood Group <span class="text-danger">*</span></label>
                            <select name="blood_group" class="form-select" required>
                                <?php 
                                $all_blood_groups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
                                foreach($all_blood_groups as $bg) {
                                    // Automatically select the donor's current blood type
                                    $selected = ($donor['blood_group'] == $bg) ? 'selected' : '';
                                    echo "<option value='$bg' $selected>$bg</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">City <span class="text-danger">*</span></label>
                            <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($donor['city']); ?>" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Donation Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="Eligible" <?php echo ($donor['status'] == 'Eligible') ? 'selected' : ''; ?>>Eligible</option>
                                <option value="Deferred" <?php echo ($donor['status'] == 'Deferred') ? 'selected' : ''; ?>>Deferred</option>
                            </select>
                            <small class="text-muted d-block mt-1">Mark 'Deferred' if they currently cannot donate.</small>
                        </div>
                    </div>
                </div>
                
                <div class="card-action text-end bg-light border-top">
                    <a href="view_donors.php" class="btn btn-outline-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-danger px-4">Save Changes</button>
                </div>
            </form>
            
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>