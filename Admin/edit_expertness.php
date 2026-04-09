<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

$all_content = [];
$result = $conn->query("SELECT * FROM expertness_content ORDER BY display_order");
while ($row = $result->fetch_assoc()) {
    $all_content[] = $row;
}

$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Expertness Page - Admin Panel</title>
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

.sidebar h2 { margin-bottom: 30px; }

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

.message.success { background: rgba(40, 167, 69, 0.9); color: white; }
.message.error { background: rgba(220, 53, 69, 0.9); color: white; }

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

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
}

.content-item {
    background: rgba(255,255,255,0.1);
    padding: 15px;
    border-radius: 10px;
}

.content-preview {
    margin-bottom: 15px;
}

.content-preview img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 10px;
}

.content-actions {
    display: flex;
    gap: 10px;
    justify-content: center;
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

.btn-edit { background: #ffc107; color: #000; }
.btn-edit:hover { background: #e0a800; }

.btn-delete { background: #dc3545; color: white; }
.btn-delete:hover { background: #c82333; }

.btn-add {
    background: #28a745;
    color: white;
    padding: 10px 20px;
    font-size: 16px;
}

.btn-add:hover { background: #218838; }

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

.close:hover { color: #f1f1f1; }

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
        <h1><i class="fas fa-trophy"></i> Expertness Page Manager</h1>
        <button class="btn btn-add" onclick="openAddModal()">
            <i class="fas fa-plus"></i> Add Gallery Item
        </button>
    </div>

    <?php if ($success): ?>
        <div class="message success">
            <?php 
            if ($success == 'added') echo "Item added successfully!";
            elseif ($success == 'updated') echo "Item updated successfully!";
            elseif ($success == 'deleted') echo "Item deleted successfully!";
            ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="message error">
            <?php 
            if ($error == 'add_failed') echo "Failed to add item.";
            elseif ($error == 'update_failed') echo "Failed to update item.";
            elseif ($error == 'delete_failed') echo "Failed to delete item.";
            ?>
        </div>
    <?php endif; ?>

    <!-- PAGE TITLE -->
    <div class="section-box">
        <h2 class="section-title"><i class="fas fa-heading"></i> Page Title</h2>
        <?php 
        $title_items = array_filter($all_content, function($item) {
            return $item['title'] == 'page_title';
        });
        foreach ($title_items as $item): 
        ?>
            <div style="background: rgba(255,255,255,0.1); padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                <strong><?php echo htmlspecialchars($item['title']); ?></strong>
                <p><?php echo htmlspecialchars($item['content']); ?></p>
                <button class="btn btn-edit" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($item)); ?>)" style="margin-top: 10px;">
                    <i class="fas fa-edit"></i> Edit
                </button>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- GALLERY ITEMS -->
    <div class="section-box">
        <h2 class="section-title"><i class="fas fa-images"></i> Gallery Items</h2>
        <div class="gallery-grid">
            <?php 
            $gallery_items = array_filter($all_content, function($item) {
                return strpos($item['title'], 'expert_') !== false;
            });
            
            if (count($gallery_items) > 0):
                foreach ($gallery_items as $item): 
            ?>
                    <div class="content-item">
                        <div class="content-preview">
                            <?php if (!empty($item['image_path'])): ?>
                                <img src="../<?php echo htmlspecialchars($item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['content']); ?>">
                            <?php endif; ?>
                            <p><strong><?php echo htmlspecialchars($item['content']); ?></strong></p>
                            <p>Order: <?php echo $item['display_order']; ?></p>
                        </div>
                        <div class="content-actions">
                            <button class="btn btn-edit" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <form method="POST" action="delete_expertness.php" style="display:inline;" onsubmit="return confirmDelete();">
                                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                <button type="submit" class="btn btn-delete">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No gallery items found. Click "Add Gallery Item" to add your first item.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ADD/EDIT MODAL -->
<div id="contentModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2 id="modalTitle">Add Gallery Item</h2>
        
        <form id="contentForm" method="POST" action="save_expertness.php" enctype="multipart/form-data">
            <input type="hidden" id="action" name="action" value="add">
            <input type="hidden" id="edit_id" name="id" value="">
            
            <div class="form-group">
                <label>Item Title *</label>
                <input type="text" id="title" name="title" required placeholder="e.g., expert_10">
            </div>
            
            <div class="form-group">
                <label>Display Name *</label>
                <input type="text" id="content" name="content" required placeholder="e.g., Birthday Celebrations">
            </div>
            
            <input type="hidden" id="content_type" name="content_type" value="image">
            
            <div class="form-group">
                <label>Upload Image *</label>
                <input type="file" id="image" name="image" accept="image/*" required>
                <div id="image_preview" class="image-preview"></div>
            </div>
            
            <div class="form-group">
                <label>Display Order</label>
                <input type="number" id="display_order" name="display_order" value="0" min="0">
            </div>
            
            <button type="submit" class="btn btn-add" style="width:100%;">
                <i class="fas fa-save"></i> Save Item
            </button>
        </form>
    </div>
</div>

<script>
function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Add Gallery Item';
    document.getElementById('contentForm').reset();
    document.getElementById('action').value = 'add';
    document.getElementById('edit_id').value = '';
    document.getElementById('image_preview').innerHTML = '';
    document.getElementById('contentModal').style.display = 'block';
}

function openEditModal(item) {
    document.getElementById('modalTitle').textContent = 'Edit Gallery Item';
    document.getElementById('action').value = 'edit';
    document.getElementById('edit_id').value = item.id;
    document.getElementById('title').value = item.title;
    document.getElementById('content').value = item.content;
    document.getElementById('display_order').value = item.display_order;
    
    if (item.image_path) {
        document.getElementById('image_preview').innerHTML = 
            '<p>Current Image:</p><img src="../' + item.image_path + '" alt="Preview">';
    }
    
    document.getElementById('contentModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('contentModal').style.display = 'none';
    document.getElementById('image_preview').innerHTML = '';
}

function confirmDelete() {
    return confirm('Are you sure you want to delete this gallery item? This action cannot be undone.');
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
