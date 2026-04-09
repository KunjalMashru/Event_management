<?php
include("db.php");

$data = null;
$error = "";

if(isset($_POST['check'])){

    $event_id = $_POST['event_id'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM bookings WHERE event_id=?");
    $stmt->bind_param("s",$event_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();

        if(password_verify($password, $row['password'])){
            $data = $row;
        } else {
            $error = "Invalid Password!";
        }

    } else {
        $error = "Event ID not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Verify Booking - Paradise Planners</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:linear-gradient(to right,#0a1f44,#1a3c7c);
}

/* NAVBAR */
nav{
    background:#061733;
    padding:15px;
    text-align:center;
}
nav a{
    color:white;
    margin:0 20px;
    text-decoration:none;
}
nav a:hover{
    color:#00c6ff;
}

/* CONTAINER */
.container{
    max-width:750px;
    margin:60px auto;
    background:white;
    padding:40px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

/* INPUT */
input{
    width:100%;
    padding:12px;
    margin-top:10px;
    border-radius:8px;
    border:1px solid #ccc;
}
input:focus{
    border-color:#0a1f44;
    outline:none;
}

/* BUTTON */
button{
    width:100%;
    margin-top:15px;
    padding:12px;
    background:#0a1f44;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
}
button:hover{
    background:#132f66;
}

/* ERROR */
.error{
    color:red;
    margin-top:10px;
}

/* DETAILS */
.details{
    margin-top:30px;
    background:#f4f7fb;
    padding:20px;
    border-radius:10px;
}

/* STATUS */
.status-box{
    padding:12px;
    border-radius:8px;
    margin-top:10px;
    font-weight:500;
}

.pending{
    background:#fff3cd;
}
.process{
    background:#cce5ff;
}
.approved{
    background:#d4edda;
}
.rejected{
    background:#f8d7da;
    color:#721c24;
}

/* PAYMENT */
.payment-section{
    margin-top:20px;
    display:none;
}

.success{
    color:green;
    margin-top:10px;
    font-weight:500;
}
</style>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</head>

<body>

<nav>
<a href="home.php">Home</a>
<a href="services.php">Services</a>
<a href="form.php">Book Event</a>
</nav>

<div class="container">

<h2 style="text-align:center;">Verify Your Booking</h2>

<form method="POST">
<input type="text" name="event_id" placeholder="Enter Event ID">
<input type="password" name="password" placeholder="Enter Password">
<button type="submit" name="check">Check Booking</button>
</form>
<button type="button" onclick="window.location.href='Admin/admin_login.php'">
Admin Login
</button>
<p style="margin-top:10px;text-align:center;">
<a href="forget_password.php" style="color:#00c6ff;">Forgot Password?</a>
</p>

<?php if($error != ""){ ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<?php if($data){ ?>

<div class="details">

<h3>Booking Details</h3>

<p><strong>Name:</strong> <?php echo $data['name']; ?></p>
<p><strong>Email:</strong> <?php echo $data['email']; ?></p>
<p><strong>Phone:</strong> <?php echo $data['phone']; ?></p>
<p><strong>Event:</strong> <?php echo $data['event']; ?></p>
<p><strong>Type:</strong> <?php echo $data['event_type']; ?></p>
<p><strong>From:</strong> <?php echo $data['from_date']; ?></p>
<p><strong>To:</strong> <?php echo $data['to_date']; ?></p>
<p><strong>Guests:</strong> <?php echo $data['guest']; ?></p>
<p><strong>Message:</strong> <?php echo $data['message']; ?></p>

<?php
$status = $data['status'] ?? 'In Process';

$class = "process";

if($status == "Approved"){
    $class = "approved";
}
elseif($status == "Rejected"){
    $class = "rejected";
}
elseif($status == "In Process"){
    $class = "process";
}
?>

<div class="status-box <?php echo $class; ?>">
    <?php echo $status; ?>
</div>

<h3>Payment Details</h3>
<?php
if($data['event']=='Budget-Friendly'){
    $amount = "₹1,00,000";
}
else if($data['event']=='Big-Budget'){
    $amount = "₹2,00,000";
}
else{
    $amount = "₹5,00,000";
}
?>
<p><strong>Amount:</strong> <?php echo $amount; ?></p>
<div class="status-box pending" id="paymentStatus">
<?php echo $data['payment'] ?? 'Pending'; ?>
</div>

<button onclick="window.location.href='payment.php?event_id=<?php echo $data['event_id']; ?>'">
Make Payment
</button>
<br>

<!-- Cancel Event -->
<a href="cancel_booking.php?event_id=<?php echo $data['event_id']; ?>">
    <button style="background:#dc3545;">Cancel Event</button>
</a>

<!-- Edit Booking -->
<a href="edit_booking.php?event_id=<?php echo $data['event_id']; ?>">
    <button style="background:#ffc107;color:black;margin-top:10px;">
        Edit Event
    </button>
</a>

<div class="payment-section" id="paymentSection">
<input type="text" id="upi" placeholder="Enter UPI ID">
<button id="payBtn">Pay Now</button>
<div class="success" id="msg"></div>
</div>

</div>

<?php } ?>

</div>

<script>
$("#payToggle").click(function(e){
    e.preventDefault();
    $("#paymentSection").slideToggle();
});

$("#payBtn").click(function(){

let upi = $("#upi").val();

if(upi === ""){
    alert("Enter UPI ID");
}
else{
    $("#msg").text("Payment Successful!");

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
</script>

</body>
</html>