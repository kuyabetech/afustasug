<?php
// =====================================================
// AFUSTA SUG PORTAL - Add Scholarship
// =====================================================

require_once '../config/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$pageTitle = 'Add Scholarship';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $provider = sanitize($_POST['provider']);
    $type = sanitize($_POST['type']);
    $description = $_POST['description'];
    $eligibility = $_POST['eligibility'];
    $amount = sanitize($_POST['amount']);
    $deadline = sanitize($_POST['deadline']) ?: null;
    $apply_link = sanitize($_POST['apply_link']);
    $featured = isset($_POST['featured']) ? 1 : 0;
    $status = sanitize($_POST['status']);
    
    // Validate
    $errors = [];
    if (empty($title)) $errors[] = 'Title is required';
    if (!empty($apply_link) && !filter_var($apply_link, FILTER_VALIDATE_URL)) $errors[] = 'Invalid apply link URL';
    
    if (empty($errors)) {
        dbInsert('scholarships', [
            'title' => $title,
            'provider' => $provider,
            'type' => $type,
            'description' => $description,
            'eligibility' => $eligibility,
            'amount' => $amount,
            'deadline' => $deadline,
            'apply_link' => $apply_link,
            'featured' => $featured,
            'status' => $status
        ]);
        
        setFlash('success', 'Scholarship added successfully!');
        header('Location: scholarships.php');
        exit;
    } else {
        $error = implode('<br>', $errors);
    }
}

include 'includes/header.php';
?>

<div class="form-container">
    <div class="form-header">
        <h2><i class="fas fa-plus-circle"></i> Add Scholarship</h2>
        <a href="scholarships.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Scholarships
        </a>
    </div>
    
    <?php if ($error): ?>
    <div class="flash-message error">
        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
    </div>
    <?php endif; ?>
    
    <form method="POST" action="" class="admin-form">
        <div class="form-grid">
            <div class="form-main">
                <div class="form-group">
                    <label for="title">Title <span class="required">*</span></label>
                    <input type="text" id="title" name="title" required 
                           placeholder="Enter scholarship title" 
                           value="<?php echo isset($_POST['title']) ? escape($_POST['title']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="provider">Provider</label>
                    <input type="text" id="provider" name="provider" 
                           placeholder="Organization name" 
                           value="<?php echo isset($_POST['provider']) ? escape($_POST['provider']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4" 
                              placeholder="Scholarship description"><?php echo isset($_POST['description']) ? escape($_POST['description']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="eligibility">Eligibility Criteria</label>
                    <textarea id="eligibility" name="eligibility" rows="4" 
                              placeholder="Eligibility requirements"><?php echo isset($_POST['eligibility']) ? escape($_POST['eligibility']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="apply_link">Application Link</label>
                    <input type="url" id="apply_link" name="apply_link" 
                           placeholder="https://..." 
                           value="<?php echo isset($_POST['apply_link']) ? escape($_POST['apply_link']) : ''; ?>">
                </div>
            </div>
            
            <div class="form-sidebar">
                <div class="form-group">
                    <label for="type">Type</label>
                    <select id="type" name="type">
                        <option value="federal" <?php echo (isset($_POST['type']) && $_POST['type'] === 'federal') ? 'selected' : ''; ?>>Federal</option>
                        <option value="state" <?php echo (isset($_POST['type']) && $_POST['type'] === 'state') ? 'selected' : ''; ?>>State</option>
                        <option value="international" <?php echo (isset($_POST['type']) && $_POST['type'] === 'international') ? 'selected' : ''; ?>>International</option>
                        <option value="private" <?php echo (isset($_POST['type']) && $_POST['type'] === 'private') ? 'selected' : ''; ?>>Private</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="amount">Amount</label>
                    <input type="text" id="amount" name="amount" 
                           placeholder="e.g. ₦500,000 or Full Scholarship" 
                           value="<?php echo isset($_POST['amount']) ? escape($_POST['amount']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="deadline">Deadline</label>
                    <input type="date" id="deadline" name="deadline" 
                           value="<?php echo isset($_POST['deadline']) ? $_POST['deadline'] : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="active" <?php echo (isset($_POST['status']) && $_POST['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo (isset($_POST['status']) && $_POST['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                        <option value="expired" <?php echo (isset($_POST['status']) && $_POST['status'] === 'expired') ? 'selected' : ''; ?>>Expired</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="featured" <?php echo isset($_POST['featured']) ? 'checked' : ''; ?>>
                        Featured Scholarship
                    </label>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Add Scholarship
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
.form-group input[type="text"], .form-group input[type="url"], .form-group input[type="date"], .form-group select, .form-group textarea { width: 100%; padding: 10px 14px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.95rem; font-family: inherit; transition: all 0.3s ease; }
.form-group textarea { resize: vertical; min-height: 100px; }
.form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #047857; box-shadow: 0 0 0 3px rgba(4,120,87,0.1); }
.form-group small { display: block; color: #9ca3af; font-size: 0.75rem; margin-top: 4px; }
.checkbox-label { display: flex; align-items: center; gap: 10px; font-weight: 500; cursor: pointer; }
.checkbox-label input[type="checkbox"] { width: 18px; height: 18px; accent-color: #047857; cursor: pointer; }
.btn-submit { width: 100%; background: #064e3b; color: #fff; padding: 12px; border: none; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.3s ease; font-family: inherit; }
.btn-submit:hover { background: #065f46; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(4,120,87,0.3); }
.btn-submit i { margin-right: 8px; }
@media (max-width: 768px) { .form-grid { grid-template-columns: 1fr; } }
</style>

<?php include 'includes/footer.php'; ?>