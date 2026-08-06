<?php
// =====================================================
// AFUSTA SUG PORTAL - Admin Events Management
// =====================================================

require_once '../config/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$pageTitle = 'Manage Events';
$message = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    // Get image to delete
    $event = dbGetOne("SELECT image FROM events WHERE id = ?", [$id]);
    if ($event && $event['image']) {
        deleteFile(UPLOAD_PATH . $event['image']);
    }
    
    dbDelete('events', 'id = ?', [$id]);
    $message = '<div class="flash-message success"><i class="fas fa-check-circle"></i> Event deleted successfully!</div>';
}

// Get all events
$events = dbGetAll("SELECT * FROM events ORDER BY event_date DESC");

include 'includes/header.php';
?>

<div class="module-container">
    <?php echo $message; ?>
    
    <div class="module-header">
        <h2><i class="fas fa-calendar"></i> Manage Events</h2>
        <a href="events-add.php" class="btn-primary">
            <i class="fas fa-plus"></i> Add Event
        </a>
    </div>
    
    <?php if (!empty($events)): ?>
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Venue</th>
                    <th>Status</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $item): ?>
                <tr>
                    <td><?php echo $item['id']; ?></td>
                    <td>
                        <?php if ($item['image']): ?>
                        <img src="<?php echo getImage($item['image']); ?>" alt="" class="table-thumb">
                        <?php else: ?>
                        <span class="no-image">No image</span>
                        <?php endif; ?>
                    </td>
                    <td><strong><?php echo escape(truncateText($item['title'], 30)); ?></strong></td>
                    <td><?php echo formatDate($item['event_date']); ?></td>
                    <td><?php echo escape(truncateText($item['venue'] ?? '', 20)); ?></td>
                    <td>
                        <span class="status-badge <?php echo $item['status']; ?>">
                            <?php echo ucfirst($item['status']); ?>
                        </span>
                    </td>
                    <td><?php echo $item['registered']; ?> / <?php echo $item['capacity'] ?: '∞'; ?></td>
                    <td>
                        <a href="events-edit.php?id=<?php echo $item['id']; ?>" class="btn-action edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="?delete=<?php echo $item['id']; ?>" 
                           onclick="return confirm('Delete this event?')" 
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
        <i class="fas fa-calendar-times"></i>
        <p>No events found. <a href="events-add.php">Create your first event</a></p>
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
.table-thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 6px; }
.no-image { color: #9ca3af; font-size: 0.7rem; }
.status-badge { display: inline-block; padding: 2px 12px; border-radius: 20px; font-size: 0.7rem; font-weight: 600; text-transform: uppercase; }
.status-badge.upcoming { background: #dbeafe; color: #2563eb; }
.status-badge.ongoing { background: #d1fae5; color: #059669; }
.status-badge.past { background: #e5e7eb; color: #6b7280; }
.status-badge.cancelled { background: #fee2e2; color: #dc2626; }
.btn-action { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 6px; text-decoration: none; transition: all 0.3s ease; margin: 0 2px; }
.btn-action.edit { background: #dbeafe; color: #2563eb; }
.btn-action.edit:hover { background: #bfdbfe; }
.btn-action.delete { background: #fee2e2; color: #dc2626; }
.btn-action.delete:hover { background: #fecaca; }
.empty-state { text-align: center; padding: 60px 20px; background: #fff; border-radius: 12px; }
.empty-state i { font-size: 3.5rem; color: #d1d5db; margin-bottom: 16px; }
.empty-state p { color: #9ca3af; font-size: 1rem; margin: 0; }
.empty-state a { color: #064e3b; font-weight: 600; text-decoration: none; }
.empty-state a:hover { text-decoration: underline; }
</style>

<?php include 'includes/footer.php'; ?>