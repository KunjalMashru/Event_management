<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Paradise Planners</title>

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

.logo-container{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:20px;
    flex-wrap:wrap;
}

.logo{
    width:120px;
    height:auto;
}

.brand-text{
    text-align:left;
}

nav{
    background:skyblue;
    position:sticky;
    top:0;
    z-index:1000;
}
/* LINKS */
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
/* SLIDESHOW */
.slideshow-container{
    max-width:1000px;
    margin:30px auto;
    position:relative;
}

.mySlides{
    display:none;
}

.mySlides img{
    width:100%;
    border-radius:10px;
}

/* MOTO SECTION */
.moto{
    max-width:1000px;
    margin:50px auto;
    padding:20px;
    text-align:center;
}

.moto h1{
    margin-bottom:20px;
    text-decoration:underline;
}

.moto p{
    line-height:1.7;
}

/* GALLERY */
.gallery{
    max-width:1100px;
    margin:40px auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

.gallery img{
    width:100%;
    height:220px;
    object-fit:cover;
    border-radius:10px;
    transition:0.3s;
}

.gallery img:hover{
    transform:scale(1.05);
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

<!-- SLIDESHOW -->
<div class="slideshow-container">

<div class="mySlides">
<img src="IMG-20240727-WA0085.jpg">
</div>

<div class="mySlides">
<img src="IMG-20240727-WA0093.jpg">
</div>

<div class="mySlides">
<img src="IMG-20240727-WA0091.jpg">
</div>
</div>
<!-- MOTO SECTION -->
<div class="moto">
<h1>Our Motto</h1>
<p>
Paradise Planners helps you turn your special occasions into unforgettable memories. 
Our mission is to deliver excellence, elegance, and complete satisfaction. 
With a hardworking and well-behaved team, we ensure your event runs exactly as planned — 
stress-free and beautifully organized. We look forward to creating moments you will cherish forever.
</p>
</div>

<!-- GALLERY -->
<div class="gallery">
<img src="IMG-20240727-WA0156.jpg">
<img src="IMG-20240727-WA0113.jpg">
<img src="IMG-20240727-WA0111.jpg">
<img src="IMG-20240727-WA0093.jpg">
<img src="IMG-20240727-WA0100.jpg">
<img src="IMG-20240727-WA0117.jpg">
<img src="IMG-20240727-WA0109.jpg">
<img src="IMG-20240727-WA0116.jpg">
<img src="IMG-20240727-WA0090.jpg">
<img src="IMG-20240727-WA0091.jpg">
<img src="IMG-20240727-WA0101.jpg">
<img src="IMG-20240727-WA0170.jpg">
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

<script>
let slideIndex = 0;
showSlides();

function showSlides() {
let slides = document.getElementsByClassName("mySlides");
for (let i = 0; i < slides.length; i++) {
slides[i].style.display = "none";
}
slideIndex++;
if (slideIndex > slides.length) {slideIndex = 1}
slides[slideIndex-1].style.display = "block";
setTimeout(showSlides, 2500);
}
</script>

</body>
</html>