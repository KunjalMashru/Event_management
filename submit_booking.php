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

/* CARD */
.container{
    max-width:700px;
    margin:60px auto;
    background:white;
    padding:40px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

.success{
    font-size:60px;
    color:green;
}

.error{
    font-size:50px;
    color:red;
}

.event-box{
    background:#f4f7fb;
    padding:20px;
    margin:20px 0;
    border-radius:10px;
}

button{
    padding:12px 25px;
    margin-top:15px;
    border:none;
    border-radius:8px;
    background:#0a1f44;
    color:white;
    cursor:pointer;
}
button:hover{
    background:#132f66;
}

.link{
    display:block;
    margin-top:15px;
    color:#0a1f44;
    text-decoration:none;
}
</style>

</head>

<body>

<nav>
<a href="home.php">Home</a>
<a href="services.php">Services</a>
<a href="form.php">Book Event</a>
<a href="verify_booking.php">Verify Booking</a>
</nav>

<div class="container">

<?php if($success){ ?>

<div class="success">✔</div>

<h2>Booking Successful!</h2>

<p>Your event has been booked successfully.</p>

<div class="event-box">
<strong>Your Event ID:</strong><br>
<span style="font-size:22px;color:#0a1f44;">
<?php echo htmlspecialchars($event_id); ?>
</span>
</div>

<p>Please save this ID for tracking your booking.</p>

<button onclick="window.location.href='setpassword.php?event_id=<?php echo urlencode($event_id); ?>'">
Set Password
</button>

<a href="verify_booking.php" class="link">
Already have password? Track Booking →
</a>

<?php } else { ?>

<div class="error">✖</div>

<h2>Booking Failed</h2>
<p>Something went wrong. Please try again.</p>

<button onclick="window.location.href='form.php'">
Go Back
</button>

<?php } ?>

</div>

</body>
</html>