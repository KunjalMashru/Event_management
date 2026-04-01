<?php
include("db.php");

if(!isset($_GET['event_id'])){
    die("Invalid Request");
}

$event_id = $_GET['event_id'];

// fetch existing data
$stmt = $conn->prepare("SELECT * FROM bookings WHERE event_id=?");
$stmt->bind_param("s",$event_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

// update logic
if(isset($_POST['update'])){

    $name = $_POST['name'];
    $event = $_POST['event'];
    $guest = $_POST['guest'];

    $stmt = $conn->prepare("UPDATE bookings SET name=?, event=?, guest=? WHERE event_id=?");
    $stmt->bind_param("ssis",$name,$event,$guest,$event_id);

    if($stmt->execute()){
        echo "<script>alert('Updated Successfully');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Booking</title>

<style>
body{
    font-family:Poppins;
    background:linear-gradient(to right,#0a1f44,#1a3c7c);
}

.box{
    max-width:500px;
    margin:100px auto;
    background:white;
    padding:30px;
    border-radius:10px;
}

input{
    width:100%;
    padding:10px;
    margin-top:10px;
}

button{
    width:100%;
    padding:10px;
    margin-top:15px;
    background:#0a1f44;
    color:white;
    border:none;
}
</style>

</head>

<body>

<div class="box">

<h2>Edit Booking</h2>

<form method="POST">

<input type="text" name="name" value="<?php echo $data['name']; ?>">
<input type="text" name="event" value="<?php echo $data['event']; ?>">
<input type="text" name="event_type" value="<?php echo $data['event_type']; ?>">
<input type="number" name="guest" value="<?php echo $data['guest']; ?>">

<button name="update">Update</button>

</form>

</div>

</body>
</html> 