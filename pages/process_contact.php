<?php
session_start();
require_once '../includes/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check CSRF
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['msg'] = "Security Token Invalid.";
        $_SESSION['msg_type'] = "danger";
        header("Location: contact.php");
        exit();
    }

    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $status  = "Pending";

    $sql = "INSERT INTO `contact_messages` (`name`, `email`, `subject`, `message`, `status`) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $email, $subject, $message, $status);

    if ($stmt->execute()) {
        $_SESSION['msg'] = "Success! Your message has been sent.";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['msg'] = "Error: Database is offline. Contact us at +92-343-8897337";
        $_SESSION['msg_type'] = "danger";
    }

    header("Location: contact.php");
    exit();
}