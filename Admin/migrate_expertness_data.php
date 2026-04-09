<?php
include("../db.php");

// Check if table exists
$table_check = $conn->query("SHOW TABLES LIKE 'expertness_content'");
if ($table_check->num_rows == 0) {
    die("expertness_content table does not exist. Please run create_expertness_table.php first.");
}

// Check if data already exists
$existing = $conn->query("SELECT COUNT(*) as count FROM expertness_content");
$row = $existing->fetch_assoc();
if ($row['count'] > 0) {
    echo "Data already exists. Skipping migration.";
    exit;
}

$stmt = $conn->prepare("INSERT INTO expertness_content (content_type, title, content, image_path, display_order) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("ssssi", $type, $title, $content, $image_path, $order);

// Page Title
$type = "text";
$title = "page_title";
$content = "Our Event Highlights & Creative Work";
$image_path = "";
$order = 1;
$stmt->execute();

// Gallery Items
$gallery_items = [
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

foreach ($gallery_items as $item) {
    $type = "image";
    $title = $item['title'];
    $content = $item['content'];
    $image_path = $item['image'];
    $order = $item['order'];
    $stmt->execute();
}

$stmt->close();
$conn->close();

echo "Migration completed successfully! All expertness content has been added to the database.";
?>
