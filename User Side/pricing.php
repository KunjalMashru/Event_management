<?php
include('db.php');

// Fetch pricing content from pricing_content table
$all_content = [];
if (isset($conn) && $conn) {
    $table_check = @$conn->query("SHOW TABLES LIKE 'pricing_content'");
    if ($table_check && $table_check->num_rows > 0) {
        $result = @$conn->query("SELECT * FROM pricing_content WHERE is_active=1 ORDER BY display_order");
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

// Helper function for pricing content
function getPricingContent($all_content, $title) {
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
<title>Pricing - Paradise Planners</title>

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

/* TITLE */
.title{
    text-align:center;
    margin:60px 0 50px;
    padding: 0 20px;
}

.title h1{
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

.title h1::after{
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

.title p{
    font-size: 20px;
    color: #666;
    margin-top: 25px;
    font-weight: 300;
}

/* CARDS */
.pricing-container{
    display:flex;
    justify-content:center;
    gap:35px;
    flex-wrap:wrap;
    padding:20px;
    max-width: 1200px;
    margin: 0 auto;
}

.card{
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(10px);
    width:340px;
    border-radius:20px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    overflow:hidden;
    transition:all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    animation: slideInUp 0.6s ease-out;
}

.card::before{
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
    z-index: 1;
}

.card:hover{
    transform:translateY(-15px) scale(1.02);
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
}

/* CARD HEADER */
.card-header{
    background: linear-gradient(135deg, #0a1f44 0%, #1a3c7c 100%);
    color:white;
    text-align:center;
    padding:30px 20px;
    position: relative;
}

.card-header h2{
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 8px;
}

.card-header p{
    font-size: 16px;
    opacity: 0.9;
    font-weight: 300;
}

/* CONTENT */
.card-content{
    padding:30px 25px;
}

.card-content ul{
    list-style: none;
    margin-bottom: 25px;
}

.card-content ul li{
    margin-bottom:15px;
    padding-left: 30px;
    position: relative;
    font-size: 16px;
    color: #555;
}

.card-content ul li::before{
    content: '\f00c';
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    position: absolute;
    left: 0;
    color: #667eea;
    font-size: 18px;
}

/* PRICE */
.price{
    text-align:center;
    font-size:26px;
    font-weight:700;
    margin:20px 0;
    background: linear-gradient(135deg, #0a1f44, #667eea);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* BUTTON */
.btn{
    display:block;
    text-align:center;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color:white;
    padding:14px;
    border-radius:10px;
    text-decoration:none;
    transition:all 0.3s;
    font-weight: 600;
    font-size: 16px;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

.btn:hover{
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
}

/* TABLE */
.table-section{
    max-width:1100px;
    margin:70px auto;
    padding: 0 20px;
}

.table-section h2{
    text-align:center;
    font-size: 36px;
    font-weight: 700;
    background: linear-gradient(135deg, #0a1f44, #667eea);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 40px;
}

.table-wrapper{
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    overflow: hidden;
}

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    padding:18px;
    text-align:center;
    border-bottom: 1px solid rgba(0,0,0,0.05);
}

th{
    background: linear-gradient(135deg, #0a1f44 0%, #1a3c7c 100%);
    color:white;
    font-weight: 600;
    font-size: 16px;
}

td{
    font-size: 15px;
    color: #555;
}

tr:nth-child(even){
    background: rgba(102, 126, 234, 0.05);
}

tr:hover{
    background: rgba(102, 126, 234, 0.1);
    transition: background 0.3s;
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
    .title h1 {
        font-size: 36px;
    }
    
    .card {
        width: 100%;
        max-width: 400px;
    }
    
    .table-section h2 {
        font-size: 28px;
    }
}

@media (max-width: 768px) {
    table {
        font-size: 14px;
    }
    
    th, td {
        padding: 12px 8px;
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
<div class="title">
<?php 
$page_title = getPricingContent($all_content, 'page_title');
$page_subtitle = getPricingContent($all_content, 'page_subtitle');
?>
<h1><?php echo $page_title ? htmlspecialchars($page_title['content']) : 'Our Pricing Plans'; ?></h1>
<p><?php echo $page_subtitle ? htmlspecialchars($page_subtitle['content']) : 'Choose the perfect plan for your event'; ?></p>
</div>

<!-- CARDS -->
<div class="pricing-container">

<?php 
// Plan 1
$plan1_title = getPricingContent($all_content, 'plan1_title');
$plan1_subtitle = getPricingContent($all_content, 'plan1_subtitle');
$plan1_features = getPricingContent($all_content, 'plan1_features');
$plan1_price = getPricingContent($all_content, 'plan1_price');

$plan1_features_list = $plan1_features ? explode(',', $plan1_features['content']) : [
    'Affordable Venue',
    'Basic Catering',
    'Simple Décor',
    'Local DJ',
    'Basic Photography'
];
?>

<div class="card">
    <div class="card-header">
        <h2><?php echo $plan1_title ? htmlspecialchars($plan1_title['content']) : 'Plan 1'; ?></h2>
        <p><?php echo $plan1_subtitle ? htmlspecialchars($plan1_subtitle['content']) : 'Budget Friendly'; ?></p>
    </div>
    <div class="card-content">
        <ul>
        <?php foreach ($plan1_features_list as $feature): ?>
            <li><?php echo htmlspecialchars(trim($feature)); ?></li>
        <?php endforeach; ?>
        </ul>
        <div class="price"><?php echo $plan1_price ? htmlspecialchars($plan1_price['content']) : '$5,000 - $15,000'; ?></div>
        <a href="form.php" class="btn">Book Now</a>
    </div>
</div>

<?php 
// Plan 2
$plan2_title = getPricingContent($all_content, 'plan2_title');
$plan2_subtitle = getPricingContent($all_content, 'plan2_subtitle');
$plan2_features = getPricingContent($all_content, 'plan2_features');
$plan2_price = getPricingContent($all_content, 'plan2_price');

$plan2_features_list = $plan2_features ? explode(',', $plan2_features['content']) : [
    'Luxury Venue',
    'Gourmet Catering',
    'Premium Décor',
    'Live Entertainment',
    'Full Management'
];
?>

<div class="card">
    <div class="card-header">
        <h2><?php echo $plan2_title ? htmlspecialchars($plan2_title['content']) : 'Plan 2'; ?></h2>
        <p><?php echo $plan2_subtitle ? htmlspecialchars($plan2_subtitle['content']) : 'Big Budget Event'; ?></p>
    </div>
    <div class="card-content">
        <ul>
        <?php foreach ($plan2_features_list as $feature): ?>
            <li><?php echo htmlspecialchars(trim($feature)); ?></li>
        <?php endforeach; ?>
        </ul>
        <div class="price"><?php echo $plan2_price ? htmlspecialchars($plan2_price['content']) : '$100,000 - $300,000'; ?></div>
        <a href="form.php" class="btn">Book Now</a>
    </div>
</div>

<?php 
// Plan 3
$plan3_title = getPricingContent($all_content, 'plan3_title');
$plan3_subtitle = getPricingContent($all_content, 'plan3_subtitle');
$plan3_features = getPricingContent($all_content, 'plan3_features');
$plan3_price = getPricingContent($all_content, 'plan3_price');

$plan3_features_list = $plan3_features ? explode(',', $plan3_features['content']) : [
    'Custom Venue',
    'Luxury Catering',
    'Unique Themes',
    'Celebrity Shows',
    'VIP Services'
];
?>

<div class="card">
    <div class="card-header">
        <h2><?php echo $plan3_title ? htmlspecialchars($plan3_title['content']) : 'Plan 3'; ?></h2>
        <p><?php echo $plan3_subtitle ? htmlspecialchars($plan3_subtitle['content']) : 'Extraordinary Event'; ?></p>
    </div>
    <div class="card-content">
        <ul>
        <?php foreach ($plan3_features_list as $feature): ?>
            <li><?php echo htmlspecialchars(trim($feature)); ?></li>
        <?php endforeach; ?>
        </ul>
        <div class="price"><?php echo $plan3_price ? htmlspecialchars($plan3_price['content']) : '$250,000 - $800,000'; ?></div>
        <a href="form.php" class="btn">Book Now</a>
    </div>
</div>

</div>

<!-- TABLE -->
<div class="table-section">
<h2>Detailed Cost Overview</h2>
<div class="table-wrapper">
<table>
<tr>
<th>Component</th>
<th>Budget Plan</th>
<th>Big Plan</th>
<th>Extra Plan</th>
</tr>

<tr>
<td>Venue</td>
<td>₹50k - ₹2,00,000</td>
<td>₹1,50,000 - ₹5,00,000</td>
<td>₹5,00,000+</td>
</tr>

<tr>
<td>Catering</td>
<td>₹1,00,000 - $3,00,000</td>
<td>₹4,00,000 - $5,00,000</td>
<td>₹5,00,000+</td>
</tr>

<tr>
<td>Decor</td>
<td>₹50,000+</td>
<td>₹1,00,000+</td>
<td>₹3,00,000+</td>
</tr>

<tr>
<td>Entertainment</td>
<td>₹30,000+</td>
<td>₹50,000+</td>
<td>₹70,000+</td>
</tr>

</table>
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
