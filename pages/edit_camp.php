<?php
session_start();
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';

require_role(['Admin'], 'login.php');
ensure_csrf_token();

if (!isset($_GET['id'])) { header("Location: camp_history.php"); exit(); }
$id = (int)$_GET['id'];

// Handle Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $_SESSION['error_msg'] = 'Invalid request token.';
        header('Location: camp_history.php');
        exit();
    }
    $name = trim($_POST['camp_name']);
    $org = trim($_POST['organizer']);
    $loc = trim($_POST['location']);
    $date = $_POST['camp_date'];

    $stmt = $conn->prepare("UPDATE blood_camps SET camp_name=?, organizer=?, location=?, camp_date=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $org, $loc, $date, $id);

    if ($stmt->execute()) {
        $_SESSION['success_msg'] = "Camp updated successfully!";
        header("Location: camp_history.php");
        exit();
    }
}

// Fetch Current Data
$campStmt = $conn->prepare('SELECT * FROM blood_camps WHERE id = ?');
$campStmt->bind_param('i', $id);
$campStmt->execute();
$camp = $campStmt->get_result()->fetch_assoc();

include '../includes/header.php';
?>

<div class="container">
    <div class="page-inner">
        <h3 class="fw-bold mb-4">Edit Camp: <?php echo htmlspecialchars($camp['camp_name']); ?></h3>
        <div class="card shadow-sm border-0">
            <form action="" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                <div class="card-body row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-dark">Camp Name</label>
                        <input type="text" name="camp_name" class="form-control" value="<?php echo htmlspecialchars($camp['camp_name']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-dark">Organizer</label>
                        <input type="text" name="organizer" class="form-control" value="<?php echo htmlspecialchars($camp['organizer']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-dark">Date</label>
                        <input type="date" name="camp_date" class="form-control" value="<?php echo $camp['camp_date']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-dark">Location</label>
                        <input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($camp['location']); ?>" required>
                    </div>
                </div>
                <div class="card-footer text-end bg-light">
                    <a href="camp_history.php" class="btn btn-outline-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-danger">Update Camp Details</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>