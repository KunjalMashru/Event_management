<?php
include("db.php");

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$event = $_POST['event'];
$event_type = $_POST['event_type'];
$from_date = $_POST['from_date'];
$to_date = $_POST['to_date'];
$guest = $_POST['guest'];
$message = $_POST['message'];

/* RANDOM EVENT ID */
$event_id = "EVT" . rand(10000,99999);

/* INSERT WITHOUT PASSWORD */
$sql = "INSERT INTO bookings 
(event_id,name,email,phone,event,event_type,from_date,to_date,guest,message) 
VALUES 
('$event_id','$name','$email','$phone','$event','$event_type','$from_date','$to_date','$guest','$message')";

if($conn->query($sql)){
    header("Location: set_password.php?event_id=$event_id");
} else {
    echo "Error: " . $conn->error;
}
?>