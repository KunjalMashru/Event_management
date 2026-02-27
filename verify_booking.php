<!-- <!DOCTYPE html>
<html>
<head>
    <title>Verify Booking</title>
    <style>
        body{
            font-family: Poppins, sans-serif;
            background:#f8f9fa;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }
        .verify-box{
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 8px 20px rgba(0,0,0,0.1);
            width:350px;
            text-align:center;
        }
        input{
            width:100%;
            padding:10px;
            margin:10px 0;
        }
        button{
            padding:10px;
            width:100%;
            background:skyblue;
            border:none;
            color:white;
            cursor:pointer;
        }
        button:hover{
            background:#003366;
        }
    </style>
</head>
<body>

<div class="verify-box">
    <h2>Track Your Booking</h2>
    <form action="check_booking.php" method="POST">
        <input type="text" name="event_id" placeholder="Enter Event ID" required>
        <input type="password" name="pass" placeholder="Enter Password" required>
        <button type="submit">Tack Booking Details</button>
    </form>
</div>

</body>
</html> -->
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Track Your Booking - Paradise Planners</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

/* ===== BODY ===== */
body{
    background:#f4f6f9;
}

/* ===== NAVBAR ===== */
.navbar{
    background:#79b3c9;
    padding:18px 0;
    text-align:center;
}

.navbar a{
    color:white;
    text-decoration:none;
    margin:0 25px;
    font-weight:500;
    font-size:16px;
}

.navbar a:hover{
    text-decoration:underline;
}

/* ===== HEADING ===== */
.page-title{
    text-align:center;
    margin-top:60px;
    font-size:32px;
    font-weight:600;
    color:#333;
}

/* ===== CARD DESIGN ===== */
.verify-box{
    width:420px;
    margin:40px auto;
    background:white;
    padding:40px;
    border-radius:18px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    text-align:center;
    animation:fadeIn 0.8s ease;
}

.verify-box h2{
    margin-bottom:25px;
    font-weight:500;
    color:#444;
}

/* ===== INPUT FIELDS ===== */
.input-group{
    margin-bottom:20px;
}

.input-group input{
    width:100%;
    padding:12px 15px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:14px;
    transition:0.3s;
}

.input-group input:focus{
    border-color:#79b3c9;
    box-shadow:0 0 6px rgba(121,179,201,0.4);
    outline:none;
}

/* ===== BUTTON ===== */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#79b3c9;
    color:white;
    font-size:15px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#5e9bb2;
}

/* ===== ANIMATION ===== */
@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(20px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* ===== RESPONSIVE ===== */
@media(max-width:450px){
    .verify-box{
        width:90%;
        padding:30px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <a href="#">Home</a>
    <a href="#">Services</a>
    <a href="#">Expertness</a>
    <a href="#">Pricing</a>
    <a href="#">Let's Talk</a>
    <a href="#">More About Us</a>
</div>

<!-- HEADING -->
<div class="page-title">
    Verify Your Premium Booking
</div>

<!-- CARD -->
<div class="verify-box">
    <h2>Track Your Booking</h2>
    <form action="check_booking.php" method="POST">
        
        <div class="input-group">
            <input type="text" name="event_id" placeholder="Enter Event ID" required>
        </div>

        <div class="input-group">
            <input type="password" name="otp" placeholder="Enter OTP / Password" required>
        </div>

        <button type="submit">Track Booking Details</button>

    </form>
</div>

</body>
</html>