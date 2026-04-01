<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pricing - Paradise Planners</title>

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
    background:#f4f6fb;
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


/* TITLE */
.title{
    text-align:center;
    margin:40px 0;
}

.title h1{
    font-size:32px;
    color:#0a1f44;
}

/* CARDS */
.pricing-container{
    display:flex;
    justify-content:center;
    gap:30px;
    flex-wrap:wrap;
    padding:20px;
}

.card{
    background:white;
    width:320px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    overflow:hidden;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-10px);
}

/* CARD HEADER */
.card-header{
    background:#0a1f44;
    color:white;
    text-align:center;
    padding:20px;
}

/* CONTENT */
.card-content{
    padding:20px;
}

.card-content ul li{
    margin-bottom:10px;
}

/* PRICE */
.price{
    text-align:center;
    font-size:20px;
    font-weight:bold;
    margin:15px 0;
    color:#0a1f44;
}

/* BUTTON */
.btn{
    display:block;
    text-align:center;
    background:#0a1f44;
    color:white;
    padding:10px;
    border-radius:8px;
    text-decoration:none;
    transition:0.3s;
}

.btn:hover{
    background:#132f66;
}

/* TABLE */
.table-section{
    max-width:1000px;
    margin:50px auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}

th{
    background:#0a1f44;
    color:white;
}

tr:nth-child(even){
    background:#eef2fb;
}

/* FOOTER (same as services.php) */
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
<div class="title">
<h1>Our Pricing Plans</h1>
<p>Choose the perfect plan for your event</p>
</div>

<!-- CARDS -->
<div class="pricing-container">

<div class="card">
<div class="card-header">
<h2>Plan 1</h2>
<p>Budget Friendly</p>
</div>
<div class="card-content">
<ul>
<li>Affordable Venue</li>
<li>Basic Catering</li>
<li>Simple Décor</li>
<li>Local DJ</li>
<li>Basic Photography</li>
</ul>
<div class="price">$5,000 - $15,000</div>
<a href="form.php" class="btn">Book Now</a>
</div>
</div>

<div class="card">
<div class="card-header">
<h2>Plan 2</h2>
<p>Big Budget Event</p>
</div>
<div class="card-content">
<ul>
<li>Luxury Venue</li>
<li>Gourmet Catering</li>
<li>Premium Décor</li>
<li>Live Entertainment</li>
<li>Full Management</li>
</ul>
<div class="price">$100,000 - $300,000</div>
<a href="form.php" class="btn">Book Now</a>
</div>
</div>

<div class="card">
<div class="card-header">
<h2>Plan 3</h2>
<p>Extraordinary Event</p>
</div>
<div class="card-content">
<ul>
<li>Custom Venue</li>
<li>Luxury Catering</li>
<li>Unique Themes</li>
<li>Celebrity Shows</li>
<li>VIP Services</li>
</ul>
<div class="price">$250,000 - $800,000</div>
<a href="form.php" class="btn">Book Now</a>
</div>
</div>

</div>

<!-- TABLE -->
<div class="table-section">
<h2 style="text-align:center;">Detailed Cost Overview</h2>

<table>
<tr>
<th>Component</th>
<th>Budget Plan</th>
<th>Big Plan</th>
<th>Extra Plan</th>
</tr>

<tr>
<td>Venue</td>
<td>$500 - $2000</td>
<td>$10k - $50k</td>
<td>$50k+</td>
</tr>

<tr>
<td>Catering</td>
<td>$10 - $30</td>
<td>$100 - $300</td>
<td>$200+</td>
</tr>

<tr>
<td>Decor</td>
<td>$500+</td>
<td>$10k+</td>
<td>$30k+</td>
</tr>

<tr>
<td>Entertainment</td>
<td>$300+</td>
<td>$5k+</td>
<td>$20k+</td>
</tr>

</table>
</div>

<!-- FOOTER SAME AS SERVICES -->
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