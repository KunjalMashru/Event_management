<?php
include("db.php");

$event_id = $_GET['event_id'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
<title>Set Password - Paradise Planners</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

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
}

/* NAVBAR */
nav{
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding:18px 20px;
    text-align:center;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
}

nav a{
    color:#0a1f44;
    margin:0 15px;
    text-decoration:none;
    font-weight: 500;
    transition: all 0.3s;
    position: relative;
    padding: 5px 0;
}

nav a::after{
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 3px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    transition: width 0.3s;
    border-radius: 2px;
}

nav a:hover{
    color: #667eea;
}

nav a:hover::after{
    width: 80%;
}

/* CARD */
.container{
    max-width:550px;
    margin:60px auto;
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

.password-icon{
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

.password-icon i{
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

.event-id{
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
    padding:18px;
    border-radius:12px;
    margin-bottom:30px;
    font-weight:600;
    border: 2px solid rgba(102, 126, 234, 0.3);
    box-shadow: 0 4px 10px rgba(102, 126, 234, 0.15);
}

.event-id strong{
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

/* ERROR */
.error{
    color:#e74c3c;
    font-size:13px;
    margin-top:6px;
    min-height: 18px;
    display: block;
    text-align: left;
    padding-left: 5px;
}

/* BUTTON */
button{
    width:100%;
    margin-top:25px;
    padding:16px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color:white;
    border:none;
    border-radius:12px;
    cursor:pointer;
    font-size: 17px;
    font-weight: 600;
    transition:all 0.3s;
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
    position: relative;
    overflow: hidden;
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
    box-shadow: 0 12px 30px rgba(102, 126, 234, 0.6);
}

button:active{
    transform: translateY(-1px);
}

button i{
    margin-right: 8px;
}

/* SUCCESS */
.success{
    color:#28a745;
    margin-top:20px;
    font-weight:600;
    padding: 14px;
    background: rgba(40, 167, 69, 0.1);
    border-radius: 10px;
    border-left: 4px solid #28a745;
    animation: slideInUp 0.5s;
}

.success i{
    margin-right: 8px;
}

/* INFO BOX */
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
        margin: 40px 20px;
    }
    
    h2{
        font-size: 26px;
    }
    
    nav a {
        display: inline-block;
        margin: 5px 10px;
    }
}
</style>

</head>

<body>

<nav>
    <a href="home.php"><i class="fas fa-home"></i> Home</a>
    <a href="services.php"><i class="fas fa-concierge-bell"></i> Services</a>
    <a href="form.php"><i class="fas fa-calendar-plus"></i> Book Event</a>
    <a href="verify_booking.php"><i class="fas fa-search"></i> Verify Booking</a>
</nav>

<div class="container">
    <div class="password-icon">
        <i class="fas fa-key"></i>
    </div>

    <h2>Set Your Password</h2>
    <p class="subtitle">Secure your booking with a strong password</p>

    <div class="event-id">
        <i class="fas fa-ticket-alt"></i> Event ID:
        <strong><?php echo htmlspecialchars($event_id); ?></strong>
    </div>

    <form id="passwordForm" method="POST">
        <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($event_id); ?>">

        <div class="input-group">
            <label><i class="fas fa-lock"></i> Enter Password</label>
            <div class="input-wrapper">
                <input type="password" id="password" name="password" placeholder="Enter your password">
                <i class="fas fa-lock"></i>
            </div>
            <span class="error" id="passError"></span>
        </div>

        <div class="input-group">
            <label><i class="fas fa-shield-alt"></i> Confirm Password</label>
            <div class="input-wrapper">
                <input type="password" id="confirm_password" placeholder="Re-enter your password">
                <i class="fas fa-shield-alt"></i>
            </div>
            <span class="error" id="confirmError"></span>
        </div>

        <button type="submit">
            <i class="fas fa-check-circle"></i> Set Password
        </button>

        <div class="success" id="successMsg" style="display:none;"></div>
    </form>

    <div class="info-box">
        <p><i class="fas fa-info-circle"></i> Password must be at least 6 characters</p>
        <p><i class="fas fa-exclamation-triangle"></i> Keep this password safe for tracking your booking</p>
        <p><i class="fas fa-clock"></i> You'll be redirected to tracking page after setting password</p>
    </div>
</div>

<script>
$("#passwordForm").submit(function(e){
    e.preventDefault();

    let pass = $("#password").val().trim();
    let confirm = $("#confirm_password").val().trim();
    let valid = true;

    $(".error").text("");

    if(pass === ""){
        $("#passError").text("Enter password");
        valid = false;
    }
    else if(pass.length < 6){
        $("#passError").text("Password must be at least 6 characters");
        valid = false;
    }

    if(confirm === ""){
        $("#confirmError").text("Confirm your password");
        valid = false;
    }
    else if(pass !== confirm){
        $("#confirmError").text("Passwords do not match");
        valid = false;
    }

    if(valid){
        $.ajax({
            url:"save_password.php",
            method:"POST",
            data:{
                event_id:"<?php echo $event_id; ?>",
                password:pass
            },
            success:function(res){
                if(res.trim() === "success"){
                    $("#successMsg").html('<i class="fas fa-check-circle"></i> Password set successfully! Redirecting...');
                    $("#successMsg").fadeIn();

                    setTimeout(function(){
                        window.location.href="verify_booking.php";
                    },2000);
                } else {
                    $("#successMsg").html('<i class="fas fa-times-circle"></i> Error setting password. Please try again.');
                    $("#successMsg").css({
                        'color': '#e74c3c',
                        'background': 'rgba(231, 76, 60, 0.1)',
                        'border-left-color': '#e74c3c'
                    });
                    $("#successMsg").fadeIn();
                }
            }
        });
    }
});
</script>

</body>
</html>
