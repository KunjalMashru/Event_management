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

.logo{
    width:220px;
    display:block;
    margin:0 auto;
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
    background:black;
}

/* SERVICE SECTIONS */
.container{
    max-width:1100px;
    margin:50px auto;
    padding:20px;
    display:flex;
    flex-direction:column;
    gap:60px;
}

.service{
    display:flex;
    align-items:center;
    gap:30px;
    flex-wrap:wrap;
}

.service:nth-child(even){
    flex-direction:row-reverse;
}

.service img{
    width:100%;
    max-width:450px;
    border-radius:12px;
    object-fit:cover;
}

.service p{
    flex:1;
    line-height:1.7;
    font-size:15px;
}

/* FOOTER */
footer{
    background:steelblue;
    color:white;
    padding:40px 20px;
    margin-top:50px;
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
    font-size:18px;
}
</style>
</head>

<body>

<div class="header">
    <img src="logo.jpg" class="logo">
    <h3>Want to plan an Elegant Occasion?</h3>
    <h4>Let’s meet Paradise Planners</h4>
</div>

<nav>
<ul>
<li><a href="home.php">Home</a></li>
<li><a href="services.php">Services</a></li>
<li><a href="expertness.php">Expertness</a></li>
<li><a href="pricing.php">Pricing</a></li>
<li><a href="info.php">Let's Talk</a></li>
<li><a href="moreaboutus.php">More About Us</a></li>
</ul>
</nav>

<div class="container">

<div class="service">
<img src="IMG-20240727-WA0083.jpg">
<p>A wonderful event is a gathering filled with joy, connection, and memorable moments. We create vibrant décor, delightful catering, engaging entertainment, and flawless coordination to ensure your celebration becomes unforgettable.</p>
</div>

<div class="service">
<img src="IMG-20241128-WA0015.jpg">
<p>Destination weddings blend love and breathtaking locations. Whether beachside, mountains, or luxury venues, we manage décor, guest coordination, catering, and entertainment to make your wedding a dream come true.</p>
</div>

<div class="service">
<img src="IMG-20240727-WA0125.jpg">
<p>Religious events require devotion and discipline. We organize sacred décor, rituals, seating, catering, and guest management with complete respect and professionalism.</p>
</div>

<div class="service">
<img src="IMG-20241128-WA0012.jpg">
<p>Baby showers are joyful and heartwarming celebrations. From themed décor to games and customized setups, we ensure every detail makes the parents-to-be feel special.</p>
</div>

<div class="service">
<img src="IMG-20240727-WA0121.jpg">
<p>Farewell and fresher parties celebrate transitions and new beginnings. We create energetic atmospheres with lighting, sound, themes, and entertainment that leave lasting memories.</p>
</div>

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

</body>
</html>