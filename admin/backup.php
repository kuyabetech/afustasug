<?php
// =====================================================
// AFUSTA SUG PORTAL - Database Backup
// =====================================================

require_once '../config/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireRole('super_admin');

$pageTitle = 'Database Backup';
$message = '';

// Handle backup creation
if (isset($_POST['create_backup'])) {
    $backupFile = '../database/backup_' . date('Y-m-d_H-i-s') . '.sql';
    
    try {
        $db = getDB();
        
        // Get all tables
        $tables = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        
        $output = "-- =============================================\n";
        $output .= "-- AFUSTA SUG Database Backup\n";
        $output .= "-- Date: " . date('Y-m-d H:i:s') . "\n";
        $output .= "-- =============================================\n\n";
        $output .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
        
        foreach ($tables as $table) {
            // Get create table
            $create = $db->query("SHOW CREATE TABLE `$table`")->fetch();
            $output .= "DROP TABLE IF EXISTS `$table`;\n";
            $output .= $create['Create Table'] . ";\n\n";
            
            // Get data
            $rows = $db->query("SELECT * FROM `$table`")->fetchAll();
            if (!empty($rows)) {
                $output .= "INSERT INTO `$table` VALUES\n";
                $values = [];
                foreach ($rows as $row) {
                    $escaped = array_map(function($val) use ($db) {
                        if ($val === null) return 'NULL';
                        return $db->quote($val);
                    }, $row);
                    $values[] = "(" . implode(", ", $escaped) . ")";
                }
                $output .= implode(",\n", $values) . ";\n\n";
            }
        }
        
        $output .= "SET FOREIGN_KEY_CHECKS=1;\n";
        
        // Save file
        file_put_contents($backupFile, $output);
        
        $message = '<div class="flash-message success"><i class="fas fa-check-circle"></i> Backup created successfully! <a href="' . str_replace('../', '', $backupFile) . '" download>Download Backup</a></div>';
        
    } catch (Exception $e) {
        $message = '<div class="flash-message error"><i class="fas fa-exclamation-circle"></i> Backup failed: ' . $e->getMessage() . '</div>';
    }
}

// Get existing backups
$backups = glob('../database/backup_*.sql');
rsort($backups);

include 'includes/header.php';
?>

<div class="backup-container">
    <?php echo $message; ?>
    
    <div class="backup-actions">
        <form method="POST" action="" style="display:inline;">
            <button type="submit" name="create_backup" class="btn-primary">
                <i class="fas fa-database"></i> Create New Backup
            </button>
        </form>
        <p class="backup-info">
            <i class="fas fa-info-circle"></i> 
            Creating a backup will save all database tables and data.
        </p>
    </div>
    
    <?php if (!empty($backups)): ?>
    <div class="backup-list">
        <h3>Existing Backups</h3>
        <table class="backup-table">
            <thead>
                <tr>
                    <th>File Name</th>
                    <th>Size</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($backups as $backup): 
                    $filename = basename($backup);
                    $size = filesize($backup);
                    $date = date('Y-m-d H:i:s', filemtime($backup));
                ?>
                <tr>
                    <td><?php echo $filename; ?></td>
                    <td><?php echo getFileSize($size); ?></td>
                    <td><?php echo $date; ?></td>
                    <td>
                        <a href="<?php echo str_replace('../', '', $backup); ?>" download class="btn-small">
                            <i class="fas fa-download"></i> Download
                        </a>
                        <a href="?delete=<?php echo urlencode($filename); ?>" 
                           onclick="return confirm('Delete this backup?')" 
                           class="btn-small btn-danger">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<style>
.backup-container {
    max-width: 900px;
    margin: 0 auto;
}

.backup-actions {
    background: #ffffff;
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
}

.backup-info {
    margin: 12px 0 0;
    color: #6b7280;
    font-size: 0.85rem;
}

.backup-info i {
    color: #2563eb;
}

.backup-list {
    background: #ffffff;
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
}

.backup-list h3 {
    margin: 0 0 16px;
    font-size: 1.1rem;
    color: #1f2937;
}

.backup-table {
    width: 100%;
    border-collapse: collapse;
}

.backup-table th {
    text-align: left;
    padding: 10px 12px;
    font-size: 0.8rem;
    color: #6b7280;
    font-weight: 600;
    border-bottom: 2px solid #f3f4f6;
}

.backup-table td {
    padding: 10px 12px;
    font-size: 0.85rem;
    border-bottom: 1px solid #f9fafb;
}

.btn-small {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 0.8rem;
    font-weight: 500;
    transition: all 0.3s ease;
    background: #f3f4f6;
    color: #1f2937;
}

.btn-small:hover {
    background: #e5e7eb;
}

.btn-small.btn-danger {
    background: #fee2e2;
    color: #dc2626;
}

.btn-small.btn-danger:hover {
    background: #fecaca;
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

.btn-primary i {
    margin-right: 6px;
}

@media (max-width: 640px) {
    .backup-table {
        font-size: 0.75rem;
    }
    .backup-table th,
    .backup-table td {
        padding: 6px 8px;
    }
}
</style>

<?php include 'includes/footer.php'; ?>