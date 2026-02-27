<?php
// Get form data
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$event = $_POST['event'];
$event_type = $_POST['event_type'];
$from_date = $_POST['from_date'];
$to_date = $_POST['to_date'];
$guest = $_POST['guest'];
$message = $_POST['message'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Booking Confirmation - Paradise Planners</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<script src="C:\laragon\www\Project\Event_management\jquery-4.0.0.js"></script>

<style>
body{
    font-family:'Poppins', sans-serif;
    background:#f8f9fa;
    margin:0;
}

/* Navbar */
nav{
    background:skyblue;
    padding:15px;
    text-align:center;
}
nav a{
    color:white;
    text-decoration:none;
    margin:0 20px;
}

/* Card */
.container{
    max-width:750px;
    margin:50px auto;
    background:white;
    padding:40px;
    border-radius:15px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
}

h2{
    text-align:center;
    margin-bottom:25px;
}

.event-id-box span{
    color:#003366;
    font-weight:600;
    font-size:20px;
}

.details{
    background:#f4f8fb;
    padding:20px;
    border-radius:10px;
    margin-bottom:30px;
}

.details p{
    margin:8px 0;
}

input{
    width:100%;
    padding:12px;
    margin-top:8px;
    border-radius:8px;
    border:1px solid #ccc;
}

button{
    margin-top:20px;
    padding:12px;
    width:100%;
    background:#003366;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

button:hover{
    background:#001f3f;
}

.success{
    color:green;
    margin-top:15px;
    text-align:center;
    font-weight:500;
}

.track-btn{
    display:none;
    margin-top:20px;
    text-align:center;
}
.track-btn a{
    text-decoration:none;
    background:skyblue;
    padding:10px 20px;
    color:white;
    border-radius:8px;
}
</style>
</head>

<body>

<nav>
<a href="home.php">Home</a>
<a href="services.php">Services</a>
<a href="verify_booking.php">Track Booking</a>
</nav>

<?php
$event_id = rand(100000, 999999); 
?>


<div class="container">

<h2>Booking Details</h2>
<div class="details">
<div class="event-id-box" align="center">
    🎉 Your Booking Event ID is: <br>
    <span>
        <?php echo $event_id; ?></span>
    <br><small>Please save this ID to track your booking.</small>
</div>
<p><strong>Name:</strong> <?php echo $name; ?></p>
<p><strong>Email:</strong> <?php echo $email; ?></p>
<p><strong>Phone:</strong> <?php echo $phone; ?></p>
<p><strong>Event:</strong> <?php echo $event; ?></p>
<p><strong>Event Type:</strong> <?php echo $event_type; ?></p>
<p><strong>From:</strong> <?php echo $from_date; ?></p>
<p><strong>To:</strong> <?php echo $to_date; ?></p>
<p><strong>Guests:</strong> <?php echo $guest; ?></p>
<p><strong>Message:</strong> <?php echo $message; ?></p>
</div>

<h2>Set Your Booking Password</h2>

<input type="password" id="password" placeholder="Enter Password">
<input type="password" id="confirm_password" placeholder="Confirm Password">

<button id="setPasswordBtn">Set Password</button>

<div class="success" id="successMsg"></div>

<div class="track-btn" id="trackOption">
    <a href="verify_booking.php">Go To Track Booking</a>
</div>

</div>

<script>
$(document).ready(function(){

$("#setPasswordBtn").click(function(){

let pass = $("#password").val();
let confirmPass = $("#confirm_password").val();

if(pass === "" || confirmPass === ""){
    alert("Both fields are required!");
}
else if(pass.length < 6){
    alert("Password must be at least 6 characters.");
}
else if(pass !== confirmPass){
    alert("Passwords do not match!");
}
else{
    $("#successMsg").text("Password set successfully!");
    $("#trackOption").fadeIn();
}

});

});
</script>

</body>
</html>