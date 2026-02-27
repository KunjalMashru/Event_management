<?php
// Demo Data (Later you can connect with database)
$event_id = "123456"; 
$password = "admin123";

$name = "Kunjal Mashru";
$email = "kunjal@email.com";
$phone = "9876543210";
$event = "Wedding";
$event_type = "Big-Budget Event";
$from_date = "2026-03-10";
$to_date = "2026-03-12";
$guest = "300";
$message = "Royal Theme Wedding";
$event_status = "In Process";
$payment_status = "Pending";
$amount = "₹50,000";
?>

<!DOCTYPE html>
<html>
<head>
<title>Verify Booking - Paradise Planners</title>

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

/* Container */
.container{
    max-width:800px;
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

input{
    width:100%;
    padding:12px;
    margin-top:10px;
    border-radius:8px;
    border:1px solid #ccc;
}

button{
    margin-top:15px;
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

.details{
    display:none;
    margin-top:30px;
    background:#f4f8fb;
    padding:20px;
    border-radius:10px;
}

.status-box{
    padding:12px;
    border-radius:8px;
    margin-top:10px;
    font-weight:500;
}

.pending{
    background:#fff3cd;
    color:#856404;
}

.approved{
    background:#d4edda;
    color:#155724;
}

.process{
    background:#cce5ff;
    color:#004085;
}

.payment-section{
    display:none;
    margin-top:20px;
}
.success{
    color:green;
    margin-top:10px;
    font-weight:500;
}
</style>
</head>

<body>

<nav>
<a href="home.php">Home</a>
<a href="services.php">Services</a>
<a href="form.php">Book Event</a>
</nav>

<div class="container">

<h2>Verify Your Booking</h2>

<input type="text" id="event_id" placeholder="Enter Event ID">
<input type="password" id="password" placeholder="Enter Password">

<button id="checkBtn">Check Booking Details</button>

<div class="details" id="detailsSection">

<h3>Booking Details</h3>

<p><strong>Name:</strong> <?php echo $name; ?></p>
<p><strong>Email:</strong> <?php echo $email; ?></p>
<p><strong>Phone:</strong> <?php echo $phone; ?></p>
<p><strong>Event:</strong> <?php echo $event; ?></p>
<p><strong>Event Type:</strong> <?php echo $event_type; ?></p>
<p><strong>From:</strong> <?php echo $from_date; ?></p>
<p><strong>To:</strong> <?php echo $to_date; ?></p>
<p><strong>Guests:</strong> <?php echo $guest; ?></p>
<p><strong>Message:</strong> <?php echo $message; ?></p>

<h3>Event Status</h3>
<div class="status-box process" id="eventStatus">
<?php echo $event_status; ?>
</div>

<h3>Payment Details</h3>
<p><strong>Total Amount:</strong> <?php echo $amount; ?></p>

<div class="status-box pending" id="paymentStatus">
<?php echo $payment_status; ?>
</div>

<div class="payment-section" id="paymentSection">
<input type="text" id="upi" placeholder="Enter UPI ID">
<button id="payBtn">Make Payment</button>
<div class="success" id="paymentMsg"></div>
<button id="anotherEventBtn" onclick="window.location.href='form.php'">Book Another Event</button>
</div>

</div>

</div>

<script>
$(document).ready(function(){

$("#checkBtn").click(function(){

let enteredID = $("#event_id").val();
let enteredPass = $("#password").val();

if(enteredID === "<?php echo $event_id; ?>" && 
   enteredPass === "<?php echo $password; ?>"){

    $("#detailsSection").slideDown();
    $("#paymentSection").show();

}else{
    alert("Invalid Event ID or Password");
}

});


$("#payBtn").click(function(){

let upi = $("#upi").val();

if(upi === ""){
    alert("Enter UPI ID");
}
else{
    $("#paymentMsg").text("Payment Successful!");
    $("#paymentStatus")
        .removeClass("pending")
        .addClass("approved")
        .text("Paid");

    $("#eventStatus")
        .removeClass("process")
        .addClass("approved")
        .text("Approved");

    $("#paymentSection").hide();
}

});

});
</script>

</body>
</html>