<?php
session_start();
require_once '../includes/db_connection.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['request_id'])) {
    $request_id = (int)$_POST['request_id'];
    $donor_id = $_SESSION['user_id'];
    $status = "Accepted"; // Ya "In Progress" jo bhi aapne rakha ho

    // Step 1: Check if the request is still pending
    $check = $conn->prepare("SELECT status FROM blood_requests WHERE id = ?");
    $check->bind_param("i", $request_id);
    $check->execute();
    $res = $check->get_result()->fetch_assoc();

    if ($res['status'] == 'Pending') {
        
        // Step 2: Update the request status
        $update = $conn->prepare("UPDATE blood_requests SET status = ?, donor_id = ? WHERE id = ?");
        $update->bind_param("sii", $status, $donor_id, $request_id);

        if ($update->execute()) {
            // Success: Aap donor ko unki history page par bhej sakte hain
            $_SESSION['msg'] = "Thank you! You have accepted this request. Please contact the hospital.";
            header("Location: my_donations.php?status=success");
            exit();
        } else {
            echo "Error updating record: " . $conn->error;
        }
    } else {
        // Agar pehle hi kisi ne accept kar liya ho
        $_SESSION['error'] = "This request has already been fulfilled or accepted by someone else.";
        header("Location: search_requests.php");
        exit();
    }
} else {
    // Agar koi direct file access kare
    header("Location: search_requests.php");
    exit();
}
?>