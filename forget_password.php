<?php
session_start();
include("db.php");

// include PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$msg = "";
$msg_type = "";
$otp_sent = false; // Track if OTP has been sent

// STEP 1: SEND OTP
if(isset($_POST['send_otp'])){

    $event_id = $_POST['event_id'];
    $email = $_POST['email'];

    // check user exists
    $stmt = $conn->prepare("SELECT * FROM bookings WHERE event_id=? AND email=?");
    $stmt->bind_param("ss",$event_id,$email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $otp = rand(100000,999999);
        $_SESSION['otp'] = $otp;
        $_SESSION['event_id'] = $event_id;
        $_SESSION['otp_sent'] = true; // Mark OTP as sent
        $otp_sent = true;

        $mail = new PHPMailer(true);

        try{
            // Enable verbose debug output
            $mail->SMTPDebug = 0; // Set to 2 for debugging
            $mail->Debugoutput = function($str, $level) {
                error_log("SMTP Debug level $level: $str");
            };
            
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'paradiseplanners123@gmail.com';
            $mail->Password = 'lidg zdbd orrv lthw';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            
            // Additional settings
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';

            $mail->setFrom('paradiseplanners123@gmail.com', 'Paradise Planners');
            $mail->addAddress($email);

            $mail->Subject = 'OTP for Password Reset - Paradise Planners';
            $mail->Body = "
                <html>
                <body style='font-family: Arial, sans-serif; padding: 20px;'>
                    <h2 style='color: #0a1f44;'>Password Reset Request</h2>
                    <p>Your OTP for password reset is:</p>
                    <h1 style='color: #667eea; background: #f0f0f0; padding: 15px; text-align: center; border-radius: 8px; letter-spacing: 5px;'>$otp</h1>
                    <p>This OTP is valid for current session only.</p>
                    <p style='color: #999; font-size: 12px;'>If you didn't request this, please ignore this email.</p>
                </body>
                </html>
            ";
            $mail->AltBody = "Your OTP is: $otp";

            if($mail->send()){
                $msg = "OTP sent to your email successfully! Please check your inbox.";
                $msg_type = "success";
            } else {
                $msg = "Failed to send OTP. Please try again.";
                $msg_type = "error";
            }
        }
        catch(Exception $e){
            // Log the actual error for debugging
            error_log("PHPMailer Error: " . $mail->ErrorInfo);
            error_log("Exception: " . $e->getMessage());
            
            $msg = "Email sending failed! Error: " . $mail->ErrorInfo;
            $msg_type = "error";
        }

    } else {
        $msg = "Invalid Event ID or Email!";
        $msg_type = "error";
    }
}

// Check if OTP was already sent in this session
if(isset($_SESSION['otp_sent']) && $_SESSION['otp_sent'] == true){
    $otp_sent = true;
}

// STEP 2: VERIFY OTP & RESET PASSWORD
if(isset($_POST['reset'])){

    $entered_otp = $_POST['otp'];
    $new_pass = $_POST['new_password'];

    if($entered_otp == $_SESSION['otp']){

        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        $event_id = $_SESSION['event_id'];

        $stmt = $conn->prepare("UPDATE bookings SET password=? WHERE event_id=?");
        $stmt->bind_param("ss",$hashed,$event_id);
        $stmt->execute();

        // Clear session after successful reset
        unset($_SESSION['otp']);
        unset($_SESSION['event_id']);
        unset($_SESSION['otp_sent']);

        $msg = "Password Updated Successfully! Redirecting to login...";
        $msg_type = "success";
        
        // Redirect after 3 seconds
        header("refresh:3;url=verify_booking.php");
    } else {
        $msg = "Invalid OTP! Please try again.";
        $msg_type = "error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password - Paradise Planners</title>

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

.forgot-icon{
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
    }
    50% {
        transform: scale(1.05);
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.6);
    }
}

.forgot-icon i{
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

.step-title{
    font-size: 18px;
    font-weight: 600;
    color: #0a1f44;
    margin-top: 30px;
    margin-bottom: 15px;
    text-align: left;
    position: relative;
    padding-left: 30px;
}

.step-title::before{
    content: attr(data-step);
    position: absolute;
    left: 0;
    top: 0;
    width: 22px;
    height: 22px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
}

.input-group{
    position: relative;
    margin-bottom: 18px;
    text-align: left;
}

.input-group label{
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #0a1f44;
    font-size: 14px;
}

.input-group label i{
    margin-right: 6px;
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
    padding:14px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-size: 16px;
    font-weight: 600;
    transition:all 0.3s;
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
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
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
}

button:active{
    transform: translateY(-1px);
}

button i{
    margin-right: 8px;
}

.divider{
    margin: 30px 0;
    position: relative;
    text-align: center;
}

.divider::before{
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.3), transparent);
}

.divider span{
    position: relative;
    background: rgba(255, 255, 255, 0.7);
    padding: 0 15px;
    color: #667eea;
    font-weight: 600;
    font-size: 14px;
}

/* MESSAGE */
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

.msg i{
    margin-right: 8px;
}

.link{
    display: block;
    margin-top: 25px;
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
    <div class="forgot-icon">
        <i class="fas fa-key"></i>
    </div>

    <h2>Forgot Password</h2>
    <p class="subtitle">Reset your password to access your booking</p>

    <form method="POST">
        <!-- STEP 1: SEND OTP -->
        <div class="step-title" data-step="1">Verify Your Identity</div>
        
        <div class="input-group">
            <label><i class="fas fa-ticket-alt"></i> Event ID</label>
            <div class="input-wrapper">
                <input type="text" name="event_id" placeholder="Enter your Event ID" required>
                <i class="fas fa-ticket-alt"></i>
            </div>
        </div>

        <div class="input-group">
            <label><i class="fas fa-envelope"></i> Email Address</label>
            <div class="input-wrapper">
                <input type="email" name="email" placeholder="Enter your registered email" required>
                <i class="fas fa-envelope"></i>
            </div>
        </div>

        <button type="submit" name="send_otp">
            <i class="fas fa-paper-plane"></i> Send OTP
        </button>

        <!-- DIVIDER -->
        <div class="divider">
            <span>RESET PASSWORD</span>
        </div>

        <!-- STEP 2: RESET PASSWORD -->
        <div class="step-title" data-step="2">Enter OTP & New Password</div>

        <div class="input-group">
            <label><i class="fas fa-shield-alt"></i> OTP Code</label>
            <div class="input-wrapper">
                <input type="text" name="otp" placeholder="Enter 6-digit OTP" maxlength="6" 
                       <?php echo $otp_sent ? '' : 'disabled'; ?> required>
                <i class="fas fa-shield-alt"></i>
            </div>
            <?php if(!$otp_sent): ?>
                <small style="color: #999; font-size: 12px; display: block; margin-top: 5px;">
                    <i class="fas fa-info-circle"></i> OTP will be enabled after you click "Send OTP"
                </small>
            <?php endif; ?>
        </div>

        <div class="input-group">
            <label><i class="fas fa-lock"></i> New Password</label>
            <div class="input-wrapper">
                <input type="password" name="new_password" placeholder="Enter new password" 
                       <?php echo $otp_sent ? '' : 'disabled'; ?> required>
                <i class="fas fa-lock"></i>
            </div>
        </div>

        <button type="submit" name="reset" <?php echo $otp_sent ? '' : 'disabled style="opacity: 0.5; cursor: not-allowed;"'; ?>>
            <i class="fas fa-check-circle"></i> Reset Password
        </button>

        <!-- MESSAGE -->
        <?php if($msg != ""){ ?>
            <div class="msg <?php echo $msg_type; ?>">
                <i class="fas fa-<?php echo $msg_type == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                <?php echo $msg; ?>
            </div>
        <?php } ?>

        <!-- LINKS -->
        <a href="verify_booking.php" class="link">
            <i class="fas fa-search"></i> Verify Your Booking
        </a>
    </form>

    <!-- INFO BOX -->
    <div class="info-box">
        <p><i class="fas fa-info-circle"></i> Enter the Event ID and email used during booking</p>
        <p><i class="fas fa-envelope"></i> OTP will be sent to your registered email</p>
        <p><i class="fas fa-clock"></i> OTP is valid for current session only</p>
    </div>
</div>

<script>
// Auto-enable fields when OTP is sent successfully
<?php if($otp_sent && $msg_type == 'success'): ?>
document.addEventListener('DOMContentLoaded', function() {
    // Enable OTP and password fields
    const otpField = document.querySelector('input[name="otp"]');
    const passwordField = document.querySelector('input[name="new_password"]');
    const resetButton = document.querySelector('button[name="reset"]');
    
    if(otpField) otpField.disabled = false;
    if(passwordField) passwordField.disabled = false;
    if(resetButton) {
        resetButton.disabled = false;
        resetButton.style.opacity = '1';
        resetButton.style.cursor = 'pointer';
    }
    
    // Show success notification
    const infoBox = document.querySelector('.info-box');
    if(infoBox) {
        infoBox.innerHTML = `
            <p style="color: #28a745; font-weight: 600;">
                <i class="fas fa-check-circle"></i> OTP sent successfully! Check your email.
            </p>
            <p><i class="fas fa-envelope"></i> Please enter the 6-digit OTP from your email</p>
            <p><i class="fas fa-lock"></i> Now you can set your new password</p>
        `;
        infoBox.style.borderLeftColor = '#28a745';
        infoBox.style.background = 'rgba(40, 167, 69, 0.05)';
    }
    
    // Focus on OTP field
    if(otpField) {
        setTimeout(() => otpField.focus(), 500);
    }
});
<?php endif; ?>
</script>

</body>
</html>
