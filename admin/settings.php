<?php
// =====================================================
// AFUSTA SUG PORTAL - Admin Settings
// =====================================================

require_once '../config/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireRole('super_admin');

$pageTitle = 'Settings';
$message = '';

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings = [
        'site_name' => sanitize($_POST['site_name']),
        'site_tagline' => sanitize($_POST['site_tagline']),
        'site_email' => sanitize($_POST['site_email']),
        'site_phone' => sanitize($_POST['site_phone']),
        'site_address' => sanitize($_POST['site_address']),
        'site_facebook' => sanitize($_POST['site_facebook']),
        'site_twitter' => sanitize($_POST['site_twitter']),
        'site_instagram' => sanitize($_POST['site_instagram']),
        'maintenance_mode' => isset($_POST['maintenance_mode']) ? '1' : '0'
    ];
    
    foreach ($settings as $key => $value) {
        dbUpdate('settings', ['setting_value' => $value], 'setting_key = ?', [$key]);
    }
    
    $message = '<div class="flash-message success"><i class="fas fa-check-circle"></i> Settings updated successfully!</div>';
}

// Get current settings
$settings = [];
$result = dbGetAll("SELECT * FROM settings");
foreach ($result as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

include 'includes/header.php';
?>

<div class="settings-container">
    <?php echo $message; ?>
    
    <form method="POST" action="" class="settings-form">
        <div class="settings-grid">
            <!-- General Settings -->
            <div class="settings-card">
                <h3><i class="fas fa-globe"></i> General Settings</h3>
                
                <div class="form-group">
                    <label for="site_name">Site Name</label>
                    <input type="text" id="site_name" name="site_name" value="<?php echo escape($settings['site_name'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="site_tagline">Tagline</label>
                    <input type="text" id="site_tagline" name="site_tagline" value="<?php echo escape($settings['site_tagline'] ?? ''); ?>">
                </div>
            </div>
            
            <!-- Contact Settings -->
            <div class="settings-card">
                <h3><i class="fas fa-address-card"></i> Contact Information</h3>
                
                <div class="form-group">
                    <label for="site_email">Email</label>
                    <input type="email" id="site_email" name="site_email" value="<?php echo escape($settings['site_email'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="site_phone">Phone</label>
                    <input type="text" id="site_phone" name="site_phone" value="<?php echo escape($settings['site_phone'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="site_address">Address</label>
                    <input type="text" id="site_address" name="site_address" value="<?php echo escape($settings['site_address'] ?? ''); ?>">
                </div>
            </div>
            
            <!-- Social Media -->
            <div class="settings-card">
                <h3><i class="fas fa-share-alt"></i> Social Media</h3>
                
                <div class="form-group">
                    <label for="site_facebook">Facebook</label>
                    <input type="url" id="site_facebook" name="site_facebook" value="<?php echo escape($settings['site_facebook'] ?? ''); ?>" placeholder="https://facebook.com/...">
                </div>
                
                <div class="form-group">
                    <label for="site_twitter">Twitter</label>
                    <input type="url" id="site_twitter" name="site_twitter" value="<?php echo escape($settings['site_twitter'] ?? ''); ?>" placeholder="https://twitter.com/...">
                </div>
                
                <div class="form-group">
                    <label for="site_instagram">Instagram</label>
                    <input type="url" id="site_instagram" name="site_instagram" value="<?php echo escape($settings['site_instagram'] ?? ''); ?>" placeholder="https://instagram.com/...">
                </div>
            </div>
            
            <!-- System Settings -->
            <div class="settings-card">
                <h3><i class="fas fa-cog"></i> System Settings</h3>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="maintenance_mode" <?php echo ($settings['maintenance_mode'] ?? '0') == '1' ? 'checked' : ''; ?>>
                        Maintenance Mode
                    </label>
                    <small>When enabled, only admins can access the site</small>
                </div>
            </div>
        </div>
        
        <div class="settings-submit">
            <button type="submit" class="btn-primary">
                <i class="fas fa-save"></i> Save All Settings
            </button>
        </div>
    </form>
</div>

<style>
.settings-container {
    max-width: 1100px;
    margin: 0 auto;
}

.settings-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}

.settings-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
}

.settings-card h3 {
    font-size: 1.05rem;
    color: #1f2937;
    margin: 0 0 20px;
    padding-bottom: 12px;
    border-bottom: 2px solid #f3f4f6;
}

.settings-card h3 i {
    color: #064e3b;
    margin-right: 8px;
}

.form-group {
    margin-bottom: 16px;
}

.form-group label {
    display: block;
    font-weight: 600;
    color: #374151;
    font-size: 0.85rem;
    margin-bottom: 4px;
}

.form-group input[type="text"],
.form-group input[type="email"],
.form-group input[type="url"] {
    width: 100%;
    padding: 10px 14px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 0.95rem;
    font-family: inherit;
    transition: all 0.3s ease;
}

.form-group input:focus {
    outline: none;
    border-color: #047857;
    box-shadow: 0 0 0 3px rgba(4, 120, 87, 0.1);
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 500;
    cursor: pointer;
}

.checkbox-label input[type="checkbox"] {
    width: 18px;
    height: 18px;
    accent-color: #047857;
    cursor: pointer;
}

.form-group small {
    display: block;
    color: #9ca3af;
    font-size: 0.75rem;
    margin-top: 4px;
}

.settings-submit {
    margin-top: 24px;
    text-align: center;
}

.btn-primary {
    background: #064e3b;
    color: #ffffff;
    padding: 12px 32px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    font-family: inherit;
}

.btn-primary:hover {
    background: #065f46;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(4, 120, 87, 0.3);
}

.btn-primary i {
    margin-right: 8px;
}

@media (max-width: 768px) {
    .settings-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include 'includes/footer.php'; ?>