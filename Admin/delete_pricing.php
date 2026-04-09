<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    
    $stmt = $conn->prepare("DELETE FROM pricing_content WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: edit_pricing.php?success=deleted");
    } else {
        header("Location: edit_pricing.php?error=delete_failed");
    }
    $stmt->close();
    exit;
}

header("Location: edit_pricing.php?error=invalid_request");
exit;
?>
