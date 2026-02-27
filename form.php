<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Event Booking - Paradise Planners</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- jQuery CDN -->
<script src="C:\laragon\www\Project\Event_management\jquery-4.0.0.js"></script>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    background:#f8f9fa;
    color:#333;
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
    height:auto;
}

.brand-text{
    text-align:left;
}

.brand-text h4{
    color:gray;
}

/* NAVBAR */
nav{
    background:skyblue;
    position:sticky;
    top:0;
    z-index:1000;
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

/* FORM SECTION */
.form-section{
    max-width:700px;
    margin:60px auto;
    background:white;
    padding:40px;
    border-radius:15px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
}

.form-section h2{
    text-align:center;
    margin-bottom:30px;
}

form{
    display:flex;
    flex-direction:column;
}

label{
    margin-top:15px;
    font-weight:500;
}

input, select, textarea{
    padding:12px;
    margin-top:5px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:14px;
}

input:focus, select:focus, textarea:focus{
    outline:none;
    border-color:skyblue;
}

button{
    margin-top:25px;
    padding:12px;
    background:#003366;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:15px;
    transition:0.3s;
}

button:hover{
    background:#001f3f;
}

/* Error Style */
.error{
    color:red;
    font-size:13px;
    margin-top:4px;
}
</style>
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
<ul>
<li><a href="home.php">Home</a></li>
<li><a href="services.php">Services</a></li>
<li><a href="expertness.php">Expertness</a></li>
<li><a href="pricing.php">Pricing</a></li>
<li><a href="form.php">Let's Talk</a></li>
<li><a href="moreaboutus.php">More About Us</a></li>
</ul>
</nav>

<div class="form-section">
<h2>Event Booking Form</h2>

<form id="bookingForm" action="submit_booking.php" method="POST">

<label>Full Name:</label>
<input type="text" id="name" name="name">
<div class="error" id="nameError"></div>

<label>Email:</label>
<input type="text" id="email" name="email">
<div class="error" id="emailError"></div>

<label>Phone Number:</label>
<input type="text" id="phone" name="phone">
<div class="error" id="phoneError"></div>

<label>Event Type:</label>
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

<label>Type of Event:</label>
<select id="event_type" name="event_type">
<option value="">Select Type</option>
<option value="Budget-Friendly">Budget-Friendly Event</option>
<option value="BigBudget">Big-Budget Event</option>
<option value="ExtraOrdinary">ExtraOrdinary Event</option>
</select>
<div class="error" id="eventTypeError"></div>

<label>From Date:</label>
<input type="date" id="from_date" name="from_date">
<div class="error" id="fromDateError"></div>

<label>To Date:</label>
<input type="date" id="to_date" name="to_date">
<div class="error" id="toDateError"></div>

<label>Number of Guests:</label>
<input type="text" id="guest" name="guest">
<div class="error" id="guestError"></div>

<label>Additional Message:</label>
<textarea name="message" rows="4"></textarea>

<button type="submit" href="submit_booking.php">Submit Booking</button>

<div style="text-align:center; margin-top:15px;">
    <p style="font-size:14px;">
        Already Registered?
        <a href="verify_booking.php" style="color:#003366; font-weight:600; text-decoration:none;">
           Click here to track your booking
        </a>
    </p>
</div>

</form>
</div>

<script>
$(document).ready(function(){

$("#bookingForm").submit(function(e){

let valid = true;
$(".error").text("");

let name = $("#name").val().trim();
let email = $("#email").val().trim();
let phone = $("#phone").val().trim();
let event = $("#event").val();
let event_type = $("#event_type").val();
let from_date = $("#from_date").val();
let to_date = $("#to_date").val();
let guest = $("#guest").val().trim();

/* Name */
if(name === ""){
    $("#nameError").text("Full Name is required");
    valid = false;
}

/* Email */
let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
if(email === ""){
    $("#emailError").text("Email is required");
    valid = false;
}
else if(!emailPattern.test(email)){
    $("#emailError").text("Enter valid email address");
    valid = false;
}

/* Phone */
if(phone === ""){
    $("#phoneError").text("Phone number is required");
    valid = false;
}
else if(!/^[0-9]{10}$/.test(phone)){
    $("#phoneError").text("Enter valid 10 digit phone number");
    valid = false;
}

/* Event */
if(event === ""){
    $("#eventError").text("Please select event type");
    valid = false;
}

/* Event Type */
if(event_type === ""){
    $("#eventTypeError").text("Please select event category");
    valid = false;
}

/* Dates */
if(from_date === ""){
    $("#fromDateError").text("Select start date");
    valid = false;
}
if(to_date === ""){
    $("#toDateError").text("Select end date");
    valid = false;
}
if(from_date !== "" && to_date !== "" && from_date > to_date){
    $("#toDateError").text("End date must be after start date");
    valid = false;
}

/* Guests */
if(guest === ""){
    $("#guestError").text("Enter number of guests");
    valid = false;
}
else if(!/^[0-9]+$/.test(guest)){
    $("#guestError").text("Guests must be numeric value");
    valid = false;
}

if(!valid){
    e.preventDefault();
}

});

});
</script>

</body>
</html>