<?php
include("db.php");

// check if parameters exist
if(!isset($_GET['id']) || !isset($_GET['type'])){
    die("Invalid request");
}

$id = intval($_GET['id']);
$type = $_GET['type'];

// initialize query
if($type == "approve"){

    // update event status
    $stmt = $conn->prepare("UPDATE bookings SET status=? WHERE id=?");
    $status = "Approved";
    $stmt->bind_param("si", $status, $id);

}
elseif($type == "payment"){

    // update payment status
    $stmt = $conn->prepare("UPDATE bookings SET payment=? WHERE id=?");
    $payment = "Paid";
    $stmt->bind_param("si", $payment, $id);

}
elseif($type == "reject"){

    $stmt = $conn->prepare("UPDATE bookings SET status=? WHERE id=?");
    $status = "Rejected";
    $stmt->bind_param("si", $status, $id);

}
else{
    die("Invalid action");
}

// execute query
if($stmt->execute()){
    $stmt->close();

    // redirect back to admin panel
    header("Location: admin_panel.php");
    exit;

} else {
    $error = $stmt->error;
    $stmt->close();
    die("Update failed: " . htmlspecialchars($error));
}
?>