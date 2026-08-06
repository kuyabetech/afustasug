<?php
// =====================================================
// AFUSTA SUG PORTAL - Admin Scholarships Management
// =====================================================

require_once '../config/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$pageTitle = 'Manage Scholarships';
$message = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    dbDelete('scholarships', 'id = ?', [$id]);
    $message = '<div class="flash-message success"><i class="fas fa-check-circle"></i> Scholarship deleted successfully!</div>';
}

// Handle Status Toggle
if (isset($_GET['toggle']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $item = dbGetOne("SELECT status FROM scholarships WHERE id = ?", [$id]);
    $newStatus = $item['status'] === 'active' ? 'inactive' : 'active';
    dbUpdate('scholarships', ['status' => $newStatus], 'id = ?', [$id]);
    $message = '<div class="flash-message success"><i class="fas fa-check-circle"></i> Status updated!</div>';
}

// Get all scholarships
$items = dbGetAll("SELECT * FROM scholarships ORDER BY created_at DESC");

include 'includes/header.php';
?>

<div class="module-container">
    <?php echo $message; ?>
    
    <div class="module-header">
        <h2><i class="fas fa-trophy"></i> Manage Scholarships</h2>
        <a href="scholarships-add.php" class="btn-primary">
            <i class="fas fa-plus"></i> Add Scholarship
        </a>
    </div>
    
    <?php if (!empty($items)): ?>
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Provider</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Featured</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><strong><?php echo escape($item['title']); ?></strong></td>
                    <td><?php echo escape($item['provider'] ?: 'N/A'); ?></td>
                    <td>
                        <span class="type-badge <?php echo $item['type']; ?>">
                            <?php echo ucfirst($item['type']); ?>
                        </span>
                    </td>
                    <td><?php echo escape($item['amount'] ?: 'N/A'); ?></td>
                    <td><?php echo $item['deadline'] ? formatDate($item['deadline']) : 'N/A'; ?></td>
                    <td>
                        <span class="status-badge <?php echo $item['status']; ?>">
                            <?php echo ucfirst($item['status']); ?>
                        </span>
                    </td>
                    <td>
                        <?php echo $item['featured'] ? '<span class="badge-featured">Featured</span>' : '—'; ?>
                    </td>
                    <td>
                        <a href="scholarships-edit.php?id=<?php echo $item['id']; ?>" class="btn-action edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="?toggle=1&id=<?php echo $item['id']; ?>" class="btn-action toggle" title="Toggle Status">
                            <i class="fas <?php echo $item['status'] === 'active' ? 'fa-eye' : 'fa-eye-slash'; ?>"></i>
                        </a>
                        <a href="?delete=<?php echo $item['id']; ?>" 
                           onclick="return confirm('Delete this scholarship?')" 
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
        <i class="fas fa-trophy"></i>
        <p>No scholarships found. <a href="scholarships-add.php">Add your first scholarship</a></p>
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
.admin-table { width: 100%; border-collapse: collapse; min-width: 700px; }
.admin-table th { text-align: left; padding: 12px 16px; font-size: 0.8rem; color: #6b7280; font-weight: 600; border-bottom: 2px solid #f3f4f6; background: #f9fafb; }
.admin-table td { padding: 12px 16px; font-size: 0.85rem; border-bottom: 1px solid #f9fafb; vertical-align: middle; }
.admin-table tr:hover td { background: #f9fafb; }
.type-badge { display: inline-block; padding: 2px 10px; border-radius: 12px; font-size: 0.65rem; font-weight: 600; text-transform: uppercase; }
.type-badge.federal { background: #dbeafe; color: #2563eb; }
.type-badge.state { background: #d1fae5; color: #059669; }
.type-badge.international { background: #ede9fe; color: #7c3aed; }
.type-badge.private { background: #fef3c7; color: #d97706; }
.status-badge { display: inline-block; padding: 2px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; text-transform: uppercase; }
.status-badge.active { background: #d1fae5; color: #059669; }
.status-badge.inactive { background: #fef3c7; color: #d97706; }
.status-badge.expired { background: #fee2e2; color: #dc2626; }
.badge-featured { display: inline-block; padding: 1px 10px; border-radius: 12px; font-size: 0.6rem; font-weight: 600; background: #fbbf24; color: #064e3b; }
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