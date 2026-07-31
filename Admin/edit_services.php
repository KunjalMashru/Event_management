<?php
ob_start();
include("../db.php");

// Session check is handled by layout.php
// Fetch all services content from services_content table

// Fetch all services content from services_content table
$all_content = [];
$result = $conn->query("SELECT * FROM services_content ORDER BY display_order");
while ($row = $result->fetch_assoc()) {
    $all_content[] = $row;
}

$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

include("layout.php");
?>

<div class="page-header">
    <h1><i class="fas fa-concierge-bell"></i> Edit Services Page</h1>
    <p>Manage services content, images, and descriptions</p>
</div>

<?php if ($success == 'added' || $success == 'updated' || $success == 'deleted'): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> <?php 
        if ($success == 'added') echo "Service added successfully!";
        elseif ($success == 'updated') echo "Service updated successfully!";
        elseif ($success == 'deleted') echo "Service deleted successfully!";
        ?>
    </div>
<?php elseif ($error): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i> <?php 
        if ($error == 'add_failed') echo "Failed to add service.";
        elseif ($error == 'update_failed') echo "Failed to update service.";
        elseif ($error == 'delete_failed') echo "Failed to delete service.";
        elseif ($error == 'not_found') echo "Service not found.";
        elseif ($error == 'invalid_request') echo "Invalid request.";
        ?>
    </div>
<?php endif; ?>

<!-- Quick Stats -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <?php
    $total_services = $conn->query("SELECT COUNT(*) as total FROM services_content WHERE title LIKE 'service_%'")->fetch_assoc()['total'];
    $total_text = $conn->query("SELECT COUNT(*) as total FROM services_content WHERE content_type='text'")->fetch_assoc()['total'];
    $total_images = $conn->query("SELECT COUNT(*) as total FROM services_content WHERE image_path IS NOT NULL AND image_path != ''")->fetch_assoc()['total'];
    ?>
    <div class="stat-card" style="background: linear-gradient(135deg, #667eea, #764ba2);">
        <i class="fas fa-concierge-bell stat-icon"></i>
        <h3>Total Services</h3>
        <p class="stat-value"><?php echo $total_services; ?></p>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
        <i class="fas fa-font stat-icon"></i>
        <h3>Text Items</h3>
        <p class="stat-value"><?php echo $total_text; ?></p>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
        <i class="fas fa-image stat-icon"></i>
        <h3>With Images</h3>
        <p class="stat-value"><?php echo $total_images; ?></p>
    </div>
</div>

<!-- PAGE HEADER SECTION -->
<div class="section-box">
    <h2 class="section-title"><i class="fas fa-heading"></i> Page Header</h2>
    <div class="image-grid">
        <?php 
        $page_items = array_filter($all_content, function($item) {
            return $item['title'] == 'page_title' || $item['title'] == 'page_subtitle';
        });
        foreach ($page_items as $item): 
        ?>
            <div class="image-card">
                <div class="image-box">
                    <div class="text-content">
                        <strong><?php echo htmlspecialchars(str_replace('_', ' ', ucfirst($item['title']))); ?></strong>
                        <p><?php echo htmlspecialchars($item['content']); ?></p>
                    </div>
                </div>
                <div class="image-info">
                    <span class="type-badge">Header</span>
                </div>
                <div class="image-actions">
                    <button class="btn btn-edit btn-sm" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- SERVICES LIST -->
<div class="section-box">
    <h2 class="section-title"><i class="fas fa-list"></i> All Services</h2>
    <div class="image-grid">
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
                <div class="image-card">
                    <div class="image-box">
                        <?php if (!empty($item['image_path'])): ?>
                            <img src="../<?php echo htmlspecialchars($item['image_path']); ?>" alt="Service">
                        <?php else: ?>
                            <div class="text-content">
                                <strong><?php echo htmlspecialchars($title); ?></strong>
                                <p><?php echo htmlspecialchars(substr($desc, 0, 80)) . (strlen($desc) > 80 ? '...' : ''); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="image-info">
                        <strong style="display: block; margin-bottom: 5px; color: #333; font-size: 14px;"><?php echo htmlspecialchars($title); ?></strong>
                        <p style="margin: 0; color: #666; font-size: 12px; line-height: 1.4;"><?php echo htmlspecialchars(substr($desc, 0, 60)) . (strlen($desc) > 60 ? '...' : ''); ?></p>
                        <span class="order-badge" style="margin-top: 8px;">Order: <?php echo $item['display_order']; ?></span>
                    </div>
                    <div class="image-actions">
                        <button class="btn btn-edit btn-sm" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <form method="POST" action="delete_services.php" onsubmit="return confirmDelete();">
                            <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                            <button type="submit" class="btn btn-delete btn-sm">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="no-content">No services found. Click "Add Service" to add your first service.</p>
        <?php endif; ?>
    </div>
    <button class="btn btn-add" onclick="openAddModal()">
        <i class="fas fa-plus"></i> Add Service
    </button>
</div>

<style>
/* Image Grid Layout for Services */
.image-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 20px;
    margin: 20px 0;
}

.image-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
}

.image-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.image-box {
    width: 100%;
    height: 200px;
    overflow: hidden;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
}

.image-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.image-card:hover .image-box img {
    transform: scale(1.05);
}

.text-content {
    padding: 20px;
    text-align: center;
    color: white;
}

.text-content strong {
    display: block;
    margin-bottom: 10px;
    font-size: 18px;
    font-weight: 600;
}

.text-content p {
    font-size: 14px;
    line-height: 1.5;
    opacity: 0.9;
}

.image-info {
    padding: 15px 12px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-top: 1px solid #e0e0e0;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    min-height: 100px;
}

.order-badge {
    display: inline-block;
    padding: 4px 12px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.type-badge {
    display: inline-block;
    padding: 4px 12px;
    background: linear-gradient(135deg, #43e97b, #38f9d7);
    color: white;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.image-actions {
    padding: 12px;
    display: flex;
    gap: 8px;
    justify-content: center;
    background: white;
    border-top: 1px solid #e0e0e0;
}

.btn-sm {
    padding: 8px 16px;
    font-size: 13px;
    flex: 1;
}

.no-content {
    text-align: center;
    color: #999;
    padding: 40px;
    font-style: italic;
    grid-column: 1 / -1;
}

/* Modal Styles */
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
