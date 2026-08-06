<?php
// =====================================================
// AFUSTA SUG PORTAL - Admin Dashboard
// =====================================================

require_once '../config/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$pageTitle = 'Dashboard';

// Get statistics
$stats = [
    'news' => dbCount('news'),
    'events' => dbCount('events'),
    'executives' => dbCount('executives'),
    'senators' => dbCount('senators'),
    'gallery' => dbCount('gallery'),
    'downloads' => dbCount('downloads'),
    'marketplace' => dbCount('marketplace'),
    'messages' => dbCount('contact_messages', "status = 'unread'")
];

// Get recent activities
$activities = dbGetAll(
    "SELECT a.*, adm.full_name as admin_name 
     FROM activity_logs a 
     LEFT JOIN admins adm ON a.admin_id = adm.id 
     ORDER BY a.created_at DESC 
     LIMIT 10"
);

include 'includes/header.php';
?>

<div class="dashboard">
    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fas fa-newspaper"></i>
            </div>
            <div class="stat-info">
                <span class="stat-number"><?php echo $stats['news']; ?></span>
                <span class="stat-label">News Articles</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-info">
                <span class="stat-number"><?php echo $stats['events']; ?></span>
                <span class="stat-label">Events</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple">
                <i class="fas fa-user-tie"></i>
            </div>
            <div class="stat-info">
                <span class="stat-number"><?php echo $stats['executives']; ?></span>
                <span class="stat-label">Executives</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon yellow">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <span class="stat-number"><?php echo $stats['senators']; ?></span>
                <span class="stat-label">Senators</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon pink">
                <i class="fas fa-images"></i>
            </div>
            <div class="stat-info">
                <span class="stat-number"><?php echo $stats['gallery']; ?></span>
                <span class="stat-label">Gallery Items</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon indigo">
                <i class="fas fa-download"></i>
            </div>
            <div class="stat-info">
                <span class="stat-number"><?php echo $stats['downloads']; ?></span>
                <span class="stat-label">Downloads</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="fas fa-store"></i>
            </div>
            <div class="stat-info">
                <span class="stat-number"><?php echo $stats['marketplace']; ?></span>
                <span class="stat-label">Businesses</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="stat-info">
                <span class="stat-number"><?php echo $stats['messages']; ?></span>
                <span class="stat-label">Unread Messages</span>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <div class="actions-grid">
            <a href="news.php" class="action-btn">
                <i class="fas fa-plus-circle"></i>
                <span>Add News</span>
            </a>
            <a href="events.php" class="action-btn">
                <i class="fas fa-plus-circle"></i>
                <span>Create Event</span>
            </a>
            <a href="executives.php" class="action-btn">
                <i class="fas fa-user-plus"></i>
                <span>Add Executive</span>
            </a>
            <a href="gallery.php" class="action-btn">
                <i class="fas fa-image"></i>
                <span>Upload Gallery</span>
            </a>
            <a href="marketplace.php" class="action-btn">
                <i class="fas fa-store"></i>
                <span>Manage Marketplace</span>
            </a>
            <a href="settings.php" class="action-btn">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="activity-section">
        <div class="activity-header">
            <h3><i class="fas fa-clock"></i> Recent Activity</h3>
        </div>
        <?php if (!empty($activities)): ?>
        <div class="activity-list">
            <?php foreach ($activities as $activity): ?>
            <div class="activity-item">
                <div class="activity-icon">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="activity-content">
                    <p>
                        <strong><?php echo escape($activity['admin_name'] ?? 'System'); ?></strong>
                        <?php echo escape($activity['action']); ?>
                    </p>
                    <?php if ($activity['details']): ?>
                    <span class="activity-details"><?php echo escape($activity['details']); ?></span>
                    <?php endif; ?>
                    <span class="activity-time"><?php echo timeAgo($activity['created_at']); ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <p class="no-activity">No recent activities.</p>
        <?php endif; ?>
    </div>
</div>

<style>
.dashboard {
    padding: 20px 0;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 20px 24px;
    display: flex;
    align-items: center;
    gap: 16px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
}

.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.stat-icon.blue { background: #dbeafe; color: #2563eb; }
.stat-icon.green { background: #d1fae5; color: #059669; }
.stat-icon.purple { background: #ede9fe; color: #7c3aed; }
.stat-icon.yellow { background: #fef3c7; color: #d97706; }
.stat-icon.pink { background: #fce7f3; color: #db2777; }
.stat-icon.indigo { background: #e0e7ff; color: #4f46e5; }
.stat-icon.orange { background: #ffedd5; color: #ea580c; }
.stat-icon.red { background: #fee2e2; color: #dc2626; }

.stat-info {
    display: flex;
    flex-direction: column;
}

.stat-number {
    font-size: 1.75rem;
    font-weight: 800;
    color: #1f2937;
    line-height: 1.2;
}

.stat-label {
    font-size: 0.8rem;
    color: #6b7280;
}

.quick-actions {
    background: #ffffff;
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 30px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
}

.actions-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 12px;
}

.action-btn {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    padding: 16px;
    background: #f9fafb;
    border-radius: 8px;
    text-decoration: none;
    color: #374151;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.action-btn:hover {
    background: #f3f4f6;
    border-color: #064e3b;
    transform: translateY(-2px);
}

.action-btn i {
    font-size: 1.5rem;
    color: #064e3b;
}

.action-btn span {
    font-size: 0.8rem;
    font-weight: 500;
}

.activity-section {
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
}

.activity-header {
    padding: 16px 24px;
    border-bottom: 1px solid #f3f4f6;
}

.activity-header h3 {
    margin: 0;
    font-size: 1.1rem;
    color: #1f2937;
}

.activity-header h3 i {
    color: #064e3b;
    margin-right: 8px;
}

.activity-list {
    padding: 8px 0;
}

.activity-item {
    display: flex;
    gap: 16px;
    padding: 12px 24px;
    border-bottom: 1px solid #f9fafb;
    transition: background 0.3s ease;
}

.activity-item:hover {
    background: #f9fafb;
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #f3f4f6;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: #6b7280;
    font-size: 1.1rem;
}

.activity-content {
    flex: 1;
}

.activity-content p {
    margin: 0 0 2px;
    font-size: 0.9rem;
    color: #1f2937;
}

.activity-content p strong {
    color: #064e3b;
}

.activity-details {
    display: block;
    font-size: 0.8rem;
    color: #6b7280;
    margin-bottom: 2px;
}

.activity-time {
    font-size: 0.75rem;
    color: #9ca3af;
}

.no-activity {
    padding: 24px;
    text-align: center;
    color: #9ca3af;
}

@media (max-width: 1024px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .actions-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 640px) {
    .stats-grid {
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .stat-card {
        padding: 14px 16px;
    }
    .stat-number {
        font-size: 1.25rem;
    }
    .actions-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .action-btn {
        padding: 12px;
    }
    .action-btn i {
        font-size: 1.25rem;
    }
    .action-btn span {
        font-size: 0.7rem;
    }
}
</style>

<?php include 'includes/footer.php'; ?>