<?php 
include("../db.php");
include("layout.php"); 

// Fetch total bookings
$bookings_result = $conn->query("SELECT COUNT(*) as total FROM bookings");
$total_bookings = $bookings_result->fetch_assoc()['total'];

// Fetch total unique clients (based on unique emails)
$clients_result = $conn->query("SELECT COUNT(DISTINCT email) as total FROM bookings");
$total_clients = $clients_result->fetch_assoc()['total'];

// Fetch pending bookings
$pending_result = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='Pending'");
$pending_bookings = $pending_result->fetch_assoc()['total'];

// Fetch confirmed bookings
$confirmed_result = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='Confirmed'");
$confirmed_bookings = $confirmed_result->fetch_assoc()['total'];

// Fetch total payment received
$total_payment = 0;
$payment_check = @$conn->query("SHOW COLUMNS FROM bookings LIKE 'payment_amount'");
if ($payment_check && $payment_check->num_rows > 0) {
    $payment_result = @$conn->query("SELECT SUM(payment_amount) as total FROM bookings WHERE payment_status='Paid'");
    if ($payment_result) {
        $total_payment = $payment_result->fetch_assoc()['total'] ?? 0;
    }
}
?>

<div class="card">
<h2>Dashboard</h2>
<p>Welcome Admin 👋</p>

<br>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 25px; border-radius: 15px; color: white; box-shadow: 0 10px 20px rgba(0,0,0,0.2);">
        <h3 style="margin: 0; font-size: 16px; opacity: 0.9;">Total Bookings</h3>
        <p style="margin: 10px 0 0 0; font-size: 48px; font-weight: bold;"><?php echo $total_bookings; ?></p>
    </div>
    
    <div style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); padding: 25px; border-radius: 15px; color: white; box-shadow: 0 10px 20px rgba(0,0,0,0.2);">
        <h3 style="margin: 0; font-size: 16px; opacity: 0.9;">Total Clients</h3>
        <p style="margin: 10px 0 0 0; font-size: 48px; font-weight: bold;"><?php echo $total_clients; ?></p>
    </div>
    
    <div style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); padding: 25px; border-radius: 15px; color: white; box-shadow: 0 10px 20px rgba(0,0,0,0.2);">
        <h3 style="margin: 0; font-size: 16px; opacity: 0.9;">Pending Bookings</h3>
        <p style="margin: 10px 0 0 0; font-size: 48px; font-weight: bold;"><?php echo $pending_bookings; ?></p>
    </div>
    
    <div style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); padding: 25px; border-radius: 15px; color: white; box-shadow: 0 10px 20px rgba(0,0,0,0.2);">
        <h3 style="margin: 0; font-size: 16px; opacity: 0.9;">Confirmed Bookings</h3>
        <p style="margin: 10px 0 0 0; font-size: 48px; font-weight: bold;"><?php echo $confirmed_bookings; ?></p>
    </div>
    
    <div style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); padding: 25px; border-radius: 15px; color: white; box-shadow: 0 10px 20px rgba(0,0,0,0.2); grid-column: span 2;">
        <h3 style="margin: 0; font-size: 16px; opacity: 0.9;"><i class="fas fa-rupee-sign"></i> Total Payment Received</h3>
        <p style="margin: 10px 0 0 0; font-size: 48px; font-weight: bold;">₹<?php echo number_format($total_payment, 2); ?></p>
    </div>
</div>

<br><br>

<a href="manage_bookings.php" style="display: inline-block; padding: 12px 30px; background: #667eea; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; margin-right: 10px;">
    <i class="fas fa-list"></i> View All Bookings
</a>

<a href="manage_users.php" style="display: inline-block; padding: 12px 30px; background: #f5576c; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; margin-right: 10px;">
    <i class="fas fa-users"></i> View All Clients
</a>

</div>

</div>
</body>
</html> 