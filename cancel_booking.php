<?php
include("db.php");

if(!isset($_GET['event_id'])){
    die("Invalid Request");
}

$event_id = $_GET['event_id'];

$stmt = $conn->prepare("UPDATE bookings SET status=? WHERE event_id=?");
$status = "Cancelled";
$stmt->bind_param("ss", $status, $event_id);

if($stmt->execute()){
    $stmt->close();
    header("Location: verify_booking.php");
    exit;
}
else{
    die("Error cancelling booking");
}
?>