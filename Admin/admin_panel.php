<?php
session_start();
include("db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

// fetch bookings
$result = $conn->query("SELECT * FROM bookings ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>


<title>Admin Panel</title>

<style>
body{
    font-family:Poppins;
    background:#0a1f44;
    color:white;
}

.container{
    width:90%;
    margin:auto;
}

.card{
    background:white;
    color:black;
    padding:20px;
    border-radius:10px;
    margin:20px 0;
}

nav{
    background:#0a1f44;
    color:white;
    padding:15px;
    text-align:center;
}
nav a{
    align-items: right;
}

.container{
    padding:30px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th,td{
    padding:12px;
    border:1px solid #ddd;
    text-align:center;
}

th{
    background:#0a1f44;
    color:white;
}

button{
    padding:6px 10px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    align-items: center;
}

.approve{ background:green; color:white; }
.pay{ background:orange; color:white; }
.logout{ background:red; color:white; margin-top:10px; }
</style>

</head>

<body>
<nav>
<h2 align="center">Admin Panel - Paradise Planners</h2>
<a href="../logout.php"><button class="logout">Logout</button></a>
</nav>

<div class="container">

<table>

<tr>
<th>ID</th>
<th>Event ID</th>
<th>Name</th>
<th>Event</th>
<th>Status</th>
<th>Payment</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['event_id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['event']; ?></td>
<td><?php echo $row['status']; ?></td>
<td><?php echo $row['payment']; ?></td>

<td>
<a href="update_status.php?id=<?php echo $row['id']; ?>&type=approve">
<button class="approve">Approve</button>
</a>

<a href="update_status.php?id=<?php echo $row['id']; ?>&type=payment">
<button class="pay">Payment Done</button>
</a>

<a href="update_status.php?id=<?php echo $row['id']; ?>&type=reject">
<button style="background:red;color:white;">Reject</button>
</a>
    
</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>