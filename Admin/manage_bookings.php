<?php 
include("../db.php");
include("layout.php"); 

// Fetch all bookings
$result = $conn->query("SELECT * FROM bookings ORDER BY created_at DESC");
?>

<div class="page-header">
    <h1><i class="fas fa-calendar-check"></i> Manage Bookings</h1>
    <p>View and manage all event bookings - Accept, Reject, and Record Payments</p>
</div>

<!-- Quick Stats -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <?php
    $pending_count = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='Pending'")->fetch_assoc()['total'];
    $confirmed_count = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='Confirmed'")->fetch_assoc()['total'];
    $paid_count = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE payment_status='Paid'")->fetch_assoc()['total'];
    $total_revenue = $conn->query("SELECT SUM(payment_amount) as total FROM bookings WHERE payment_status='Paid'")->fetch_assoc()['total'] ?? 0;
    ?>
    <div class="stat-card" style="background: linear-gradient(135deg, #ffc107, #ff9800);">
        <i class="fas fa-clock stat-icon"></i>
        <h3>Pending Approval</h3>
        <p class="stat-value"><?php echo $pending_count; ?></p>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, #28a745, #20c997);">
        <i class="fas fa-check-circle stat-icon"></i>
        <h3>Confirmed</h3>
        <p class="stat-value"><?php echo $confirmed_count; ?></p>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, #667eea, #764ba2);">
        <i class="fas fa-rupee-sign stat-icon"></i>
        <h3>Paid Bookings</h3>
        <p class="stat-value"><?php echo $paid_count; ?></p>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
        <i class="fas fa-chart-line stat-icon"></i>
        <h3>Total Revenue</h3>
        <p class="stat-value">₹<?php echo number_format($total_revenue, 0); ?></p>
    </div>
</div>

<?php 
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

if ($success): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> 
        <?php 
        if ($success == 'booking_accepted') echo "Booking accepted successfully!";
        elseif ($success == 'booking_rejected') echo "Booking rejected successfully!";
        elseif ($success == 'payment_recorded') echo "Payment recorded successfully!";
        ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <?php 
        if ($error == 'update_failed') echo "Failed to update booking.";
        elseif ($error == 'payment_failed') echo "Failed to record payment.";
        elseif ($error == 'invalid_request') echo "Invalid request.";
        ?>
    </div>
<?php endif; ?>

<div class="card">
    <?php if ($result && $result->num_rows > 0): ?>
        <div style="display: grid; gap: 25px;">
            <?php while($booking = $result->fetch_assoc()): ?>
                <!-- Individual Booking Card -->
                <div style="background: linear-gradient(135deg, rgba(255,255,255,0.9), rgba(248,249,250,0.9)); border-radius: 15px; padding: 25px; border-left: 5px solid <?php echo $booking['status'] == 'Pending' ? '#ffc107' : ($booking['status'] == 'Confirmed' ? '#28a745' : '#e74c3c'); ?>; box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 25px rgba(0,0,0,0.15)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(0,0,0,0.1)';">
                    
                    <!-- Card Header -->
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid rgba(0,0,0,0.05);">
                        <div>
                            <h3 style="margin: 0 0 8px 0; color: #0a1f44; font-size: 22px;">
                                <i class="fas fa-user" style="color: #667eea;"></i> <?php echo htmlspecialchars($booking['name']); ?>
                            </h3>
                            <p style="margin: 5px 0; color: #666; font-size: 14px;">
                                <i class="fas fa-envelope" style="color: #667eea; width: 16px;"></i> <?php echo htmlspecialchars($booking['email']); ?>
                            </p>
                            <p style="margin: 5px 0; color: #666; font-size: 14px;">
                                <i class="fas fa-phone" style="color: #667eea; width: 16px;"></i> <?php echo htmlspecialchars($booking['phone']); ?>
                            </p>
                        </div>
                        <div style="text-align: right;">
                            <span class="badge badge-<?php echo strtolower($booking['status']); ?>" style="font-size: 14px; padding: 8px 16px;">
                                <?php echo htmlspecialchars($booking['status']); ?>
                            </span>
                            <br><br>
                            <span class="badge badge-<?php echo $booking['payment_status'] == 'Paid' ? 'confirmed' : 'pending'; ?>" style="font-size: 14px; padding: 8px 16px;">
                                <?php echo $booking['payment_status'] == 'Paid' ? 'Paid ₹' . number_format($booking['payment_amount'], 0) : 'Payment Pending'; ?>
                            </span>
                        </div>
                    </div>

                    <!-- Booking Details Grid -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px; padding: 15px; background: rgba(102, 126, 234, 0.05); border-radius: 10px;">
                        <div>
                            <small style="color: #999; font-size: 12px; display: block; margin-bottom: 5px;">
                                <i class="fas fa-ticket-alt"></i> Event ID
                            </small>
                            <strong style="color: #0a1f44; font-size: 15px;"><?php echo htmlspecialchars($booking['event_id']); ?></strong>
                        </div>
                        <div>
                            <small style="color: #999; font-size: 12px; display: block; margin-bottom: 5px;">
                                <i class="fas fa-calendar"></i> Event Type
                            </small>
                            <strong style="color: #0a1f44; font-size: 15px;"><?php echo htmlspecialchars($booking['event']); ?></strong>
                        </div>
                        <div>
                            <small style="color: #999; font-size: 12px; display: block; margin-bottom: 5px;">
                                <i class="fas fa-users"></i> Guests
                            </small>
                            <strong style="color: #0a1f44; font-size: 15px;"><?php echo htmlspecialchars($booking['guest']); ?> people</strong>
                        </div>
                        <div>
                            <small style="color: #999; font-size: 12px; display: block; margin-bottom: 5px;">
                                <i class="fas fa-calendar-check"></i> From Date
                            </small>
                            <strong style="color: #0a1f44; font-size: 15px;"><?php echo date('M d, Y', strtotime($booking['from_date'])); ?></strong>
                        </div>
                        <div>
                            <small style="color: #999; font-size: 12px; display: block; margin-bottom: 5px;">
                                <i class="fas fa-calendar-times"></i> To Date
                            </small>
                            <strong style="color: #0a1f44; font-size: 15px;"><?php echo date('M d, Y', strtotime($booking['to_date'])); ?></strong>
                        </div>
                        <div>
                            <small style="color: #999; font-size: 12px; display: block; margin-bottom: 5px;">
                                <i class="fas fa-clock"></i> Booked On
                            </small>
                            <strong style="color: #0a1f44; font-size: 15px;"><?php echo date('M d, Y', strtotime($booking['created_at'])); ?></strong>
                        </div>
                    </div>

                    <?php if ($booking['message']): ?>
                    <div style="margin-bottom: 20px; padding: 12px; background: rgba(102, 126, 234, 0.05); border-radius: 8px; border-left: 3px solid #667eea;">
                        <strong style="color: #0a1f44;"><i class="fas fa-comment"></i> Customer Message:</strong>
                        <p style="margin: 8px 0 0 0; color: #555; font-size: 14px;"><?php echo htmlspecialchars($booking['message']); ?></p>
                    </div>
                    <?php endif; ?>

                    <!-- Action Buttons Section -->
                    <div style="margin-top: 20px; padding-top: 20px; border-top: 2px solid rgba(0,0,0,0.05);">
                        <?php if ($booking['status'] == 'Pending'): ?>
                            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                                <form method="POST" action="update_booking_status.php" style="flex: 1; min-width: 200px;">
                                    <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                    <input type="hidden" name="action" value="accept">
                                    <button type="submit" class="btn btn-success" style="width: 100%; padding: 14px; font-size: 16px;">
                                        <i class="fas fa-check-circle"></i> Accept Booking
                                    </button>
                                </form>
                                
                                <form method="POST" action="update_booking_status.php" style="flex: 1; min-width: 200px;">
                                    <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                    <input type="hidden" name="action" value="reject">
                                    <button type="submit" class="btn btn-danger" style="width: 100%; padding: 14px; font-size: 16px;" onclick="return confirm('⚠️ Are you sure you want to reject this booking?\n\nThis action cannot be undone.')">
                                        <i class="fas fa-times-circle"></i> Reject Booking
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>

                        <?php if ($booking['status'] == 'Confirmed' && $booking['payment_status'] == 'Pending'): ?>
                            <div>
                                <button class="btn btn-primary" style="width: 100%; padding: 14px; font-size: 16px;" onclick="togglePaymentForm(<?php echo $booking['id']; ?>)">
                                    <i class="fas fa-rupee-sign"></i> Record Payment for this Booking
                                </button>
                                <p style="text-align: center; margin-top: 10px; color: #999; font-size: 13px;">
                                    <i class="fas fa-info-circle"></i> Click to enter and record the payment amount
                                </p>
                            </div>
                        <?php endif; ?>

                        <?php if ($booking['payment_status'] == 'Paid'): ?>
                            <div style="text-align: center; padding: 15px; background: linear-gradient(135deg, rgba(40, 167, 69, 0.1), rgba(32, 201, 151, 0.1)); border-radius: 10px; border: 2px solid rgba(40, 167, 69, 0.3);">
                                <i class="fas fa-check-circle" style="font-size: 32px; color: #28a745; margin-bottom: 10px;"></i>
                                <h4 style="margin: 0 0 5px 0; color: #28a745;">Payment Received</h4>
                                <p style="margin: 0; font-size: 24px; font-weight: 700; color: #28a745;">₹<?php echo number_format($booking['payment_amount'], 0); ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($booking['status'] == 'Rejected'): ?>
                            <div style="text-align: center; padding: 15px; background: rgba(231, 76, 60, 0.1); border-radius: 10px; border: 2px solid rgba(231, 76, 60, 0.3);">
                                <i class="fas fa-ban" style="font-size: 32px; color: #e74c3c; margin-bottom: 10px;"></i>
                                <h4 style="margin: 0 0 5px 0; color: #e74c3c;">Booking Rejected</h4>
                                <p style="margin: 0; color: #666; font-size: 14px;">This booking has been cancelled</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Payment Form (Inline) -->
                    <div id="payment-form-<?php echo $booking['id']; ?>" style="display: none; margin-top: 20px; padding: 25px; background: linear-gradient(135deg, rgba(102, 126, 234, 0.08), rgba(118, 75, 162, 0.08)); border-radius: 12px; border: 2px solid rgba(102, 126, 234, 0.4); box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);">
                        <h4 style="margin: 0 0 20px 0; color: #0a1f44; font-size: 20px; text-align: center;">
                            <i class="fas fa-rupee-sign" style="color: #667eea; font-size: 24px;"></i><br>
                            Record Payment
                        </h4>
                        <form method="POST" action="update_booking_status.php">
                            <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                            <input type="hidden" name="action" value="payment">
                            <div class="form-group" style="margin-bottom: 20px;">
                                <label style="font-weight: 600; color: #0a1f44; margin-bottom: 10px; display: block; font-size: 16px;">
                                    <i class="fas fa-coins" style="color: #667eea;"></i> Enter Payment Amount (₹):
                                </label>
                                <input type="number" name="payment_amount" step="0.01" min="0" placeholder="e.g., 50000" required class="form-control" style="font-size: 18px; padding: 15px;">
                            </div>
                            <div style="display: flex; gap: 15px;">
                                <button type="submit" class="btn btn-success" style="flex: 1; padding: 14px; font-size: 16px;">
                                    <i class="fas fa-save"></i> Confirm Payment
                                </button>
                                <button type="button" class="btn btn-danger" style="flex: 1; padding: 14px; font-size: 16px;" onclick="togglePaymentForm(<?php echo $booking['id']; ?>)">
                                    <i class="fas fa-times"></i> Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p style="text-align: center; color: #999; padding: 60px 0;">
            <i class="fas fa-inbox" style="font-size: 64px; display: block; margin-bottom: 20px; opacity: 0.3;"></i>
            No bookings found
        </p>
    <?php endif; ?>
</div>

<script>
function togglePaymentForm(bookingId) {
    const form = document.getElementById('payment-form-' + bookingId);
    if (form.style.display === 'none' || form.style.display === '') {
        form.style.display = 'block';
    } else {
        form.style.display = 'none';
    }
}
</script>
