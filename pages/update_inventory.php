<?php
session_start();
// Using your required link structure
require_once '../includes/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bg = $_POST['blood_group'];
    $units_to_remove = (int)$_POST['unit_count'];
    $action = $_POST['action_type'];

    if ($action == 'remove') {
        // STEP 1: Check current stock level first
        $check_stmt = $conn->prepare("SELECT total_units FROM blood_inventory WHERE blood_group = ?");
        $check_stmt->bind_param("s", $bg);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        $row = $result->fetch_assoc();
        $current_stock = $row['total_units'];

        // STEP 2: Logic Check - Prevent negative numbers
        if ($units_to_remove > $current_stock) {
            $_SESSION['error_msg'] = "Cannot remove $units_to_remove units. Only $current_stock units of $bg are available.";
            header("Location: inventory.php");
            exit();
        }

        // STEP 3: If safe, proceed with removal
        $stmt = $conn->prepare("UPDATE blood_inventory SET total_units = total_units - ? WHERE blood_group = ?");
    } else {
        // If adding, no upper limit check is usually needed
        $stmt = $conn->prepare("UPDATE blood_inventory SET total_units = total_units + ? WHERE blood_group = ?");
    }

    $stmt->bind_param("is", $units_to_remove, $bg);

    if ($stmt->execute()) {
        $_SESSION['success_msg'] = "Inventory for <strong>$bg</strong> updated successfully.";
    } else {
        $_SESSION['error_msg'] = "Database Error: Could not update inventory.";
    }
    
    $stmt->close();
    header("Location: inventory.php");
    exit();
}
?>