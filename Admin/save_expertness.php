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
        $content_type = $_POST['content_type'];
        $title = $_POST['title'];
        $content = isset($_POST['content']) ? $_POST['content'] : '';
        $display_order = isset($_POST['display_order']) ? intval($_POST['display_order']) : 0;
        $image_path = '';
        
        // Handle image upload
        if (($content_type === 'image' || $content_type === 'html') && isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['image'];
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime_type = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
            
            if (in_array($mime_type, $allowed_types)) {
                $max_size = 5 * 1024 * 1024; // 5MB
                if ($file['size'] <= $max_size) {
                    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                    $filename = 'expert_' . time() . '_' . uniqid() . '.' . $extension;
                    $upload_dir = __DIR__ . '/../Photos/';
                    
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    
                    $upload_path = $upload_dir . $filename;
                    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                        $image_path = 'Photos/' . $filename;
                    }
                }
            }
        }
        
        $stmt = $conn->prepare("INSERT INTO expertness_content (content_type, title, content, image_path, display_order) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $content_type, $title, $content, $image_path, $display_order);
        
        if ($stmt->execute()) {
            header("Location: edit_expertness.php?success=added");
        } else {
            header("Location: edit_expertness.php?error=add_failed");
        }
        $stmt->close();
        exit;
    }
    
    // UPDATE CONTENT
    elseif ($action === 'edit') {
        $id = intval($_POST['id']);
        $content_type = $_POST['content_type'];
        $title = $_POST['title'];
        $content = isset($_POST['content']) ? $_POST['content'] : '';
        $display_order = isset($_POST['display_order']) ? intval($_POST['display_order']) : 0;
        
        // Get current image path
        $result = $conn->query("SELECT image_path FROM expertness_content WHERE id = $id");
        $current = $result->fetch_assoc();
        $image_path = $current['image_path'];
        
        // Handle new image upload
        if (($content_type === 'image' || $content_type === 'html') && isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['image'];
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime_type = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
            
            if (in_array($mime_type, $allowed_types)) {
                $max_size = 5 * 1024 * 1024; // 5MB
                if ($file['size'] <= $max_size) {
                    // Delete old image if exists
                    if (!empty($image_path) && file_exists(__DIR__ . '/../' . $image_path)) {
                        unlink(__DIR__ . '/../' . $image_path);
                    }
                    
                    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                    $filename = 'expert_' . time() . '_' . uniqid() . '.' . $extension;
                    $upload_dir = __DIR__ . '/../Photos/';
                    
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    
                    $upload_path = $upload_dir . $filename;
                    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                        $image_path = 'Photos/' . $filename;
                    }
                }
            }
        }
        
        $stmt = $conn->prepare("UPDATE expertness_content SET content_type=?, title=?, content=?, image_path=?, display_order=? WHERE id=?");
        $stmt->bind_param("ssssii", $content_type, $title, $content, $image_path, $display_order, $id);
        
        if ($stmt->execute()) {
            header("Location: edit_expertness.php?success=updated");
        } else {
            header("Location: edit_expertness.php?error=update_failed");
        }
        $stmt->close();
        exit;
    }
}

header("Location: edit_expertness.php?error=invalid_request");
exit;
?>
