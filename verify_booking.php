<?php
include("db.php");

$data = null;

if(isset($_POST['check'])){
    $event_id = $_POST['event_id'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM bookings WHERE event_id='$event_id'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();

        if(password_verify($password, $row['password'])){
            $data = $row;
        } else {
            echo "<script>alert('Invalid Password');</script>";
        }
    } else {
        echo "<script>alert('Invalid Event ID');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Verify Booking - Paradise Planners</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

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

<form method="POST">
<input type="text" name="event_id" placeholder="Enter Event ID" required>
<input type="password" name="password" placeholder="Enter Password" required>
<button name="check">Check Booking Details</button>
</form>

<?php if($data){ ?>

<div class="details">

<h3>Booking Details</h3>

<p><strong>Name:</strong> <?php echo $data['name']; ?></p>
<p><strong>Email:</strong> <?php echo $data['email']; ?></p>
<p><strong>Phone:</strong> <?php echo $data['phone']; ?></p>
<p><strong>Event:</strong> <?php echo $data['event']; ?></p>
<p><strong>Event Type:</strong> <?php echo $data['event_type']; ?></p>
<p><strong>From:</strong> <?php echo $data['from_date']; ?></p>
<p><strong>To:</strong> <?php echo $data['to_date']; ?></p>
<p><strong>Guests:</strong> <?php echo $data['guest']; ?></p>
<p><strong>Message:</strong> <?php echo $data['message']; ?></p>

<h3>Event Status</h3>

<div class="status-box 
<?php 
if($data['status']=='Pending') echo 'pending';
elseif($data['status']=='Approved') echo 'approved';
else echo 'process';
?>">
<?php echo $data['status']; ?>
</div>

<h3>Payment Details</h3>
<p><strong>Total Amount:</strong> ₹50,000</p>

<div class="status-box 
<?php echo ($data['payment_status']=='Paid') ? 'approved' : 'pending'; ?>">
<?php echo $data['payment_status']; ?>
</div>

<?php if($data['payment_status'] == "Pending"){ ?>

<div class="payment-section">

<form action="payment.php" method="POST">
<input type="hidden" name="event_id" value="<?php echo $data['event_id']; ?>">
<input type="text" name="upi" placeholder="Enter UPI ID" required>
<button>Make Payment</button>
</form>

</div>

<?php } ?>

<button onclick="window.location.href='form.php'">Book Another Event</button>

</div>

<?php } ?>

</div>

</body>
</html>