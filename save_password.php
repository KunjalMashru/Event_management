<?php
include("db.php");

$event_id = $_POST['event_id'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE bookings SET password=? WHERE event_id=?");
$stmt->bind_param("ss", $password, $event_id);

if($stmt->execute()){
    echo "success";
} else {
    echo "error";
}
?>