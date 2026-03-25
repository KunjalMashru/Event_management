<?php
include("db.php");

$event_id = $_POST['event_id'];
$upi = $_POST['upi'];

$sql = "UPDATE bookings 
SET payment_status='Paid', status='Approved' 
WHERE event_id='$event_id'";

if($conn->query($sql)){
    echo "<script>
    alert('Payment Successful! Event Approved');
    window.location='verify_booking.php';
    </script>";
}
?>