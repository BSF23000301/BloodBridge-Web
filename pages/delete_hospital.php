<?php
session_start();
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';

require_role(['Admin'], 'login.php');

if (isset($_GET['id']) && isset($_GET['csrf'])) {
    if (!verify_csrf_token($_GET['csrf'])) {
        $_SESSION['error_msg'] = 'Invalid delete request token.';
        header("Location: manage_hospitals.php");
        exit();
    }

    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM hospitals WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['success_msg'] = "Hospital successfully removed.";
    }
    $stmt->close();
}

header("Location: manage_hospitals.php");
exit();
?>