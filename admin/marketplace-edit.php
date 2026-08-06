<?php
// =====================================================
// AFUSTA SUG PORTAL - Edit Marketplace Business
// =====================================================

require_once '../config/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Location: marketplace.php');
    exit;
}

$item = dbGetOne("SELECT * FROM marketplace WHERE id = ?", [$id]);
if (!$item) {
    header('Location: marketplace.php');
    exit;
}

$pageTitle = 'Edit Business';
$error = '';

// Get categories
$categories = dbGetAll("SELECT * FROM business_categories WHERE status = 'active' ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = (int)$_POST['category_id'];
    $business_name = sanitize($_POST['business_name']);
    $owner_name = sanitize($_POST['owner_name']);
    $description = sanitize($_POST['description']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $whatsapp = sanitize($_POST['whatsapp']);
    $address = sanitize($_POST['address']);
    $website = sanitize($_POST['website']);
    $featured = isset($_POST['featured']) ? 1 : 0;
    $verified = isset($_POST['verified']) ? 1 : 0;
    $status = sanitize($_POST['status']);
    
    // Validate
    $errors = [];
    if (empty($business_name)) $errors[] = 'Business name is required';
    if (empty($owner_name)) $errors[] = 'Owner name is required';
    if (!empty($email) && !validateEmail($email)) $errors[] = 'Invalid email address';
    
    // Handle logo upload
    $logo = $item['logo'];
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        if ($item['logo']) deleteFile(UPLOAD_PATH . $item['logo']);
        $upload = uploadFile($_FILES['logo'], MARKETPLACE_PATH);
        if ($upload['success']) {
            $logo = 'marketplace/' . $upload['filename'];
        } else {
            $errors[] = 'Logo upload failed: ' . $upload['error'];
        }
    }
    
    // Handle banner upload
    $banner = $item['banner'];
    if (isset($_FILES['banner']) && $_FILES['banner']['error'] === UPLOAD_ERR_OK) {
        if ($item['banner']) deleteFile(UPLOAD_PATH . $item['banner']);
        $upload = uploadFile($_FILES['banner'], MARKETPLACE_PATH);
        if ($upload['success']) {
            $banner = 'marketplace/' . $upload['filename'];
        } else {
            $errors[] = 'Banner upload failed: ' . $upload['error'];
        }
    }
    
    if (empty($errors)) {
        dbUpdate('marketplace', [
            'category_id' => $category_id ?: null,
            'business_name' => $business_name,
            'owner_name' => $owner_name,
            'description' => $description,
            'logo' => $logo,
            'banner' => $banner,
            'email' => $email,
            'phone' => $phone,
            'whatsapp' => $whatsapp,
            'address' => $address,
            'website' => $website,
            'featured' => $featured,
            'verified' => $verified,
            'status' => $status
        ], 'id = ?', [$id]);
        
        setFlash('success', 'Business updated successfully!');
        header('Location: marketplace.php');
        exit;
    } else {
        $error = implode('<br>', $errors);
    }
}

include 'includes/header.php';
?>

<div class="form-container">
    <div class="form-header">
        <h2><i class="fas fa-edit"></i> Edit Business</h2>
        <a href="marketplace.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Marketplace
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
                    <label for="business_name">Business Name <span class="required">*</span></label>
                    <input type="text" id="business_name" name="business_name" required 
                           placeholder="Enter business name" 
                           value="<?php echo escape($item['business_name']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="owner_name">Owner Name <span class="required">*</span></label>
                    <input type="text" id="owner_name" name="owner_name" required 
                           placeholder="Enter owner name" 
                           value="<?php echo escape($item['owner_name']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4" 
                              placeholder="Business description"><?php echo escape($item['description']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" 
                           placeholder="Business address" 
                           value="<?php echo escape($item['address']); ?>">
                </div>
            </div>
            
            <div class="form-sidebar">
                <div class="form-group">
                    <label for="category_id">Category</label>
                    <select id="category_id" name="category_id">
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" 
                                <?php echo $item['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo escape($cat['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" 
                           placeholder="Email address" 
                           value="<?php echo escape($item['email']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" id="phone" name="phone" 
                           placeholder="Phone number" 
                           value="<?php echo escape($item['phone']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="whatsapp">WhatsApp</label>
                    <input type="text" id="whatsapp" name="whatsapp" 
                           placeholder="WhatsApp number" 
                           value="<?php echo escape($item['whatsapp']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="website">Website</label>
                    <input type="url" id="website" name="website" 
                           placeholder="https://..." 
                           value="<?php echo escape($item['website']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="active" <?php echo $item['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo $item['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        <option value="pending" <?php echo $item['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="featured" <?php echo $item['featured'] ? 'checked' : ''; ?>>
                        Featured Business
                    </label>
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="verified" <?php echo $item['verified'] ? 'checked' : ''; ?>>
                        Verified Business
                    </label>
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
                    <small>Square image, 200x200px</small>
                </div>
                
                <div class="form-group">
                    <label for="banner">Banner</label>
                    <?php if ($item['banner']): ?>
                    <div class="current-image">
                        <img src="<?php echo getImage($item['banner']); ?>" alt="Current banner">
                        <p>Current banner</p>
                    </div>
                    <?php endif; ?>
                    <input type="file" id="banner" name="banner" accept="image/*">
                    <small>Landscape image, 1200x400px</small>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Update Business
                </button>
            </div>
        </div>
    </form>
</div>

<style>
/* Same styles as marketplace-add.php */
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
.form-group input[type="text"], .form-group input[type="email"], .form-group input[type="url"], .form-group select, .form-group textarea { width: 100%; padding: 10px 14px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.95rem; font-family: inherit; transition: all 0.3s ease; }
.form-group textarea { resize: vertical; min-height: 100px; }
.form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #047857; box-shadow: 0 0 0 3px rgba(4,120,87,0.1); }
.form-group input[type="file"] { padding: 8px 0; border: none; }
.form-group small { display: block; color: #9ca3af; font-size: 0.75rem; margin-top: 4px; }
.checkbox-label { display: flex; align-items: center; gap: 10px; font-weight: 500; cursor: pointer; }
.checkbox-label input[type="checkbox"] { width: 18px; height: 18px; accent-color: #047857; cursor: pointer; }
.current-image { margin: 8px 0; text-align: center; }
.current-image img { max-width: 100%; max-height: 150px; border-radius: 8px; border: 2px solid #e5e7eb; }
.current-image p { margin: 4px 0 0; font-size: 0.75rem; color: #9ca3af; }
.btn-submit { width: 100%; background: #064e3b; color: #fff; padding: 12px; border: none; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.3s ease; font-family: inherit; }
.btn-submit:hover { background: #065f46; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(4,120,87,0.3); }
.btn-submit i { margin-right: 8px; }
@media (max-width: 768px) { .form-grid { grid-template-columns: 1fr; } }
</style>

<?php include 'includes/footer.php'; ?>