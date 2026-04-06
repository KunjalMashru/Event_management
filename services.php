<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Our Services - Paradise Planners</title>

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

/* SECTION TITLE */
.section-title{
    text-align:center;
    margin:50px 0 30px;
}

.section-title h1{
    font-size:32px;
    font-weight:600;
}

/* SERVICE BLOCK */
.service-block{
    display:flex;
    align-items:center;
    justify-content:space-between;
    max-width:1100px;
    margin:40px auto;
    gap:40px;
    padding:20px;
}

.service-block img{
    width:45%;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

.service-content{
    width:50%;
}

.service-content h2{
    margin-bottom:15px;
    color:#003366;
}

.service-content p{
    line-height:1.6;
}


/* REVERSE */
.reverse{
    flex-direction:row-reverse;
}

/* HOVER EFFECT */
.service-block:hover{
    transform:scale(1.02);
    transition:0.3s;
}

/* FOOTER */
footer{
    background:#003366;
    color:white;
    padding:40px 20px;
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

footer h2{
    margin-bottom:15px;
}

.footer-box p{
    margin:8px 0;
}

.footer-box i{
    margin-right:10px;
    font-size:18px;
}
</style>
<script>
document.getElementById("menu-toggle").onclick = function(){
    document.getElementById("nav-links").classList.toggle("show");
}
</script>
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

<!-- TITLE -->
<div class="section-title">
<h1>What We Offer</h1>
<p>Crafting unforgettable experiences with elegance & perfection</p>
</div>

<!-- SERVICE 1 -->
<div class="service-block">
<img src="IMG-20240727-WA0083.jpg">
<div class="service-content">
<h2>Luxury Weddings</h2>
<p>We create magical wedding experiences with premium décor, perfect coordination, and unforgettable memories tailored specially for your love story.</p>
</div>
</div>

<!-- SERVICE 2 -->
<div class="service-block reverse">
<img src="Photos/destination_wedding.jpg">
<div class="service-content">
<h2>Destination Events</h2>
<p>From beaches to palaces, we design dream destination events with full planning, travel coordination, and luxury arrangements.</p>
</div>
</div>

<!-- SERVICE 3 -->
<div class="service-block">
<img src="Photos/traditional_wed.jpg">
<div class="service-content">
<h2>Traditional Ceremonies</h2>
<p>Respecting traditions with perfection, we organize poojas and rituals with proper arrangements and peaceful ambiance.</p>
</div>
</div>

<!-- SERVICE 4 -->
<div class="service-block reverse">
<img src="Photos/baby_shower.jpg">
<div class="service-content">
<h2>Baby Showers</h2>
<p>Celebrate your happiness with soft themes, cute decorations, and joyful moments with your loved ones.</p>
</div>
</div>

<!-- SERVICE 5 -->
<div class="service-block">
<img src="Photos/corporate_event.jpg">
<div class="service-content">
<h2>Corporate Events</h2>
<p>Professional and energetic corporate events with perfect execution and creative concepts.</p>
</div>
</div>

<!-- SERVICE 6 -->
<div class="service-block reverse">
<img src="IMG-20240727-WA0092.jpg">
<div class="service-content">
<h2>Engagements</h2>
<p>Romantic setups and charming themes to make your engagement day truly special and memorable.</p>
</div>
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
<p>Gujarat</p>
<p>Maharashtra</p>
<p>Rajasthan</p>
</div>

</div>
</footer>
</body>
</html>