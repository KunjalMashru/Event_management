<?php
include("db.php");

$success_msg = "";

if(!isset($_GET['event_id'])){
    die("Invalid Request");
}

$event_id = $_GET['event_id'];

// fetch existing data
$stmt = $conn->prepare("SELECT * FROM bookings WHERE event_id=?");
$stmt->bind_param("s",$event_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Booking not found!");
}

$data = $result->fetch_assoc();

// update logic
if(isset($_POST['update'])){

    $name = $_POST['name'];
    $event = $_POST['event'];
    $event_type = $_POST['event_type'];
    $guest = $_POST['guest'];

    $stmt = $conn->prepare("UPDATE bookings SET name=?, event=?, event_type=?, guest=? WHERE event_id=?");
    $stmt->bind_param("sssii",$name,$event,$event_type,$guest,$event_id);
    if($stmt->execute()){
        $success_msg = "Booking updated successfully!";
        // Refresh data
        $stmt = $conn->prepare("SELECT * FROM bookings WHERE event_id=?");
        $stmt->bind_param("s",$event_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Booking - Paradise Planners</title>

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
    max-width:650px;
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

.edit-icon{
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

.edit-icon i{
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
    box-shadow: 0 12px 30px rgba(102, 126, 234, 0.6);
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

.msg i{
    margin-right: 8px;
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

.form-row{
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .container{
        padding: 40px 30px;
    }
    
    h2{
        font-size: 26px;
    }
    
    .form-row{
        grid-template-columns: 1fr;
        gap: 0;
    }
}
</style>

</head>

<body>

<div class="container">
    <div class="edit-icon">
        <i class="fas fa-edit"></i>
    </div>

    <h2>Edit Booking</h2>
    <p class="subtitle">Update your booking details</p>

    <div class="event-id-box">
        <i class="fas fa-ticket-alt"></i> Event ID:
        <strong><?php echo htmlspecialchars($event_id); ?></strong>
    </div>

    <?php if($success_msg != ""){ ?>
        <div class="msg success">
            <i class="fas fa-check-circle"></i> <?php echo $success_msg; ?>
        </div>
    <?php } ?>

    <form method="POST">
        <div class="input-group">
            <label><i class="fas fa-user"></i> Full Name</label>
            <div class="input-wrapper">
                <input type="text" name="name" value="<?php echo htmlspecialchars($data['name']); ?>" required>
                <i class="fas fa-user"></i>
            </div>
        </div>

        <div class="input-group">
            <label><i class="fas fa-calendar"></i> Event Name</label>
            <div class="input-wrapper">
                <input type="text" name="event" value="<?php echo htmlspecialchars($data['event']); ?>" required>
                <i class="fas fa-calendar"></i>
            </div>
        </div>

        <div class="form-row">
            <div class="input-group">
                <label><i class="fas fa-tag"></i> Event Type</label>
                <div class="input-wrapper">
                    <input type="text" name="event_type" value="<?php echo htmlspecialchars($data['event_type']); ?>" required>
                    <i class="fas fa-tag"></i>
                </div>
            </div>

            <div class="input-group">
                <label><i class="fas fa-users"></i> Number of Guests</label>
                <div class="input-wrapper">
                    <input type="number" name="guest" value="<?php echo htmlspecialchars($data['guest']); ?>" min="1" required>
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <button type="submit" name="update">
            <i class="fas fa-save"></i> Update Booking
        </button>
    </form>

    <a href="verify_booking.php" class="link">
        <i class="fas fa-search"></i> View Booking Details
    </a>
</div>

</body>
</html>
