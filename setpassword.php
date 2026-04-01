<?php
include("db.php");

$event_id = $_GET['event_id'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
<title>Set Password - Paradise Planners</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<style>
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:linear-gradient(to right,#0a1f44,#1a3c7c);
}

/* NAVBAR */
nav{
    background:#061733;
    padding:15px;
    text-align:center;
}
nav a{
    color:white;
    margin:0 20px;
    text-decoration:none;
}
nav a:hover{
    color:#00c6ff;
}

/* CARD */
.container{
    max-width:500px;
    margin:70px auto;
    background:white;
    padding:40px;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
    text-align:center;
}

h2{
    margin-bottom:20px;
    color:#0a1f44;
}

.event-id{
    background:#f4f7fb;
    padding:10px;
    border-radius:8px;
    margin-bottom:20px;
    font-weight:500;
}

input{
    width:100%;
    padding:12px;
    margin-top:10px;
    border-radius:8px;
    border:1px solid #ccc;
}

input:focus{
    outline:none;
    border-color:#0a1f44;
}

/* ERROR */
.error{
    color:red;
    font-size:13px;
    text-align:left;
}

/* BUTTON */
button{
    width:100%;
    margin-top:20px;
    padding:12px;
    background:#0a1f44;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
}
button:hover{
    background:#132f66;
}

/* SUCCESS */
.success{
    color:green;
    margin-top:15px;
    font-weight:500;
}
</style>

</head>

<body>

<nav>
<a href="home.php">Home</a>
<a href="services.php">Services</a>
<a href="form.php">Book Event</a>
<a href="verify_booking.php">Verify Booking</a>
</nav>

<div class="container">

<h2>Set Your Password</h2>

<div class="event-id">
Event ID: <strong><?php echo htmlspecialchars($event_id); ?></strong>
</div>

<form id="passwordForm" method="POST">

<input type="hidden" name="event_id" value="<?php echo htmlspecialchars($event_id); ?>">

<input type="password" id="password" name="password" placeholder="Enter Password">
<div class="error" id="passError"></div>

<input type="password" id="confirm_password" placeholder="Confirm Password">
<div class="error" id="confirmError"></div>

<button type="submit">Set Password</button>

<div class="success" id="successMsg"></div>

</form>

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
                $("#successMsg").text("Password set successfully!");

                setTimeout(function(){
                    window.location.href="verify_booking.php";
                },2000);
            }
        });
    }
});
</script>

</body>
</html>