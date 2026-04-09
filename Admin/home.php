<?php
session_start();
include("../db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

// Fetch all home content organized by section
$all_content = [];
$result = $conn->query("SELECT * FROM home_content ORDER BY section, display_order");
while ($row = $result->fetch_assoc()) {
    $section = $row['section'];
    if (!isset($all_content[$section])) {
        $all_content[$section] = [];
    }
    $all_content[$section][] = $row;
}

// Get success/error messages
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Home Page - Admin Panel</title>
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

/* SIDEBAR */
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

/* MAIN CONTENT */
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
    padding: 15px;
    margin-bottom: 15px;
    border-radius: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.content-preview {
    flex: 1;
}

.content-preview img {
    max-width: 200px;
    max-height: 150px;
    border-radius: 8px;
    margin: 10px 0;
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

/* MODAL */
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
        <h1>Home Page Content Manager</h1>
        <button class="btn btn-add" onclick="openAddModal()">
            <i class="fas fa-plus"></i> Add Content
        </button>
    </div>

    <?php if ($success): ?>
        <div class="message success">
            <?php 
            if ($success == 'added') echo "Content added successfully!";
            elseif ($success == 'updated') echo "Content updated successfully!";
            elseif ($success == 'deleted') echo "Content deleted successfully!";
            ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="message error">
            <?php 
            if ($error == 'add_failed') echo "Failed to add content.";
            elseif ($error == 'update_failed') echo "Failed to update content.";
            elseif ($error == 'delete_failed') echo "Failed to delete content.";
            elseif ($error == 'not_found') echo "Content not found.";
            elseif ($error == 'invalid_request') echo "Invalid request.";
            ?>
        </div>
    <?php endif; ?>

    <!-- HEADER SECTION -->
    <div class="section-box">
        <h2 class="section-title"><i class="fas fa-heading"></i> Header Section</h2>
        <?php if (isset($all_content['header'])): ?>
            <?php foreach ($all_content['header'] as $item): ?>
                <div class="content-item">
                    <div class="content-preview">
                        <strong><?php echo htmlspecialchars($item['title']); ?></strong>
                        <?php if ($item['content_type'] === 'image'): ?>
                            <br><img src="../<?php echo htmlspecialchars($item['image_path']); ?>" alt="Header Image">
                        <?php else: ?>
                            <p><?php echo htmlspecialchars($item['content']); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="content-actions">
                        <button class="btn btn-edit" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <form method="POST" action="delete_home.php" style="display:inline;" onsubmit="return confirmDelete();">
                            <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                            <button type="submit" class="btn btn-delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No header content found.</p>
        <?php endif; ?>
    </div>

    <!-- SLIDESHOW SECTION -->
    <div class="section-box">
        <h2 class="section-title"><i class="fas fa-images"></i> Slideshow Images</h2>
        <?php if (isset($all_content['slideshow'])): ?>
            <?php foreach ($all_content['slideshow'] as $item): ?>
                <div class="content-item">
                    <div class="content-preview">
                        <img src="../<?php echo htmlspecialchars($item['image_path']); ?>" alt="Slide">
                        <p>Order: <?php echo $item['display_order']; ?></p>
                    </div>
                    <div class="content-actions">
                        <button class="btn btn-edit" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <form method="POST" action="delete_home.php" style="display:inline;" onsubmit="return confirmDelete();">
                            <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                            <button type="submit" class="btn btn-delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No slideshow images found.</p>
        <?php endif; ?>
        <button class="btn btn-add" onclick="openAddModal('slideshow', 'image')">
            <i class="fas fa-plus"></i> Add Slide Image
        </button>
    </div>

    <!-- MOTTO SECTION -->
    <div class="section-box">
        <h2 class="section-title"><i class="fas fa-quote-left"></i> Motto Section</h2>
        <?php if (isset($all_content['motto'])): ?>
            <?php foreach ($all_content['motto'] as $item): ?>
                <div class="content-item">
                    <div class="content-preview">
                        <strong><?php echo htmlspecialchars($item['title']); ?></strong>
                        <p><?php echo htmlspecialchars($item['content']); ?></p>
                    </div>
                    <div class="content-actions">
                        <button class="btn btn-edit" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <form method="POST" action="delete_home.php" style="display:inline;" onsubmit="return confirmDelete();">
                            <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                            <button type="submit" class="btn btn-delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No motto content found.</p>
        <?php endif; ?>
    </div>

    <!-- GALLERY SECTION -->
    <div class="section-box">
        <h2 class="section-title"><i class="fas fa-th"></i> Gallery Images</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 15px;">
            <?php if (isset($all_content['gallery'])): ?>
                <?php foreach ($all_content['gallery'] as $item): ?>
                    <div class="content-item" style="flex-direction: column;">
                        <div class="content-preview">
                            <img src="../<?php echo htmlspecialchars($item['image_path']); ?>" alt="Gallery Image">
                            <p>Order: <?php echo $item['display_order']; ?></p>
                        </div>
                        <div class="content-actions">
                            <button class="btn btn-edit" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <form method="POST" action="delete_home.php" style="display:inline;" onsubmit="return confirmDelete();">
                                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                <button type="submit" class="btn btn-delete">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No gallery images found.</p>
            <?php endif; ?>
        </div>
        <button class="btn btn-add" onclick="openAddModal('gallery', 'image')">
            <i class="fas fa-plus"></i> Add Gallery Image
        </button>
    </div>

    <!-- FOOTER SECTION -->
    <div class="section-box">
        <h2 class="section-title"><i class="fas fa-info-circle"></i> Footer Section</h2>
        <?php if (isset($all_content['footer'])): ?>
            <?php 
            $contacts = array_filter($all_content['footer'], function($item) {
                return strpos($item['title'], 'contact_') !== false;
            });
            $locations = array_filter($all_content['footer'], function($item) {
                return strpos($item['title'], 'location_') !== false;
            });
            ?>
            
            <h3 style="margin: 20px 0 10px 0;">Contact Information</h3>
            <?php foreach ($contacts as $item): ?>
                <div class="content-item">
                    <div class="content-preview">
                        <strong><?php echo htmlspecialchars(str_replace('contact_', '', $item['title'])); ?></strong>
                        <p><?php echo htmlspecialchars($item['content']); ?></p>
                    </div>
                    <div class="content-actions">
                        <button class="btn btn-edit" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <form method="POST" action="delete_home.php" style="display:inline;" onsubmit="return confirmDelete();">
                            <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                            <button type="submit" class="btn btn-delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>

            <h3 style="margin: 20px 0 10px 0;">Locations</h3>
            <?php foreach ($locations as $item): ?>
                <div class="content-item">
                    <div class="content-preview">
                        <p><?php echo htmlspecialchars($item['content']); ?></p>
                    </div>
                    <div class="content-actions">
                        <button class="btn btn-edit" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <form method="POST" action="delete_home.php" style="display:inline;" onsubmit="return confirmDelete();">
                            <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                            <button type="submit" class="btn btn-delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No footer content found.</p>
        <?php endif; ?>
    </div>

<!-- ADD/EDIT MODAL -->
<div id="contentModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2 id="modalTitle">Add Content</h2>
        
        <form id="contentForm" method="POST" action="save_home.php" enctype="multipart/form-data">
            <input type="hidden" id="action" name="action" value="add">
            <input type="hidden" id="edit_id" name="id" value="">
            
            <div class="form-group">
                <label>Section *</label>
                <select id="section" name="section" required>
                    <option value="header">Header</option>
                    <option value="slideshow">Slideshow</option>
                    <option value="motto">Motto</option>
                    <option value="gallery">Gallery</option>
                    <option value="footer">Footer</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Content Type *</label>
                <select id="content_type" name="content_type" required onchange="toggleFields()">
                    <option value="text">Text</option>
                    <option value="image">Image</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Title/Identifier *</label>
                <input type="text" id="title" name="title" required placeholder="e.g., brand_heading, slide_1, gallery_5">
            </div>
            
            <div class="form-group" id="content_field">
                <label>Content (for text type) *</label>
                <textarea id="content" name="content" placeholder="Enter text content"></textarea>
            </div>
            
            <div class="form-group" id="image_field" style="display:none;">
                <label>Upload Image (for image type) *</label>
                <input type="file" id="image" name="image" accept="image/*">
                <div id="image_preview" class="image-preview"></div>
            </div>
            
            <div class="form-group">
                <label>Display Order</label>
                <input type="number" id="display_order" name="display_order" value="0" min="0">
            </div>
            
            <button type="submit" class="btn btn-add" style="width:100%;">
                <i class="fas fa-save"></i> Save Content
            </button>
        </form>
    </div>
</div>

<script>
function openAddModal(section = 'header', type = 'text') {
    document.getElementById('modalTitle').textContent = 'Add Content';
    document.getElementById('contentForm').reset();
    document.getElementById('action').value = 'add';
    document.getElementById('edit_id').value = '';
    document.getElementById('section').value = section;
    document.getElementById('content_type').value = type;
    toggleFields();
    document.getElementById('contentModal').style.display = 'block';
}

function openEditModal(item) {
    document.getElementById('modalTitle').textContent = 'Edit Content';
    document.getElementById('action').value = 'edit';
    document.getElementById('edit_id').value = item.id;
    document.getElementById('section').value = item.section;
    document.getElementById('content_type').value = item.content_type;
    document.getElementById('title').value = item.title;
    document.getElementById('content').value = item.content || '';
    document.getElementById('display_order').value = item.display_order;
    
    toggleFields();
    
    // Show existing image if applicable
    if (item.content_type === 'image' && item.image_path) {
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
        document.getElementById('image_field').style.display = 'none';
    } else {
        document.getElementById('content_field').style.display = 'none';
        document.getElementById('image_field').style.display = 'block';
    }
}

function confirmDelete() {
    return confirm('Are you sure you want to delete this content? This action cannot be undone.');
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('contentModal');
    if (event.target == modal) {
        closeModal();
    }
}
</script>

</body>
</html>
