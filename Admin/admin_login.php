<?php
session_start();

if(isset($_POST['login'])){
    if($_POST['username']=="admin" && $_POST['password']=="admin123"){
        $_SESSION['admin']=true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error="Invalid Login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login - Paradise Planners</title>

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
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg, #0a1f44 0%, #1a3c7c 50%, #2a5298 100%);
    position: relative;
    overflow: hidden;
}

body::before{
    content: '';
    position: absolute;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(102, 126, 234, 0.1) 0%, transparent 70%);
    animation: rotate 30s linear infinite;
}

@keyframes rotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.login-container{
    position: relative;
    z-index: 1;
    animation: slideInUp 0.6s ease-out;
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.login-box{
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    padding:50px 45px;
    border-radius:25px;
    width:420px;
    text-align:center;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    border: 1px solid rgba(255, 255, 255, 0.3);
    position: relative;
    overflow: hidden;
}

.login-box::before{
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 6px;
    background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
}

.login-icon{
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

.login-icon i{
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
    margin-bottom: 35px;
    font-weight: 300;
}

.input-group{
    position: relative;
    margin-bottom: 20px;
}

.input-group i{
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
    padding:16px 20px 16px 50px;
    border:2px solid rgba(102, 126, 234, 0.2);
    border-radius:12px;
    font-size: 15px;
    background: rgba(255, 255, 255, 0.9);
    transition: all 0.3s;
}

input:focus{
    outline:none;
    border-color:#667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    background: white;
}

input:focus + i{
    color: #764ba2;
}

button{
    width:100%;
    padding:16px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color:white;
    border:none;
    border-radius:12px;
    font-size: 17px;
    font-weight: 600;
    cursor:pointer;
    transition:all 0.3s;
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
    margin-top: 10px;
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

.error{
    color:#e74c3c;
    margin-top:20px;
    padding: 14px;
    background: rgba(231, 76, 60, 0.1);
    border-radius: 10px;
    border-left: 4px solid #e74c3c;
    font-weight: 500;
    animation: shake 0.5s;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
    20%, 40%, 60%, 80% { transform: translateX(5px); }
}

.error i{
    margin-right: 8px;
}

.back-link{
    display: block;
    margin-top: 25px;
    color: #667eea;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s;
}

.back-link:hover{
    color: #764ba2;
    text-decoration: underline;
}

.back-link i{
    margin-right: 6px;
}

/* RESPONSIVE */
@media (max-width: 480px) {
    .login-box{
        width: 90vw;
        padding: 40px 30px;
    }
    
    h2{
        font-size: 26px;
    }
}
</style>
</head>

<body>

<div class="login-container">
    <div class="login-box">
        <div class="login-icon">
            <i class="fas fa-user-shield"></i>
        </div>
        
        <h2>Admin Login</h2>
        <p class="subtitle">Paradise Planners Management Portal</p>

        <form method="POST">
            <div class="input-group">
                <input type="text" name="username" placeholder="Username" required>
                <i class="fas fa-user"></i>
            </div>
            
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
                <i class="fas fa-lock"></i>
            </div>
            
            <button type="submit" name="login">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>

        <?php if(isset($error)){ ?>
            <div class="error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php } ?>

        <a href="../home.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Back to Website
        </a>
    </div>
</div>

</body>
</html>
