<?php
session_start();
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';

require_role(['Admin'], 'login.php');

if (isset($_GET['id']) && isset($_GET['status']) && isset($_GET['csrf'])) {
    if (!verify_csrf_token($_GET['csrf'])) {
        $_SESSION['msg'] = "<span class='text-danger fw-bold'>Failed:</span> Invalid request token.";
        header("Location: pending_requests.php");
        exit();
    }

    $id = (int)$_GET['id'];
    $status = trim((string)$_GET['status']);

    if (!in_array($status, ['Approved', 'Rejected', 'Pending'], true)) {
        $_SESSION['msg'] = "<span class='text-danger fw-bold'>Failed:</span> Invalid status.";
        header("Location: pending_requests.php");
        exit();
    }

    // 1. Fetch the request details (Blood Group and Units) before updating
    $req_query = $conn->prepare("SELECT blood_group, units_required FROM blood_requests WHERE id = ?");
    $req_query->bind_param("i", $id);
    $req_query->execute();
    $request = $req_query->get_result()->fetch_assoc();
    
    if (!$request) {
        $_SESSION['msg'] = "<span class='text-danger fw-bold'>Failed:</span> Request not found.";
        header("Location: pending_requests.php");
        exit();
    }

    $bg = $request['blood_group'];
    $units_needed = (int)$request['units_required'];

    if ($status == 'Approved') {
        // 2. Check if we actually have enough blood in stock
        $inv_query = $conn->prepare("SELECT total_units FROM blood_inventory WHERE blood_group = ?");
        $inv_query->bind_param("s", $bg);
        $inv_query->execute();
        $inv_result = $inv_query->get_result()->fetch_assoc();
        $current_stock = $inv_result['total_units'];

        if ($current_stock >= $units_needed) {
            // 3. Subtract from Inventory
            $update_inv = $conn->prepare("UPDATE blood_inventory SET total_units = total_units - ? WHERE blood_group = ?");
            $update_inv->bind_param("is", $units_needed, $bg);
            $update_inv->execute();

            // 4. Mark request as Approved
            $stmt = $conn->prepare("UPDATE blood_requests SET status = 'Approved' WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            
            $_SESSION['msg'] = "<span class='text-success fw-bold'>Success:</span> $units_needed units of $bg deducted from stock and request approved.";
        } else {
            $_SESSION['msg'] = "<span class='text-danger fw-bold'>Failed:</span> Not enough $bg blood in stock (Current: $current_stock units).";
        }
    } else {
        // If the status is 'Rejected' or anything else, just update the status
        $stmt = $conn->prepare("UPDATE blood_requests SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $_SESSION['msg'] = "Request has been marked as <strong>$status</strong>.";
    }
}

// Redirect back to pending requests
header("Location: pending_requests.php");
exit();