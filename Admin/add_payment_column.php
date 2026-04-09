<?php
include("../db.php");

// Add payment_amount column if it doesn't exist
$check_column = $conn->query("SHOW COLUMNS FROM bookings LIKE 'payment_amount'");
if ($check_column->num_rows == 0) {
    $sql = "ALTER TABLE bookings ADD COLUMN payment_amount DECIMAL(10,2) DEFAULT 0.00 AFTER payment_status";
    if ($conn->query($sql) === TRUE) {
        echo "Column 'payment_amount' added successfully!";
    } else {
        echo "Error adding column: " . $conn->error;
    }
} else {
    echo "Column 'payment_amount' already exists.";
}

$conn->close();
?>
