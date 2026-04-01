<?php
include("db.php");

$message = "";

if(isset($_POST['pay'])){

    $event_id = $_POST['event_id'];
    $upi = trim($_POST['upi']);

    if($upi == ""){
        $message = "Enter UPI ID!";
    }
    else{

        // update payment status to Request Sent
        $stmt = $conn->prepare("UPDATE bookings SET payment=? WHERE event_id=?");
        $status = "Request Sent";
        $stmt->bind_param("ss", $status, $event_id);

        if($stmt->execute()){
            $message = "Payment Request Sent Successfully!";
        } else {
            $message = "Error occurred!";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:linear-gradient(to right,#0a1f44,#1a3c7c);
}

.container{
    max-width:500px;
    margin:100px auto;
    background:white;
    padding:40px;
    border-radius:15px;
    text-align:center;
}

input{
    width:100%;
    padding:12px;
    margin-top:15px;
    border-radius:8px;
    border:1px solid #ccc;
}

button{
    width:100%;
    padding:12px;
    margin-top:20px;
    background:#0a1f44;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

button:hover{
    background:#132f66;
}

.msg{
    margin-top:15px;
    font-weight:500;
    color:green;
}
</style>

</head>

<body>

<div class="container">

<h2>Make Payment</h2>

<form method="POST">

<input type="hidden" name="event_id" value="<?php echo $_GET['event_id']; ?>">

<input type="text" name="upi" placeholder="Enter UPI ID (example@upi)">

<button name="pay">Submit Payment</button>

</form>

<div class="msg"><?php echo $message; ?></div>

</div>

</body>
</html>