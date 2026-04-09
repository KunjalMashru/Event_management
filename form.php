<?php
include('db.php');

// Fetch form content from form_content table
$all_content = [];
if (isset($conn) && $conn) {
    $table_check_result = @$conn->query("SHOW TABLES LIKE 'form_content'");
    if ($table_check_result && $table_check_result->num_rows > 0) {
        $result = @$conn->query("SELECT * FROM form_content WHERE is_active=1 ORDER BY display_order");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $all_content[] = $row;
            }
        }
    }
    
    // Fetch header content from home_content table
    $header_result = @$conn->query("SELECT * FROM home_content WHERE section='header' AND is_active=1");
    if ($header_result) {
        while ($row = $header_result->fetch_assoc()) {
            $header_content[] = $row;
        }
    }
}

// Helper function to get form content
function getFormContent($all_content, $title) {
    if (is_array($all_content)) {
        foreach ($all_content as $item) {
            if (isset($item['title']) && $item['title'] === $title) {
                return $item;
            }
        }
    }
    return null;
}

// Helper function for header content
function getHeaderContent($header_content, $title) {
    if (is_array($header_content)) {
        foreach ($header_content as $item) {
            if (isset($item['title']) && $item['title'] === $title) {
                return $item;
            }
        }
    }
    return null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Event Booking - Paradise Planners</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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
}

/* HEADER */
.header{
    background: linear-gradient(135deg, #0a1f44 0%, #1a3c7c 100%);
    padding:50px 20px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

.logo-container{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:25px;
    flex-wrap:wrap;
    max-width: 1200px;
    margin: 0 auto;
}

.logo{
    width:140px;
    height:auto;
    filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
    transition: transform 0.3s;
}

.logo:hover{
    transform: scale(1.05) rotate(-2deg);
}

.brand-text{
    text-align:left;
    color: white;
}

.brand-text h3{
    font-size: 28px;
    font-weight: 600;
    margin-bottom: 5px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
}

.brand-text h4{
    font-size: 18px;
    font-weight: 300;
    opacity: 0.9;
}

/* NAVBAR */
nav{
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    position:sticky;
    top:0;
    z-index:1000;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    transition: all 0.3s;
}

nav ul{
    display:flex;
    justify-content:center;
    list-style:none;
    flex-wrap:wrap;
    padding: 0;
    margin: 0;
}

nav ul li a{
    display:block;
    padding:18px 25px;
    color:#0a1f44;
    text-decoration:none;
    transition:all 0.3s;
    font-weight: 500;
    position: relative;
}

nav ul li a::after{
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

nav ul li a:hover{
    color: #667eea;
}

nav ul li a:hover::after{
    width: 80%;
}

/* HAMBURGER */
.menu-toggle{
    display:none;
    font-size:28px;
    color:#0a1f44;
    cursor:pointer;
    padding: 15px 20px;
    transition: transform 0.3s;
}

.menu-toggle:hover{
    transform: scale(1.1);
}

/* MOBILE */
@media(max-width:768px){
    .menu-toggle{
        display:block;
    }

    nav ul{
        display:none;
        flex-direction:column;
        background: rgba(255, 255, 255, 0.98);
        position:absolute;
        top:100%;
        right:0;
        width:100%;
        padding:10px 0;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    nav ul li{
        margin:0;
    }

    nav ul li a{
        padding: 15px 20px;
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }

    nav ul li a::after{
        display: none;
    }

    nav ul.show{
        display:flex;
    }
    
    .brand-text h3{
        font-size: 22px;
    }
    
    .brand-text h4{
        font-size: 14px;
    }
}

/* FORM */
.form-container{
    max-width:750px;
    margin:60px auto;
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

.form-container::before{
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
    font-size: 36px;
    font-weight: 700;
    background: linear-gradient(135deg, #0a1f44, #667eea);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    position: relative;
    display: inline-block;
    width: 100%;
}

h2::after{
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    border-radius: 2px;
}

label{
    display:block;
    margin-top:20px;
    font-weight:600;
    color: #0a1f44;
    font-size: 15px;
}

label i{
    margin-right: 8px;
    color: #667eea;
}

input, select, textarea{
    width:100%;
    padding:14px 16px;
    margin-top:8px;
    border-radius:10px;
    border:2px solid rgba(102, 126, 234, 0.2);
    background: rgba(255, 255, 255, 0.9);
    font-size: 15px;
    transition: all 0.3s;
}

input:focus, select:focus, textarea:focus{
    outline:none;
    border-color:#667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    background: white;
}

textarea{
    min-height: 120px;
    resize: vertical;
}

/* ERROR */
.error{
    color:#e74c3c;
    font-size:13px;
    margin-top:5px;
    display: block;
    min-height: 18px;
}

/* BUTTON */
button{
    width:100%;
    margin-top:30px;
    padding:16px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color:white;
    border:none;
    border-radius:12px;
    cursor:pointer;
    font-size: 17px;
    font-weight: 600;
    transition:all 0.3s;
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
}

button:hover{
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(102, 126, 234, 0.6);
}

button:active{
    transform: translateY(-1px);
}

.link{
    text-align:center;
    margin-top:25px;
    padding-top: 25px;
    border-top: 1px solid rgba(0,0,0,0.1);
}

.link p{
    color: #666;
    font-size: 15px;
}

.link a{
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
}

.link a:hover{
    color: #764ba2;
    text-decoration: underline;
}

/* FOOTER */
footer{
    background: linear-gradient(135deg, #0a1f44 0%, #1a3c7c 100%);
    color:white;
    padding:60px 20px 30px;
    margin-top: 80px;
    position: relative;
}

footer::before{
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
}

.footer-container{
    display:flex;
    justify-content:space-between;
    flex-wrap:wrap;
    max-width:1200px;
    margin:auto;
    gap: 40px;
}

.footer-box{
    flex:1;
    min-width:280px;
}

footer h2{
    margin-bottom:25px;
    font-size: 26px;
    font-weight: 600;
    position: relative;
    padding-bottom: 15px;
}

footer h2::after{
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    border-radius: 2px;
}

.footer-box p{
    margin:12px 0;
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: transform 0.3s;
}

.footer-box p:hover{
    transform: translateX(5px);
}

.footer-box i{
    font-size:20px;
    width: 24px;
    color: #667eea;
}

/* SCROLL TO TOP BUTTON */
.scroll-top {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    display: none;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
    transition: all 0.3s;
    z-index: 999;
}

.scroll-top:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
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
    .form-container {
        padding: 40px 30px;
        margin: 40px 20px;
    }
    
    h2 {
        font-size: 28px;
    }
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div class="logo-container">
        <?php 
        $logo = isset($header_content) ? getHeaderContent($header_content, 'logo') : null;
        if ($logo && !empty($logo['image_path'])): 
        ?>
            <img src="<?php echo htmlspecialchars($logo['image_path']); ?>" class="logo">
        <?php else: ?>
            <img src="Photos/logo.jpg" class="logo">
        <?php endif; ?>
        
        <div class="brand-text">
            <?php 
            $heading = isset($header_content) ? getHeaderContent($header_content, 'brand_heading') : null;
            $subheading = isset($header_content) ? getHeaderContent($header_content, 'brand_subheading') : null;
            ?>
            <h3><?php echo $heading ? htmlspecialchars($heading['content']) : 'Want to plan an Elegant Occasion?'; ?></h3>
            <h4><?php echo $subheading ? htmlspecialchars($subheading['content']) : 'Let\'s meet Paradise Planners'; ?></h4>
        </div>
    </div>
</div>

<!-- NAVBAR -->
<nav>
    <div class="menu-toggle" id="menu-toggle">
        <i class="fas fa-bars"></i>
    </div>
    <ul id="nav-links">
        <li><a href="home.php"><i class="fas fa-home"></i> Home</a></li>
        <li><a href="services.php"><i class="fas fa-concierge-bell"></i> Services</a></li>
        <li><a href="expertness.php"><i class="fas fa-trophy"></i> Expertness</a></li>
        <li><a href="pricing.php"><i class="fas fa-dollar-sign"></i> Pricing</a></li>
        <li><a href="form.php"><i class="fas fa-envelope"></i> Let's Talk</a></li>
    </ul>
</nav>

<!-- FORM -->
<div class="form-container">
<?php 
$form_title = getFormContent($all_content, 'page_title');
?>
<h2><?php echo $form_title ? htmlspecialchars($form_title['content']) : 'Event Booking Form'; ?></h2>

<form id="bookingForm" action="submit_booking.php" method="POST">
    <label><i class="fas fa-user"></i> Enter Your Full Name:</label>
    <input type="text" id="name" name="name" placeholder="John Doe">
    <span class="error" id="nameError"></span>

    <label><i class="fas fa-envelope"></i> Enter Your Email:</label>
    <input type="text" id="email" name="email" placeholder="example@email.com">
    <span class="error" id="emailError"></span>

    <label><i class="fas fa-phone"></i> Enter Your Phone Number:</label>
    <input type="text" id="phone" name="phone" placeholder="10-digit mobile number">
    <span class="error" id="phoneError"></span>

    <label><i class="fas fa-calendar-alt"></i> Choose an Event:</label>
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
    <span class="error" id="eventError"></span>

    <label><i class="fas fa-tags"></i> Choose an Event Type:</label>
    <select id="event_type" name="event_type">
        <option value="">Select Event Type</option>
        <option value="Budget-Friendly">Budget-Friendly</option>
        <option value="Big-Budget">Big-Budget</option>
        <option value="ExtraOrdinary">Extra Ordinary</option>
    </select>
    <span class="error" id="typeError"></span>

    <label><i class="fas fa-calendar-check"></i> Enter From Date:</label>
    <input type="date" id="from_date" name="from_date">
    <span class="error" id="fromError"></span>

    <label><i class="fas fa-calendar-check"></i> Enter To Date:</label>
    <input type="date" id="to_date" name="to_date">
    <span class="error" id="toError"></span>

    <label><i class="fas fa-users"></i> Enter Number of Guests:</label>
    <input type="text" id="guest" name="guest" placeholder="Expected number of guests">
    <span class="error" id="guestError"></span>

    <label><i class="fas fa-comment-dots"></i> Enter Your Message:</label>
    <textarea name="message" placeholder="Tell us about your event requirements..."></textarea>

    <button type="submit"><i class="fas fa-paper-plane"></i> Submit Booking</button>

    <div class="link">
        <p>Already booked? <a href="verify_booking.php"><i class="fas fa-search"></i> Track here</a></p>
    </div>
</form>
</div>

<!-- FOOTER -->
<footer>
<div class="footer-container">

<div class="footer-box">
<h2>Get in Touch</h2>
<p><i class="fa-solid fa-phone"></i> +91 8756430231</p>
<p><i class="fa-brands fa-whatsapp"></i> +91 8756430231</p>
<p><i class="fa-solid fa-envelope"></i> paradiseplanners50@gmail.com</p>
<p><i class="fa-brands fa-instagram"></i> Paradise_Planners</p>
</div>

<div class="footer-box">
<h2>Locations</h2>
<p><i class="fas fa-map-marker-alt"></i> Gujarat</p>
<p><i class="fas fa-map-marker-alt"></i> Maharashtra</p>
<p><i class="fas fa-map-marker-alt"></i> Rajasthan</p>
</div>

</div>
</footer>

<!-- Scroll to Top Button -->
<button class="scroll-top" id="scrollTop" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
    <i class="fas fa-arrow-up"></i>
</button>

<script>
// Mobile menu toggle
document.getElementById("menu-toggle").onclick = function(){
    document.getElementById("nav-links").classList.toggle("show");
}

// Form validation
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

// Scroll to top button visibility
window.onscroll = function() {
    const scrollTop = document.getElementById("scrollTop");
    if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
        scrollTop.style.display = "flex";
    } else {
        scrollTop.style.display = "none";
    }
};
</script>

</body>
</html>
