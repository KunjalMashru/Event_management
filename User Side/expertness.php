<?php
include('db.php');

// Fetch expertness content from expertness_content table
$all_content = [];
if (isset($conn) && $conn) {
    $table_check = @$conn->query("SHOW TABLES LIKE 'expertness_content'");
    if ($table_check && $table_check->num_rows > 0) {
        $result = @$conn->query("SELECT * FROM expertness_content WHERE is_active=1 ORDER BY display_order");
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
<title>Our Expertness - Paradise Planners</title>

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

/* GALLERY SECTION */
.gallery-section{
    max-width:1400px;
    margin:60px auto;
    padding:20px;
    text-align:center;
}

.gallery-section h1{
    margin-bottom:20px;
    font-size: 48px;
    font-weight: 700;
    background: linear-gradient(135deg, #0a1f44, #667eea);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    position: relative;
    display: inline-block;
}

.gallery-section h1::after{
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

.gallery-section p{
    font-size: 20px;
    color: #666;
    margin-top: 30px;
    margin-bottom: 50px;
    font-weight: 300;
}

.gallery-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(300px, 1fr));
    gap:35px;
    padding: 0 20px;
}

.gallery-card{
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(10px);
    border-radius:20px;
    overflow:hidden;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    transition:all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    cursor:pointer;
    position: relative;
    animation: slideInUp 0.6s ease-out;
}

.gallery-card::before{
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
    z-index: 1;
}

.gallery-card:hover{
    transform:translateY(-15px) scale(1.02);
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
}

.gallery-card img{
    width:100%;
    height:280px;
    object-fit:cover;
    transition: all 0.4s;
}

.gallery-card:hover img{
    transform: scale(1.1);
}

.gallery-card h3{
    margin:20px 15px;
    font-size:20px;
    font-weight: 600;
    background: linear-gradient(135deg, #0a1f44, #667eea);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    transition: transform 0.3s;
}

.gallery-card:hover h3{
    transform: scale(1.05);
}

/* IMAGE POPUP */
.popup{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(10, 31, 68, 0.95);
    backdrop-filter: blur(10px);
    justify-content:center;
    align-items:center;
    z-index:2000;
    animation: fadeIn 0.3s;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.popup img{
    max-width:85%;
    max-height:85%;
    border-radius:20px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.5);
    animation: zoomIn 0.3s;
}

@keyframes zoomIn {
    from { transform: scale(0.8); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

.popup span{
    position:absolute;
    top:30px;
    right:40px;
    font-size:45px;
    color:white;
    cursor:pointer;
    transition: all 0.3s;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}

.popup span:hover{
    color: #667eea;
    background: rgba(255, 255, 255, 0.2);
    transform: rotate(90deg);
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
    .gallery-section h1 {
        font-size: 36px;
    }
    
    .gallery-grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
    }
    
    .gallery-card img {
        height: 220px;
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

<!-- GALLERY SECTION -->
<section class="gallery-section">
<?php 
$page_title_content = null;
foreach ($all_content as $item) {
    if ($item['title'] === 'page_title') {
        $page_title_content = $item;
        break;
    }
}
?>
<h1><?php echo $page_title_content ? htmlspecialchars($page_title_content['content']) : 'Our Event Highlights & Creative Work'; ?></h1>
<p>Showcasing our finest moments and creative excellence</p>

<div class="gallery-grid">
<?php 
$expert_items = array_filter($all_content, function($item) {
    return strpos($item['title'], 'expert_') !== false && $item['content_type'] === 'image';
});

if (count($expert_items) > 0):
    foreach ($expert_items as $item): 
?>
<div class="gallery-card" onclick="openPopup(this)">
    <img src="<?php echo htmlspecialchars($item['image_path']); ?>">
    <h3><?php echo htmlspecialchars($item['content']); ?></h3>
</div>
<?php 
    endforeach;
else: 
?>
<!-- Fallback static expert items -->
<div class="gallery-card" onclick="openPopup(this)">
    <img src="Photos/IMG-20240727-WA0124.jpg">
    <h3>Birthday Celebrations</h3>
</div>

<div class="gallery-card" onclick="openPopup(this)">
    <img src="Photos/IMG-20240727-WA0177.jpg">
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
    <img src="Photos/IMG-20240727-WA0088.jpg">
    <h3>Mandap Decorations</h3>
</div>

<div class="gallery-card" onclick="openPopup(this)">
    <img src="Photos/IMG-20240727-WA0142.jpg">
    <h3>Customized Themes</h3>
</div>

<div class="gallery-card" onclick="openPopup(this)">
    <img src="Photos/IMG-20240727-WA0153.jpg">
    <h3>Welcome Boards</h3>
</div>

<div class="gallery-card" onclick="openPopup(this)">
    <img src="Photos/IMG-20240727-WA0106.jpg">
    <h3>Mehendi Ceremony</h3>
</div>

<div class="gallery-card" onclick="openPopup(this)">
    <img src="Photos/friend_get_togather.jpg">
    <h3>Friends Get-Together</h3>
</div>
<?php endif; ?>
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

// Image popup
function openPopup(card){
    let imgSrc = card.querySelector("img").src;
    document.getElementById("popup-img").src = imgSrc;
    document.getElementById("popup").style.display = "flex";
    document.body.style.overflow = 'hidden';
}

function closePopup(){
    document.getElementById("popup").style.display = "none";
    document.body.style.overflow = 'auto';
}

// Close popup when clicking outside image
document.getElementById("popup").addEventListener('click', function(e) {
    if (e.target === this) {
        closePopup();
    }
});

// Close popup with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closePopup();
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
