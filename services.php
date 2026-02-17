<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Our Services - Paradise Planners</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- <div class="header"> -->
    <div class="logo-container">
        <img src="logo.jpg" class="logo">
        <div class="brand-text">
            <h3>Want to plan an Elegant Occasion?</h3>
            <h4>Let’s meet Paradise Planners</h4>
        </div>
    </div>
<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    background:#f4f6f9;
    color:#333;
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
/* HEADER */
.header{
    text-align:center;
    padding:30px 20px;
}
.header img{
    width:250px;
    height:auto;
}

.header h3{
    margin-top:15px;
    font-weight:500;
}

.header h4{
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

/* SERVICES SECTION */
.services-section{
    max-width:1200px;
    margin:60px auto;
    padding:20px;
    text-align:center;
}

.services-section h1{
    margin-bottom:40px;
    font-weight:600;
}

.services-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));
    gap:30px;
}

.service-card{
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    transition:0.3s;
    cursor:pointer;
}

.service-card:hover{
    transform:translateY(-10px);
}

.service-card img{
    width:100%;
    height:220px;
    object-fit:cover;
    transition:0.3s;
}

.service-card h3{
    margin:15px 0 10px;
}

.service-card p{
    padding:0 15px 20px;
    font-size:14px;
    line-height:1.6;
}

/* IMAGE POPUP */
.popup{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.8);
    justify-content:center;
    align-items:center;
    z-index:2000;
}

.popup img{
    max-width:80%;
    max-height:80%;
    border-radius:10px;
}

.popup span{
    position:absolute;
    top:30px;
    right:40px;
    font-size:35px;
    color:white;
    cursor:pointer;
}

/* FOOTER */
footer{
    background:#003366;
    color:white;
    padding:40px 20px;
    margin-top:60px;
}

.footer-container{
    display:flex;
    justify-content:space-between;
    flex-wrap:wrap;
    max-width:1100px;
    margin:auto;
}

.footer-box{
    flex:1;
    min-width:250px;
    margin:10px;
}

.footer-box p{
    margin:8px 0;
}

.footer-box i{
    margin-right:10px;
}
</style>
</head>

<body>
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

<section class="services-section">
<h1>Our Premium Services</h1>

<div class="services-grid">

<div class="service-card" onclick="openPopup(this)">
<img src="IMG-20240727-WA0083.jpg">
<h3>Luxury Weddings</h3>
<p>Elegant décor, flawless coordination, and unforgettable celebrations tailored to your love story.</p>
</div>

<div class="service-card" onclick="openPopup(this)">
<img src="IMG-20241128-WA0015.jpg">
<h3>Destination Events</h3>
<p>Beach, mountain, or palace — we design breathtaking experiences at dream locations.</p>
</div>

<div class="service-card" onclick="openPopup(this)">
<img src="IMG-20240727-WA0125.jpg">
<h3>Religious Ceremonies</h3>
<p>Organized with devotion and perfection, respecting every sacred tradition.</p>
</div>

<div class="service-card" onclick="openPopup(this)">
<img src="IMG-20241128-WA0012.jpg">
<h3>Baby Showers</h3>
<p>Soft themes, joyful décor, and heartwarming celebrations for your special blessing.</p>
</div>

<div class="service-card" onclick="openPopup(this)">
<img src="IMG-20240727-WA0121.jpg">
<h3>College & Corporate Events</h3>
<p>Energetic, vibrant, and professionally managed parties and formal gatherings.</p>
</div>

<div class="service-card" onclick="openPopup(this)">
<img src="IMG-20240727-WA0092.jpg">
<h3>Elegant Engagements</h3>
<p>Charming and romantic setups for your special moments of love and commitment.</p>
</div>
</div>
</section>

<!-- IMAGE POPUP -->
<div class="popup" id="popup">
<span onclick="closePopup()">&times;</span>
<img id="popup-img">
</div>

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
<p>Gujarat</p>
<p>Maharashtra</p>
<p>Rajasthan</p>
</div>

</div>
</footer>

<script>
function openPopup(card){
    let imgSrc = card.querySelector("img").src;
    document.getElementById("popup-img").src = imgSrc;
    document.getElementById("popup").style.display = "flex";
}

function closePopup(){
    document.getElementById("popup").style.display = "none";
}
</script>

</body>
</html>