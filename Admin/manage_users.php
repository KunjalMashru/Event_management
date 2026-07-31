<?php 
include("../db.php");

// Check if bookings table exists first
$table_check = @$conn->query("SHOW TABLES LIKE 'bookings'");
if (!$table_check || $table_check->num_rows == 0) {
    $result = false;
    include("layout.php");
    ?>
    <div class="page-header">
        <h1><i class="fas fa-users"></i> Manage Clients</h1>
        <p>View all registered clients and their booking history</p>
    </div>
    
    <div class="card">
        <p style="text-align: center; color: #999; padding: 60px 0;">
            <i class="fas fa-database" style="font-size: 64px; display: block; margin-bottom: 20px; opacity: 0.3;"></i>
            Bookings table does not exist. Please run database.php first.
        </p>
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

<div class="page-header">
    <h1><i class="fas fa-users"></i> Manage Clients</h1>
    <p>View all registered clients and their booking history</p>
</div>

<div class="card">
    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Client Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Total Bookings</th>
                    <th>Confirmed</th>
                    <th>Pending/Other</th>
                    <th>Total Paid</th>
                    <th>Last Booking</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($client = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <strong style="display: flex; align-items: center; gap: 10px;">
                                <span style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                                    <?php echo strtoupper(substr($client['name'], 0, 1)); ?>
                                </span>
                                <?php echo htmlspecialchars($client['name']); ?>
                            </strong>
                        </td>
                        <td><?php echo htmlspecialchars($client['email']); ?></td>
                        <td><?php echo htmlspecialchars($client['phone']); ?></td>
                        <td><strong><?php echo $client['total_bookings']; ?></strong></td>
                        <td>
                            <span class="badge badge-confirmed">
                                <?php echo $client['confirmed_bookings']; ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-pending">
                                <?php echo $client['total_bookings'] - $client['confirmed_bookings']; ?>
                            </span>
                        </td>
                        <td>
                            <strong style="color: #28a745;">
                                ₹<?php echo number_format($client['total_paid'], 0); ?>
                            </strong>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($client['last_booking'])); ?></td>
                        <td>
                            <a href="manage_bookings.php" class="btn btn-primary" style="padding: 6px 12px; font-size: 12px;">
                                <i class="fas fa-list"></i> View Bookings
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align: center; color: #999; padding: 60px 0;">
            <i class="fas fa-users" style="font-size: 64px; display: block; margin-bottom: 20px; opacity: 0.3;"></i>
            No clients found
        </p>
    <?php endif; ?>
</div>

</div>
</body>
</html>
