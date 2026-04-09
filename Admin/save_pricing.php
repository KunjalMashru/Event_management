<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    // ADD NEW CONTENT
    if ($action === 'add') {
        $content_type = 'text';
        $title = $_POST['title'];
        $content = isset($_POST['content']) ? $_POST['content'] : '';
        $display_order = isset($_POST['display_order']) ? intval($_POST['display_order']) : 0;
        
        $stmt = $conn->prepare("INSERT INTO pricing_content (content_type, title, content, display_order) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $content_type, $title, $content, $display_order);
        
        if ($stmt->execute()) {
            header("Location: edit_pricing.php?success=added");
        } else {
            header("Location: edit_pricing.php?error=add_failed");
        }
        $stmt->close();
        exit;
    }
    
    // UPDATE CONTENT
    elseif ($action === 'edit') {
        $id = intval($_POST['id']);
        $content_type = 'text';
        $title = $_POST['title'];
        $content = isset($_POST['content']) ? $_POST['content'] : '';
        $display_order = isset($_POST['display_order']) ? intval($_POST['display_order']) : 0;
        
        $stmt = $conn->prepare("UPDATE pricing_content SET content_type=?, title=?, content=?, display_order=? WHERE id=?");
        $stmt->bind_param("sssii", $content_type, $title, $content, $display_order, $id);
        
        if ($stmt->execute()) {
            header("Location: edit_pricing.php?success=updated");
        } else {
            header("Location: edit_pricing.php?error=update_failed");
        }
        $stmt->close();
        exit;
    }
}

header("Location: edit_pricing.php?error=invalid_request");
exit;
?>
