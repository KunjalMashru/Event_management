<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    display:flex;
    height:100vh;
    background: linear-gradient(rgba(10,31,68,0.9), rgba(10,31,68,0.9)),
                url('https://images.unsplash.com/photo-1492724441997-5dc865305da7') no-repeat center/cover;
}

/* SIDEBAR */
.sidebar{
    width:250px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    padding:20px;
    color:white;
}

.sidebar h2{
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:10px;
    border-radius:8px;
    margin-bottom:10px;
    transition:0.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.2);
}

/* MAIN CONTENT */
.main{
    flex:1;
    padding:40px;
    overflow:auto;
}

.card{
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    padding:30px;
    border-radius:15px;
    color:white;
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    
    <a href="dashboard.php">Dashboard</a>
    <a href="manage_bookings.php">Bookings</a>
    <a href="manage_users.php">Clients</a>
    <a href="home.php">Edit Home</a>
    <a href="edit_services.php">Edit Services</a>
    <a href="edit_expertness.php">Edit Expertness</a>
    <a href="edit_pricing.php">Edit Pricing</a>
    <a href="edit_form.php">Edit Form</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="main">
