<!DOCTYPE html>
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
        <input type="text" name="otp" placeholder="Enter OTP" required>
        <button type="gotp">Generate OTP</button>
        <button type="submit">Submit</button>
    </form>
</div>

</body>
</html>