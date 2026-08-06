<?php
// =====================================================
// AFUSTA SUG PORTAL - Admin Executives Management
// =====================================================

require_once '../config/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$pageTitle = 'Manage Executives';
$message = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $exec = dbGetOne("SELECT photo FROM executives WHERE id = ?", [$id]);
    if ($exec && $exec['photo']) {
        deleteFile(UPLOAD_PATH . $exec['photo']);
    }
    dbDelete('executives', 'id = ?', [$id]);
    $message = '<div class="flash-message success"><i class="fas fa-check-circle"></i> Executive deleted successfully!</div>';
}

// Handle Status Toggle
if (isset($_GET['toggle']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $exec = dbGetOne("SELECT status FROM executives WHERE id = ?", [$id]);
    $newStatus = $exec['status'] === 'active' ? 'inactive' : 'active';
    dbUpdate('executives', ['status' => $newStatus], 'id = ?', [$id]);
    $message = '<div class="flash-message success"><i class="fas fa-check-circle"></i> Status updated!</div>';
}

// Get all executives
$executives = dbGetAll("SELECT * FROM executives ORDER BY order_position ASC, position ASC");

include 'includes/header.php';
?>

<div class="module-container">
    <?php echo $message; ?>
    
    <div class="module-header">
        <h2><i class="fas fa-user-tie"></i> Manage Executives</h2>
        <a href="executives-add.php" class="btn-primary">
            <i class="fas fa-plus"></i> Add Executive
        </a>
    </div>
    
    <?php if (!empty($executives)): ?>
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Order</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($executives as $item): ?>
                <tr>
                    <td>
                        <?php if ($item['photo']): ?>
                        <img src="<?php echo getImage($item['photo']); ?>" alt="" class="table-thumb">
                        <?php else: ?>
                        <span class="no-image">No photo</span>
                        <?php endif; ?>
                    </td>
                    <td><strong><?php echo escape($item['full_name']); ?></strong></td>
                    <td><?php echo escape($item['position']); ?></td>
                    <td><?php echo escape($item['department'] ?: 'N/A'); ?></td>
                    <td>
                        <span class="status-badge <?php echo $item['status']; ?>">
                            <?php echo ucfirst($item['status']); ?>
                        </span>
                    </td>
                    <td><?php echo $item['order_position']; ?></td>
                    <td>
                        <a href="executives-edit.php?id=<?php echo $item['id']; ?>" class="btn-action edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="?toggle=1&id=<?php echo $item['id']; ?>" class="btn-action toggle" title="Toggle Status">
                            <i class="fas <?php echo $item['status'] === 'active' ? 'fa-eye' : 'fa-eye-slash'; ?>"></i>
                        </a>
                        <a href="?delete=<?php echo $item['id']; ?>" 
                           onclick="return confirm('Delete this executive?')" 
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
        <i class="fas fa-user-tie"></i>
        <p>No executives found. <a href="executives-add.php">Add your first executive</a></p>
    </div>
    <?php endif; ?>
</div>

<style>
/* Same styles as news.php */
.module-container { max-width: 1100px; margin: 0 auto; }
.module-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px; }
.module-header h2 { margin: 0; font-size: 1.3rem; color: #1f2937; }
.module-header h2 i { color: #064e3b; margin-right: 8px; }
.btn-primary { display: inline-flex; align-items: center; gap: 6px; background: #064e3b; color: #fff; padding: 8px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.9rem; transition: all 0.3s ease; }
.btn-primary:hover { background: #065f46; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(4,120,87,0.3); }
.table-responsive { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.04); overflow-x: auto; }
.admin-table { width: 100%; border-collapse: collapse; min-width: 700px; }
.admin-table th { text-align: left; padding: 12px 16px; font-size: 0.8rem; color: #6b7280; font-weight: 600; border-bottom: 2px solid #f3f4f6; background: #f9fafb; }
.admin-table td { padding: 12px 16px; font-size: 0.85rem; border-bottom: 1px solid #f9fafb; vertical-align: middle; }
.admin-table tr:hover td { background: #f9fafb; }
.table-thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 50%; }
.no-image { color: #9ca3af; font-size: 0.7rem; }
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