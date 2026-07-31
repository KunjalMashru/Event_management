<?php
include("db.php");

// Ensure required fields
$fields = ['name','email','phone','event','event_type','from_date','to_date','guest','message'];
foreach ($fields as $f) {
    if (!isset($_POST[$f]) || trim($_POST[$f]) === '') {
        die("Missing field: $f");
    }
}

// sanitize
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);
$event = trim($_POST['event']);
$event_type = trim($_POST['event_type']);
$from_date = trim($_POST['from_date']);
$to_date = trim($_POST['to_date']);
$guest = intval($_POST['guest']);
$message = trim($_POST['message']);

// validation
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email");
}
if (!preg_match('/^[0-9]{10}$/', $phone)) {
    die("Invalid phone");
}
if ($from_date > $to_date) {
    die("From date must not be after To date");
}

// generate unique event id
do {
    $event_id = "Event" . rand(10000,99999);
    $stmt = $conn->prepare("SELECT 1 FROM bookings WHERE event_id=?");
    $stmt->bind_param("s",$event_id);
    $stmt->execute();
    $stmt->store_result();
    $exists = $stmt->num_rows > 0;
    $stmt->close();
} while($exists);

// insert
$stmt = $conn->prepare("
INSERT INTO bookings
(event_id,name,email,phone,event,event_type,from_date,to_date,guest,message)
VALUES (?,?,?,?,?,?,?,?,?,?)
");

$stmt->bind_param(
"ssssssssis",
$event_id,$name,$email,$phone,$event,$event_type,$from_date,$to_date,$guest,$message
);

$success = false;

if($stmt->execute()){
    $success = true;
}
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
<title>Booking Status - Paradise Planners</title>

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

/* CARD */
.container{
    max-width:750px;
    margin:60px auto;
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(10px);
    padding:50px 45px;
    border-radius:20px;
    text-align:center;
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

.success-icon{
    font-size:80px;
    color:#28a745;
    margin-bottom: 20px;
    animation: bounceIn 0.8s;
}

.error-icon{
    font-size:80px;
    color:#dc3545;
    margin-bottom: 20px;
    animation: shake 0.5s;
}

h2{
    font-size: 36px;
    font-weight: 700;
    background: linear-gradient(135deg, #0a1f44, #667eea);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 15px;
}

p{
    font-size: 17px;
    color: #666;
    margin-bottom: 20px;
}

.event-box{
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
    padding:30px;
    margin:30px 0;
    border-radius:15px;
    border: 2px solid rgba(102, 126, 234, 0.3);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.2);
}

.event-box strong{
    display: block;
    font-size: 16px;
    color: #0a1f44;
    margin-bottom: 10px;
}

.event-id{
    font-size:28px;
    font-weight:700;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: 2px;
    display: inline-block;
    padding: 10px 20px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

button{
    padding:14px 30px;
    margin-top:20px;
    border:none;
    border-radius:10px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color:white;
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

.link{
    display:block;
    margin-top:20px;
    color:#667eea;
    text-decoration:none;
    font-weight: 500;
    transition: all 0.3s;
}

.link:hover{
    color:#764ba2;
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

@keyframes bounceIn {
    0% {
        transform: scale(0);
        opacity: 0;
    }
    50% {
        transform: scale(1.2);
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    10%, 30%, 50%, 70%, 90% { transform: translateX(-10px); }
    20%, 40%, 60%, 80% { transform: translateX(10px); }
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .container {
        padding: 40px 30px;
        margin: 40px 20px;
    }
    
    h2 {
        font-size: 28px;
    }
    
    .event-id {
        font-size: 22px;
    }
    
    nav a {
        display: inline-block;
        margin: 5px 10px;
    }
}
</style>

</head>

<body>

<nav>
    <a href="home.php"><i class="fas fa-home"></i> Home</a>
    <a href="services.php"><i class="fas fa-concierge-bell"></i> Services</a>
    <a href="form.php"><i class="fas fa-calendar-plus"></i> Book Event</a>
    <a href="verify_booking.php"><i class="fas fa-search"></i> Verify Booking</a>
</nav>

<div class="container">

<?php if($success){ ?>

<div class="success-icon">
    <i class="fas fa-check-circle"></i>
</div>

<h2>Booking Successful!</h2>

<p>Your event has been booked successfully.</p>

<div class="event-box">
    <strong><i class="fas fa-ticket-alt"></i> Your Event ID:</strong>
    <div class="event-id">
        <?php echo htmlspecialchars($event_id); ?>
    </div>
</div>

<p><i class="fas fa-exclamation-triangle" style="color: #ffc107;"></i> Please save this ID for tracking your booking.</p>

<button onclick="window.location.href='setpassword.php?event_id=<?php echo urlencode($event_id); ?>'">
    <i class="fas fa-key"></i> Set Password
</button>

<a href="verify_booking.php" class="link">
    <i class="fas fa-search"></i> Already have password? Track Booking →
</a>

<?php } else { ?>

<div class="error-icon">
    <i class="fas fa-times-circle"></i>
</div>

<h2>Booking Failed</h2>
<p>Something went wrong. Please try again.</p>

<button onclick="window.location.href='form.php'">
    <i class="fas fa-arrow-left"></i> Go Back
</button>

<?php } ?>

</div>

</body>
</html>
