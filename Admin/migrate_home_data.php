<?php
include("../db.php");

// Check if table exists
$table_check = $conn->query("SHOW TABLES LIKE 'home_content'");
if ($table_check->num_rows == 0) {
    die("home_content table does not exist. Please run create_home_table.php first.");
}

// Check if data already exists
$existing = $conn->query("SELECT COUNT(*) as count FROM home_content");
$row = $existing->fetch_assoc();
if ($row['count'] > 0) {
    echo "Data already exists. Skipping migration.";
    exit;
}

$stmt = $conn->prepare("INSERT INTO home_content (section, content_type, title, content, image_path, display_order) VALUES (?, ?, ?, ?, ?, ?)");

// Header Section - Brand Text
$stmt->bind_param("sssssi", $section, $type, $title, $content, $image_path, $order);

$section = "header";
$type = "text";
$title = "brand_heading";
$content = "Want to plan an Elegant Occasion?";
$image_path = "";
$order = 1;
$stmt->execute();

$title = "brand_subheading";
$content = "Let's meet Paradise Planners";
$order = 2;
$stmt->execute();

// Logo
$type = "image";
$title = "logo";
$content = "";
$image_path = "Photos/logo.jpg";
$order = 0;
$stmt->execute();

// Slideshow Images
$section = "slideshow";
$type = "image";

$slides = [
    "IMG-20240727-WA0085.jpg",
    "IMG-20240727-WA0093.jpg",
    "IMG-20240727-WA0091.jpg"
];

foreach ($slides as $index => $slide) {
    $title = "slide_" . ($index + 1);
    $content = "";
    $image_path = "Photos/" . $slide;
    $order = $index + 1;
    $stmt->execute();
}

// Motto Section
$section = "motto";
$type = "text";
$title = "motto_heading";
$content = "Our Motto";
$image_path = "";
$order = 1;
$stmt->execute();

$title = "motto_text";
$content = "Paradise Planners helps you turn your special occasions into unforgettable memories. Our mission is to deliver excellence, elegance, and complete satisfaction. With a hardworking and well-behaved team, we ensure your event runs exactly as planned — stress-free and beautifully organized. We look forward to creating moments you will cherish forever.";
$image_path = "";
$order = 2;
$stmt->execute();

// Gallery Images
$section = "gallery";
$type = "image";

$gallery_images = [
    "IMG-20240727-WA0156.jpg",
    "IMG-20240727-WA0113.jpg",
    "IMG-20240727-WA0111.jpg",
    "Photos/home01.JPG",
    "IMG-20240727-WA0100.jpg",
    "IMG-20240727-WA0117.jpg",
    "IMG-20240727-WA0109.jpg",
    "IMG-20240727-WA0116.jpg",
    "IMG-20240727-WA0090.jpg",
    "Photos/home02.JPG",
    "IMG-20240727-WA0101.jpg",
    "IMG-20240727-WA0170.jpg"
];

foreach ($gallery_images as $index => $img) {
    $title = "gallery_" . ($index + 1);
    $content = "";
    $image_path = $img;
    $order = $index + 1;
    $stmt->execute();
}

// Footer Section
$section = "footer";
$type = "text";

$title = "contact_phone";
$content = "+91 8756430231";
$image_path = "";
$order = 1;
$stmt->execute();

$title = "contact_whatsapp";
$content = "+91 8756430231";
$order = 2;
$stmt->execute();

$title = "contact_email";
$content = "paradiseplanners50@gmail.com";
$order = 3;
$stmt->execute();

$title = "contact_instagram";
$content = "Paradise_Planners";
$order = 4;
$stmt->execute();

$title = "location_1";
$content = "Gujarat";
$order = 10;
$stmt->execute();

$title = "location_2";
$content = "Maharashtra";
$order = 11;
$stmt->execute();

$title = "location_3";
$content = "Rajasthan";
$order = 12;
$stmt->execute();

$stmt->close();

// ===== MIGRATE SERVICES PAGE =====
$section = "services";
$type = "text";
$title = "page_title";
$content = "What We Offer";
$image_path = "";
$order = 1;
$stmt = $conn->prepare("INSERT INTO home_content (section, content_type, title, content, image_path, display_order) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssi", $section, $type, $title, $content, $image_path, $order);
$stmt->execute();

$title = "page_subtitle";
$content = "Crafting unforgettable experiences with elegance & perfection";
$order = 2;
$stmt->execute();

// Service items
$services = [
    ['title' => 'service_1_title', 'content' => 'Luxury Weddings', 'desc' => 'We create magical wedding experiences with premium décor, perfect coordination, and unforgettable memories tailored specially for your love story.', 'image' => 'Photos/IMG-20240727-WA0083.jpg', 'order' => 1],
    ['title' => 'service_2_title', 'content' => 'Destination Events', 'desc' => 'From beaches to palaces, we design dream destination events with full planning, travel coordination, and luxury arrangements.', 'image' => 'Photos/destination_wedding.jpg', 'order' => 2],
    ['title' => 'service_3_title', 'content' => 'Traditional Ceremonies', 'desc' => 'Respecting traditions with perfection, we organize poojas and rituals with proper arrangements and peaceful ambiance.', 'image' => 'Photos/traditional_wed.jpg', 'order' => 3],
    ['title' => 'service_4_title', 'content' => 'Baby Showers', 'desc' => 'Celebrate your happiness with soft themes, cute decorations, and joyful moments with your loved ones.', 'image' => 'Photos/baby_shower.JPG', 'order' => 4],
    ['title' => 'service_5_title', 'content' => 'Corporate Events', 'desc' => 'Professional and energetic corporate events with perfect execution and creative concepts.', 'image' => 'Photos/corporate_event.JPG', 'order' => 5],
    ['title' => 'service_6_title', 'content' => 'Engagements', 'desc' => 'Romantic setups and charming themes to make your engagement day truly special and memorable.', 'image' => 'Photos/IMG-20240727-WA0092.jpg', 'order' => 6]
];

foreach ($services as $svc) {
    $section = "services";
    $type = "html";
    $title = $svc['title'];
    $content = $svc['content'] . "|||" . $svc['desc'];
    $image_path = $svc['image'];
    $order = $svc['order'];
    $stmt->execute();
}

// ===== MIGRATE EXPERTNESS PAGE =====
$section = "expertness";
$type = "text";
$title = "page_title";
$content = "Our Event Highlights & Creative Work";
$image_path = "";
$order = 1;
$stmt->execute();

$expert_items = [
    ['title' => 'expert_1', 'content' => 'Birthday Celebrations', 'image' => 'Photos/IMG-20240727-WA0124.jpg', 'order' => 1],
    ['title' => 'expert_2', 'content' => 'Baby Ceremonies', 'image' => 'Photos/IMG-20240727-WA0177.jpg', 'order' => 2],
    ['title' => 'expert_3', 'content' => 'Formal Parties', 'image' => 'Photos/formal_parties.JPG', 'order' => 3],
    ['title' => 'expert_4', 'content' => 'Destination Weddings', 'image' => 'Photos/destination_wed2.JPG', 'order' => 4],
    ['title' => 'expert_5', 'content' => 'Mandap Decorations', 'image' => 'Photos/IMG-20240727-WA0088.jpg', 'order' => 5],
    ['title' => 'expert_6', 'content' => 'Customized Themes', 'image' => 'Photos/IMG-20240727-WA0142.jpg', 'order' => 6],
    ['title' => 'expert_7', 'content' => 'Welcome Boards', 'image' => 'Photos/IMG-20240727-WA0153.jpg', 'order' => 7],
    ['title' => 'expert_8', 'content' => 'Mehendi Ceremony', 'image' => 'Photos/IMG-20240727-WA0106.jpg', 'order' => 8],
    ['title' => 'expert_9', 'content' => 'Friends Get-Together', 'image' => 'Photos/friend_get_togather.JPG', 'order' => 9]
];

foreach ($expert_items as $item) {
    $section = "expertness";
    $type = "image";
    $title = $item['title'];
    $content = $item['content'];
    $image_path = $item['image'];
    $order = $item['order'];
    $stmt->execute();
}

// ===== MIGRATE FORM PAGE =====
$section = "form";
$type = "text";
$title = "page_title";
$content = "Event Booking Form";
$image_path = "";
$order = 1;
$stmt->execute();

$stmt->close();
$conn->close();

echo "Migration completed successfully! All home page content has been added to the database.";
?>
