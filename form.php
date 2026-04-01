<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Event Booking - Paradise Planners</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    background:#f4f6fb;
}

/* HEADER */
.header{
    text-align:center;
    padding:30px 20px;
}

.logo-container{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:20px;
    flex-wrap:wrap;
}

.logo{
    width:150px;
}
/* NAVBAR */
nav{
    background:skyblue;
    position:sticky;
    top:0;
    z-index:1000;
}
.nav-links{
    list-style:none;
    display:flex;
}

.nav-links li{
    margin-left:20px;
}

.nav-links a{
    color:white;
    text-decoration:none;
}

.nav-links a:hover{
    color:#00c6ff;
}

/* HAMBURGER */
.menu-toggle{
    display:none;
    font-size:24px;
    color:white;
    cursor:pointer;
}

/* MOBILE */
@media(max-width:768px){

    .menu-toggle{
        display:block;
    }

    .nav-links{
        display:none;
        flex-direction:column;
        background:#061733;
        position:absolute;
        top:60px;
        right:0;
        width:200px;
        padding:10px;
    }

    .nav-links li{
        margin:10px 0;
    }

    .nav-links.show{
        display:flex;
    }
}
nav ul{
    display:flex;
    justify-content:center;
    list-style:none;
    flex-wrap:wrap;
}

nav ul li a{
    display:block;
    padding:15px 20px;
    color:white;
    text-decoration:none;
    transition:0.3s;
}

nav ul li a:hover{
    background:#003366;
}


/* FORM */
.form-container{
    max-width:650px;
    margin:50px auto;
    background:white;
    padding:35px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    margin-bottom:25px;
    color:#0a1f44;
}

label{
    display:block;
    margin-top:15px;
    font-weight:500;
}

input, select, textarea{
    width:100%;
    padding:10px;
    margin-top:5px;
    border-radius:6px;
    border:1px solid #ccc;
}

input:focus, select:focus, textarea:focus{
    outline:none;
    border-color:#0a1f44;
}

/* ERROR */
.error{
    color:red;
    font-size:13px;
    margin-top:3px;
}

/* BUTTON */
button{
    width:100%;
    margin-top:25px;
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

.link{
    text-align:center;
    margin-top:15px;
}
</style>
<script>
document.getElementById("menu-toggle").onclick = function(){
    document.getElementById("nav-links").classList.toggle("show");
}
</script>
</head>

<body>

<div class="header">
    <div class="logo-container">
        <img src="logo.jpg" class="logo">
        <div class="brand-text">
            <h3>Want to plan an Elegant Occasion?</h3>
            <h4>Let’s meet Paradise Planners</h4>
        </div>
    </div>
</div>

<nav>
    <div class="menu-toggle" id="menu-toggle">
        ☰
    </div>
    <ul class="nav-links" id="nav-links">
        <li><a href="home.php">Home</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a href="expertness.php">Expertness</a></li>
        <li><a href="pricing.php">Pricing</a></li>
        <li><a href="form.php">Let's Talk</a></li>
</ul>
</nav>

<div class="form-container">
<h2>Event Booking Form</h2>

<form id="bookingForm" action="submit_booking.php" method="POST">
<label>Enter Your Full Name:</label>
<input type="text" id="name" name="name">
<div class="error" id="nameError"></div>

<label>Enter Your Email:</label>
<input type="text" id="email" name="email">
<div class="error" id="emailError"></div>

<label>Enter Your Phone Number:</label>
<input type="text" id="phone" name="phone">
<div class="error" id="phoneError"></div>

<label>Choose an Event:</label>
<select id="event" name="event">
<option value="">Select Event</option>
<option value="Wedding">Wedding</option>
<option value="Destination-Wedding">Destination Wedding</option>
<option value="FormalParty">Formal Party</option>
<option value="BabyShower">Baby Shower</option>
<option value="Ann-Prashan">Ann-Prashan</option>
<option value="Namkaran">NamKaran Vidhi</option>
<option value="Birthday">Birthday Party</option>
<option value="TraditionalPooja">Traditional Pooja</option>
<option value="Concert">Concert</option>
<option value="Other">Other</option>
</select>
<div class="error" id="eventError"></div>


<label>Choose an Event Type:</label>
<select id="event_type" name="event_type">
<option value="">Select Event Type</option>
<option value="Budget-Friendly">Budget-Friendly</option>
<option value="Big-Budget">Big-Budget</option>
<option value="ExtraOrdinary">Extra Ordinary</option>
</select>
<div class="error" id="typeError"></div>

<label>Enter From Date:</label>
<input type="date" id="from_date" name="from_date">
<div class="error" id="fromError"></div>

<label>Enter To Date:</label>
<input type="date" id="to_date" name="to_date">
<div class="error" id="toError"></div>

<label>Enter Number of Guests:</label>
<input type="text" id="guest" name="guest">
<div class="error" id="guestError"></div>

<label>Enter Your Message:</label>
<textarea name="message"></textarea>

<button type="submit">Submit Booking</button>


<div class="link">
<p>Already booked? <a href="verify_booking.php">Track here</a></p>
</div>

</form>
</div>

<script>
$("#bookingForm").submit(function(e){

let valid = true;
$(".error").text("");

let name = $("#name").val().trim();
let email = $("#email").val().trim();
let phone = $("#phone").val().trim();
let event = $("#event").val();
let type = $("#event_type").val();
let from = $("#from_date").val();
let to = $("#to_date").val();
let guest = $("#guest").val().trim();

/* NAME */
if(name === ""){
    $("#nameError").text("Enter your name");
    valid = false;
}

/* EMAIL */
let pattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
if(email === ""){
    $("#emailError").text("Enter Valid Email");
    valid = false;
}
else if(!pattern.test(email)){
    $("#emailError").text("Invalid email");
    valid = false;
}

/* PHONE */
if(phone === ""){
    $("#phoneError").text("Enter phone number");
    valid = false;
}
else if(!/^[0-9]{10}$/.test(phone)){
    $("#phoneError").text("Enter valid 10 digit number");
    valid = false;
}

/* EVENT */
if(event === ""){
    $("#eventError").text("Select event");
    valid = false;
}

/* TYPE */
if(type === ""){
    $("#typeError").text("Select type");
    valid = false;
}

/* DATES */
if(from === ""){
    $("#fromError").text("Select start date");
    valid = false;
}
if(to === ""){
    $("#toError").text("Select end date");
    valid = false;
}
if(from !== "" && to !== "" && from > to){
    $("#toError").text("End date must be after start");
    valid = false;
}

/* GUEST */
if(guest === ""){
    $("#guestError").text("Enter guests");
    valid = false;
}
else if(!/^[0-9]+$/.test(guest)){
    $("#guestError").text("Only numbers allowed");
    valid = false;
}

if(!valid){
    e.preventDefault();
}

});
</script>

</body>
</html>