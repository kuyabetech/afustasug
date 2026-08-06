<?php
// =====================================================
// AFUSTA SUG PORTAL - Admin Messages
// =====================================================

require_once '../config/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$pageTitle = 'Contact Messages';
$message = '';

// Handle actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    if ($_GET['action'] === 'read') {
        dbUpdate('contact_messages', ['status' => 'read'], 'id = ?', [$id]);
        $message = '<div class="flash-message success"><i class="fas fa-check-circle"></i> Message marked as read</div>';
    } elseif ($_GET['action'] === 'delete') {
        dbDelete('contact_messages', 'id = ?', [$id]);
        $message = '<div class="flash-message success"><i class="fas fa-check-circle"></i> Message deleted</div>';
    } elseif ($_GET['action'] === 'view') {
        // View single message
        $viewMessage = dbGetOne("SELECT * FROM contact_messages WHERE id = ?", [$id]);
        if ($viewMessage && $viewMessage['status'] === 'unread') {
            dbUpdate('contact_messages', ['status' => 'read'], 'id = ?', [$id]);
        }
    }
}

// Get all messages
$messages = dbGetAll(
    "SELECT * FROM contact_messages ORDER BY created_at DESC"
);

// If viewing single message
$viewing = null;
if (isset($_GET['action']) && $_GET['action'] === 'view' && isset($_GET['id'])) {
    $viewing = dbGetOne("SELECT * FROM contact_messages WHERE id = ?", [(int)$_GET['id']]);
}

include 'includes/header.php';
?>

<div class="messages-container">
    <?php echo $message; ?>
    
    <?php if ($viewing): ?>
    <!-- View Single Message -->
    <div class="message-view">
        <div class="message-view-header">
            <a href="messages.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Back to Messages
            </a>
            <a href="messages.php?action=delete&id=<?php echo $viewing['id']; ?>" 
               onclick="return confirm('Delete this message?')" 
               class="btn-delete">
                <i class="fas fa-trash"></i> Delete
            </a>
        </div>
        <div class="message-view-body">
            <div class="message-meta">
                <span><strong>From:</strong> <?php echo escape($viewing['name']); ?></span>
                <span><strong>Email:</strong> <a href="mailto:<?php echo escape($viewing['email']); ?>"><?php echo escape($viewing['email']); ?></a></span>
                <?php if ($viewing['phone']): ?>
                <span><strong>Phone:</strong> <?php echo escape($viewing['phone']); ?></span>
                <?php endif; ?>
                <span><strong>Date:</strong> <?php echo formatDate($viewing['created_at'], 'F d, Y h:i A'); ?></span>
                <span>
                    <strong>Status:</strong> 
                    <span class="status-badge <?php echo $viewing['status']; ?>">
                        <?php echo ucfirst($viewing['status']); ?>
                    </span>
                </span>
            </div>
            <h3 class="message-subject"><?php echo escape($viewing['subject']); ?></h3>
            <div class="message-content">
                <?php echo nl2br(escape($viewing['message'])); ?>
            </div>
            <div class="message-actions">
                <a href="mailto:<?php echo escape($viewing['email']); ?>?subject=Re: <?php echo urlencode($viewing['subject']); ?>" 
                   class="btn-reply">
                    <i class="fas fa-reply"></i> Reply via Email
                </a>
            </div>
        </div>
    </div>
    <?php else: ?>
    <!-- Message List -->
    <?php if (!empty($messages)): ?>
    <div class="messages-list">
        <table class="messages-table">
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($messages as $msg): ?>
                <tr class="<?php echo $msg['status'] === 'unread' ? 'unread' : ''; ?>">
                    <td>
                        <span class="status-badge <?php echo $msg['status']; ?>">
                            <?php echo ucfirst($msg['status']); ?>
                        </span>
                    </td>
                    <td><?php echo escape($msg['name']); ?></td>
                    <td><?php echo escape($msg['email']); ?></td>
                    <td><?php echo escape(truncateText($msg['subject'], 40)); ?></td>
                    <td><?php echo formatDate($msg['created_at']); ?></td>
                    <td>
                        <a href="messages.php?action=view&id=<?php echo $msg['id']; ?>" class="btn-action view">
                            <i class="fas fa-eye"></i>
                        </a>
                        <?php if ($msg['status'] === 'unread'): ?>
                        <a href="messages.php?action=read&id=<?php echo $msg['id']; ?>" class="btn-action read">
                            <i class="fas fa-check"></i>
                        </a>
                        <?php endif; ?>
                        <a href="messages.php?action=delete&id=<?php echo $msg['id']; ?>" 
                           onclick="return confirm('Delete this message?')" 
                           class="btn-action delete">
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
        <i class="fas fa-inbox"></i>
        <p>No messages found.</p>
    </div>
    <?php endif; ?>
    <?php endif; ?>
</div>

<style>
.messages-container {
    max-width: 1100px;
    margin: 0 auto;
}

.messages-list {
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
}

.messages-table {
    width: 100%;
    border-collapse: collapse;
}

.messages-table th {
    text-align: left;
    padding: 12px 16px;
    font-size: 0.8rem;
    color: #6b7280;
    font-weight: 600;
    border-bottom: 2px solid #f3f4f6;
    background: #f9fafb;
}

.messages-table td {
    padding: 12px 16px;
    font-size: 0.85rem;
    border-bottom: 1px solid #f9fafb;
}

.messages-table tr.unread td {
    font-weight: 600;
    background: #f0fdf4;
}

.messages-table tr:hover td {
    background: #f9fafb;
}

.status-badge {
    display: inline-block;
    padding: 2px 12px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
}

.status-badge.unread {
    background: #fef3c7;
    color: #d97706;
}

.status-badge.read {
    background: #e5e7eb;
    color: #6b7280;
}

.status-badge.replied {
    background: #d1fae5;
    color: #059669;
}

.btn-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 6px;
    text-decoration: none;
    transition: all 0.3s ease;
    margin: 0 2px;
}

.btn-action.view { background: #dbeafe; color: #2563eb; }
.btn-action.view:hover { background: #bfdbfe; }

.btn-action.read { background: #d1fae5; color: #059669; }
.btn-action.read:hover { background: #a7f3d0; }

.btn-action.delete { background: #fee2e2; color: #dc2626; }
.btn-action.delete:hover { background: #fecaca; }

/* Message View */
.message-view {
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
}

.message-view-header {
    padding: 16px 24px;
    border-bottom: 1px solid #f3f4f6;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #4b5563;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.btn-back:hover {
    color: #064e3b;
}

.btn-delete {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #dc2626;
    text-decoration: none;
    font-weight: 500;
    padding: 6px 14px;
    border-radius: 6px;
    background: #fee2e2;
    transition: all 0.3s ease;
}

.btn-delete:hover {
    background: #fecaca;
}

.message-view-body {
    padding: 24px;
}

.message-meta {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 8px;
    padding: 16px;
    background: #f9fafb;
    border-radius: 8px;
    margin-bottom: 20px;
}

.message-meta span {
    font-size: 0.85rem;
    color: #4b5563;
}

.message-meta strong {
    color: #1f2937;
}

.message-subject {
    font-size: 1.25rem;
    color: #1f2937;
    margin: 0 0 16px;
}

.message-content {
    background: #f9fafb;
    padding: 20px;
    border-radius: 8px;
    line-height: 1.8;
    color: #374151;
    white-space: pre-wrap;
    word-wrap: break-word;
}

.message-actions {
    margin-top: 20px;
}

.btn-reply {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #064e3b;
    color: #ffffff;
    padding: 10px 24px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-reply:hover {
    background: #065f46;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(4, 120, 87, 0.3);
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: #ffffff;
    border-radius: 12px;
}

.empty-state i {
    font-size: 3.5rem;
    color: #d1d5db;
    margin-bottom: 16px;
}

.empty-state p {
    color: #9ca3af;
    font-size: 1rem;
    margin: 0;
}

@media (max-width: 768px) {
    .messages-table {
        font-size: 0.75rem;
    }
    .messages-table th,
    .messages-table td {
        padding: 8px 10px;
    }
    .message-meta {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include 'includes/footer.php'; ?>