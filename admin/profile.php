<?php
// =====================================================
// AFUSTA SUG PORTAL - Admin Profile
// =====================================================

require_once '../config/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$pageTitle = 'My Profile';
$adminId = $_SESSION['admin_id'];
$message = '';

// Get admin data
$admin = dbGetOne("SELECT * FROM admins WHERE id = ?", [$adminId]);

if (!$admin) {
    header('Location: logout.php');
    exit;
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $fullName = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    
    // Validate
    $errors = [];
    if (empty($fullName)) {
        $errors[] = 'Full name is required';
    }
    if (empty($email) || !validateEmail($email)) {
        $errors[] = 'Valid email is required';
    }
    
    if (empty($errors)) {
        dbUpdate('admins', [
            'full_name' => $fullName,
            'email' => $email
        ], 'id = ?', [$adminId]);
        
        $_SESSION['admin_name'] = $fullName;
        $message = '<div class="flash-message success"><i class="fas fa-check-circle"></i> Profile updated successfully!</div>';
        
        // Refresh admin data
        $admin = dbGetOne("SELECT * FROM admins WHERE id = ?", [$adminId]);
    } else {
        $message = '<div class="flash-message error"><i class="fas fa-exclamation-circle"></i> ' . implode('<br>', $errors) . '</div>';
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];
    
    $errors = [];
    
    // Verify current password
    if (!verifyPassword($currentPassword, $admin['password'])) {
        $errors[] = 'Current password is incorrect';
    }
    
    if (strlen($newPassword) < 8) {
        $errors[] = 'New password must be at least 8 characters';
    }
    
    if ($newPassword !== $confirmPassword) {
        $errors[] = 'Passwords do not match';
    }
    
    if (empty($errors)) {
        dbUpdate('admins', [
            'password' => hashPassword($newPassword)
        ], 'id = ?', [$adminId]);
        
        $message = '<div class="flash-message success"><i class="fas fa-check-circle"></i> Password changed successfully!</div>';
    } else {
        $message = '<div class="flash-message error"><i class="fas fa-exclamation-circle"></i> ' . implode('<br>', $errors) . '</div>';
    }
}

include 'includes/header.php';
?>

<div class="profile-container">
    <?php echo $message; ?>
    
    <div class="profile-grid">
        <!-- Profile Info -->
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <?php echo substr($admin['full_name'], 0, 1); ?>
                </div>
                <div class="profile-name">
                    <h2><?php echo escape($admin['full_name']); ?></h2>
                    <p><?php echo ucfirst($admin['role']); ?></p>
                </div>
            </div>
            
            <form method="POST" action="">
                <input type="hidden" name="update_profile" value="1">
                
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" value="<?php echo escape($admin['full_name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" value="<?php echo escape($admin['username']); ?>" disabled>
                    <small>Username cannot be changed</small>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo escape($admin['email']); ?>" required>
                </div>
                
                <button type="submit" class="btn-primary">Update Profile</button>
            </form>
        </div>
        
        <!-- Change Password -->
        <div class="profile-card">
            <h3>Change Password</h3>
            
            <form method="POST" action="">
                <input type="hidden" name="change_password" value="1">
                
                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input type="password" id="current_password" name="current_password" required>
                </div>
                
                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" required minlength="8">
                    <small>Minimum 8 characters</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <button type="submit" class="btn-primary">Change Password</button>
            </form>
        </div>
    </div>
</div>

<style>
.profile-container {
    max-width: 900px;
    margin: 0 auto;
}

.profile-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}

.profile-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
}

.profile-header {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 24px;
    padding-bottom: 20px;
    border-bottom: 1px solid #f3f4f6;
}

.profile-avatar {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    background: #064e3b;
    color: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    font-weight: 700;
}

.profile-name h2 {
    margin: 0;
    font-size: 1.25rem;
    color: #1f2937;
}

.profile-name p {
    margin: 0;
    color: #6b7280;
    font-size: 0.85rem;
}

.profile-card h3 {
    font-size: 1.1rem;
    color: #1f2937;
    margin: 0 0 20px;
    padding-bottom: 12px;
    border-bottom: 2px solid #f3f4f6;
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

.form-group input {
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

.form-group input:disabled {
    background: #f9fafb;
    cursor: not-allowed;
}

.form-group small {
    display: block;
    color: #9ca3af;
    font-size: 0.75rem;
    margin-top: 4px;
}

.btn-primary {
    background: #064e3b;
    color: #ffffff;
    padding: 10px 24px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.3s ease;
    font-family: inherit;
}

.btn-primary:hover {
    background: #065f46;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(4, 120, 87, 0.3);
}

@media (max-width: 768px) {
    .profile-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include 'includes/footer.php'; ?>