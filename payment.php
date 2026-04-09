<?php
include("db.php");

$message = "";
$message_type = "";

if(isset($_POST['pay'])){

    $event_id = $_POST['event_id'];
    $upi = trim($_POST['upi']);

    if($upi == ""){
        $message = "Please enter your UPI ID!";
        $message_type = "error";
    }
    else{

        // update payment status to Request Sent
        $stmt = $conn->prepare("UPDATE bookings SET payment=? WHERE event_id=?");
        $status = "Request Sent";
        $stmt->bind_param("ss", $status, $event_id);

        if($stmt->execute()){
            $message = "Payment Request Sent Successfully! Admin will verify your payment.";
            $message_type = "success";
        } else {
            $message = "Error occurred! Please try again.";
            $message_type = "error";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Make Payment - Paradise Planners</title>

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

.payment-icon{
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #28a745, #20c997);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    box-shadow: 0 10px 30px rgba(40, 167, 69, 0.4);
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
        box-shadow: 0 10px 30px rgba(40, 167, 69, 0.4);
    }
    50% {
        transform: scale(1.05);
        box-shadow: 0 15px 40px rgba(40, 167, 69, 0.6);
    }
}

.payment-icon i{
    font-size: 36px;
    color: white;
}

h2{
    font-size: 32px;
    font-weight: 700;
    background: linear-gradient(135deg, #0a1f44, #667eea);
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
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
    padding:18px;
    border-radius:12px;
    margin-bottom:30px;
    font-weight:600;
    border: 2px solid rgba(102, 126, 234, 0.3);
    box-shadow: 0 4px 10px rgba(102, 126, 234, 0.15);
}

.event-id-box strong{
    display: block;
    font-size: 20px;
    color: #0a1f44;
    margin-top: 8px;
    letter-spacing: 1px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.input-group{
    position: relative;
    margin-bottom: 20px;
    text-align: left;
}

.input-group label{
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #0a1f44;
    font-size: 15px;
}

.input-group label i{
    margin-right: 8px;
    color: #667eea;
}

.input-wrapper{
    position: relative;
}

.input-wrapper i{
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    color: #667eea;
    font-size: 18px;
    transition: all 0.3s;
}

input{
    width:100%;
    padding:14px 20px 14px 50px;
    border:2px solid rgba(102, 126, 234, 0.2);
    border-radius:10px;
    font-size: 15px;
    background: rgba(255, 255, 255, 0.9);
    transition: all 0.3s;
}

input:focus{
    outline:none;
    border-color:#667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    background: white;
}

input:focus + i{
    color: #764ba2;
}

button{
    width:100%;
    padding:16px;
    background: linear-gradient(135deg, #28a745, #20c997);
    color:white;
    border:none;
    border-radius:12px;
    cursor:pointer;
    font-size: 17px;
    font-weight: 600;
    transition:all 0.3s;
    box-shadow: 0 8px 20px rgba(40, 167, 69, 0.4);
    position: relative;
    overflow: hidden;
    margin-top: 10px;
}

button::before{
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s;
}

button:hover::before{
    left: 100%;
}

button:hover{
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(40, 167, 69, 0.6);
}

button:active{
    transform: translateY(-1px);
}

button i{
    margin-right: 8px;
}

.msg{
    margin-top:20px;
    padding: 14px;
    border-radius: 10px;
    font-weight: 500;
    animation: slideInUp 0.5s;
}

.msg.success{
    color:#28a745;
    background: rgba(40, 167, 69, 0.1);
    border-left: 4px solid #28a745;
}

.msg.error{
    color:#e74c3c;
    background: rgba(231, 76, 60, 0.1);
    border-left: 4px solid #e74c3c;
}

.msg a{
    color: inherit;
    font-weight: 600;
    text-decoration: underline;
}

.info-box{
    margin-top: 25px;
    padding: 15px;
    background: rgba(102, 126, 234, 0.05);
    border-radius: 10px;
    border-left: 4px solid #667eea;
    text-align: left;
}

.info-box p{
    font-size: 14px;
    color: #555;
    margin: 5px 0;
}

.info-box i{
    color: #667eea;
    margin-right: 6px;
}

.link{
    display: block;
    margin-top: 20px;
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
}

.link:hover{
    color: #764ba2;
    text-decoration: underline;
}

.link i{
    margin-right: 6px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .container{
        padding: 40px 30px;
    }
    
    h2{
        font-size: 26px;
    }
}
</style>

</head>

<body>

<div class="container">
    <div class="payment-icon">
        <i class="fas fa-credit-card"></i>
    </div>

    <h2>Make Payment</h2>
    <p class="subtitle">Complete your booking with secure payment</p>

    <div class="event-id-box">
        <i class="fas fa-ticket-alt"></i> Event ID:
        <strong><?php echo htmlspecialchars($_GET['event_id']); ?></strong>
    </div>

    <form method="POST">
        <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($_GET['event_id']); ?>">

        <div class="input-group">
            <label><i class="fas fa-wallet"></i> UPI ID</label>
            <div class="input-wrapper">
                <input type="text" name="upi" placeholder="Enter UPI ID (example@upi)" required>
                <i class="fas fa-wallet"></i>
            </div>
        </div>

        <button type="submit" name="pay">
            <i class="fas fa-paper-plane"></i> Submit Payment Request
        </button>
    </form>

    <?php if($message != ""){ ?>
        <div class="msg <?php echo $message_type; ?>">
            <i class="fas fa-<?php echo $message_type == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
            <?php echo $message; ?>
            <?php if($message_type == 'success'): ?>
                <br><a href="verify_booking.php"><i class="fas fa-search"></i> Check Booking Details</a>
            <?php endif; ?>
        </div>
    <?php } ?>

    <div class="info-box">
        <p><i class="fas fa-info-circle"></i> Enter your valid UPI ID for payment processing</p>
        <p><i class="fas fa-clock"></i> Admin will verify your payment request</p>
        <p><i class="fas fa-bell"></i> You'll be notified once payment is confirmed</p>
    </div>

    <a href="verify_booking.php" class="link">
        <i class="fas fa-arrow-left"></i> Back to Verify Booking
    </a>
</div>

</body>
</html>
