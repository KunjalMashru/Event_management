<?php
include("../db.php");

// Create pricing_content table
$sql = "CREATE TABLE IF NOT EXISTS pricing_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    content_type ENUM('text', 'html') NOT NULL,
    title VARCHAR(255),
    content TEXT,
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql) === TRUE) {
    echo "pricing_content table created successfully!";
} else {
    echo "Error creating table: " . $conn->error;
}

// Don't close connection here - let the calling script handle it
?>
