<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Booking Form</title>
    <!-- <div class="header">
   <div class="header"> -->
    <div class="logo-container">
        <img src="logo.jpg" class="logo">
        <div class="brand-text">
            <h3>Want to plan an Elegant Occasion?</h3>
            <h4>Let’s meet Paradise Planners</h4>
        </div>
    </div>
    <!-- </div> --> -->
    <style>
        body { font-family: Arial, sans-serif; }
        .container { width: 50%; margin: 0 auto; }
        form { display: flex; flex-direction: column; }
        input, select, textarea { padding: 10px; margin: 10px 0; }
        button { padding: 10px 20px; background-color: #28a745; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #218838; }
    </style>
    
    <style>
            
            /* ul {
  list-style-type: none;
  margin: 0;
  padding: 0;
  overflow: hidden;
  background-color: skyblue;
  align-items: center;
}

li {
  float: left;
}

li a {
  display: block;
  color: white;
  text-align: center;
  padding: 14px 16px;
  text-decoration: underline;
}

li a:hover {
        background-color: black;
}
* {box-sizing: border-box;}
body {font-family: Verdana, sans-serif;}
.mySlides {display: none;}
img {vertical-align: middle;}

/* Slideshow container */
.slideshow-container {
  max-width: 1000px;
  position: relative;
  margin: auto;
} */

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

/* HEADER */
.header{
    text-align:center;
    padding:30px 20px;
}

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

/* Caption text */
.text {
  color: #f2f2f2;
  font-size: 15px;
  padding: 8px 12px;
  position: absolute;
  bottom: 8px;
  width: 100%;
  text-align: center;
}

/* Number text (1/3 etc) */
.numbertext {
  color: #f2f2f2;
  font-size: 12px;
  padding: 8px 12px;
  position: absolute;
  top: 0;
}

/* The dots/bullets/indicators */
.dot {
  height: 15px;
  width: 15px;
  margin: 0 2px;
  background-color: #bbb;
  border-radius: 50%;
  display: inline-block;
  transition: background-color 0.6s ease;
}

.active {
  background-color: #717171;
}

/* Fading animation */
.fade {
  animation-name: fade;
  animation-duration: 1.5s;
}

@keyframes fade {
  from {opacity: .4} 
  to {opacity: 1}
}

/* On smaller screens, decrease text size */
@media only screen and (max-width: 300px) {
  .text {font-size: 11px}
}
    </style>
</head>
<body>
              <ul>
              <li><a href="home.php">Home</a></li>
              <li><a href="services.php">Services</a></li>
                <li><a href="expertness.php">Expertness</a></li>
                <li><a href="pricing.php">Pricing</a></li>
                <li><a class="active" href="form.php">Let's Talk</a></li>
                <li><a href="moreaboutus.php">More about us</a></li>
              </ul>
</br>
    <div class="container">
        <h2>Event Booking Form</h2>
        <form action="submit_booking.php" method="POST">
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="phone">Phone Number:</label>
            <input type="tel" id="phone" name="phone" required>

            <label for="event">Event Type:</label>
            <select id="event" name="event" required>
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

            <label for="event_type">Type of Event you want:</label>
            <select id="event_type" name="event_type" required>
                <option value="Budget-Friendly">Budget-Friendly Event</option>
                <option value="BigBudget">Big-Budget Event</option>
                <option value="ExtraOrdinary">ExtraOrdinary Event</option>
            </select>

            <label for="from_date">From Date:</label>
            <input type="date" id="from_date" name="from_date" required>

            <label for="to_date">To Date:</label>
            <input type="date" id="to_date" name="to_date" required>

            <label for="guest">Guests:</label>
            <input type="text" id="guest" name="guest" required>

            <label for="message">Additional Message:</label>
            <textarea id="message" name="message" rows="5"></textarea>

            <button type="submit">Submit Booking</button>
        </form>
    </div>
</body>
</html>