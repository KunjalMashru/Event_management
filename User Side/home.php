<?php
include('db.php');

// Fetch all active content organized by section
$all_content = [];

// Check if home_content table exists before querying
if (isset($conn) && $conn) {
    $table_check = @$conn->query("SHOW TABLES LIKE 'home_content'");
    if ($table_check && $table_check->num_rows > 0) {
        $result = @$conn->query("SELECT * FROM home_content WHERE is_active=1 ORDER BY section, display_order");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $section = $row['section'];
                if (!isset($all_content[$section])) {
                    $all_content[$section] = [];
                }
                $all_content[$section][] = $row;
            }
        }
    }
}

// Helper function to get content by section and title
function getContent($all_content, $section, $title) {
    if (isset($all_content[$section])) {
        foreach ($all_content[$section] as $item) {
            if ($item['title'] === $title) {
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
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Paradise Planners</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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

/* SLIDESHOW */
.slideshow-container{
    max-width:1200px;
    margin:50px auto;
    position:relative;
    padding: 0 20px;
}

.mySlides{
    display:none;
    animation: fade 1.5s;
}

@keyframes fade {
    from {opacity: .4} 
    to {opacity: 1}
}

.mySlides img{
    width:100%;
    border-radius:20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    transition: transform 0.3s;
}

.mySlides img:hover{
    transform: scale(1.01);
}

/* MOTO SECTION */
.moto{
    max-width:1000px;
    margin:60px auto;
    padding:50px 40px;
    text-align:center;
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    position: relative;
    overflow: hidden;
}

.moto::before{
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
}

.moto h1{
    margin-bottom:25px;
    font-size: 42px;
    font-weight: 600;
    background: linear-gradient(135deg, #0a1f44, #667eea);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    position: relative;
    display: inline-block;
}

.moto h1::after{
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

.moto p{
    line-height:1.8;
    font-size: 18px;
    color: #555;
    margin-top: 20px;
}

/* GALLERY */
.gallery{
    max-width:1200px;
    margin:60px auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:25px;
    padding: 0 20px;
}

.gallery img{
    width:100%;
    height:280px;
    object-fit:cover;
    border-radius:15px;
    transition:all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    cursor: pointer;
}

.gallery img:hover{
    transform:translateY(-10px) scale(1.03);
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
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

.moto, .gallery img {
    animation: slideInUp 0.6s ease-out;
}
</style>
</head>

<body>
<!-- HEADER -->
<div class="header">
    <div class="logo-container">
        <?php 
        $logo = getContent($all_content, 'header', 'logo');
        if ($logo && !empty($logo['image_path'])): 
        ?>
            <img src="<?php echo htmlspecialchars($logo['image_path']); ?>" class="logo">
        <?php else: ?>
            <img src="Photos/logo.jpg" class="logo">
        <?php endif; ?>
        
        <div class="brand-text">
            <?php 
            $heading = getContent($all_content, 'header', 'brand_heading');
            $subheading = getContent($all_content, 'header', 'brand_subheading');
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

<!-- SLIDESHOW -->
<div class="slideshow-container">
<?php 
if (isset($all_content['slideshow']) && count($all_content['slideshow']) > 0):
    foreach ($all_content['slideshow'] as $slide): 
?>
    <div class="mySlides">
        <img src="<?php echo htmlspecialchars($slide['image_path']); ?>">
    </div>
<?php 
    endforeach;
else: 
?>
    <!-- Fallback static slides -->
    <div class="mySlides">
        <img src="Photos/IMG-20240727-WA0085.jpg">
    </div>
    <div class="mySlides">
        <img src="Photos/IMG-20240727-WA0093.jpg">
    </div>
    <div class="mySlides">
        <img src="Photos/IMG-20240727-WA0091.jpg">
    </div>
<?php endif; ?>
</div>

<!-- MOTO SECTION -->
<div class="moto">
<?php 
$motto_heading = getContent($all_content, 'motto', 'motto_heading');
$motto_text = getContent($all_content, 'motto', 'motto_text');
?>
<h1><?php echo $motto_heading ? htmlspecialchars($motto_heading['content']) : 'Our Motto'; ?></h1>
<p>
<?php echo $motto_text ? htmlspecialchars($motto_text['content']) : 'Paradise Planners helps you turn your special occasions into unforgettable memories. Our mission is to deliver excellence, elegance, and complete satisfaction. With a hardworking and well-behaved team, we ensure your event runs exactly as planned — stress-free and beautifully organized. We look forward to creating moments you will cherish forever.'; ?>
</p>
</div>

<!-- GALLERY -->
<div class="gallery">
<?php 
if (isset($all_content['gallery']) && count($all_content['gallery']) > 0):
    foreach ($all_content['gallery'] as $gallery_img): 
?>
    <img src="<?php echo htmlspecialchars($gallery_img['image_path']); ?>">
<?php 
    endforeach;
else: 
?>
    <!-- Fallback static gallery -->
    <img src="Photos/IMG-20240727-WA0156.jpg">
    <img src="Photos/IMG-20240727-WA0113.jpg">
    <img src="Photos/IMG-20240727-WA0111.jpg">
    <img src="Photos/home01.JPG">
    <img src="Photos/IMG-20240727-WA0100.jpg">
    <img src="Photos/IMG-20240727-WA0117.jpg">
    <img src="Photos/IMG-20240727-WA0109.jpg">
    <img src="Photos/IMG-20240727-WA0116.jpg">
    <img src="Photos/IMG-20240727-WA0090.jpg">
    <img src="Photos/home02.JPG">
    <img src="Photos/IMG-20240727-WA0101.jpg">
    <img src="Photos/IMG-20240727-WA0170.jpg">
<?php endif; ?>
</div>

<!-- FOOTER -->
<footer>
<div class="footer-container">

<div class="footer-box">
<h2>Get in Touch</h2>
<?php 
$contacts = isset($all_content['footer']) ? array_filter($all_content['footer'], function($item) {
    return strpos($item['title'], 'contact_') !== false;
}) : [];

if (count($contacts) > 0):
    foreach ($contacts as $contact):
        $icon = '';
        $value = htmlspecialchars($contact['content']);
        switch($contact['title']) {
            case 'contact_phone':
                $icon = '<i class="fa-solid fa-phone"></i>';
                break;
            case 'contact_whatsapp':
                $icon = '<i class="fa-brands fa-whatsapp"></i>';
                break;
            case 'contact_email':
                $icon = '<i class="fa-solid fa-envelope"></i>';
                break;
            case 'contact_instagram':
                $icon = '<i class="fa-brands fa-instagram"></i>';
                break;
        }
?>
<p><?php echo $icon; ?> <?php echo $value; ?></p>
<?php 
    endforeach;
else: 
?>
<p><i class="fa-solid fa-phone"></i> +91 8756430231</p>
<p><i class="fa-brands fa-whatsapp"></i> +91 8756430231</p>
<p><i class="fa-solid fa-envelope"></i> paradiseplanners50@gmail.com</p>
<p><i class="fa-brands fa-instagram"></i> Paradise_Planners</p>
<?php endif; ?>
</div>

<div class="footer-box">
<h2>Locations</h2>
<?php 
$locations = isset($all_content['footer']) ? array_filter($all_content['footer'], function($item) {
    return strpos($item['title'], 'location_') !== false;
}) : [];

if (count($locations) > 0):
    foreach ($locations as $location):
?>
<p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($location['content']); ?></p>
<?php 
    endforeach;
else: 
?>
<p><i class="fas fa-map-marker-alt"></i> Gujarat</p>
<p><i class="fas fa-map-marker-alt"></i> Maharashtra</p>
<p><i class="fas fa-map-marker-alt"></i> Rajasthan</p>
<?php endif; ?>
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

// Slideshow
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
