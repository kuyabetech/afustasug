<?php
// =====================================================
// AFUSTA SUG PORTAL - Edit Sponsor
// =====================================================

require_once '../config/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Location: sponsors.php');
    exit;
}

$item = dbGetOne("SELECT * FROM sponsors WHERE id = ?", [$id]);
if (!$item) {
    header('Location: sponsors.php');
    exit;
}

$pageTitle = 'Edit Sponsor';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $category = sanitize($_POST['category']);
    $website = sanitize($_POST['website']);
    $order_position = (int)$_POST['order_position'];
    $status = sanitize($_POST['status']);
    
    // Validate
    $errors = [];
    if (empty($name)) $errors[] = 'Name is required';
    if (!empty($website) && !filter_var($website, FILTER_VALIDATE_URL)) $errors[] = 'Invalid website URL';
    
    // Handle logo upload
    $logo = $item['logo'];
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        if ($item['logo']) {
            deleteFile(UPLOAD_PATH . $item['logo']);
        }
        $upload = uploadFile($_FILES['logo'], UPLOAD_PATH . 'sponsors/');
        if ($upload['success']) {
            $logo = 'sponsors/' . $upload['filename'];
        } else {
            $errors[] = 'Logo upload failed: ' . $upload['error'];
        }
    }
    
    if (empty($errors)) {
        dbUpdate('sponsors', [
            'name' => $name,
            'logo' => $logo,
            'category' => $category,
            'website' => $website,
            'order_position' => $order_position,
            'status' => $status
        ], 'id = ?', [$id]);
        
        setFlash('success', 'Sponsor updated successfully!');
        header('Location: sponsors.php');
        exit;
    } else {
        $error = implode('<br>', $errors);
    }
}

include 'includes/header.php';
?>

<div class="form-container">
    <div class="form-header">
        <h2><i class="fas fa-edit"></i> Edit Sponsor</h2>
        <a href="sponsors.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Sponsors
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
                    <label for="name">Name <span class="required">*</span></label>
                    <input type="text" id="name" name="name" required 
                           placeholder="Sponsor/Partner name" 
                           value="<?php echo escape($item['name']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="website">Website</label>
                    <input type="url" id="website" name="website" 
                           placeholder="https://..." 
                           value="<?php echo escape($item['website']); ?>">
                </div>
            </div>
            
            <div class="form-sidebar">
                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category">
                        <option value="partner" <?php echo $item['category'] === 'partner' ? 'selected' : ''; ?>>Partner</option>
                        <option value="sponsor" <?php echo $item['category'] === 'sponsor' ? 'selected' : ''; ?>>Sponsor</option>
                        <option value="donor" <?php echo $item['category'] === 'donor' ? 'selected' : ''; ?>>Donor</option>
                    </select>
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
                    <label for="logo">Logo</label>
                    <?php if ($item['logo']): ?>
                    <div class="current-image">
                        <img src="<?php echo getImage($item['logo']); ?>" alt="Current logo">
                        <p>Current logo</p>
                    </div>
                    <?php endif; ?>
                    <input type="file" id="logo" name="logo" accept="image/*">
                    <small>Leave empty to keep current logo</small>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Update Sponsor
                </button>
            </div>
        </div>
    </form>
</div>

<style>
/* Same styles as sponsors-add.php */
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
.form-group input[type="text"], .form-group input[type="url"], .form-group input[type="number"], .form-group select { width: 100%; padding: 10px 14px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.95rem; font-family: inherit; transition: all 0.3s ease; }
.form-group input:focus, .form-group select:focus { outline: none; border-color: #047857; box-shadow: 0 0 0 3px rgba(4,120,87,0.1); }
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