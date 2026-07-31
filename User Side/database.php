<?php
// config
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = ''; // set your password
$dbName = 'event_management';

$mysqli = new mysqli($dbHost, $dbUser, $dbPass);
if ($mysqli->connect_errno) {
    die("Connection failed: " . $mysqli->connect_error);
}

// create database
if ($mysqli->query("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci") === false) {
    die("Database creation failed: " . $mysqli->error);
}

// use db
if ($mysqli->select_db($dbName) === false) {
    die("Selecting database failed: " . $mysqli->error);
}

// create bookings table
$sql = "
CREATE TABLE IF NOT EXISTS `bookings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `event_id` VARCHAR(50) UNIQUE,
    `name` VARCHAR(100),
    `email` VARCHAR(100),
    `phone` VARCHAR(15),
    `event` VARCHAR(100),
    `event_type` VARCHAR(50),
    `from_date` DATE,
    `to_date` DATE,
    `guest` INT,
    `message` TEXT,
    `password` VARCHAR(255),
    `status` VARCHAR(50) DEFAULT 'Pending',
    `payment_status` VARCHAR(50) DEFAULT 'Pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

if ($mysqli->query($sql) === false) {
    die("Table creation failed: " . $mysqli->error);
}

echo "Database and table created successfully.\n";
$mysqli->close();