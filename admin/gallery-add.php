<?php
// =====================================================
// AFUSTA SUG PORTAL - Add Gallery Item
// =====================================================

require_once '../config/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$pageTitle = 'Add Gallery Item';
$error = '';

// Get categories
$categories = dbGetAll("SELECT * FROM gallery_categories WHERE status = 'active' ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = (int)$_POST['category_id'];
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $featured = isset($_POST['featured']) ? 1 : 0;
    $status = sanitize($_POST['status']);
    
    // Validate
    $errors = [];
    
    // Handle image upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload = uploadFile($_FILES['image'], GALLERY_PATH);
        if ($upload['success']) {
            $image = 'gallery/' . $upload['filename'];
        } else {
            $errors[] = 'Image upload failed: ' . $upload['error'];
        }
    } else {
        $errors[] = 'Image is required';
    }
    
    if (empty($errors)) {
        dbInsert('gallery', [
            'category_id' => $category_id ?: null,
            'title' => $title,
            'description' => $description,
            'image' => $image,
            'featured' => $featured,
            'status' => $status
        ]);
        
        setFlash('success', 'Gallery item added successfully!');
        header('Location: gallery.php');
        exit;
    } else {
        $error = implode('<br>', $errors);
    }
}

include 'includes/header.php';
?>

<div class="form-container">
    <div class="form-header">
        <h2><i class="fas fa-plus-circle"></i> Add Gallery Image</h2>
        <a href="gallery.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Gallery
        </a>
    </div>
    
    <?php if ($error): ?>
    <div class="flash-message error">
        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
    </div>
    <?php endif; ?>
    
    <form method="POST" action="" enctype="multipart/form-data" class="admin-form">
        <div class="form-grid">
            <div class="form-main">
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" 
                           placeholder="Image title" 
                           value="<?php echo isset($_POST['title']) ? escape($_POST['title']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3" 
                              placeholder="Brief description"><?php echo isset($_POST['description']) ? escape($_POST['description']) : ''; ?></textarea>
                </div>
            </div>
            
            <div class="form-sidebar">
                <div class="form-group">
                    <label for="category_id">Category</label>
                    <select id="category_id" name="category_id">
                        <option value="">Uncategorized</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" 
                                <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                            <?php echo escape($cat['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="active" <?php echo (isset($_POST['status']) && $_POST['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo (isset($_POST['status']) && $_POST['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="featured" <?php echo isset($_POST['featured']) ? 'checked' : ''; ?>>
                        Featured Image
                    </label>
                </div>
                
                <div class="form-group">
                    <label for="image">Image <span class="required">*</span></label>
                    <input type="file" id="image" name="image" accept="image/*" required>
                    <small>Recommended: 1200x800px or square</small>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Add Image
                </button>
            </div>
        </div>
    </form>
</div>

<style>
/* Same styles as executives-add.php */
.form-container { max-width: 1100px; margin: 0 auto; }
.form-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
.form-header h2 { margin: 0; font-size: 1.3rem; color: #1f2937; }
.form-header h2 i { color: #064e3b; margin-right: 8px; }
.btn-back { display: inline-flex; align-items: center; gap: 6px; color: #4b5563; text-decoration: none; font-weight: 500; transition: color 0.3s ease; }
.btn-back:hover { color: #064e3b; }
.form-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 24px; }
.form-main, .form-sidebar { background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); }
.form-group { margin-bottom: 16px; }
.form-group:last-child { margin-bottom: 0; }
.form-group label { display: block; font-weight: 600; color: #374151; font-size: 0.85rem; margin-bottom: 4px; }
.form-group .required { color: #dc2626; }
.form-group input[type="text"], .form-group select, .form-group textarea { width: 100%; padding: 10px 14px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.95rem; font-family: inherit; transition: all 0.3s ease; }
.form-group textarea { resize: vertical; min-height: 100px; }
.form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #047857; box-shadow: 0 0 0 3px rgba(4,120,87,0.1); }
.form-group input[type="file"] { padding: 8px 0; border: none; }
.form-group small { display: block; color: #9ca3af; font-size: 0.75rem; margin-top: 4px; }
.checkbox-label { display: flex; align-items: center; gap: 10px; font-weight: 500; cursor: pointer; }
.checkbox-label input[type="checkbox"] { width: 18px; height: 18px; accent-color: #047857; cursor: pointer; }
.btn-submit { width: 100%; background: #064e3b; color: #fff; padding: 12px; border: none; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.3s ease; font-family: inherit; }
.btn-submit:hover { background: #065f46; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(4,120,87,0.3); }
.btn-submit i { margin-right: 8px; }
@media (max-width: 768px) { .form-grid { grid-template-columns: 1fr; } }
</style>

<?php include 'includes/footer.php'; ?>