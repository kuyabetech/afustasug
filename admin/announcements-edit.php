<?php
// =====================================================
// AFUSTA SUG PORTAL - Edit Announcement
// =====================================================

require_once '../config/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Location: announcements.php');
    exit;
}

$item = dbGetOne("SELECT * FROM announcements WHERE id = ?", [$id]);
if (!$item) {
    header('Location: announcements.php');
    exit;
}

$pageTitle = 'Edit Announcement';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $content = sanitize($_POST['content']);
    $priority = sanitize($_POST['priority']);
    $starts_at = sanitize($_POST['starts_at']) ?: null;
    $expires_at = sanitize($_POST['expires_at']) ?: null;
    $status = sanitize($_POST['status']);
    
    // Validate
    $errors = [];
    if (empty($title)) $errors[] = 'Title is required';
    if (empty($content)) $errors[] = 'Content is required';
    
    if (empty($errors)) {
        dbUpdate('announcements', [
            'title' => $title,
            'content' => $content,
            'priority' => $priority,
            'starts_at' => $starts_at,
            'expires_at' => $expires_at,
            'status' => $status
        ], 'id = ?', [$id]);
        
        setFlash('success', 'Announcement updated successfully!');
        header('Location: announcements.php');
        exit;
    } else {
        $error = implode('<br>', $errors);
    }
}

include 'includes/header.php';
?>

<div class="form-container">
    <div class="form-header">
        <h2><i class="fas fa-edit"></i> Edit Announcement</h2>
        <a href="announcements.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Announcements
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
                           placeholder="Announcement title" 
                           value="<?php echo escape($item['title']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="content">Content <span class="required">*</span></label>
                    <textarea id="content" name="content" rows="5" required 
                              placeholder="Announcement content"><?php echo escape($item['content']); ?></textarea>
                </div>
            </div>
            
            <div class="form-sidebar">
                <div class="form-group">
                    <label for="priority">Priority</label>
                    <select id="priority" name="priority">
                        <option value="low" <?php echo $item['priority'] === 'low' ? 'selected' : ''; ?>>Low</option>
                        <option value="medium" <?php echo $item['priority'] === 'medium' ? 'selected' : ''; ?>>Medium</option>
                        <option value="high" <?php echo $item['priority'] === 'high' ? 'selected' : ''; ?>>High</option>
                        <option value="urgent" <?php echo $item['priority'] === 'urgent' ? 'selected' : ''; ?>>Urgent</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="starts_at">Start Date & Time</label>
                    <input type="datetime-local" id="starts_at" name="starts_at" 
                           value="<?php echo $item['starts_at'] ? date('Y-m-d\TH:i', strtotime($item['starts_at'])) : ''; ?>">
                    <small>Leave blank for immediate start</small>
                </div>
                
                <div class="form-group">
                    <label for="expires_at">Expiry Date & Time</label>
                    <input type="datetime-local" id="expires_at" name="expires_at" 
                           value="<?php echo $item['expires_at'] ? date('Y-m-d\TH:i', strtotime($item['expires_at'])) : ''; ?>">
                    <small>Leave blank for no expiry</small>
                </div>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="active" <?php echo $item['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo $item['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Update Announcement
                </button>
            </div>
        </div>
    </form>
</div>

<style>
/* Same styles as announcements-add.php */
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
.form-group input[type="text"], .form-group input[type="datetime-local"], .form-group select, .form-group textarea { width: 100%; padding: 10px 14px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.95rem; font-family: inherit; transition: all 0.3s ease; }
.form-group textarea { resize: vertical; min-height: 100px; }
.form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #047857; box-shadow: 0 0 0 3px rgba(4,120,87,0.1); }
.form-group small { display: block; color: #9ca3af; font-size: 0.75rem; margin-top: 4px; }
.btn-submit { width: 100%; background: #064e3b; color: #fff; padding: 12px; border: none; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.3s ease; font-family: inherit; }
.btn-submit:hover { background: #065f46; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(4,120,87,0.3); }
.btn-submit i { margin-right: 8px; }
@media (max-width: 768px) { .form-grid { grid-template-columns: 1fr; } }
</style>

<?php include 'includes/footer.php'; ?>