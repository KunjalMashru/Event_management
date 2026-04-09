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

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    background: linear-gradient(135deg, #f5f7fa 0%, #e8eef5 100%);
    color:#333;
    overflow-x: hidden;
    min-height: 100vh;
}

/* NAVBAR */
nav{
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding:18px 20px;
    text-align:center;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
}

nav a{
    color:#0a1f44;
    margin:0 15px;
    text-decoration:none;
    font-weight: 500;
    transition: all 0.3s;
    position: relative;
    padding: 5px 0;
}

nav a::after{
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 3px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    transition: width 0.3s;
    border-radius: 2px;
}

nav a:hover{
    color: #667eea;
}

nav a:hover::after{
    width: 80%;
}

/* CONTAINER */
.container{
    max-width:800px;
    margin:50px auto;
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(10px);
    padding:50px 45px;
    border-radius:20px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    position: relative;
    overflow: hidden;
    animation: slideInUp 0.6s ease-out;
}

.container::before{
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
}

h2{
    text-align:center;
    margin-bottom:35px;
    font-size: 32px;
    font-weight: 700;
    background: linear-gradient(135deg, #0a1f44, #667eea);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* INPUT */
input{
    width:100%;
    padding:14px 16px;
    margin-top:12px;
    border-radius:10px;
    border:2px solid rgba(102, 126, 234, 0.2);
    background: rgba(255, 255, 255, 0.9);
    font-size: 15px;
    transition: all 0.3s;
}

input:focus{
    border-color:#667eea;
    outline:none;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    background: white;
}

/* BUTTON */
button{
    width:100%;
    margin-top:15px;
    padding:14px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-size: 16px;
    font-weight: 600;
    transition:all 0.3s;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

button:hover{
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
}

button:active{
    transform: translateY(-1px);
}

/* ERROR */
.error{
    color:#e74c3c;
    margin-top:15px;
    padding: 12px;
    background: rgba(231, 76, 60, 0.1);
    border-radius: 8px;
    border-left: 4px solid #e74c3c;
}

/* DETAILS */
.details{
    margin-top:35px;
    background: rgba(255, 255, 255, 0.9);
    padding:30px;
    border-radius:15px;
    border: 1px solid rgba(102, 126, 234, 0.2);
}

.details h3{
    font-size: 22px;
    font-weight: 600;
    color: #0a1f44;
    margin-bottom: 20px;
    margin-top: 25px;
    position: relative;
    padding-bottom: 10px;
}

.details h3:first-child{
    margin-top: 0;
}

.details h3::after{
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 50px;
    height: 3px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    border-radius: 2px;
}

.details p{
    margin: 12px 0;
    padding: 10px;
    background: rgba(102, 126, 234, 0.05);
    border-radius: 8px;
    transition: transform 0.3s;
}

.details p:hover{
    transform: translateX(5px);
}

.details p strong{
    color: #0a1f44;
    display: inline-block;
    min-width: 120px;
}

/* STATUS */
.status-box{
    padding:15px;
    border-radius:10px;
    margin-top:15px;
    font-weight:600;
    font-size: 16px;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.pending{
    background: linear-gradient(135deg, #fff3cd, #ffeaa7);
    color: #856404;
}

.process{
    background: linear-gradient(135deg, #cce5ff, #a8d8ff);
    color: #004085;
}

.approved{
    background: linear-gradient(135deg, #d4edda, #c3e6cb);
    color: #155724;
}

.rejected{
    background: linear-gradient(135deg, #f8d7da, #f5c6cb);
    color: #721c24;
}

/* PAYMENT */
.payment-section{
    margin-top:20px;
    display:none;
}

.success{
    color:#28a745;
    margin-top:15px;
    font-weight:600;
    text-align: center;
    padding: 10px;
    background: rgba(40, 167, 69, 0.1);
    border-radius: 8px;
}

/* LINKS */
.link-section{
    text-align:center;
    margin-top:20px;
}

.link-section a{
    display: inline-block;
    margin: 10px 5px;
    text-decoration: none;
}

.link-section button{
    width: auto;
    padding: 12px 30px;
    margin: 0;
}

.btn-cancel{
    background: linear-gradient(135deg, #dc3545, #c82333) !important;
}

.btn-edit{
    background: linear-gradient(135deg, #ffc107, #e0a800) !important;
    color: #000 !important;
}

.btn-admin{
    background: linear-gradient(135deg, #0a1f44, #1a3c7c) !important;
}

.forgot-link{
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
}

.forgot-link:hover{
    color: #764ba2;
    text-decoration: underline;
}

/* ANIMATIONS */
@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .container {
        padding: 40px 30px;
        margin: 30px 20px;
    }
    
    nav a {
        display: inline-block;
        margin: 5px 10px;
    }
}
</style>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</head>

<body>

<nav>
    <a href="home.php"><i class="fas fa-home"></i> Home</a>
    <a href="services.php"><i class="fas fa-concierge-bell"></i> Services</a>
    <a href="form.php"><i class="fas fa-calendar-plus"></i> Book Event</a>
</nav>

<div class="container">

<h2><i class="fas fa-search"></i> Verify Your Booking</h2>

<form method="POST">
    <input type="text" name="event_id" placeholder="Enter Event ID" required>
    <input type="password" name="password" placeholder="Enter Password" required>
    <button type="submit" name="check"><i class="fas fa-check-circle"></i> Check Booking</button>
</form>

<button type="button" class="btn-admin" onclick="window.location.href='Admin/admin_login.php'">
    <i class="fas fa-user-shield"></i> Admin Login
</button>

<p class="link-section">
    <a href="forget_password.php" class="forgot-link"><i class="fas fa-key"></i> Forgot Password?</a>
</p>

<?php if($error != ""){ ?>
<div class="error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
<?php } ?>

<?php if($data){ ?>

<div class="details">

<h3><i class="fas fa-info-circle"></i> Booking Details</h3>

<p><strong><i class="fas fa-user"></i> Name:</strong> <?php echo $data['name']; ?></p>
<p><strong><i class="fas fa-envelope"></i> Email:</strong> <?php echo $data['email']; ?></p>
<p><strong><i class="fas fa-phone"></i> Phone:</strong> <?php echo $data['phone']; ?></p>
<p><strong><i class="fas fa-calendar"></i> Event:</strong> <?php echo $data['event']; ?></p>
<p><strong><i class="fas fa-tags"></i> Type:</strong> <?php echo $data['event_type']; ?></p>
<p><strong><i class="fas fa-calendar-check"></i> From:</strong> <?php echo $data['from_date']; ?></p>
<p><strong><i class="fas fa-calendar-check"></i> To:</strong> <?php echo $data['to_date']; ?></p>
<p><strong><i class="fas fa-users"></i> Guests:</strong> <?php echo $data['guest']; ?></p>
<p><strong><i class="fas fa-comment"></i> Message:</strong> <?php echo $data['message']; ?></p>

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

<h3><i class="fas fa-tasks"></i> Booking Status</h3>
<div class="status-box <?php echo $class; ?>">
    <i class="fas fa-clock"></i> <?php echo $status; ?>
</div>

<h3><i class="fas fa-credit-card"></i> Payment Details</h3>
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
<p><strong><i class="fas fa-rupee-sign"></i> Amount:</strong> <?php echo $amount; ?></p>
<div class="status-box pending" id="paymentStatus">
    <i class="fas fa-wallet"></i> <?php echo $data['payment'] ?? 'Pending'; ?>
</div>

<div class="link-section">
    <a href="payment.php?event_id=<?php echo $data['event_id']; ?>">
        <button><i class="fas fa-money-bill-wave"></i> Make Payment</button>
    </a>
    
    <!-- Cancel Event -->
    <a href="cancel_booking.php?event_id=<?php echo $data['event_id']; ?>">
        <button class="btn-cancel"><i class="fas fa-times-circle"></i> Cancel Event</button>
    </a>

    <!-- Edit Booking -->
    <a href="edit_booking.php?event_id=<?php echo $data['event_id']; ?>">
        <button class="btn-edit"><i class="fas fa-edit"></i> Edit Event</button>
    </a>
</div>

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
