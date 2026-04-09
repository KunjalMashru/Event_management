<?php
include("../db.php");

// Check if table exists
$table_check = $conn->query("SHOW TABLES LIKE 'form_content'");
if ($table_check->num_rows == 0) {
    die("form_content table does not exist. Please run create_form_table.php first.");
}

// Check if data already exists
$existing = $conn->query("SELECT COUNT(*) as count FROM form_content");
$row = $existing->fetch_assoc();
if ($row['count'] > 0) {
    echo "Data already exists. Skipping migration.";
    exit;
}

$stmt = $conn->prepare("INSERT INTO form_content (content_type, title, content, image_path, display_order) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("ssssi", $type, $title, $content, $image_path, $order);

// Page Title
$type = "text";
$title = "page_title";
$content = "Event Booking Form";
$image_path = "";
$order = 1;
$stmt->execute();

// Form Subtitle (Optional)
$title = "form_subtitle";
$content = "Fill out the form below to book your event with Paradise Planners";
$image_path = "";
$order = 2;
$stmt->execute();

// Additional Info
$title = "additional_info";
$content = "We will get back to you within 24 hours to confirm your booking.";
$image_path = "";
$order = 3;
$stmt->execute();

$stmt->close();
$conn->close();

echo "Migration completed successfully! All form content has been added to the database.";
?>
