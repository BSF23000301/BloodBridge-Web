<?php
session_start();
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';

require_role(['Admin'], 'login.php');
ensure_csrf_token();

if (!isset($_GET['id'])) { header("Location: manage_hospitals.php"); exit(); }
$id = (int)$_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $_SESSION['error_msg'] = 'Invalid request token.';
        header('Location: manage_hospitals.php');
        exit();
    }
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $city = trim($_POST['city']);
    $address = trim($_POST['address']);

    $stmt = $conn->prepare("UPDATE hospitals SET name=?, email=?, phone=?, city=?, address=? WHERE id=?");
    $stmt->bind_param("sssssi", $name, $email, $phone, $city, $address, $id);

    if ($stmt->execute()) {
        $_SESSION['success_msg'] = "Hospital details updated!";
        header("Location: manage_hospitals.php");
        exit();
    }
}

$fetchStmt = $conn->prepare('SELECT * FROM hospitals WHERE id = ?');
$fetchStmt->bind_param('i', $id);
$fetchStmt->execute();
$hospital = $fetchStmt->get_result()->fetch_assoc();

include '../includes/header.php';
?>

<div class="container">
    <div class="page-inner">
        <h3 class="fw-bold mb-4">Edit Hospital: <?php echo htmlspecialchars($hospital['name']); ?></h3>
        <div class="card shadow-sm border-0">
            <form action="" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                <div class="card-body row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label text-dark">Hospital Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($hospital['name']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-dark">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($hospital['email']); ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-dark">Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($hospital['phone']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-dark">City</label>
                        <input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($hospital['city']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-dark">Address</label>
                        <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($hospital['address']); ?>">
                    </div>
                </div>
                <div class="card-footer text-end bg-light">
                    <a href="manage_hospitals.php" class="btn btn-outline-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-danger">Update Hospital</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>