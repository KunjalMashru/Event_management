<?php 
include("../db.php");

// Check if bookings table exists first
$table_check = @$conn->query("SHOW TABLES LIKE 'bookings'");
if (!$table_check || $table_check->num_rows == 0) {
    $result = false;
    include("layout.php");
    ?>
    <div class="card">
    <h2><i class="fas fa-users"></i> Manage Clients</h2>
    <br>
    <p style="color: white; text-align: center; font-size: 18px;">Bookings table does not exist. Please run database.php first.</p>
    </div>
    </div>
    </body>
    </html>
    <?php
    exit;
}

// Check which columns exist
$columns_result = @$conn->query("SHOW COLUMNS FROM bookings");
$existing_columns = [];
if ($columns_result) {
    while ($col = $columns_result->fetch_assoc()) {
        $existing_columns[] = $col['Field'];
    }
}

$has_payment_amount = in_array('payment_amount', $existing_columns);
$has_phone = in_array('phone', $existing_columns);
$has_status = in_array('status', $existing_columns);
$has_payment_status = in_array('payment_status', $existing_columns);
$has_created_at = in_array('created_at', $existing_columns);

// Build dynamic query based on existing columns
if ($has_payment_amount) {
    $payment_column = ", SUM(CASE WHEN payment_status='Paid' THEN payment_amount ELSE 0 END) as total_paid";
} else {
    $payment_column = ", 0 as total_paid";
}

if ($has_phone) {
    $phone_column = "MAX(phone) as phone";
} else {
    $phone_column = "'' as phone";
}

if ($has_status) {
    $status_column = ", SUM(CASE WHEN status='Confirmed' THEN 1 ELSE 0 END) as confirmed_bookings";
} else {
    $status_column = ", 0 as confirmed_bookings";
}

if ($has_created_at) {
    $date_column = ", MAX(created_at) as last_booking";
    $order_column = "ORDER BY last_booking DESC";
} else {
    $date_column = ", NOW() as last_booking";
    $order_column = "ORDER BY total_bookings DESC";
}

$sql = "
    SELECT 
        email,
        MAX(name) as name,
        $phone_column,
        COUNT(*) as total_bookings
        $status_column
        $payment_column
        $date_column
    FROM bookings 
    GROUP BY email 
    $order_column
";

$result = @$conn->query($sql);
if (!$result) {
    $result = false;
}

include("layout.php"); 
?>

<style>
.client-card {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    padding: 25px;
    border-radius: 15px;
    color: white;
    margin-bottom: 20px;
    border-left: 5px solid #f093fb;
    transition: all 0.3s;
}

.client-card:hover {
    transform: translateX(5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

.client-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.client-info h3 {
    margin: 0 0 5px 0;
    font-size: 22px;
}

.client-info p {
    margin: 5px 0;
    opacity: 0.9;
}

.client-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 15px;
    margin-top: 15px;
}

.stat-box {
    background: rgba(255,255,255,0.1);
    padding: 15px;
    border-radius: 10px;
    text-align: center;
}

.stat-box .stat-number {
    font-size: 28px;
    font-weight: bold;
    color: #51cf66;
}

.stat-box .stat-label {
    font-size: 12px;
    opacity: 0.8;
    margin-top: 5px;
}

.view-bookings-btn {
    padding: 10px 20px;
    background: #667eea;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s;
    display: inline-block;
}

.view-bookings-btn:hover {
    background: #5568d3;
    transform: translateY(-2px);
}
</style>

<div class="card">
<h2><i class="fas fa-users"></i> Manage Clients</h2>

<br>

<?php if ($result && $result->num_rows > 0): ?>
    <?php while($client = $result->fetch_assoc()): ?>
        <div class="client-card">
            <div class="client-header">
                <div class="client-info">
                    <h3><i class="fas fa-user"></i> <?php echo htmlspecialchars($client['name']); ?></h3>
                    <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($client['email']); ?></p>
                    <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($client['phone']); ?></p>
                    <p><i class="fas fa-calendar"></i> Last Booking: <?php echo date('M d, Y', strtotime($client['last_booking'])); ?></p>
                </div>
                <a href="manage_bookings.php" class="view-bookings-btn">
                    <i class="fas fa-list"></i> View Bookings
                </a>
            </div>

            <div class="client-stats">
                <div class="stat-box">
                    <div class="stat-number"><?php echo $client['total_bookings']; ?></div>
                    <div class="stat-label">Total Bookings</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number" style="color: #28a745;"><?php echo $client['confirmed_bookings']; ?></div>
                    <div class="stat-label">Confirmed</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number" style="color: #ffc107;"><?php echo $client['total_bookings'] - $client['confirmed_bookings']; ?></div>
                    <div class="stat-label">Pending/Rejected</div>
                </div>
                <div class="stat-box">
                    <div class="stat-number">₹<?php echo number_format($client['total_paid'], 0); ?></div>
                    <div class="stat-label">Total Paid</div>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p style="color: white; text-align: center; font-size: 18px;">No clients found.</p>
<?php endif; ?>

</div>

</div>
</body>
</html>
