<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

// Helper function to get correct referrer page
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    // ADD NEW CONTENT
    if ($action === 'add') {
        $section = $_POST['section'];
        $content_type = $_POST['content_type'];
        $title = $_POST['title'];
        $content = isset($_POST['content']) ? $_POST['content'] : '';
        $display_order = isset($_POST['display_order']) ? intval($_POST['display_order']) : 0;
        $image_path = '';
        
        // For service items with separate title and description
        if ($section === 'services' && $content_type === 'html') {
            $service_title = isset($_POST['service_title']) ? $_POST['service_title'] : '';
            $service_desc = isset($_POST['service_desc']) ? $_POST['service_desc'] : '';
            $content = $service_title . '|||' . $service_desc;
        }
        
        // Handle image upload if content type is image or html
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
                    $filename = 'home_' . time() . '_' . uniqid() . '.' . $extension;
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
        } elseif ($content_type === 'image' && isset($_POST['existing_image'])) {
            $image_path = $_POST['existing_image'];
        }
        
        $stmt = $conn->prepare("INSERT INTO home_content (section, content_type, title, content, image_path, display_order) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssi", $section, $content_type, $title, $content, $image_path, $display_order);
        
        if ($stmt->execute()) {
            header("Location: " . getReferrer($section) . "?success=added");
        } else {
            header("Location: " . getReferrer($section) . "?error=add_failed");
        }
        $stmt->close();
        exit;
    }
    
    // UPDATE CONTENT
    elseif ($action === 'edit') {
        $id = intval($_POST['id']);
        $section = $_POST['section'];
        $content_type = $_POST['content_type'];
        $title = $_POST['title'];
        $content = isset($_POST['content']) ? $_POST['content'] : '';
        $display_order = isset($_POST['display_order']) ? intval($_POST['display_order']) : 0;
        
        // For service items
        if ($section === 'services' && $content_type === 'html') {
            $service_title = isset($_POST['service_title']) ? $_POST['service_title'] : '';
            $service_desc = isset($_POST['service_desc']) ? $_POST['service_desc'] : '';
            $content = $service_title . '|||' . $service_desc;
        }
        
        // Get current image path
        $result = $conn->query("SELECT image_path FROM home_content WHERE id = $id");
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
                    $filename = 'home_' . time() . '_' . uniqid() . '.' . $extension;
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
        
        $stmt = $conn->prepare("UPDATE home_content SET section=?, content_type=?, title=?, content=?, image_path=?, display_order=? WHERE id=?");
        $stmt->bind_param("sssssii", $section, $content_type, $title, $content, $image_path, $display_order, $id);
        
        if ($stmt->execute()) {
            header("Location: " . getReferrer($section) . "?success=updated");
        } else {
            header("Location: " . getReferrer($section) . "?error=update_failed");
        }
        $stmt->close();
        exit;
    }
}

header("Location: home.php?error=invalid_request");
exit;
?>
