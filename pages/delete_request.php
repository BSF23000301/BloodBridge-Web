<?php
session_start();
require_once '../includes/db_connection.php';

if (isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $id = (int)$_GET['id'];
    $user_id = (int)$_SESSION['user_id'];

    // Security: Sirf apni pending request delete kar sakein
    $stmt = $conn->prepare("DELETE FROM blood_requests WHERE id = ? AND user_id = ? AND (status = 'Pending' OR status IS NULL)");
    $stmt->bind_param("ii", $id, $user_id);

    if ($stmt->execute()) {
        header("Location: my_requests.php?msg=deleted");
    } else {
        header("Location: my_requests.php?msg=error");
    }
}
exit();
?>