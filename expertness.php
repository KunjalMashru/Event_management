<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Paradise Planners | Expertness</title>

<style>

/* ===== GENERAL ===== */
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background-color: #f4f8fb;
}

/* ===== LOGO ===== */
.logo {
    display: block;
    margin: 20px auto;
    max-width: 300px;
    height: auto;
}

/* ===== HEADING ===== */
.tagline {
    text-align: center;
    color: #333;
}

.tagline h3 {
    margin: 5px;
    font-size: 22px;
}

.tagline h4 {
    margin: 5px;
    font-weight: normal;
    color: #555;
}

/* ===== NAVBAR ===== */
nav {
    background-color: #0d6efd;
    display: flex;
    justify-content: center;
}

nav ul {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
}

nav li {
    margin: 0;
}

nav a {
    display: block;
    padding: 15px 20px;
    color: white;
    text-decoration: none;
    transition: 0.3s;
}

nav a:hover {
    background-color: #084298;
}

nav .active {
    background-color: #052c65;
}

/* ===== GALLERY ===== */
.gallery {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    padding: 40px;
}

.gallery figure {
    margin: 0;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transition: transform 0.3s;
}

.gallery figure:hover {
    transform: scale(1.03);
}

.gallery img {
    width: 100%;
    height: 250px;
    object-fit: cover;
}

.gallery figcaption {
    padding: 10px;
    text-align: center;
    font-weight: 500;
    color: #333;
}

/* ===== FOOTER ===== */
footer {
    background-color: #0d6efd;
    color: white;
    padding: 30px;
    margin-top: 40px;
}

.footer-container {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
}

.footer-section {
    margin: 10px;
    min-width: 200px;
}

.footer-section h3 {
    margin-bottom: 10px;
}

.footer-section p {
    margin: 5px 0;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .footer-container {
        flex-direction: column;
        text-align: center;
    }
}

</style>
</head>

<body>

<!-- ===== LOGO ===== -->
<img src="logo.jpg" class="logo">

<div class="tagline">
    <h3>Want to plan an Elegant Occasion?</h3>
    <h4>Let’s meet Paradise Planners</h4>
</div>

<!-- ===== NAVIGATION ===== -->
<nav>
    <ul>
        <li><a href="nevigation.php">Home</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a class="active" href="expertness.php">Expertness</a></li>
        <li><a href="pricing.php">Pricing</a></li>
        <li><a href="info.php">Let's Talk</a></li>
        <li><a href="moreaboutus.php">More About Us</a></li>
    </ul>
</nav>

<!-- ===== GALLERY ===== -->
<div class="gallery">

<figure>
<img src="IMG-20240727-WA0124.jpg">
<figcaption>Birthday Bash</figcaption>
</figure>

<figure>
<img src="IMG-20240727-WA0177.jpg">
<figcaption>Baby Ceremony</figcaption>
</figure>

<figure>
<img src="IMG-20241128-WA0005.jpg">
<figcaption>Formal Parties</figcaption>
</figure>

<figure>
<img src="IMG-20241128-WA0016.jpg">
<figcaption>Destination Wedding</figcaption>
</figure>

<figure>
<img src="IMG-20241128-WA0018.jpg">
<figcaption>Marriage Ceremony</figcaption>
</figure>

<figure>
<img src="IMG-20240727-WA0127.jpg">
<figcaption>Pooja Ceremony</figcaption>
</figure>

<figure>
<img src="IMG-20241128-WA0009.jpg">
<figcaption>Friends Get-Together</figcaption>
</figure>

<figure>
<img src="IMG-20241128-WA0006.jpg">
<figcaption>Buck's Party</figcaption>
</figure>

<figure>
<img src="IMG-20240727-WA0102.jpg">
<figcaption>Amazing Entries</figcaption>
</figure>

<figure>
<img src="IMG-20240727-WA0142.jpg">
<figcaption>Custom Decorations</figcaption>
</figure>

<figure>
<img src="IMG-20240727-WA0088.jpg">
<figcaption>Decorated Mandaps</figcaption>
</figure>

<figure>
<img src="IMG-20240727-WA0153.jpg">
<figcaption>Welcoming Boards</figcaption>
</figure>

</div>

<!-- ===== FOOTER ===== -->
<footer>
<div class="footer-container">

<div class="footer-section">
<h3>Contact Us</h3>
<p>📞 +91 8756430231</p>
<p>📧 paradiseplanners50@gmail.com</p>
<p>📷 Instagram: Paradise_Planners</p>
</div>

<div class="footer-section">
<h3>Locations</h3>
<p>Gujarat</p>
<p>Maharashtra</p>
<p>Rajasthan</p>
</div>

<div class="footer-section">
<h3>About</h3>
<p>We create elegant, unforgettable moments for your special occasions.</p>
</div>

</div>
</footer>

</body>
</html>
