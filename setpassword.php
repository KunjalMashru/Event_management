<?php
include("db.php");

$event_id = $_GET['event_id'];

if(isset($_POST['set_password'])){
    $pass = $_POST['password'];
    $cpass = $_POST['confirm_password'];

    if($pass == $cpass){
        $hashed = password_hash($pass, PASSWORD_DEFAULT);

        $sql = "UPDATE bookings SET password='$hashed' WHERE event_id='$event_id'";

        if($conn->query($sql)){
            echo "<script>
            alert('Password Set Successfully!');
            window.location='verify_booking.php';
            </script>";
        }
    } else {
        echo "Passwords do not match";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Set Password</title>
</head>
<body>

<h2>Set Password for Event ID: <?php echo $event_id; ?></h2>

<form method="POST">
<input type="password" name="password" placeholder="Enter Password" required><br><br>
<input type="password" name="confirm_password" placeholder="Confirm Password" required><br><br>
<button name="set_password">Set Password</button>
</form>

</body>
</html>