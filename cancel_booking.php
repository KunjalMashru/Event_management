<?php
include("db.php");

if(!isset($_GET['event_id'])){
    die("Invalid Request");
}

$event_id = $_GET['event_id'];

// fetch booking details
$stmt = $conn->prepare("SELECT * FROM bookings WHERE event_id=?");
$stmt->bind_param("s",$event_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Booking not found!");
}

$booking = $result->fetch_assoc();

// cancel logic
if(isset($_POST['confirm_cancel'])){
    
    $stmt = $conn->prepare("UPDATE bookings SET status=? WHERE event_id=?");
    $status = "Cancelled";
    $stmt->bind_param("ss", $status, $event_id);

    if($stmt->execute()){
        $stmt->close();
        $cancelled = true;
    }
    else{
        die("Error cancelling booking");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Cancel Booking - Paradise Planners</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    background: linear-gradient(135deg, #f5f7fa 0%, #e8eef5 100%);
    color:#333;
    overflow-x: hidden;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
}

.container{
    max-width:550px;
    width: 100%;
    background: rgba(255, 255, 255, 0.7);
    backdrop-filter: blur(10px);
    padding:50px 45px;
    border-radius:20px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    text-align:center;
    position: relative;
    overflow: hidden;
    animation: slideInUp 0.6s ease-out;
}

.container::before{
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, #ff6b6b, #ee5a6f, #f093fb);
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

.cancel-icon{
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #ff6b6b, #ee5a6f);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    box-shadow: 0 10px 30px rgba(255, 107, 107, 0.4);
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
        box-shadow: 0 10px 30px rgba(255, 107, 107, 0.4);
    }
    50% {
        transform: scale(1.05);
        box-shadow: 0 15px 40px rgba(255, 107, 107, 0.6);
    }
}

.cancel-icon i{
    font-size: 36px;
    color: white;
}

h2{
    font-size: 32px;
    font-weight: 700;
    background: linear-gradient(135deg, #c0392b, #e74c3c);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 10px;
}

.subtitle{
    color: #666;
    font-size: 15px;
    margin-bottom: 30px;
    font-weight: 300;
}

.event-id-box{
    background: linear-gradient(135deg, rgba(255, 107, 107, 0.1), rgba(238, 90, 111, 0.1));
    padding:18px;
    border-radius:12px;
    margin-bottom:30px;
    font-weight:600;
    border: 2px solid rgba(255, 107, 107, 0.3);
    box-shadow: 0 4px 10px rgba(255, 107, 107, 0.15);
}

.event-id-box strong{
    display: block;
    font-size: 20px;
    color: #c0392b;
    margin-top: 8px;
    letter-spacing: 1px;
}

.booking-details{
    background: rgba(255, 255, 255, 0.5);
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 25px;
    text-align: left;
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.booking-details h4{
    color: #0a1f44;
    margin-bottom: 15px;
    font-size: 16px;
}

.booking-details h4 i{
    margin-right: 8px;
    color: #ff6b6b;
}

.detail-item{
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

.detail-item:last-child{
    border-bottom: none;
}

.detail-label{
    color: #666;
    font-weight: 500;
}

.detail-label i{
    margin-right: 6px;
    color: #667eea;
}

.detail-value{
    color: #0a1f44;
    font-weight: 600;
}

.warning-box{
    margin: 25px 0;
    padding: 20px;
    background: rgba(255, 107, 107, 0.1);
    border-radius: 12px;
    border-left: 4px solid #ff6b6b;
    text-align: left;
}

.warning-box h4{
    color: #c0392b;
    margin-bottom: 10px;
    font-size: 16px;
}

.warning-box h4 i{
    margin-right: 8px;
    animation: shake 1s ease-in-out infinite;
}

@keyframes shake {
    0%, 100% { transform: rotate(0deg); }
    25% { transform: rotate(-10deg); }
    75% { transform: rotate(10deg); }
}

.warning-box ul{
    margin-left: 20px;
    color: #666;
    font-size: 14px;
}

.warning-box ul li{
    margin: 8px 0;
}

.warning-box ul li::marker{
    color: #ff6b6b;
}

.btn-group{
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-top: 25px;
}

.btn{
    padding:16px;
    border:none;
    border-radius:12px;
    cursor:pointer;
    font-size: 16px;
    font-weight: 600;
    transition:all 0.3s;
    position: relative;
    overflow: hidden;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.btn::before{
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s;
}

.btn:hover::before{
    left: 100%;
}

.btn-cancel{
    background: linear-gradient(135deg, #ff6b6b, #ee5a6f);
    color:white;
    box-shadow: 0 8px 20px rgba(255, 107, 107, 0.4);
}

.btn-cancel:hover{
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(255, 107, 107, 0.6);
}

.btn-back{
    background: linear-gradient(135deg, #667eea, #764ba2);
    color:white;
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
}

.btn-back:hover{
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(102, 126, 234, 0.6);
}

.btn i{
    margin-right: 8px;
}

.success-box{
    text-align: center;
}

.success-box .success-icon{
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #28a745, #20c997);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    box-shadow: 0 10px 30px rgba(40, 167, 69, 0.4);
    animation: bounceIn 0.8s;
}

@keyframes bounceIn {
    0% {
        transform: scale(0);
        opacity: 0;
    }
    50% {
        transform: scale(1.2);
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}

.success-icon i{
    font-size: 50px;
    color: white;
}

.success-box h2{
    background: linear-gradient(135deg, #28a745, #20c997);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 15px;
}

.success-box p{
    color: #666;
    font-size: 16px;
    margin-bottom: 30px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .container{
        padding: 40px 30px;
    }
    
    h2{
        font-size: 26px;
    }
    
    .btn-group{
        grid-template-columns: 1fr;
    }
}
</style>

</head>

<body>

<?php if(isset($cancelled) && $cancelled): ?>
    <!-- SUCCESS MESSAGE -->
    <div class="container">
        <div class="success-box">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            
            <h2>Booking Cancelled</h2>
            <p>Your booking has been successfully cancelled.</p>
            
            <div class="event-id-box">
                <i class="fas fa-ticket-alt"></i> Event ID:
                <strong><?php echo htmlspecialchars($event_id); ?></strong>
            </div>

            <a href="verify_booking.php" class="btn btn-back" style="margin-top: 20px;">
                <i class="fas fa-search"></i> View Booking Status
            </a>
        </div>
    </div>
<?php else: ?>
    <!-- CONFIRMATION PAGE -->
    <div class="container">
        <div class="cancel-icon">
            <i class="fas fa-times"></i>
        </div>

        <h2>Cancel Booking</h2>
        <p class="subtitle">Are you sure you want to cancel this booking?</p>

        <div class="event-id-box">
            <i class="fas fa-ticket-alt"></i> Event ID:
            <strong><?php echo htmlspecialchars($event_id); ?></strong>
        </div>

        <div class="booking-details">
            <h4><i class="fas fa-info-circle"></i> Booking Details</h4>
            <div class="detail-item">
                <span class="detail-label"><i class="fas fa-user"></i> Name</span>
                <span class="detail-value"><?php echo htmlspecialchars($booking['name']); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label"><i class="fas fa-calendar"></i> Event</span>
                <span class="detail-value"><?php echo htmlspecialchars($booking['event']); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label"><i class="fas fa-tag"></i> Type</span>
                <span class="detail-value"><?php echo htmlspecialchars($booking['event_type']); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label"><i class="fas fa-users"></i> Guests</span>
                <span class="detail-value"><?php echo htmlspecialchars($booking['guest']); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label"><i class="fas fa-info-circle"></i> Status</span>
                <span class="detail-value" style="color: #28a745;"><?php echo htmlspecialchars($booking['status']); ?></span>
            </div>
        </div>

        <div class="warning-box">
            <h4><i class="fas fa-exclamation-triangle"></i> Warning</h4>
            <ul>
                <li>This action cannot be undone</li>
                <li>Your booking status will be marked as "Cancelled"</li>
                <li>You may lose any payments made</li>
                <li>Contact admin if you need to rebook</li>
            </ul>
        </div>

        <form method="POST">
            <div class="btn-group">
                <button type="submit" name="confirm_cancel" class="btn btn-cancel">
                    <i class="fas fa-times-circle"></i> Yes, Cancel
                </button>
                <a href="verify_booking.php" class="btn btn-back">
                    <i class="fas fa-arrow-left"></i> No, Go Back
                </a>
            </div>
        </form>
    </div>
<?php endif; ?>

</body>
</html>
