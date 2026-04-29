<?php
session_start();
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';

require_role(['Admin'], 'login.php');

if (isset($_GET['id']) && isset($_GET['csrf'])) {
    if (!verify_csrf_token($_GET['csrf'])) {
        $_SESSION['error_msg'] = 'Invalid delete request token.';
        header("Location: view_donors.php");
        exit();
    }

    $id = (int)$_GET['id'];

    // Prepared statement to safely delete
    $stmt = $conn->prepare("DELETE FROM donors WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['success_msg'] = "Donor successfully deleted.";
    } else {
        $_SESSION['error_msg'] = "Error deleting donor.";
    }
    $stmt->close();
}

// Redirect back to the view page
header("Location: view_donors.php");
exit();
?>