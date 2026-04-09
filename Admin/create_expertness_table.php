<?php
include("../db.php");

// Create expertness_content table
$sql = "CREATE TABLE IF NOT EXISTS expertness_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    content_type ENUM('text', 'image', 'html') NOT NULL,
    title VARCHAR(255),
    content TEXT,
    image_path VARCHAR(255),
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql) === TRUE) {
    echo "expertness_content table created successfully!";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?>
