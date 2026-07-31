<?php
ob_start();
include("../db.php");

// Session check is handled by layout.php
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

include("layout.php");
?>

<div class="page-header">
    <h1><i class="fas fa-home"></i> Edit Home Page</h1>
    <p>Manage home page content, images, and sections</p>
</div>

<?php if ($success == 'updated'): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i> Content updated successfully!
    </div>
<?php elseif ($error): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i> Error updating content. Please try again.
    </div>
<?php endif; ?>

<!-- Quick Stats -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <?php
    $total_items = $conn->query("SELECT COUNT(*) as total FROM home_content")->fetch_assoc()['total'];
    $total_sections = $conn->query("SELECT COUNT(DISTINCT section) as total FROM home_content")->fetch_assoc()['total'];
    $total_images = $conn->query("SELECT COUNT(*) as total FROM home_content WHERE content_type='image'")->fetch_assoc()['total'];
    $total_text = $conn->query("SELECT COUNT(*) as total FROM home_content WHERE content_type='text'")->fetch_assoc()['total'];
    ?>
    <div class="stat-card" style="background: linear-gradient(135deg, #667eea, #764ba2);">
        <i class="fas fa-layer-group stat-icon"></i>
        <h3>Total Content</h3>
        <p class="stat-value"><?php echo $total_items; ?></p>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
        <i class="fas fa-folder stat-icon"></i>
        <h3>Sections</h3>
        <p class="stat-value"><?php echo $total_sections; ?></p>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
        <i class="fas fa-image stat-icon"></i>
        <h3>Images</h3>
        <p class="stat-value"><?php echo $total_images; ?></p>
    </div>
    <div class="stat-card" style="background: linear-gradient(135deg, #43e97b, #38f9d7);">
        <i class="fas fa-font stat-icon"></i>
        <h3>Text Items</h3>
        <p class="stat-value"><?php echo $total_text; ?></p>
    </div>
</div>

<!-- ADD/EDIT MODAL -->
    <div class="section-box">
        <h2 class="section-title"><i class="fas fa-heading"></i> Header Section</h2>
        <div class="image-grid">
            <?php if (isset($all_content['header'])): ?>
                <?php foreach ($all_content['header'] as $item): ?>
                    <div class="image-card">
                        <div class="image-box">
                            <?php if ($item['content_type'] === 'image'): ?>
                                <img src="../<?php echo htmlspecialchars($item['image_path']); ?>" alt="Header Image">
                            <?php else: ?>
                                <div class="text-content">
                                    <strong><?php echo htmlspecialchars($item['title']); ?></strong>
                                    <p><?php echo htmlspecialchars($item['content']); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="image-info">
                            <span class="type-badge"><?php echo ucfirst($item['content_type']); ?></span>
                        </div>
                        <div class="image-actions">
                            <button class="btn btn-edit btn-sm" onclick='openEditModal(<?php echo json_encode($item); ?>)'>
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <form method="POST" action="delete_home.php" onsubmit="return confirmDelete();">
                                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                <button type="submit" class="btn btn-delete btn-sm">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-content">No header content found.</p>
            <?php endif; ?>
        </div>
        <button class="btn btn-add" onclick="openAddModal('header', 'image')">
            <i class="fas fa-plus"></i> Add Header Content
        </button>
    </div>

    <!-- SLIDESHOW SECTION -->
    <div class="section-box">
        <h2 class="section-title"><i class="fas fa-images"></i> Slideshow Images</h2>
        <div class="image-grid">
            <?php if (isset($all_content['slideshow'])): ?>
                <?php foreach ($all_content['slideshow'] as $item): ?>
                    <div class="image-card">
                        <div class="image-box">
                            <img src="../<?php echo htmlspecialchars($item['image_path']); ?>" alt="Slide">
                        </div>
                        <div class="image-info">
                            <span class="order-badge">Order: <?php echo $item['display_order']; ?></span>
                        </div>
                        <div class="image-actions">
                            <button class="btn btn-edit btn-sm" onclick='openEditModal(<?php echo json_encode($item); ?>)'>
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <form method="POST" action="delete_home.php" onsubmit="return confirmDelete();">
                                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                <button type="submit" class="btn btn-delete btn-sm">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-content">No slideshow images found.</p>
            <?php endif; ?>
        </div>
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
                        <button class="btn btn-edit" onclick='openEditModal(<?php echo json_encode($item); ?>)'>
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
        <div class="gallery-grid">
            <?php if (isset($all_content['gallery'])): ?>
                <?php foreach ($all_content['gallery'] as $item): ?>
                    <div class="gallery-item">
                        <div class="gallery-image-box">
                            <img src="../<?php echo htmlspecialchars($item['image_path']); ?>" alt="Gallery Image">
                        </div>
                        <div class="gallery-info">
                            <span class="order-badge">Order: <?php echo $item['display_order']; ?></span>
                        </div>
                        <div class="gallery-actions">
                            <button class="btn btn-edit btn-sm" onclick='openEditModal(<?php echo json_encode($item); ?>)'>
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <form method="POST" action="delete_home.php" onsubmit="return confirmDelete();">
                                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                <button type="submit" class="btn btn-delete btn-sm">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-content">No gallery images found.</p>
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
                        <button class="btn btn-edit" onclick='openEditModal(<?php echo json_encode($item); ?>)'>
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
                        <button class="btn btn-edit" onclick='openEditModal(<?php echo json_encode($item); ?>)'>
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

<style>
/* Image Grid Layout (Header, Slideshow, Gallery) */
.image-grid,
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 20px;
    margin: 20px 0;
}

.image-card,
.gallery-item {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
}

.image-card:hover,
.gallery-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.image-box,
.gallery-image-box {
    width: 100%;
    height: 200px;
    overflow: hidden;
    background: #f8f9fa;
    display: flex;
    align-items: center;
    justify-content: center;
}

.image-box img,
.gallery-image-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.image-card:hover .image-box img,
.gallery-item:hover .gallery-image-box img {
    transform: scale(1.05);
}

.text-content {
    padding: 20px;
    text-align: center;
}

.text-content strong {
    display: block;
    margin-bottom: 10px;
    color: #667eea;
    font-size: 16px;
}

.text-content p {
    color: #666;
    font-size: 14px;
    line-height: 1.5;
}

.image-info,
.gallery-info {
    padding: 12px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-top: 1px solid #e0e0e0;
    display: flex;
    gap: 8px;
    justify-content: center;
    flex-wrap: wrap;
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

.order-badge {
    display: inline-block;
    padding: 4px 12px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.image-actions,
.gallery-actions {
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
}

/* Existing styles */
.image-preview {
    margin-top: 10px;
    max-width: 300px;
}

.image-preview img {
    width: 100%;
    border-radius: 8px;
}

textarea {
    min-height: 100px;
    resize: vertical;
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
    overflow-y: auto;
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
    position: relative;
}

.close {
    color: white;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    position: absolute;
    right: 20px;
    top: 15px;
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
</style>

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
