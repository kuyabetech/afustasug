<?php
// =====================================================
// AFUSTA SUG PORTAL - Edit Executive
// =====================================================

require_once '../config/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Location: executives.php');
    exit;
}

$exec = dbGetOne("SELECT * FROM executives WHERE id = ?", [$id]);
if (!$exec) {
    header('Location: executives.php');
    exit;
}

$pageTitle = 'Edit Executive';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $position = sanitize($_POST['position']);
    $department = sanitize($_POST['department']);
    $faculty = sanitize($_POST['faculty']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $whatsapp = sanitize($_POST['whatsapp']);
    $facebook = sanitize($_POST['facebook']);
    $instagram = sanitize($_POST['instagram']);
    $biography = sanitize($_POST['biography']);
    $order_position = (int)$_POST['order_position'];
    $status = sanitize($_POST['status']);
    
    // Validate
    $errors = [];
    if (empty($full_name)) $errors[] = 'Full name is required';
    if (empty($position)) $errors[] = 'Position is required';
    if (!empty($email) && !validateEmail($email)) $errors[] = 'Invalid email address';
    
    // Handle photo upload
    $photo = $exec['photo'];
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        if ($exec['photo']) {
            deleteFile(UPLOAD_PATH . $exec['photo']);
        }
        $upload = uploadFile($_FILES['photo'], EXECUTIVES_PATH);
        if ($upload['success']) {
            $photo = 'executives/' . $upload['filename'];
        } else {
            $errors[] = 'Photo upload failed: ' . $upload['error'];
        }
    }
    
    if (empty($errors)) {
        dbUpdate('executives', [
            'full_name' => $full_name,
            'position' => $position,
            'department' => $department,
            'faculty' => $faculty,
            'email' => $email,
            'phone' => $phone,
            'whatsapp' => $whatsapp,
            'facebook' => $facebook,
            'instagram' => $instagram,
            'biography' => $biography,
            'photo' => $photo,
            'order_position' => $order_position,
            'status' => $status
        ], 'id = ?', [$id]);
        
        setFlash('success', 'Executive updated successfully!');
        header('Location: executives.php');
        exit;
    } else {
        $error = implode('<br>', $errors);
    }
}

include 'includes/header.php';
?>

<div class="form-container">
    <div class="form-header">
        <h2><i class="fas fa-edit"></i> Edit Executive</h2>
        <a href="executives.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Executives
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
                    <label for="full_name">Full Name <span class="required">*</span></label>
                    <input type="text" id="full_name" name="full_name" required 
                           placeholder="Enter full name" 
                           value="<?php echo escape($exec['full_name']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="position">Position <span class="required">*</span></label>
                    <input type="text" id="position" name="position" required 
                           placeholder="e.g. SUG President, Secretary General" 
                           value="<?php echo escape($exec['position']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="department">Department</label>
                    <input type="text" id="department" name="department" 
                           placeholder="Department" 
                           value="<?php echo escape($exec['department']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="faculty">Faculty</label>
                    <input type="text" id="faculty" name="faculty" 
                           placeholder="Faculty" 
                           value="<?php echo escape($exec['faculty']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="biography">Biography</label>
                    <textarea id="biography" name="biography" rows="4" 
                              placeholder="Brief biography"><?php echo escape($exec['biography']); ?></textarea>
                </div>
            </div>
            
            <div class="form-sidebar">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" 
                           placeholder="Email address" 
                           value="<?php echo escape($exec['email']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" id="phone" name="phone" 
                           placeholder="Phone number" 
                           value="<?php echo escape($exec['phone']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="whatsapp">WhatsApp</label>
                    <input type="text" id="whatsapp" name="whatsapp" 
                           placeholder="WhatsApp number" 
                           value="<?php echo escape($exec['whatsapp']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="facebook">Facebook URL</label>
                    <input type="url" id="facebook" name="facebook" 
                           placeholder="https://facebook.com/..." 
                           value="<?php echo escape($exec['facebook']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="instagram">Instagram URL</label>
                    <input type="url" id="instagram" name="instagram" 
                           placeholder="https://instagram.com/..." 
                           value="<?php echo escape($exec['instagram']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="order_position">Display Order</label>
                    <input type="number" id="order_position" name="order_position" 
                           placeholder="0" 
                           value="<?php echo $exec['order_position']; ?>">
                    <small>Lower numbers appear first</small>
                </div>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="active" <?php echo $exec['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo $exec['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="photo">Photo</label>
                    <?php if ($exec['photo']): ?>
                    <div class="current-image">
                        <img src="<?php echo getImage($exec['photo']); ?>" alt="Current photo">
                        <p>Current photo</p>
                    </div>
                    <?php endif; ?>
                    <input type="file" id="photo" name="photo" accept="image/*">
                    <small>Recommended: Square image, 400x400px</small>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Update Executive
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
.form-group input[type="text"], .form-group input[type="email"], .form-group input[type="url"], .form-group input[type="number"], .form-group select, .form-group textarea { width: 100%; padding: 10px 14px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.95rem; font-family: inherit; transition: all 0.3s ease; }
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