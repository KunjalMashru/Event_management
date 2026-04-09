<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

// Fetch all services content from services_content table
$all_content = [];
$result = $conn->query("SELECT * FROM services_content ORDER BY display_order");
while ($row = $result->fetch_assoc()) {
    $all_content[] = $row;
}

$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Services Page - Admin Panel</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    display: flex;
    height: 100vh;
    background: linear-gradient(rgba(10,31,68,0.9), rgba(10,31,68,0.9)),
                url('https://images.unsplash.com/photo-1492724441997-5dc865305da7') no-repeat center/cover;
}

.sidebar {
    width: 250px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    padding: 20px;
    color: white;
}

.sidebar h2 {
    margin-bottom: 30px;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 10px;
    transition: 0.3s;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.2);
}

.main {
    flex: 1;
    padding: 40px;
    overflow: auto;
}

.header-bar {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    padding: 20px 30px;
    border-radius: 15px;
    color: white;
    margin-bottom: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.message {
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 8px;
    font-weight: 500;
}

.message.success {
    background: rgba(40, 167, 69, 0.9);
    color: white;
}

.message.error {
    background: rgba(220, 53, 69, 0.9);
    color: white;
}

.section-box {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    padding: 30px;
    border-radius: 15px;
    color: white;
    margin-bottom: 30px;
}

.section-title {
    font-size: 24px;
    margin-bottom: 20px;
    border-bottom: 2px solid rgba(255,255,255,0.3);
    padding-bottom: 10px;
}

.content-item {
    background: rgba(255,255,255,0.1);
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.content-preview {
    flex: 1;
}

.content-preview img {
    max-width: 250px;
    max-height: 180px;
    border-radius: 8px;
    margin-top: 10px;
}

.content-actions {
    display: flex;
    gap: 10px;
}

.btn {
    padding: 8px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: 500;
    transition: 0.3s;
    text-decoration: none;
    display: inline-block;
}

.btn-edit {
    background: #ffc107;
    color: #000;
}

.btn-edit:hover {
    background: #e0a800;
}

.btn-delete {
    background: #dc3545;
    color: white;
}

.btn-delete:hover {
    background: #c82333;
}

.btn-add {
    background: #28a745;
    color: white;
    padding: 10px 20px;
    font-size: 16px;
    margin-top: 15px;
}

.btn-add:hover {
    background: #218838;
}

.modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.7);
}

.modal-content {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    margin: 5% auto;
    padding: 30px;
    border-radius: 15px;
    width: 90%;
    max-width: 600px;
    color: white;
    max-height: 80vh;
    overflow-y: auto;
}

.close {
    color: white;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover {
    color: #f1f1f1;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 8px;
    font-family: 'Poppins', sans-serif;
}

.form-group textarea {
    min-height: 100px;
    resize: vertical;
}

.image-preview {
    margin-top: 10px;
    max-width: 300px;
}

.image-preview img {
    width: 100%;
    border-radius: 8px;
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="admin_panel.php">Bookings</a>
    <a href="home.php">Edit Home</a>
    <a href="edit_services.php">Edit Services</a>
    <a href="edit_expertness.php">Edit Expertness</a>
    <a href="edit_pricing.php">Edit Pricing</a>
    <a href="edit_form.php">Edit Form</a>
    <a href="../logout.php">Logout</a>
</div>

<div class="main">
    <div class="header-bar">
        <h1><i class="fas fa-concierge-bell"></i> Services Page Manager</h1>
        <button class="btn btn-add" onclick="openAddModal()">
            <i class="fas fa-plus"></i> Add Service
        </button>
    </div>

    <?php if ($success): ?>
        <div class="message success">
            <?php 
            if ($success == 'added') echo "Service added successfully!";
            elseif ($success == 'updated') echo "Service updated successfully!";
            elseif ($success == 'deleted') echo "Service deleted successfully!";
            ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="message error">
            <?php 
            if ($error == 'add_failed') echo "Failed to add service.";
            elseif ($error == 'update_failed') echo "Failed to update service.";
            elseif ($error == 'delete_failed') echo "Failed to delete service.";
            elseif ($error == 'not_found') echo "Service not found.";
            elseif ($error == 'invalid_request') echo "Invalid request.";
            ?>
        </div>
    <?php endif; ?>

    <!-- PAGE TITLE & SUBTITLE -->
    <div class="section-box">
        <h2 class="section-title"><i class="fas fa-heading"></i> Page Header</h2>
        <?php 
        $page_items = array_filter($all_content, function($item) {
            return $item['title'] == 'page_title' || $item['title'] == 'page_subtitle';
        });
        foreach ($page_items as $item): 
        ?>
            <div class="content-item">
                <div class="content-preview">
                    <strong><?php echo htmlspecialchars($item['title']); ?></strong>
                    <p><?php echo htmlspecialchars($item['content']); ?></p>
                </div>
                <div class="content-actions">
                    <button class="btn btn-edit" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- SERVICES LIST -->
    <div class="section-box">
        <h2 class="section-title"><i class="fas fa-list"></i> All Services</h2>
        <?php 
        $services = array_filter($all_content, function($item) {
            return strpos($item['title'], 'service_') !== false;
        });
        
        if (count($services) > 0):
            foreach ($services as $item): 
                $parts = explode('|||', $item['content']);
                $title = isset($parts[0]) ? $parts[0] : '';
                $desc = isset($parts[1]) ? $parts[1] : '';
        ?>
                <div class="content-item">
                    <div class="content-preview">
                        <strong><?php echo htmlspecialchars($item['title']); ?></strong>
                        <p><strong>Title:</strong> <?php echo htmlspecialchars($title); ?></p>
                        <p><strong>Description:</strong> <?php echo htmlspecialchars($desc); ?></p>
                        <?php if (!empty($item['image_path'])): ?>
                            <img src="../<?php echo htmlspecialchars($item['image_path']); ?>" alt="Service">
                        <?php endif; ?>
                        <p><strong>Order:</strong> <?php echo $item['display_order']; ?></p>
                    </div>
                    <div class="content-actions">
                        <button class="btn btn-edit" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <form method="POST" action="delete_services.php" style="display:inline;" onsubmit="return confirmDelete();">
                            <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                            <button type="submit" class="btn btn-delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No services found. Click "Add Service" to add your first service.</p>
        <?php endif; ?>
    </div>
</div>

<!-- ADD/EDIT MODAL -->
<div id="contentModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2 id="modalTitle">Add Service</h2>
        
        <form id="contentForm" method="POST" action="save_services.php" enctype="multipart/form-data">
            <input type="hidden" id="action" name="action" value="add">
            <input type="hidden" id="edit_id" name="id" value="">
            
            <div class="form-group">
                <label>Content Type *</label>
                <select id="content_type" name="content_type" required onchange="toggleFields()">
                    <option value="text">Text Only (Title/Subtitle)</option>
                    <option value="html">Service Item (Title + Description + Image)</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Title/Identifier *</label>
                <input type="text" id="title" name="title" required placeholder="e.g., page_title, service_1_title">
            </div>
            
            <div class="form-group" id="content_field">
                <label>Content (Text) *</label>
                <textarea id="content" name="content" placeholder="Enter text content"></textarea>
            </div>
            
            <div class="form-group" id="service_title_field" style="display:none;">
                <label>Service Title *</label>
                <input type="text" id="service_title" name="service_title" placeholder="e.g., Luxury Weddings">
            </div>
            
            <div class="form-group" id="service_desc_field" style="display:none;">
                <label>Service Description *</label>
                <textarea id="service_desc" name="service_desc" placeholder="Enter service description"></textarea>
            </div>
            
            <div class="form-group" id="image_field" style="display:none;">
                <label>Upload Image *</label>
                <input type="file" id="image" name="image" accept="image/*">
                <div id="image_preview" class="image-preview"></div>
            </div>
            
            <div class="form-group">
                <label>Display Order</label>
                <input type="number" id="display_order" name="display_order" value="0" min="0">
            </div>
            
            <button type="submit" class="btn btn-add" style="width:100%;">
                <i class="fas fa-save"></i> Save Service
            </button>
        </form>
    </div>
</div>

<script>
function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Add Service';
    document.getElementById('contentForm').reset();
    document.getElementById('action').value = 'add';
    document.getElementById('edit_id').value = '';
    toggleFields();
    document.getElementById('contentModal').style.display = 'block';
}

function openEditModal(item) {
    document.getElementById('modalTitle').textContent = 'Edit Service';
    document.getElementById('action').value = 'edit';
    document.getElementById('edit_id').value = item.id;
    document.getElementById('content_type').value = item.content_type;
    document.getElementById('title').value = item.title;
    document.getElementById('display_order').value = item.display_order;
    
    if (item.content_type === 'html' && item.content.includes('|||')) {
        const parts = item.content.split('|||');
        document.getElementById('service_title').value = parts[0] || '';
        document.getElementById('service_desc').value = parts[1] || '';
    } else {
        document.getElementById('content').value = item.content || '';
    }
    
    toggleFields();
    
    if (item.content_type === 'html' && item.image_path) {
        document.getElementById('image_preview').innerHTML = 
            '<p>Current Image:</p><img src="../' + item.image_path + '" alt="Preview">';
    }
    
    document.getElementById('contentModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('contentModal').style.display = 'none';
    document.getElementById('image_preview').innerHTML = '';
}

function toggleFields() {
    const type = document.getElementById('content_type').value;
    if (type === 'text') {
        document.getElementById('content_field').style.display = 'block';
        document.getElementById('service_title_field').style.display = 'none';
        document.getElementById('service_desc_field').style.display = 'none';
        document.getElementById('image_field').style.display = 'none';
    } else {
        document.getElementById('content_field').style.display = 'none';
        document.getElementById('service_title_field').style.display = 'block';
        document.getElementById('service_desc_field').style.display = 'block';
        document.getElementById('image_field').style.display = 'block';
    }
}

function confirmDelete() {
    return confirm('Are you sure you want to delete this service? This action cannot be undone.');
}

window.onclick = function(event) {
    const modal = document.getElementById('contentModal');
    if (event.target == modal) {
        closeModal();
    }
}
</script>

</body>
</html>
