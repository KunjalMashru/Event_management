<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    
    // Get the content to check image
    $result = $conn->query("SELECT image_path FROM expertness_content WHERE id = $id");
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $image_path = $row['image_path'];
        
        // Delete physical image file if exists
        if (!empty($image_path) && file_exists(__DIR__ . '/../' . $image_path)) {
            unlink(__DIR__ . '/../' . $image_path);
        }
        
        // Delete database record
        $stmt = $conn->prepare("DELETE FROM expertness_content WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            header("Location: edit_expertness.php?success=deleted");
        } else {
            header("Location: edit_expertness.php?error=delete_failed");
        }
        $stmt->close();
    } else {
        header("Location: edit_expertness.php?error=not_found");
    }
} else {
    header("Location: edit_expertness.php?error=invalid_request");
}

exit;
?>
