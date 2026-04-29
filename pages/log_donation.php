<?php
session_start();
require_once '../includes/db_connection.php';

if(isset($_POST['log_it'])) {
    $u_id = $_SESSION['user_id'];
    $d_date = $_POST['donation_date'];
    $units = $_POST['units'] ?? 1; // Default 1 unit agar user ne enter na kiya ho
    $disease_status = 'Pending'; // Default status jab tak medical test na ho jaye

    // 1. Update User's last donation date (for the 90-day timer)
    $upd = $conn->prepare("UPDATE users SET last_donation_date = ? WHERE id = ?");
    $upd->bind_param("si", $d_date, $u_id);
    
    // 2. Insert into donations table (using your exact columns)
    // Hum camp_id ko null rakh rahe hain agar ye hospital donation hai
    $ins = $conn->prepare("INSERT INTO donations (donor_id, units, donation_date, disease_screen) VALUES (?, ?, ?, ?)");
    $ins->bind_param("iiss", $u_id, $units, $d_date, $disease_status);

    if($upd->execute() && $ins->execute()) {
        header("Location: donor_dashboard.php?success=1");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<div class="card card-round shadow-sm p-4">
    <h5 class="fw-bold text-danger mb-3">Log a New Donation</h5>
    <form action="log_donation.php" method="POST">
        <label class="small text-muted">When did you donate?</label>
        <input type="date" name="donation_date" class="form-control mb-3" required>
        <button type="submit" name="log_it" class="btn btn-danger btn-sm w-100">Update My Timer</button>
    </form>
</div>