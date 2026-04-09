<?php 
include("../db.php");
include("layout.php"); 

// Fetch all bookings
$result = $conn->query("SELECT * FROM bookings ORDER BY created_at DESC");
?>

<style>
.booking-card {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    padding: 25px;
    border-radius: 15px;
    color: white;
    margin-bottom: 20px;
    border-left: 5px solid #667eea;
}

.booking-card.pending {
    border-left-color: #ffc107;
}

.booking-card.confirmed {
    border-left-color: #28a745;
}

.booking-card.rejected {
    border-left-color: #dc3545;
}

.booking-header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    margin-bottom: 15px;
}

.booking-info h3 {
    margin: 0 0 5px 0;
    font-size: 20px;
}

.booking-info p {
    margin: 5px 0;
    opacity: 0.9;
}

.status-badge {
    padding: 6px 15px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-pending {
    background: #ffc107;
    color: #000;
}

.status-confirmed {
    background: #28a745;
    color: white;
}

.status-rejected {
    background: #dc3545;
    color: white;
}

.payment-pending {
    background: #ff6b6b;
    color: white;
}

.payment-paid {
    background: #51cf66;
    color: white;
}

.booking-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin: 15px 0;
    padding: 15px;
    background: rgba(255,255,255,0.1);
    border-radius: 10px;
}

.detail-item {
    display: flex;
    flex-direction: column;
}

.detail-item label {
    font-size: 12px;
    opacity: 0.7;
    margin-bottom: 3px;
}

.detail-item span {
    font-size: 14px;
    font-weight: 500;
}

.action-buttons {
    display: flex;
    gap: 10px;
    margin-top: 15px;
    flex-wrap: wrap;
}

.btn-action {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s;
    text-decoration: none;
    display: inline-block;
}

.btn-accept {
    background: #28a745;
    color: white;
}

.btn-accept:hover {
    background: #218838;
    transform: translateY(-2px);
}

.btn-reject {
    background: #dc3545;
    color: white;
}

.btn-reject:hover {
    background: #c82333;
    transform: translateY(-2px);
}

.btn-payment {
    background: #007bff;
    color: white;
}

.btn-payment:hover {
    background: #0056b3;
    transform: translateY(-2px);
}

.btn-disabled {
    background: #6c757d;
    color: white;
    cursor: not-allowed;
    opacity: 0.6;
}

.payment-form {
    margin-top: 15px;
    padding: 15px;
    background: rgba(255,255,255,0.1);
    border-radius: 10px;
    display: none;
}

.payment-form input {
    padding: 10px;
    border: none;
    border-radius: 8px;
    margin-right: 10px;
    font-family: 'Poppins', sans-serif;
}
</style>

<div class="card">
<h2><i class="fas fa-list"></i> Manage Bookings</h2>

<br>

<?php 
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

if ($success): ?>
    <div style="background: rgba(40, 167, 69, 0.9); padding: 15px; border-radius: 8px; color: white; margin-bottom: 20px;">
        <?php 
        if ($success == 'booking_accepted') echo "✓ Booking accepted successfully!";
        elseif ($success == 'booking_rejected') echo "✓ Booking rejected successfully!";
        elseif ($success == 'payment_recorded') echo "✓ Payment recorded successfully!";
        ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div style="background: rgba(220, 53, 69, 0.9); padding: 15px; border-radius: 8px; color: white; margin-bottom: 20px;">
        <?php 
        if ($error == 'update_failed') echo "✗ Failed to update booking.";
        elseif ($error == 'payment_failed') echo "✗ Failed to record payment.";
        elseif ($error == 'invalid_request') echo "✗ Invalid request.";
        ?>
    </div>
<?php endif; ?>

<?php if ($result && $result->num_rows > 0): ?>
    <?php while($booking = $result->fetch_assoc()): ?>
        <div class="booking-card <?php echo strtolower($booking['status']); ?>">
            <div class="booking-header">
                <div class="booking-info">
                    <h3><?php echo htmlspecialchars($booking['name']); ?></h3>
                    <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($booking['email']); ?></p>
                    <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($booking['phone']); ?></p>
                </div>
                <div style="text-align: right;">
                    <span class="status-badge status-<?php echo strtolower($booking['status']); ?>">
                        <?php echo htmlspecialchars($booking['status']); ?>
                    </span>
                    <br><br>
                    <span class="status-badge payment-<?php echo strtolower($booking['payment_status']); ?>">
                        Payment: <?php echo htmlspecialchars($booking['payment_status']); ?>
                    </span>
                </div>
            </div>

            <div class="booking-details">
                <div class="detail-item">
                    <label>Event ID</label>
                    <span><?php echo htmlspecialchars($booking['event_id']); ?></span>
                </div>
                <div class="detail-item">
                    <label>Event Type</label>
                    <span><?php echo htmlspecialchars($booking['event']); ?></span>
                </div>
                <div class="detail-item">
                    <label>Guests</label>
                    <span><?php echo htmlspecialchars($booking['guest']); ?> people</span>
                </div>
                <div class="detail-item">
                    <label>From Date</label>
                    <span><?php echo htmlspecialchars($booking['from_date']); ?></span>
                </div>
                <div class="detail-item">
                    <label>To Date</label>
                    <span><?php echo htmlspecialchars($booking['to_date']); ?></span>
                </div>
                <?php if ($booking['payment_amount'] > 0): ?>
                <div class="detail-item">
                    <label>Payment Amount</label>
                    <span style="color: #51cf66; font-weight: bold;">₹<?php echo number_format($booking['payment_amount'], 2); ?></span>
                </div>
                <?php endif; ?>
            </div>

            <?php if ($booking['message']): ?>
            <div style="margin: 10px 0; padding: 10px; background: rgba(255,255,255,0.05); border-radius: 8px;">
                <strong>Message:</strong> <?php echo htmlspecialchars($booking['message']); ?>
            </div>
            <?php endif; ?>

            <div class="action-buttons">
                <?php if ($booking['status'] == 'Pending'): ?>
                    <form method="POST" action="update_booking_status.php" style="display:inline;">
                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                        <input type="hidden" name="action" value="accept">
                        <button type="submit" class="btn-action btn-accept">
                            <i class="fas fa-check"></i> Accept Booking
                        </button>
                    </form>
                    
                    <form method="POST" action="update_booking_status.php" style="display:inline;">
                        <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                        <input type="hidden" name="action" value="reject">
                        <button type="submit" class="btn-action btn-reject" onclick="return confirm('Are you sure you want to reject this booking?')">
                            <i class="fas fa-times"></i> Reject Booking
                        </button>
                    </form>
                <?php endif; ?>

                <?php if ($booking['status'] == 'Confirmed' && $booking['payment_status'] == 'Pending'): ?>
                    <button class="btn-action btn-payment" onclick="togglePaymentForm(<?php echo $booking['id']; ?>)">
                        <i class="fas fa-rupee-sign"></i> Record Payment
                    </button>
                <?php endif; ?>

                <?php if ($booking['payment_status'] == 'Paid'): ?>
                    <button class="btn-action btn-disabled" disabled>
                        <i class="fas fa-check-circle"></i> Payment Received
                    </button>
                <?php endif; ?>
            </div>

            <!-- Payment Form -->
            <div id="payment-form-<?php echo $booking['id']; ?>" class="payment-form">
                <form method="POST" action="update_booking_status.php">
                    <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                    <input type="hidden" name="action" value="payment">
                    <label style="color: white; display: block; margin-bottom: 10px;">Enter Payment Amount (₹):</label>
                    <input type="number" name="payment_amount" step="0.01" min="0" placeholder="Enter amount" required style="width: 200px;">
                    <button type="submit" class="btn-action btn-payment">
                        <i class="fas fa-save"></i> Confirm Payment
                    </button>
                    <button type="button" class="btn-action btn-reject" onclick="togglePaymentForm(<?php echo $booking['id']; ?>)">
                        Cancel
                    </button>
                </form>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p style="color: white; text-align: center; font-size: 18px;">No bookings found.</p>
<?php endif; ?>

</div>

</div>
</body>
</html>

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
