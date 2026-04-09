<?php
include("../db.php");

// First, ensure the table exists (without closing connection)
$table_sql = "CREATE TABLE IF NOT EXISTS pricing_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    content_type ENUM('text', 'html') NOT NULL,
    title VARCHAR(255),
    content TEXT,
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (!$conn->query($table_sql)) {
    die("Error creating table: " . $conn->error);
}

echo "✓ Table created/verified successfully!<br><br>";

// Check if data already exists
$check = $conn->query("SELECT COUNT(*) as count FROM pricing_content");
$row = $check->fetch_assoc();
if ($row['count'] > 0) {
    echo "⚠ Table already has {$row['count']} records. Adding sample data anyway...<br><br>";
}

// Insert sample pricing data
$samples = [
    ['page_title', 'Our Pricing Plans', 0],
    ['page_subtitle', 'Choose the perfect plan for your event', 1],
    
    ['plan1_title', 'Plan 1', 10],
    ['plan1_subtitle', 'Budget Friendly', 11],
    ['plan1_features', 'Affordable Venue, Basic Catering, Simple Décor, Local DJ, Basic Photography', 12],
    ['plan1_price', '$5,000 - $15,000', 13],
    
    ['plan2_title', 'Plan 2', 20],
    ['plan2_subtitle', 'Big Budget Event', 21],
    ['plan2_features', 'Luxury Venue, Gourmet Catering, Premium Décor, Live Entertainment, Full Management', 22],
    ['plan2_price', '$100,000 - $300,000', 23],
    
    ['plan3_title', 'Plan 3', 30],
    ['plan3_subtitle', 'Extraordinary Event', 31],
    ['plan3_features', 'Custom Venue, Luxury Catering, Unique Themes, Celebrity Shows, VIP Services', 32],
    ['plan3_price', '$250,000 - $800,000', 33],
];

$inserted = 0;
$failed = 0;
foreach ($samples as $sample) {
    $title = $sample[0];
    $content = $sample[1];
    $order = $sample[2];
    
    $stmt = $conn->prepare("INSERT INTO pricing_content (content_type, title, content, display_order) VALUES ('text', ?, ?, ?)");
    $stmt->bind_param("ssi", $title, $content, $order);
    
    if ($stmt->execute()) {
        $inserted++;
    } else {
        $failed++;
        echo "✗ Failed to insert: $title<br>";
    }
    $stmt->close();
}

echo "<br>✓ Successfully inserted {$inserted} pricing content items!";
if ($failed > 0) {
    echo "<br>✗ Failed to insert {$failed} items.";
}
echo "<br><br>";
echo "<a href='edit_pricing.php' style='display:inline-block; padding:10px 20px; background:#28a745; color:white; text-decoration:none; border-radius:5px;'>Go to Edit Pricing</a>";
echo " | ";
echo "<a href='../pricing.php' style='display:inline-block; padding:10px 20px; background:#007bff; color:white; text-decoration:none; border-radius:5px;'>View Pricing Page</a>";

$conn->close();
?>
