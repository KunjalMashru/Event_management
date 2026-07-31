<?php
include('db.php');

// Fetch services content from services_content table
$all_content = [];
if (isset($conn) && $conn) {
    $table_check = @$conn->query("SHOW TABLES LIKE 'services_content'");
    if ($table_check && $table_check->num_rows > 0) {
        $result = @$conn->query("SELECT * FROM services_content WHERE is_active=1 ORDER BY display_order");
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

// Helper function for services content
function getServiceContent($all_content, $title) {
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
<title>Our Services - Paradise Planners</title>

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

/* SECTION TITLE */
.section-title{
    text-align:center;
    margin:60px 0 50px;
    padding: 0 20px;
}

.section-title h1{
    font-size:48px;
    font-weight: 700;
    background: linear-gradient(135deg, #0a1f44, #667eea);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 15px;
    position: relative;
    display: inline-block;
}

.section-title h1::after{
    content: '';
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    border-radius: 2px;
}

.section-title p{
    font-size: 20px;
    color: #666;
    margin-top: 25px;
    font-weight: 300;
}

/* SERVICE BLOCK */
.service-block{
    display:flex;
    align-items:center;
    justify-content:space-between;
    max-width:1200px;
    margin:50px auto;
    gap:50px;
    padding:40px;
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    animation: slideInUp 0.6s ease-out;
}

.service-block::before{
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
}

.service-block:hover{
    transform:translateY(-10px);
    box-shadow: 0 15px 50px rgba(0,0,0,0.15);
}

.service-block img{
    width:45%;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
    transition: all 0.4s;
    cursor: pointer;
}

.service-block img:hover{
    transform: scale(1.03) rotate(-1deg);
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
}

.service-content{
    width:50%;
}

.service-content h2{
    margin-bottom:20px;
    font-size: 32px;
    font-weight: 600;
    background: linear-gradient(135deg, #0a1f44, #667eea);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.service-content p{
    line-height:1.8;
    font-size: 17px;
    color: #555;
}

/* REVERSE */
.reverse{
    flex-direction:row-reverse;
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
@media (max-width: 968px) {
    .service-block {
        flex-direction: column;
        text-align: center;
        padding: 30px;
    }
    
    .reverse {
        flex-direction: column;
    }
    
    .service-block img,
    .service-content {
        width: 100%;
    }
    
    .service-block img {
        margin-bottom: 20px;
    }
    
    .section-title h1 {
        font-size: 36px;
    }
    
    .service-content h2 {
        font-size: 26px;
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

<!-- TITLE -->
<div class="section-title">
<?php 
$page_title = getServiceContent($all_content, 'page_title');
$page_subtitle = getServiceContent($all_content, 'page_subtitle');
?>
<h1><?php echo $page_title ? htmlspecialchars($page_title['content']) : 'What We Offer'; ?></h1>
<p><?php echo $page_subtitle ? htmlspecialchars($page_subtitle['content']) : 'Crafting unforgettable experiences with elegance & perfection'; ?></p>
</div>

<!-- SERVICES -->
<?php 
$services = array_filter($all_content, function($item) {
    return strpos($item['title'], 'service_') !== false && $item['content_type'] === 'html';
});

if (count($services) > 0):
    $count = 0;
    foreach ($services as $service): 
        $count++;
        $parts = explode('|||', $service['content']);
        $title = isset($parts[0]) ? $parts[0] : '';
        $desc = isset($parts[1]) ? $parts[1] : '';
        $reverse_class = ($count % 2 == 0) ? ' reverse' : '';
?>
<div class="service-block<?php echo $reverse_class; ?>">
    <img src="<?php echo htmlspecialchars($service['image_path']); ?>">
    <div class="service-content">
        <h2><?php echo htmlspecialchars($title); ?></h2>
        <p><?php echo htmlspecialchars($desc); ?></p>
    </div>
</div>
<?php 
    endforeach;
else: 
?>
<!-- Fallback static services -->
<div class="service-block">
    <img src="Photos/IMG-20240727-WA0083.jpg">
    <div class="service-content">
        <h2>Luxury Weddings</h2>
        <p>We create magical wedding experiences with premium décor, perfect coordination, and unforgettable memories tailored specially for your love story.</p>
    </div>
</div>

<div class="service-block reverse">
    <img src="Photos/destination_wedding.jpg">
    <div class="service-content">
        <h2>Destination Events</h2>
        <p>From beaches to palaces, we design dream destination events with full planning, travel coordination, and luxury arrangements.</p>
    </div>
</div>

<div class="service-block">
    <img src="Photos/traditional_wed.jpg">
    <div class="service-content">
        <h2>Traditional Ceremonies</h2>
        <p>Respecting traditions with perfection, we organize poojas and rituals with proper arrangements and peaceful ambiance.</p>
    </div>
</div>

<div class="service-block reverse">
    <img src="Photos/baby_shower.jpg">
    <div class="service-content">
        <h2>Baby Showers</h2>
        <p>Celebrate your happiness with soft themes, cute decorations, and joyful moments with your loved ones.</p>
    </div>
</div>

<div class="service-block">
    <img src="Photos/corporate_event.jpg">
    <div class="service-content">
        <h2>Corporate Events</h2>
        <p>Professional and energetic corporate events with perfect execution and creative concepts.</p>
    </div>
</div>

<div class="service-block reverse">
    <img src="Photos/IMG-20240727-WA0092.jpg">
    <div class="service-content">
        <h2>Engagements</h2>
        <p>Romantic setups and charming themes to make your engagement day truly special and memorable.</p>
    </div>
</div>
<?php endif; ?>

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
