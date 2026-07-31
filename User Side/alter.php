<?php
include("db.php");
$conn->query("ALTER TABLE bookings ADD status1 VARCHAR(50) DEFAULT 'In Process'");
$conn->query("ALTER TABLE bookings ADD payment VARCHAR(50) DEFAULT 'Pending'");
if($conn->error){
    die("Error altering table: " . $conn->error);
} else {
    echo "Table altered successfully.";
}
?>