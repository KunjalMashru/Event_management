<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

function getReferrer($section) {
    switch($section) {
        case 'services':
            return 'edit_services.php';
        case 'expertness':
            return 'edit_expertness.php';
        case 'form':
            return 'edit_form.php';
        default:
            return 'home.php';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    
    // Get the content to check section and image
    $result = $conn->query("SELECT image_path, section FROM home_content WHERE id = $id");
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $image_path = $row['image_path'];
        $section = $row['section'];
        
        // Delete physical image file if exists
        if (!empty($image_path) && file_exists(__DIR__ . '/../' . $image_path)) {
            unlink(__DIR__ . '/../' . $image_path);
        }
        
        // Delete database record
        $stmt = $conn->prepare("DELETE FROM home_content WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            header("Location: " . getReferrer($section) . "?success=deleted");
        } else {
            header("Location: " . getReferrer($section) . "?error=delete_failed");
        }
        $stmt->close();
    } else {
        header("Location: home.php?error=not_found");
    }
} else {
    header("Location: home.php?error=invalid_request");
}

exit;
?>
