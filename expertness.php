<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Our Expertness - Paradise Planners</title>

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

/* HEADER (SAME AS SERVICES) */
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

/* NAVBAR (SAME AS SERVICES) */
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

/* GALLERY SECTION */
.gallery-section{
    max-width:1200px;
    margin:60px auto;
    padding:20px;
    text-align:center;
}

.gallery-section h1{
    margin-bottom:40px;
    font-weight:600;
}

.gallery-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));
    gap:30px;
}

.gallery-card{
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    transition:0.3s;
    cursor:pointer;
}

.gallery-card:hover{
    transform:translateY(-10px);
}

.gallery-card img{
    width:100%;
    height:250px;
    object-fit:cover;
}

.gallery-card h3{
    margin:15px 0;
    font-size:18px;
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

/* FOOTER (SAME AS SERVICES) */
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
<li><a href="expertness.php" class="active">Expertness</a></li>
<li><a href="pricing.php">Pricing</a></li>
<li><a href="form.php">Let's Talk</a></li>
</ul>
</nav>

<!-- GALLERY SECTION -->
<section class="gallery-section">
<h1>Our Event Highlights & Creative Work</h1>

<div class="gallery-grid">

<div class="gallery-card" onclick="openPopup(this)">
<img src="IMG-20240727-WA0124.jpg">
<h3>Birthday Celebrations</h3>
</div>

<div class="gallery-card" onclick="openPopup(this)">
<img src="IMG-20240727-WA0177.jpg">
<h3>Baby Ceremonies</h3>
</div>

<div class="gallery-card" onclick="openPopup(this)">
<img src="Photos/formal_parties.jpg">
<h3>Formal Parties</h3>
</div>

<div class="gallery-card" onclick="openPopup(this)">
<img src="Photos/destination_wed2.jpg">
<h3>Destination Weddings</h3>
</div>

<div class="gallery-card" onclick="openPopup(this)">
<img src="IMG-20240727-WA0088.jpg">
<h3>Mandap Decorations</h3>
</div>

<div class="gallery-card" onclick="openPopup(this)">
<img src="IMG-20240727-WA0142.jpg">
<h3>Customized Themes</h3>
</div>

<div class="gallery-card" onclick="openPopup(this)">
<img src="IMG-20240727-WA0153.jpg">
<h3>Welcome Boards</h3>
</div>

<div class="gallery-card" onclick="openPopup(this)">
<img src="IMG-20240727-WA0106.jpg">
<h3>Mehendi Ceremony</h3>
</div>

<div class="gallery-card" onclick="openPopup(this)">
<img src="Photos/friend_get_togather.jpg">
<h3>Friends Get-Together</h3>
</div>
</section>

<!-- IMAGE POPUP -->
<div class="popup" id="popup">
<span onclick="closePopup()">&times;</span>
<img id="popup-img">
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