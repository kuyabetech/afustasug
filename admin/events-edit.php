<?php
// =====================================================
// AFUSTA SUG PORTAL - Edit Event
// =====================================================

require_once '../config/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Location: events.php');
    exit;
}

$event = dbGetOne("SELECT * FROM events WHERE id = ?", [$id]);
if (!$event) {
    header('Location: events.php');
    exit;
}

$pageTitle = 'Edit Event';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $slug = sanitize($_POST['slug']) ?: createSlug($title);
    $description = $_POST['description'];
    $venue = sanitize($_POST['venue']);
    $event_date = sanitize($_POST['event_date']);
    $event_time = sanitize($_POST['event_time']);
    $end_date = sanitize($_POST['end_date']) ?: null;
    $capacity = (int)$_POST['capacity'];
    $status = sanitize($_POST['status']);
    $featured = isset($_POST['featured']) ? 1 : 0;
    
    // Validate
    $errors = [];
    if (empty($title)) $errors[] = 'Title is required';
    if (empty($event_date)) $errors[] = 'Event date is required';
    
    // Check slug uniqueness
    $existing = dbGetOne("SELECT id FROM events WHERE slug = ? AND id != ?", [$slug, $id]);
    if ($existing) {
        $slug = $slug . '-' . time();
    }
    
    // Handle image upload
    $image = $event['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        if ($event['image']) {
            deleteFile(UPLOAD_PATH . $event['image']);
        }
        $upload = uploadFile($_FILES['image'], UPLOAD_PATH . 'events/');
        if ($upload['success']) {
            $image = 'events/' . $upload['filename'];
        } else {
            $errors[] = 'Image upload failed: ' . $upload['error'];
        }
    }
    
    if (empty($errors)) {
        dbUpdate('events', [
            'title' => $title,
            'slug' => $slug,
            'description' => $description,
            'venue' => $venue,
            'event_date' => $event_date,
            'event_time' => $event_time,
            'end_date' => $end_date,
            'image' => $image,
            'capacity' => $capacity,
            'status' => $status,
            'featured' => $featured
        ], 'id = ?', [$id]);
        
        setFlash('success', 'Event updated successfully!');
        header('Location: events.php');
        exit;
    } else {
        $error = implode('<br>', $errors);
    }
}

function createSlug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

include 'includes/header.php';
?>

<div class="form-container">
    <div class="form-header">
        <h2><i class="fas fa-edit"></i> Edit Event</h2>
        <a href="events.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Events
        </a>
    </div>
    
    <?php if ($error): ?>
    <div class="flash-message error">
        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
    </div>
    <?php endif; ?>
    
    <form method="POST" action="" enctype="multipart/form-data" class="admin-form">
        <div class="form-grid">
            <div class="form-main">
                <div class="form-group">
                    <label for="title">Title <span class="required">*</span></label>
                    <input type="text" id="title" name="title" required 
                           placeholder="Enter event title" 
                           value="<?php echo escape($event['title']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="slug">Slug (URL)</label>
                    <input type="text" id="slug" name="slug" 
                           placeholder="auto-generated from title" 
                           value="<?php echo escape($event['slug']); ?>">
                    <small>Leave blank to auto-generate from title</small>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="5" 
                              placeholder="Event description"><?php echo escape($event['description']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="venue">Venue</label>
                    <input type="text" id="venue" name="venue" 
                           placeholder="Event venue" 
                           value="<?php echo escape($event['venue']); ?>">
                </div>
            </div>
            
            <div class="form-sidebar">
                <div class="form-group">
                    <label for="event_date">Event Date <span class="required">*</span></label>
                    <input type="date" id="event_date" name="event_date" required 
                           value="<?php echo $event['event_date']; ?>">
                </div>
                
                <div class="form-group">
                    <label for="event_time">Event Time</label>
                    <input type="time" id="event_time" name="event_time" 
                           value="<?php echo $event['event_time']; ?>">
                </div>
                
                <div class="form-group">
                    <label for="end_date">End Date</label>
                    <input type="date" id="end_date" name="end_date" 
                           value="<?php echo $event['end_date']; ?>">
                    <small>Optional</small>
                </div>
                
                <div class="form-group">
                    <label for="capacity">Capacity</label>
                    <input type="number" id="capacity" name="capacity" 
                           placeholder="Max attendees (0 for unlimited)" 
                           value="<?php echo $event['capacity']; ?>">
                </div>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="upcoming" <?php echo $event['status'] === 'upcoming' ? 'selected' : ''; ?>>Upcoming</option>
                        <option value="ongoing" <?php echo $event['status'] === 'ongoing' ? 'selected' : ''; ?>>Ongoing</option>
                        <option value="past" <?php echo $event['status'] === 'past' ? 'selected' : ''; ?>>Past</option>
                        <option value="cancelled" <?php echo $event['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="featured" <?php echo $event['featured'] ? 'checked' : ''; ?>>
                        Featured Event
                    </label>
                </div>
                
                <div class="form-group">
                    <label for="image">Event Image</label>
                    <?php if ($event['image']): ?>
                    <div class="current-image">
                        <img src="<?php echo getImage($event['image']); ?>" alt="Current image">
                        <p>Current image</p>
                    </div>
                    <?php endif; ?>
                    <input type="file" id="image" name="image" accept="image/*">
                    <small>Leave empty to keep current image</small>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Update Event
                </button>
            </div>
        </div>
    </form>
</div>

<style>
/* Same styles as events-add.php */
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
.form-group input[type="text"], .form-group input[type="date"], .form-group input[type="time"], .form-group input[type="number"], .form-group select, .form-group textarea { width: 100%; padding: 10px 14px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.95rem; font-family: inherit; transition: all 0.3s ease; }
.form-group textarea { resize: vertical; min-height: 100px; }
.form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #047857; box-shadow: 0 0 0 3px rgba(4,120,87,0.1); }
.form-group input[type="file"] { padding: 8px 0; border: none; }
.form-group small { display: block; color: #9ca3af; font-size: 0.75rem; margin-top: 4px; }
.checkbox-label { display: flex; align-items: center; gap: 10px; font-weight: 500; cursor: pointer; }
.checkbox-label input[type="checkbox"] { width: 18px; height: 18px; accent-color: #047857; cursor: pointer; }
.btn-submit { width: 100%; background: #064e3b; color: #fff; padding: 12px; border: none; border-radius: 8px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.3s ease; font-family: inherit; }
.btn-submit:hover { background: #065f46; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(4,120,87,0.3); }
.btn-submit i { margin-right: 8px; }
.current-image { margin: 8px 0; text-align: center; }
.current-image img { max-width: 100%; max-height: 150px; border-radius: 8px; border: 2px solid #e5e7eb; }
.current-image p { margin: 4px 0 0; font-size: 0.75rem; color: #9ca3af; }
@media (max-width: 768px) { .form-grid { grid-template-columns: 1fr; } }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');
    const originalSlug = slugInput.value;
    
    titleInput.addEventListener('input', function() {
        if (!slugInput.value || slugInput.value === originalSlug) {
            const slug = this.value
                .toLowerCase()
                .replace(/[^a-z0-9-]/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-|-$/g, '');
            slugInput.value = slug;
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>