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

/* ===== BACKGROUND IMAGE ===== */
body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                url('https://images.unsplash.com/photo-1519167758481-83f29c1c8df0') no-repeat center center/cover;
}

/* ===== GLASS CARD ===== */
.verify-box{
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    padding:40px;
    width:380px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
    text-align:center;
    color:white;
    animation: fadeIn 1s ease;
}

.verify-box h2{
    margin-bottom:25px;
    font-weight:600;
    letter-spacing:1px;
}

/* ===== INPUT FIELDS ===== */
.input-group{
    position:relative;
    margin-bottom:20px;
}

.input-group input{
    width:100%;
    padding:12px 15px;
    border:none;
    outline:none;
    border-radius:8px;
    font-size:14px;
}

.input-group input:focus{
    box-shadow:0 0 8px skyblue;
}

/* ===== BUTTON ===== */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:skyblue;
    color:white;
    font-size:15px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#003366;
    transform:scale(1.05);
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