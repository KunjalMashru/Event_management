<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = intval($_POST['booking_id']);
    $action = $_POST['action'];
    
    if ($action === 'accept') {
        // Update status to Confirmed
        $stmt = $conn->prepare("UPDATE bookings SET status='Confirmed' WHERE id=?");
        $stmt->bind_param("i", $booking_id);
        
        if ($stmt->execute()) {
            header("Location: manage_bookings.php?success=booking_accepted");
        } else {
            header("Location: manage_bookings.php?error=update_failed");
        }
        $stmt->close();
        
    } elseif ($action === 'reject') {
        // Update status to Rejected
        $stmt = $conn->prepare("UPDATE bookings SET status='Rejected' WHERE id=?");
        $stmt->bind_param("i", $booking_id);
        
        if ($stmt->execute()) {
            header("Location: manage_bookings.php?success=booking_rejected");
        } else {
            header("Location: manage_bookings.php?error=update_failed");
        }
        $stmt->close();
        
    } elseif ($action === 'payment') {
        // Update payment status and amount
        $payment_amount = floatval($_POST['payment_amount']);
        
        $stmt = $conn->prepare("UPDATE bookings SET payment_status='Paid', payment_amount=? WHERE id=?");
        $stmt->bind_param("di", $payment_amount, $booking_id);
        
        if ($stmt->execute()) {
            header("Location: manage_bookings.php?success=payment_recorded");
        } else {
            header("Location: manage_bookings.php?error=payment_failed");
        }
        $stmt->close();
    }
} else {
    header("Location: manage_bookings.php?error=invalid_request");
}

exit;
?>
