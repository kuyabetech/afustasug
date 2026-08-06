<?php
// =====================================================
// AFUSTA SUG PORTAL - Edit Scholarship
// =====================================================

require_once '../config/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Location: scholarships.php');
    exit;
}

$item = dbGetOne("SELECT * FROM scholarships WHERE id = ?", [$id]);
if (!$item) {
    header('Location: scholarships.php');
    exit;
}

$pageTitle = 'Edit Scholarship';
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
        dbUpdate('scholarships', [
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
        ], 'id = ?', [$id]);
        
        setFlash('success', 'Scholarship updated successfully!');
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
        <h2><i class="fas fa-edit"></i> Edit Scholarship</h2>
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
                           value="<?php echo escape($item['title']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="provider">Provider</label>
                    <input type="text" id="provider" name="provider" 
                           placeholder="Organization name" 
                           value="<?php echo escape($item['provider']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4" 
                              placeholder="Scholarship description"><?php echo escape($item['description']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="eligibility">Eligibility Criteria</label>
                    <textarea id="eligibility" name="eligibility" rows="4" 
                              placeholder="Eligibility requirements"><?php echo escape($item['eligibility']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="apply_link">Application Link</label>
                    <input type="url" id="apply_link" name="apply_link" 
                           placeholder="https://..." 
                           value="<?php echo escape($item['apply_link']); ?>">
                </div>
            </div>
            
            <div class="form-sidebar">
                <div class="form-group">
                    <label for="type">Type</label>
                    <select id="type" name="type">
                        <option value="federal" <?php echo $item['type'] === 'federal' ? 'selected' : ''; ?>>Federal</option>
                        <option value="state" <?php echo $item['type'] === 'state' ? 'selected' : ''; ?>>State</option>
                        <option value="international" <?php echo $item['type'] === 'international' ? 'selected' : ''; ?>>International</option>
                        <option value="private" <?php echo $item['type'] === 'private' ? 'selected' : ''; ?>>Private</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="amount">Amount</label>
                    <input type="text" id="amount" name="amount" 
                           placeholder="e.g. ₦500,000 or Full Scholarship" 
                           value="<?php echo escape($item['amount']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="deadline">Deadline</label>
                    <input type="date" id="deadline" name="deadline" 
                           value="<?php echo $item['deadline']; ?>">
                </div>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="active" <?php echo $item['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo $item['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        <option value="expired" <?php echo $item['status'] === 'expired' ? 'selected' : ''; ?>>Expired</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="featured" <?php echo $item['featured'] ? 'checked' : ''; ?>>
                        Featured Scholarship
                    </label>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Update Scholarship
                </button>
            </div>
        </div>
    </form>
</div>

<style>
/* Same styles as scholarships-add.php */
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

<?php include 'includes/footer.php'; ?><?php
// =====================================================
// AFUSTA SUG PORTAL - Admin NELFund Management
// =====================================================

require_once '../config/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$pageTitle = 'Manage NELFund';
$message = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    dbDelete('nelfund', 'id = ?', [$id]);
    $message = '<div class="flash-message success"><i class="fas fa-check-circle"></i> Item deleted successfully!</div>';
}

// Handle Status Toggle
if (isset($_GET['toggle']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $item = dbGetOne("SELECT status FROM nelfund WHERE id = ?", [$id]);
    $newStatus = $item['status'] === 'active' ? 'inactive' : 'active';
    dbUpdate('nelfund', ['status' => $newStatus], 'id = ?', [$id]);
    $message = '<div class="flash-message success"><i class="fas fa-check-circle"></i> Status updated!</div>';
}

// Get all NELFund items
$items = dbGetAll("SELECT * FROM nelfund ORDER BY type, created_at DESC");

include 'includes/header.php';
?>

<div class="module-container">
    <?php echo $message; ?>
    
    <div class="module-header">
        <h2><i class="fas fa-hand-holding-usd"></i> Manage NELFund</h2>
        <a href="nelfund-add.php" class="btn-primary">
            <i class="fas fa-plus"></i> Add Content
        </a>
    </div>
    
    <?php if (!empty($items)): ?>
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><strong><?php echo escape($item['title']); ?></strong></td>
                    <td>
                        <span class="type-badge <?php echo $item['type']; ?>">
                            <?php echo ucfirst($item['type']); ?>
                        </span>
                    </td>
                    <td>
                        <span class="status-badge <?php echo $item['status']; ?>">
                            <?php echo ucfirst($item['status']); ?>
                        </span>
                    </td>
                    <td><?php echo formatDate($item['created_at']); ?></td>
                    <td>
                        <a href="nelfund-edit.php?id=<?php echo $item['id']; ?>" class="btn-action edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="?toggle=1&id=<?php echo $item['id']; ?>" class="btn-action toggle" title="Toggle Status">
                            <i class="fas <?php echo $item['status'] === 'active' ? 'fa-eye' : 'fa-eye-slash'; ?>"></i>
                        </a>
                        <a href="?delete=<?php echo $item['id']; ?>" 
                           onclick="return confirm('Delete this item?')" 
                           class="btn-action delete" title="Delete">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <i class="fas fa-hand-holding-usd"></i>
        <p>No NELFund content found. <a href="nelfund-add.php">Add your first content</a></p>
    </div>
    <?php endif; ?>
</div>

<style>
/* Same styles as news.php with additions */
.module-container { max-width: 1100px; margin: 0 auto; }
.module-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
.module-header h2 { margin: 0; font-size: 1.3rem; color: #1f2937; }
.module-header h2 i { color: #064e3b; margin-right: 8px; }
.btn-primary { display: inline-flex; align-items: center; gap: 6px; background: #064e3b; color: #fff; padding: 8px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.9rem; transition: all 0.3s ease; }
.btn-primary:hover { background: #065f46; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(4,120,87,0.3); }
.table-responsive { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.04); overflow-x: auto; }
.admin-table { width: 100%; border-collapse: collapse; min-width: 600px; }
.admin-table th { text-align: left; padding: 12px 16px; font-size: 0.8rem; color: #6b7280; font-weight: 600; border-bottom: 2px solid #f3f4f6; background: #f9fafb; }
.admin-table td { padding: 12px 16px; font-size: 0.85rem; border-bottom: 1px solid #f9fafb; vertical-align: middle; }
.admin-table tr:hover td { background: #f9fafb; }
.type-badge { display: inline-block; padding: 2px 10px; border-radius: 12px; font-size: 0.65rem; font-weight: 600; text-transform: uppercase; }
.type-badge.guide { background: #dbeafe; color: #2563eb; }
.type-badge.eligibility { background: #d1fae5; color: #059669; }
.type-badge.faq { background: #fef3c7; color: #d97706; }
.type-badge.update { background: #ede9fe; color: #7c3aed; }
.status-badge { display: inline-block; padding: 2px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; text-transform: uppercase; }
.status-badge.active { background: #d1fae5; color: #059669; }
.status-badge.inactive { background: #fef3c7; color: #d97706; }
.btn-action { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 6px; text-decoration: none; transition: all 0.3s ease; margin: 0 2px; }
.btn-action.edit { background: #dbeafe; color: #2563eb; }
.btn-action.edit:hover { background: #bfdbfe; }
.btn-action.toggle { background: #fef3c7; color: #d97706; }
.btn-action.toggle:hover { background: #fde68a; }
.btn-action.delete { background: #fee2e2; color: #dc2626; }
.btn-action.delete:hover { background: #fecaca; }
.empty-state { text-align: center; padding: 60px 20px; background: #fff; border-radius: 12px; }
.empty-state i { font-size: 3.5rem; color: #d1d5db; margin-bottom: 16px; }
.empty-state p { color: #9ca3af; font-size: 1rem; margin: 0; }
.empty-state a { color: #064e3b; font-weight: 600; text-decoration: none; }
.empty-state a:hover { text-decoration: underline; }
</style>

<?php include 'includes/footer.php'; ?>