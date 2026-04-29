<?php
session_start();
require_once '../includes/db_connection.php';
include '../includes/patient_header.php';

$id = (int)$_GET['id'];
$user_id = (int)$_SESSION['user_id'];

// Fetch existing data
$stmt = $conn->prepare("SELECT * FROM blood_requests WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data || $data['status'] == 'Approved') {
    echo "<script>window.location='p_requests_list.php';</script>";
    exit();
}

// Update Logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $p_name = $_POST['patient_name'];
    $b_group = $_POST['blood_group'];
    $units = $_POST['units'];
    $reason = $_POST['reason'];

    $upd = $conn->prepare("UPDATE blood_requests SET patient_name=?, blood_group=?, units_required=?, reason=? WHERE id=? AND user_id=?");
    $upd->bind_param("ssisii", $p_name, $b_group, $units, $reason, $id, $user_id);
    
    if ($upd->execute()) {
        echo "<script>alert('Updated Successfully'); window.location='p_requests_list.php';</script>";
    }
}

$hospitals = $conn->query("SELECT id, name FROM hospitals");
?>

<div class="container">
    <div class="page-inner">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-danger text-white">
                <h4 class="card-title mb-0">Update Blood Request #<?php echo $id; ?></h4>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Patient Name</label>
                            <input type="text" name="patient_name" class="form-control" value="<?php echo $data['patient_name']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Blood Group</label>
                            <select name="blood_group" class="form-select">
                                <?php $groups = ['A+','A-','B+','B-','O+','O-','AB+','AB-'];
                                foreach($groups as $g) {
                                    $sel = ($g == $data['blood_group']) ? 'selected' : '';
                                    echo "<option value='$g' $sel>$g</option>";
                                } ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Units Required</label>
                            <input type="number" name="units" class="form-control" value="<?php echo $data['units_required']; ?>" required>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label>Reason</label>
                            <textarea name="reason" class="form-control" rows="3"><?php echo $data['reason']; ?></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-danger px-5">Save Changes</button>
                    <a href="p_requests_list.php" class="btn btn-light ms-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>