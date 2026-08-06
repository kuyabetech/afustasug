<?php
// =====================================================
// AFUSTA SUG PORTAL - Edit News
// =====================================================

require_once '../config/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Location: news.php');
    exit;
}

$news = dbGetOne("SELECT * FROM news WHERE id = ?", [$id]);
if (!$news) {
    header('Location: news.php');
    exit;
}

$pageTitle = 'Edit News';
$message = '';
$error = '';

// Get categories
$categories = dbGetAll("SELECT * FROM news_categories WHERE status = 'active' ORDER BY name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $slug = sanitize($_POST['slug']) ?: createSlug($title);
    $category_id = (int)$_POST['category_id'];
    $content = $_POST['content'];
    $excerpt = sanitize($_POST['excerpt']);
    $author = sanitize($_POST['author']);
    $status = sanitize($_POST['status']);
    $featured = isset($_POST['featured']) ? 1 : 0;
    $published_at = sanitize($_POST['published_at']) ?: date('Y-m-d H:i:s');
    
    // Validate
    $errors = [];
    if (empty($title)) $errors[] = 'Title is required';
    if (empty($content)) $errors[] = 'Content is required';
    if (empty($category_id)) $errors[] = 'Category is required';
    
    // Check slug uniqueness
    $existing = dbGetOne("SELECT id FROM news WHERE slug = ? AND id != ?", [$slug, $id]);
    if ($existing) {
        $slug = $slug . '-' . time();
    }
    
    // Handle image upload
    $image = $news['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        // Delete old image
        if ($news['image']) {
            deleteFile(UPLOAD_PATH . $news['image']);
        }
        
        $upload = uploadFile($_FILES['image'], NEWS_PATH);
        if ($upload['success']) {
            $image = 'news/' . $upload['filename'];
        } else {
            $errors[] = 'Image upload failed: ' . $upload['error'];
        }
    }
    
    if (empty($errors)) {
        dbUpdate('news', [
            'title' => $title,
            'slug' => $slug,
            'category_id' => $category_id,
            'content' => $content,
            'excerpt' => $excerpt,
            'author' => $author,
            'image' => $image,
            'status' => $status,
            'featured' => $featured,
            'published_at' => $published_at
        ], 'id = ?', [$id]);
        
        setFlash('success', 'News article updated successfully!');
        header('Location: news.php');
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
        <h2><i class="fas fa-edit"></i> Edit News Article</h2>
        <a href="news.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to News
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
                           placeholder="Enter news title" 
                           value="<?php echo escape($news['title']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="slug">Slug (URL)</label>
                    <input type="text" id="slug" name="slug" 
                           placeholder="auto-generated from title" 
                           value="<?php echo escape($news['slug']); ?>">
                    <small>Leave blank to auto-generate from title</small>
                </div>
                
                <div class="form-group">
                    <label for="content">Content <span class="required">*</span></label>
                    <textarea id="content" name="content" rows="15" required 
                              placeholder="Write your news content here..."><?php echo escape($news['content']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="excerpt">Excerpt (Short Description)</label>
                    <textarea id="excerpt" name="excerpt" rows="3" 
                              placeholder="Brief summary of the article"><?php echo escape($news['excerpt']); ?></textarea>
                </div>
            </div>
            
            <div class="form-sidebar">
                <div class="form-group">
                    <label for="category_id">Category <span class="required">*</span></label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" 
                                <?php echo $news['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo escape($cat['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="author">Author</label>
                    <input type="text" id="author" name="author" 
                           placeholder="Author name" 
                           value="<?php echo escape($news['author']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="draft" <?php echo $news['status'] === 'draft' ? 'selected' : ''; ?>>Draft</option>
                        <option value="published" <?php echo $news['status'] === 'published' ? 'selected' : ''; ?>>Published</option>
                        <option value="archived" <?php echo $news['status'] === 'archived' ? 'selected' : ''; ?>>Archived</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="published_at">Publish Date</label>
                    <input type="datetime-local" id="published_at" name="published_at" 
                           value="<?php echo date('Y-m-d\TH:i', strtotime($news['published_at'])); ?>">
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="featured" <?php echo $news['featured'] ? 'checked' : ''; ?>>
                        Featured Article
                    </label>
                </div>
                
                <div class="form-group">
                    <label for="image">Featured Image</label>
                    <?php if ($news['image']): ?>
                    <div class="current-image">
                        <img src="<?php echo getImage($news['image']); ?>" alt="Current image">
                        <p>Current image</p>
                    </div>
                    <?php endif; ?>
                    <input type="file" id="image" name="image" accept="image/*">
                    <small>Leave empty to keep current image</small>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Update Article
                </button>
            </div>
        </div>
    </form>
</div>

<style>
/* Same styles as news-add.php plus: */
.current-image {
    margin: 8px 0;
    text-align: center;
}

.current-image img {
    max-width: 100%;
    max-height: 150px;
    border-radius: 8px;
    border: 2px solid #e5e7eb;
}

.current-image p {
    margin: 4px 0 0;
    font-size: 0.75rem;
    color: #9ca3af;
}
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