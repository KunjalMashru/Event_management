<?php
include("../db.php");

// Check if table exists
$table_check = $conn->query("SHOW TABLES LIKE 'services_content'");
if ($table_check->num_rows == 0) {
    die("services_content table does not exist. Please run create_services_table.php first.");
}

// Check if data already exists
$existing = $conn->query("SELECT COUNT(*) as count FROM services_content");
$row = $existing->fetch_assoc();
if ($row['count'] > 0) {
    echo "Data already exists. Skipping migration.";
    exit;
}

$stmt = $conn->prepare("INSERT INTO services_content (content_type, title, content, image_path, display_order) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("ssssi", $type, $title, $content, $image_path, $order);

// Page Title
$type = "text";
$title = "page_title";
$content = "What We Offer";
$image_path = "";
$order = 1;
$stmt->execute();

// Page Subtitle
$title = "page_subtitle";
$content = "Crafting unforgettable experiences with elegance & perfection";
$order = 2;
$stmt->execute();

// Service 1 - Luxury Weddings
$type = "html";
$title = "service_1_title";
$content = "Luxury Weddings|||We create magical wedding experiences with premium décor, perfect coordination, and unforgettable memories tailored specially for your love story.";
$image_path = "Photos/IMG-20240727-WA0083.jpg";
$order = 1;
$stmt->execute();

// Service 2 - Destination Events
$title = "service_2_title";
$content = "Destination Events|||From beaches to palaces, we design dream destination events with full planning, travel coordination, and luxury arrangements.";
$image_path = "Photos/destination_wedding.jpg";
$order = 2;
$stmt->execute();

// Service 3 - Traditional Ceremonies
$title = "service_3_title";
$content = "Traditional Ceremonies|||Respecting traditions with perfection, we organize poojas and rituals with proper arrangements and peaceful ambiance.";
$image_path = "Photos/traditional_wed.jpg";
$order = 3;
$stmt->execute();

// Service 4 - Baby Showers
$title = "service_4_title";
$content = "Baby Showers|||Celebrate your happiness with soft themes, cute decorations, and joyful moments with your loved ones.";
$image_path = "Photos/baby_shower.JPG";
$order = 4;
$stmt->execute();

// Service 5 - Corporate Events
$title = "service_5_title";
$content = "Corporate Events|||Professional and energetic corporate events with perfect execution and creative concepts.";
$image_path = "Photos/corporate_event.JPG";
$order = 5;
$stmt->execute();

// Service 6 - Engagements
$title = "service_6_title";
$content = "Engagements|||Romantic setups and charming themes to make your engagement day truly special and memorable.";
$image_path = "Photos/IMG-20240727-WA0092.jpg";
$order = 6;
$stmt->execute();

$stmt->close();
$conn->close();

echo "Migration completed successfully! All services content has been added to the database.";
?>
