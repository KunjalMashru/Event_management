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

// Fetch cancelled bookings
$cancelled_result = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='Cancelled'");
$cancelled_bookings = $cancelled_result->fetch_assoc()['total'];

// Fetch total payment received
$total_payment = 0;
$payment_check = @$conn->query("SHOW COLUMNS FROM bookings LIKE 'payment_amount'");
if ($payment_check && $payment_check->num_rows > 0) {
    $payment_result = @$conn->query("SELECT SUM(payment_amount) as total FROM bookings WHERE payment_status='Paid'");
    if ($payment_result) {
        $total_payment = $payment_result->fetch_assoc()['total'] ?? 0;
    }
}

// Fetch recent bookings
$recent_bookings = $conn->query("SELECT * FROM bookings ORDER BY created_at DESC LIMIT 5");
?>

<div class="page-header">
    <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
    <p>Welcome back, Admin! Here's your event management overview</p>
</div>

<!-- Statistics Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; margin-bottom: 30px;">
    <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <i class="fas fa-calendar-check stat-icon"></i>
        <h3>Total Bookings</h3>
        <p class="stat-value"><?php echo $total_bookings; ?></p>
    </div>
    
    <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
        <i class="fas fa-users stat-icon"></i>
        <h3>Total Clients</h3>
        <p class="stat-value"><?php echo $total_clients; ?></p>
    </div>
    
    <div class="stat-card" style="background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);">
        <i class="fas fa-clock stat-icon"></i>
        <h3>Pending Bookings</h3>
        <p class="stat-value"><?php echo $pending_bookings; ?></p>
    </div>
    
    <div class="stat-card" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
        <i class="fas fa-check-circle stat-icon"></i>
        <h3>Confirmed Bookings</h3>
        <p class="stat-value"><?php echo $confirmed_bookings; ?></p>
    </div>
    
    <div class="stat-card" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);">
        <i class="fas fa-times-circle stat-icon"></i>
        <h3>Cancelled Bookings</h3>
        <p class="stat-value"><?php echo $cancelled_bookings; ?></p>
    </div>
    
    <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
        <i class="fas fa-rupee-sign stat-icon"></i>
        <h3>Total Revenue</h3>
        <p class="stat-value">₹<?php echo number_format($total_payment, 0); ?></p>
    </div>
</div>

<!-- Quick Actions -->
<div class="card" style="margin-bottom: 30px;">
    <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
    <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-top: 20px;">
        <a href="manage_bookings.php" class="btn btn-primary">
            <i class="fas fa-list"></i> View All Bookings
        </a>
        <a href="manage_users.php" class="btn btn-success">
            <i class="fas fa-users"></i> View All Clients
        </a>
        <a href="home.php" class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit Website Content
        </a>
    </div>
</div>

<!-- Recent Bookings -->
<div class="card">
    <h2><i class="fas fa-clock"></i> Recent Bookings</h2>
    
    <?php if($recent_bookings && $recent_bookings->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Event ID</th>
                    <th>Name</th>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($booking = $recent_bookings->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($booking['event_id']); ?></strong></td>
                        <td><?php echo htmlspecialchars($booking['name']); ?></td>
                        <td><?php echo htmlspecialchars($booking['event']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($booking['created_at'])); ?></td>
                        <td>
                            <?php
                            $status_class = 'badge-' . strtolower($booking['status']);
                            echo '<span class="badge ' . $status_class . '">' . htmlspecialchars($booking['status']) . '</span>';
                            ?>
                        </td>
                        <td>
                            <a href="manage_bookings.php?event_id=<?php echo $booking['event_id']; ?>" class="btn btn-primary" style="padding: 6px 12px; font-size: 12px;">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align: center; color: #999; padding: 40px 0;">
            <i class="fas fa-inbox" style="font-size: 48px; display: block; margin-bottom: 15px; opacity: 0.3;"></i>
            No bookings yet
        </p>
    <?php endif; ?>
</div>

</div>
</body>
</html>
