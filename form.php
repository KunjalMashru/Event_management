<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Event Booking - Paradise Planners</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div class="logo-container">
        <img src="logo.jpg" class="logo">
        <div class="brand-text">
            <h3>Want to plan an Elegant Occasion?</h3>
            <h4>Let’s meet Paradise Planners</h4>
        </div>
    </div>
</div>

<!-- NAVBAR -->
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

<!-- FORM -->
<div class="form-section">
<h2>Event Booking Form</h2>

<form action="submit_booking.php" method="POST">

<label>Full Name:</label>
<input type="text" name="name" required>

<label>Email:</label>
<input type="email" name="email" required>

<label>Phone Number:</label>
<input type="tel" name="phone" required>

<label>Event Type:</label>
<select name="event" required>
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

<label>Type of Event:</label>
<select name="event_type" required>
<option value="Budget-Friendly">Budget-Friendly Event</option>
<option value="BigBudget">Big-Budget Event</option>
<option value="ExtraOrdinary">ExtraOrdinary Event</option>
</select>

<label>From Date:</label>
<input type="date" name="from_date" required>

<label>To Date:</label>
<input type="date" name="to_date" required>

<label>Number of Guests:</label>
<input type="text" name="guest" required>

<label>Additional Message:</label>
<textarea name="message" rows="4"></textarea>

<button type="submit">Submit Booking</button>

<div style="text-align:center; margin-top:15px;">
    <p style="font-size:14px;">
        Already Registered?
        <a href="verify_booking.php" 
           style="color:#003366; font-weight:600; text-decoration:none;">
           Click here to track your booking
        </a>
    </p>
</div>

</form>
</div>

</body>
</html>