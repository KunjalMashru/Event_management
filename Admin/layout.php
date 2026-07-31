<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

// Get current page name for active menu highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel - Paradise Planners</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
    background: linear-gradient(135deg, #f5f7fa 0%, #e8eef5 100%);
    overflow: hidden;
}

/* SIDEBAR */
.sidebar{
    width:280px;
    background: linear-gradient(180deg, #0a1f44 0%, #1a3c7c 100%);
    padding:0;
    color:white;
    box-shadow: 4px 0 20px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    overflow-y: auto;
}

.sidebar-header{
    padding: 30px 25px;
    background: rgba(0,0,0,0.2);
    border-bottom: 3px solid rgba(102, 126, 234, 0.5);
}

.sidebar-header h2{
    font-size: 24px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 12px;
}

.sidebar-header h2 i{
    font-size: 28px;
    color: #667eea;
}

.sidebar-header p{
    font-size: 13px;
    opacity: 0.7;
    margin-top: 5px;
    font-weight: 300;
}

.sidebar-menu{
    flex: 1;
    padding: 20px 15px;
}

.menu-label{
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1px;
    opacity: 0.5;
    margin: 20px 0 10px 10px;
    font-weight: 600;
}

.sidebar a{
    display:flex;
    align-items: center;
    gap: 12px;
    color: rgba(255,255,255,0.8);
    text-decoration:none;
    padding:14px 15px;
    border-radius:12px;
    margin-bottom:6px;
    transition: all 0.3s;
    font-weight: 500;
    font-size: 15px;
}

.sidebar a i{
    width: 20px;
    text-align: center;
    font-size: 16px;
}

.sidebar a:hover{
    background: rgba(255,255,255,0.1);
    color: white;
    transform: translateX(5px);
}

.sidebar a.active{
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.sidebar a.logout{
    background: rgba(231, 76, 60, 0.2);
    color: #ff6b6b;
    margin-top: 20px;
    border: 1px solid rgba(231, 76, 60, 0.3);
}

.sidebar a.logout:hover{
    background: rgba(231, 76, 60, 0.3);
    color: #ff6b6b;
}

/* MAIN CONTENT */
.main{
    flex:1;
    padding:40px;
    overflow-y: auto;
    background: linear-gradient(135deg, #f5f7fa 0%, #e8eef5 100%);
}

.page-header{
    margin-bottom: 30px;
    animation: slideInDown 0.5s ease-out;
}

@keyframes slideInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.page-header h1{
    font-size: 32px;
    font-weight: 700;
    background: linear-gradient(135deg, #0a1f44, #667eea);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 8px;
}

.page-header p{
    color: #666;
    font-size: 15px;
    font-weight: 300;
}

.card{
    background: rgba(255,255,255,0.7);
    backdrop-filter: blur(10px);
    padding:30px;
    border-radius:20px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color:#333;
    animation: slideInUp 0.6s ease-out;
    position: relative;
    overflow: hidden;
}

.card::before{
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.card h2{
    font-size: 24px;
    font-weight: 600;
    color: #0a1f44;
    margin-bottom: 15px;
}

.card h3{
    font-size: 18px;
    font-weight: 600;
    color: #0a1f44;
    margin-bottom: 10px;
}

/* TABLE STYLES */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

table th{
    background: linear-gradient(135deg, #667eea, #764ba2);
    color:white;
    padding:15px;
    text-align:left;
    font-weight: 600;
    font-size: 14px;
}

table th:first-child{
    border-radius: 10px 0 0 0;
}

table th:last-child{
    border-radius: 0 10px 0 0;
}

table td{
    padding:15px;
    border-bottom:1px solid rgba(0,0,0,0.05);
}

table tr:hover{
    background: rgba(102, 126, 234, 0.05);
}

table tr:last-child td{
    border-bottom: none;
}

/* BUTTONS */
.btn{
    padding:10px 20px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size: 14px;
    font-weight: 600;
    transition:all 0.3s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-primary{
    background: linear-gradient(135deg, #667eea, #764ba2);
    color:white;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

.btn-primary:hover{
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.5);
}

.btn-success{
    background: linear-gradient(135deg, #28a745, #20c997);
    color:white;
    box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
}

.btn-success:hover{
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(40, 167, 69, 0.5);
}

.btn-danger{
    background: linear-gradient(135deg, #ff6b6b, #ee5a6f);
    color:white;
    box-shadow: 0 5px 15px rgba(255, 107, 107, 0.3);
}

.btn-danger:hover{
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 107, 107, 0.5);
}

.btn-warning{
    background: linear-gradient(135deg, #ffc107, #ff9800);
    color:white;
    box-shadow: 0 5px 15px rgba(255, 193, 7, 0.3);
}

.btn-warning:hover{
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 193, 7, 0.5);
}

/* STAT CARDS */
.stat-card{
    background: linear-gradient(135deg, #667eea, #764ba2);
    padding: 25px;
    border-radius: 15px;
    color: white;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
    position: relative;
    overflow: hidden;
    transition: all 0.3s;
}

.stat-card:hover{
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(102, 126, 234, 0.6);
}

.stat-card::before{
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 100%;
    height: 100%;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
}

.stat-card h3{
    margin: 0;
    font-size: 14px;
    opacity: 0.9;
    font-weight: 500;
    color: white;
}

.stat-card .stat-value{
    margin: 10px 0 0 0;
    font-size: 48px;
    font-weight: 700;
}

.stat-card .stat-icon{
    position: absolute;
    right: 20px;
    top: 20px;
    font-size: 40px;
    opacity: 0.2;
}

/* STATUS BADGES */
.badge{
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
}

.badge-pending{
    background: rgba(255, 193, 7, 0.2);
    color: #ff9800;
    border: 1px solid rgba(255, 193, 7, 0.3);
}

.badge-confirmed{
    background: rgba(40, 167, 69, 0.2);
    color: #28a745;
    border: 1px solid rgba(40, 167, 69, 0.3);
}

.badge-cancelled{
    background: rgba(231, 76, 60, 0.2);
    color: #e74c3c;
    border: 1px solid rgba(231, 76, 60, 0.3);
}

.badge-completed{
    background: rgba(102, 126, 234, 0.2);
    color: #667eea;
    border: 1px solid rgba(102, 126, 234, 0.3);
}

/* FORM STYLES */
.form-group{
    margin-bottom: 20px;
}

.form-group label{
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #0a1f44;
    font-size: 14px;
}

.form-group label i{
    margin-right: 6px;
    color: #667eea;
}

.form-control{
    width: 100%;
    padding: 12px 15px;
    border: 2px solid rgba(102, 126, 234, 0.2);
    border-radius: 10px;
    font-size: 14px;
    background: rgba(255, 255, 255, 0.9);
    transition: all 0.3s;
}

.form-control:focus{
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    background: white;
}

textarea.form-control{
    min-height: 100px;
    resize: vertical;
}

/* ALERT MESSAGES */
.alert{
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-weight: 500;
}

.alert-success{
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
    border-left: 4px solid #28a745;
}

.alert-error{
    background: rgba(231, 76, 60, 0.1);
    color: #e74c3c;
    border-left: 4px solid #e74c3c;
}

/* SCROLLBAR */
::-webkit-scrollbar{
    width: 8px;
}

::-webkit-scrollbar-track{
    background: rgba(0,0,0,0.05);
}

::-webkit-scrollbar-thumb{
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 10px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .sidebar{
        width: 70px;
        padding: 10px;
    }
    
    .sidebar-header h2 span,
    .sidebar-header p,
    .menu-label,
    .sidebar a span{
        display: none;
    }
    
    .sidebar a{
        justify-content: center;
        padding: 15px;
    }
    
    .sidebar a i{
        margin: 0;
        font-size: 20px;
    }
    
    .main{
        padding: 20px;
    }
}
</style>
</head>

<body>

<div class="sidebar">
    <div class="sidebar-header">
        <h2><i class="fas fa-shield-alt"></i> <span>Admin Panel</span></h2>
        <p>Paradise Planners Management</p>
    </div>
    
    <div class="sidebar-menu">
        <div class="menu-label">Main Menu</div>
        <a href="dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
        </a>
        <a href="manage_bookings.php" class="<?php echo $current_page == 'manage_bookings.php' ? 'active' : ''; ?>">
            <i class="fas fa-calendar-check"></i> <span>Bookings</span>
        </a>
        <a href="manage_users.php" class="<?php echo $current_page == 'manage_users.php' ? 'active' : ''; ?>">
            <i class="fas fa-users"></i> <span>Clients</span>
        </a>
        
        <div class="menu-label">Content Management</div>
        <a href="home.php" class="<?php echo $current_page == 'home.php' ? 'active' : ''; ?>">
            <i class="fas fa-home"></i> <span>Edit Home</span>
        </a>
        <a href="edit_services.php" class="<?php echo $current_page == 'edit_services.php' ? 'active' : ''; ?>">
            <i class="fas fa-concierge-bell"></i> <span>Edit Services</span>
        </a>
        <a href="edit_expertness.php" class="<?php echo $current_page == 'edit_expertness.php' ? 'active' : ''; ?>">
            <i class="fas fa-star"></i> <span>Edit Expertness</span>
        </a>
        <a href="edit_pricing.php" class="<?php echo $current_page == 'edit_pricing.php' ? 'active' : ''; ?>">
            <i class="fas fa-tags"></i> <span>Edit Pricing</span>
        </a>
        <a href="edit_form.php" class="<?php echo $current_page == 'edit_form.php' ? 'active' : ''; ?>">
            <i class="fas fa-envelope"></i> <span>Edit Form</span>
        </a>
        
        <a href="../logout.php" class="logout">
            <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
        </a>
    </div>
</div>

<div class="main">
