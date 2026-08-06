<?php
// =====================================================
// AFUSTA SUG PORTAL - Edit Slide
// =====================================================

require_once '../config/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Location: slider.php');
    exit;
}

$item = dbGetOne("SELECT * FROM homepage_slider WHERE id = ?", [$id]);
if (!$item) {
    header('Location: slider.php');
    exit;
}

$pageTitle = 'Edit Slide';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $subtitle = sanitize($_POST['subtitle']);
    $description = sanitize($_POST['description']);
    $button_text = sanitize($_POST['button_text']);
    $button_link = sanitize($_POST['button_link']);
    $order_position = (int)$_POST['order_position'];
    $status = sanitize($_POST['status']);
    
    // Validate
    $errors = [];
    
    // Handle image upload
    $image = $item['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        if ($item['image']) {
            deleteFile(UPLOAD_PATH . $item['image']);
        }
        $upload = uploadFile($_FILES['image'], UPLOAD_PATH . 'slider/');
        if ($upload['success']) {
            $image = 'slider/' . $upload['filename'];
        } else {
            $errors[] = 'Image upload failed: ' . $upload['error'];
        }
    }
    
    if (empty($errors)) {
        dbUpdate('homepage_slider', [
            'title' => $title,
            'subtitle' => $subtitle,
            'description' => $description,
            'image' => $image,
            'button_text' => $button_text,
            'button_link' => $button_link,
            'order_position' => $order_position,
            'status' => $status
        ], 'id = ?', [$id]);
        
        setFlash('success', 'Slide updated successfully!');
        header('Location: slider.php');
        exit;
    } else {
        $error = implode('<br>', $errors);
    }
}

include 'includes/header.php';
?>

<div class="form-container">
    <div class="form-header">
        <h2><i class="fas fa-edit"></i> Edit Slide</h2>
        <a href="slider.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Slider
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
                           placeholder="Slide title" 
                           value="<?php echo escape($item['title']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="subtitle">Subtitle</label>
                    <input type="text" id="subtitle" name="subtitle" 
                           placeholder="Slide subtitle" 
                           value="<?php echo escape($item['subtitle']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3" 
                              placeholder="Slide description"><?php echo escape($item['description']); ?></textarea>
                </div>
            </div>
            
            <div class="form-sidebar">
                <div class="form-group">
                    <label for="button_text">Button Text</label>
                    <input type="text" id="button_text" name="button_text" 
                           placeholder="e.g. Learn More" 
                           value="<?php echo escape($item['button_text']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="button_link">Button Link</label>
                    <input type="text" id="button_link" name="button_link" 
                           placeholder="e.g. about.php" 
                           value="<?php echo escape($item['button_link']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="order_position">Display Order</label>
                    <input type="number" id="order_position" name="order_position" 
                           placeholder="0" 
                           value="<?php echo $item['order_position']; ?>">
                    <small>Lower numbers appear first</small>
                </div>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="active" <?php echo $item['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo $item['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="image">Image</label>
                    <?php if ($item['image']): ?>
                    <div class="current-image">
                        <img src="<?php echo getImage($item['image']); ?>" alt="Current image">
                        <p>Current image</p>
                    </div>
                    <?php endif; ?>
                    <input type="file" id="image" name="image" accept="image/*">
                    <small>Leave empty to keep current image</small>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Update Slide
                </button>
            </div>
        </div>
    </form>
</div>

<style>
/* Same styles as slider-add.php */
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
.form-group input[type="text"], .form-group input[type="number"], .form-group select, .form-group textarea { width: 100%; padding: 10px 14px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.95rem; font-family: inherit; transition: all 0.3s ease; }
.form-group textarea { resize: vertical; min-height: 100px; }
.form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #047857; box-shadow: 0 0 0 3px rgba(4,120,87,0.1); }
.form-group input[type="file"] { padding: 8px 0; border: none; }
.form-group small { display: block; color: #9ca3af; font-size: 0.75rem; margin-top: 4px; }
.current-image { margin: 8px 0; text-align: center; }
.current-image img { max-width: 100%; max-height: 150px; border-radius: 8px; border: 2px solid #e5e7eb; }
.current-image p { margin: 4px 0 0; font-size: 0.75rem; color: #9ca3af; }
.btn-submit { width: 100%; background: #064e3b; color: #fff; padding: 12px; border: none; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.3s ease; font-family: inherit; }
.btn-submit:hover { background: #065f46; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(4,120,87,0.3); }
.btn-submit i { margin-right: 8px; }
@media (max-width: 768px) { .form-grid { grid-template-columns: 1fr; } }
</style>

<?php include 'includes/footer.php'; ?>