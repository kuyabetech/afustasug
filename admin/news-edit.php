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
        <div class="form-header-left">
            <i class="fas fa-edit"></i>
            <h2>Edit News Article</h2>
        </div>
        <a href="news.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to News
        </a>
    </div>
    
    <?php if ($error): ?>
    <div class="flash-message error">
        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
    </div>
    <?php endif; ?>
    
    <form method="POST" action="" enctype="multipart/form-data" class="admin-form" id="newsForm">
        <div class="form-grid">
            <div class="form-main">
                <!-- Title -->
                <div class="form-group">
                    <label for="title">
                        <i class="fas fa-heading"></i> Title <span class="required">*</span>
                    </label>
                    <input type="text" id="title" name="title" required 
                           placeholder="Enter news title" 
                           value="<?php echo escape($news['title']); ?>"
                           class="form-control">
                </div>
                
                <!-- Slug -->
                <div class="form-group">
                    <label for="slug">
                        <i class="fas fa-link"></i> Slug (URL)
                    </label>
                    <div class="input-with-icon">
                        <span class="input-prefix"><?php echo SITE_URL; ?>news/</span>
                        <input type="text" id="slug" name="slug" 
                               placeholder="auto-generated from title" 
                               value="<?php echo escape($news['slug']); ?>"
                               class="form-control">
                    </div>
                    <small><i class="fas fa-info-circle"></i> Leave blank to auto-generate from title</small>
                </div>
                
                <!-- Content - WYSIWYG Editor -->
                <div class="form-group">
                    <label for="content">
                        <i class="fas fa-file-alt"></i> Content <span class="required">*</span>
                    </label>
                    
                    <!-- Editor Toolbar -->
                    <div class="editor-toolbar" id="editorToolbar">
                        <button type="button" class="toolbar-btn" data-action="bold" title="Bold">
                            <i class="fas fa-bold"></i>
                        </button>
                        <button type="button" class="toolbar-btn" data-action="italic" title="Italic">
                            <i class="fas fa-italic"></i>
                        </button>
                        <button type="button" class="toolbar-btn" data-action="underline" title="Underline">
                            <i class="fas fa-underline"></i>
                        </button>
                        <button type="button" class="toolbar-btn" data-action="strikethrough" title="Strikethrough">
                            <i class="fas fa-strikethrough"></i>
                        </button>
                        <span class="toolbar-divider"></span>
                        <button type="button" class="toolbar-btn" data-action="h1" title="Heading 1">
                            H1
                        </button>
                        <button type="button" class="toolbar-btn" data-action="h2" title="Heading 2">
                            H2
                        </button>
                        <button type="button" class="toolbar-btn" data-action="h3" title="Heading 3">
                            H3
                        </button>
                        <span class="toolbar-divider"></span>
                        <button type="button" class="toolbar-btn" data-action="ul" title="Bullet List">
                            <i class="fas fa-list-ul"></i>
                        </button>
                        <button type="button" class="toolbar-btn" data-action="ol" title="Numbered List">
                            <i class="fas fa-list-ol"></i>
                        </button>
                        <span class="toolbar-divider"></span>
                        <button type="button" class="toolbar-btn" data-action="link" title="Insert Link">
                            <i class="fas fa-link"></i>
                        </button>
                        <button type="button" class="toolbar-btn" data-action="unlink" title="Remove Link">
                            <i class="fas fa-unlink"></i>
                        </button>
                        <span class="toolbar-divider"></span>
                        <button type="button" class="toolbar-btn" data-action="image" title="Insert Image">
                            <i class="fas fa-image"></i>
                        </button>
                        <span class="toolbar-divider"></span>
                        <button type="button" class="toolbar-btn" data-action="blockquote" title="Blockquote">
                            <i class="fas fa-quote-right"></i>
                        </button>
                        <button type="button" class="toolbar-btn" data-action="code" title="Code">
                            <i class="fas fa-code"></i>
                        </button>
                        <span class="toolbar-divider"></span>
                        <button type="button" class="toolbar-btn" data-action="undo" title="Undo">
                            <i class="fas fa-undo"></i>
                        </button>
                        <button type="button" class="toolbar-btn" data-action="redo" title="Redo">
                            <i class="fas fa-redo"></i>
                        </button>
                        <span class="toolbar-divider"></span>
                        <button type="button" class="toolbar-btn" data-action="html" title="Toggle HTML">
                            <i class="fas fa-code"></i> HTML
                        </button>
                        <button type="button" class="toolbar-btn" data-action="preview" title="Preview">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    
                    <!-- Editor Content -->
                    <div class="editor-wrapper">
                        <div class="editor-content" id="editorContent" contenteditable="true">
                            <?php echo $news['content']; ?>
                        </div>
                    </div>
                    
                    <!-- Hidden textarea for form submission -->
                    <textarea id="content" name="content" style="display:none;"><?php echo escape($news['content']); ?></textarea>
                    
                    <small><i class="fas fa-info-circle"></i> Use the toolbar above to format your content</small>
                </div>
                
                <!-- Excerpt -->
                <div class="form-group">
                    <label for="excerpt">
                        <i class="fas fa-quote-right"></i> Excerpt (Short Description)
                    </label>
                    <textarea id="excerpt" name="excerpt" rows="3" 
                              placeholder="Brief summary of the article"
                              class="form-control"><?php echo escape($news['excerpt']); ?></textarea>
                    <small><i class="fas fa-info-circle"></i> This will appear in news listings</small>
                </div>
            </div>
            
            <div class="form-sidebar">
                <!-- Settings Card -->
                <div class="sidebar-card">
                    <h4><i class="fas fa-cog"></i> Settings</h4>
                    
                    <div class="form-group">
                        <label for="category_id">
                            <i class="fas fa-tag"></i> Category <span class="required">*</span>
                        </label>
                        <select id="category_id" name="category_id" required class="form-control">
                            <option value="">— Select Category —</option>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" 
                                    <?php echo $news['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                                <?php echo escape($cat['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="author">
                            <i class="fas fa-user-edit"></i> Author
                        </label>
                        <input type="text" id="author" name="author" 
                               placeholder="Author name" 
                               value="<?php echo escape($news['author']); ?>"
                               class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="status">
                            <i class="fas fa-toggle-on"></i> Status
                        </label>
                        <select id="status" name="status" class="form-control">
                            <option value="draft" <?php echo $news['status'] === 'draft' ? 'selected' : ''; ?>>
                                📄 Draft
                            </option>
                            <option value="published" <?php echo $news['status'] === 'published' ? 'selected' : ''; ?>>
                                ✅ Published
                            </option>
                            <option value="archived" <?php echo $news['status'] === 'archived' ? 'selected' : ''; ?>>
                                📦 Archived
                            </option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="published_at">
                            <i class="fas fa-calendar-plus"></i> Publish Date
                        </label>
                        <input type="datetime-local" id="published_at" name="published_at" 
                               value="<?php echo date('Y-m-d\TH:i', strtotime($news['published_at'])); ?>"
                               class="form-control">
                    </div>
                    
                    <div class="form-group checkbox-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="featured" <?php echo $news['featured'] ? 'checked' : ''; ?>>
                            <span class="checkbox-text">
                                <i class="fas fa-star" style="color: #fbbf24;"></i> Featured Article
                            </span>
                        </label>
                    </div>
                </div>
                
                <!-- Image Card -->
                <div class="sidebar-card">
                    <h4><i class="fas fa-image"></i> Featured Image</h4>
                    
                    <?php if ($news['image']): ?>
                    <div class="current-image">
                        <img src="<?php echo getImage($news['image']); ?>" alt="Current image">
                        <p><i class="fas fa-check-circle" style="color: #059669;"></i> Current image</p>
                    </div>
                    <?php else: ?>
                    <div class="no-image-placeholder">
                        <i class="fas fa-image"></i>
                        <p>No image uploaded</p>
                    </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="image" class="file-upload-label">
                            <i class="fas fa-upload"></i> Upload New Image
                        </label>
                        <input type="file" id="image" name="image" accept="image/*" class="file-input">
                        <div id="imagePreview" class="image-preview"></div>
                        <small><i class="fas fa-info-circle"></i> Leave empty to keep current image</small>
                        <small><i class="fas fa-info-circle"></i> Recommended: 1200x630px</small>
                    </div>
                </div>
                
                <!-- Word Count -->
                <div class="sidebar-card">
                    <h4><i class="fas fa-chart-simple"></i> Statistics</h4>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <span class="stat-value" id="wordCount">0</span>
                            <span class="stat-label">Words</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-value" id="charCount">0</span>
                            <span class="stat-label">Characters</span>
                        </div>
                        <div class="stat-item">
                            <span class="stat-value" id="readTime">0 min</span>
                            <span class="stat-label">Read Time</span>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Update Article
                </button>
            </div>
        </div>
    </form>
</div>

<!-- ============================================= -->
<!-- STYLES                                      -->
<!-- ============================================= -->
<style>
/* =============================================
   EDIT NEWS - WYSIWYG Editor Styles
   ============================================= */

:root {
    --primary: #064e3b;
    --primary-light: #047857;
    --primary-dark: #022c22;
    --primary-gradient: linear-gradient(135deg, #064e3b 0%, #047857 50%, #10b981 100%);
    --secondary: #fbbf24;
    --white: #ffffff;
    --gray-50: #f9fafb;
    --gray-100: #f3f4f6;
    --gray-200: #e5e7eb;
    --gray-300: #d1d5db;
    --gray-400: #9ca3af;
    --gray-500: #6b7280;
    --gray-600: #4b5563;
    --gray-700: #374151;
    --gray-800: #1f2937;
    --gray-900: #111827;
    --shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1);
    --radius: 12px;
}

/* ---------- Container ---------- */
.form-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* ---------- Form Header ---------- */
.form-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 16px;
}

.form-header-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.form-header-left i {
    font-size: 1.75rem;
    color: var(--primary);
    background: rgba(4, 120, 87, 0.1);
    padding: 12px;
    border-radius: 12px;
}

.form-header-left h2 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gray-800);
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: var(--gray-100);
    color: var(--gray-600);
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-back:hover {
    background: var(--gray-200);
    color: var(--gray-800);
    transform: translateX(-4px);
}

/* ---------- Flash Messages ---------- */
.flash-message {
    padding: 16px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 12px;
    border: 1px solid transparent;
}

.flash-message.error {
    background: #fef2f2;
    color: #dc2626;
    border-color: #fecaca;
}

/* ---------- Form Grid ---------- */
.form-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
}

/* ---------- Form Groups ---------- */
.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.form-group label {
    font-weight: 600;
    color: var(--gray-700);
    font-size: 0.875rem;
    display: flex;
    align-items: center;
    gap: 6px;
}

.form-group .required {
    color: #dc2626;
}

.form-group .form-control {
    padding: 12px 16px;
    border: 2px solid var(--gray-200);
    border-radius: 8px;
    font-size: 0.95rem;
    font-family: inherit;
    transition: all 0.3s ease;
    background: var(--white);
    color: var(--gray-800);
    width: 100%;
    box-sizing: border-box;
}

.form-group .form-control:focus {
    outline: none;
    border-color: var(--primary-light);
    box-shadow: 0 0 0 3px rgba(4, 120, 87, 0.1);
}

.form-group textarea.form-control {
    resize: vertical;
    min-height: 100px;
    font-family: inherit;
    line-height: 1.6;
}

.form-group small {
    color: var(--gray-400);
    font-size: 0.75rem;
    display: flex;
    align-items: center;
    gap: 4px;
}

/* ---------- Input with Icon ---------- */
.input-with-icon {
    display: flex;
    align-items: center;
    border: 2px solid var(--gray-200);
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.3s ease;
    background: var(--white);
}

.input-with-icon:focus-within {
    border-color: var(--primary-light);
    box-shadow: 0 0 0 3px rgba(4, 120, 87, 0.1);
}

.input-with-icon .input-prefix {
    padding: 12px 16px;
    background: var(--gray-50);
    color: var(--gray-500);
    font-size: 0.85rem;
    font-weight: 500;
    white-space: nowrap;
    border-right: 1px solid var(--gray-200);
}

.input-with-icon .form-control {
    border: none;
    border-radius: 0;
    padding: 12px 16px;
}

.input-with-icon .form-control:focus {
    box-shadow: none;
}

/* ---------- Editor Toolbar ---------- */
.editor-toolbar {
    display: flex;
    flex-wrap: wrap;
    gap: 2px;
    padding: 8px 12px;
    background: var(--gray-50);
    border: 2px solid var(--gray-200);
    border-bottom: none;
    border-radius: 8px 8px 0 0;
    position: sticky;
    top: 0;
    z-index: 10;
    min-height: 44px;
    align-items: center;
}

.toolbar-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 10px;
    min-width: 32px;
    height: 32px;
    border: 1px solid transparent;
    border-radius: 4px;
    background: transparent;
    color: var(--gray-600);
    cursor: pointer;
    transition: all 0.2s ease;
    font-size: 0.85rem;
    font-weight: 500;
}

.toolbar-btn:hover {
    background: var(--gray-200);
    color: var(--gray-800);
}

.toolbar-btn:active {
    background: var(--gray-300);
}

.toolbar-btn.active {
    background: var(--primary);
    color: var(--white);
}

.toolbar-divider {
    width: 1px;
    height: 24px;
    background: var(--gray-300);
    margin: 0 4px;
}

/* ---------- Editor Content ---------- */
.editor-wrapper {
    border: 2px solid var(--gray-200);
    border-radius: 0 0 8px 8px;
    background: var(--white);
    transition: all 0.3s ease;
}

.editor-wrapper:focus-within {
    border-color: var(--primary-light);
    box-shadow: 0 0 0 3px rgba(4, 120, 87, 0.1);
}

.editor-content {
    min-height: 350px;
    padding: 20px;
    outline: none;
    font-size: 1rem;
    line-height: 1.8;
    color: var(--gray-800);
    font-family: 'Georgia', serif;
}

.editor-content h1 {
    font-size: 2rem;
    font-weight: 700;
    color: var(--gray-900);
    margin: 0.5em 0;
}

.editor-content h2 {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gray-900);
    margin: 0.5em 0;
}

.editor-content h3 {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--gray-900);
    margin: 0.5em 0;
}

.editor-content p {
    margin: 0 0 1em;
}

.editor-content ul,
.editor-content ol {
    padding-left: 2em;
    margin: 0 0 1em;
}

.editor-content li {
    margin-bottom: 0.25em;
}

.editor-content blockquote {
    border-left: 4px solid var(--primary);
    padding: 12px 20px;
    margin: 1em 0;
    background: var(--gray-50);
    border-radius: 0 8px 8px 0;
    font-style: italic;
    color: var(--gray-600);
}

.editor-content img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 1em 0;
    box-shadow: var(--shadow);
}

.editor-content code {
    background: var(--gray-100);
    padding: 2px 6px;
    border-radius: 4px;
    font-family: 'Courier New', monospace;
    font-size: 0.9em;
}

.editor-content pre {
    background: var(--gray-900);
    color: var(--white);
    padding: 16px;
    border-radius: 8px;
    overflow-x: auto;
    font-family: 'Courier New', monospace;
    font-size: 0.9em;
    margin: 1em 0;
}

.editor-content pre code {
    background: transparent;
    padding: 0;
    color: inherit;
}

/* ---------- Sidebar Cards ---------- */
.sidebar-card {
    background: var(--white);
    border-radius: var(--radius);
    padding: 24px;
    box-shadow: var(--shadow);
    border: 1px solid var(--gray-100);
    transition: all 0.3s ease;
}

.sidebar-card:hover {
    box-shadow: var(--shadow-lg);
}

.sidebar-card h4 {
    font-size: 1rem;
    font-weight: 700;
    color: var(--gray-800);
    margin: 0 0 16px;
    padding-bottom: 12px;
    border-bottom: 2px solid var(--gray-100);
    display: flex;
    align-items: center;
    gap: 8px;
}

.sidebar-card h4 i {
    color: var(--primary);
}

/* ---------- Current Image ---------- */
.current-image {
    text-align: center;
    padding: 12px;
    background: var(--gray-50);
    border-radius: 8px;
    margin-bottom: 12px;
    border: 2px dashed var(--gray-200);
}

.current-image img {
    max-width: 100%;
    max-height: 180px;
    border-radius: 8px;
    border: 2px solid var(--gray-200);
    object-fit: cover;
}

.current-image p {
    margin: 8px 0 0;
    font-size: 0.8rem;
    color: var(--gray-500);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

.no-image-placeholder {
    text-align: center;
    padding: 30px 20px;
    background: var(--gray-50);
    border-radius: 8px;
    border: 2px dashed var(--gray-200);
    margin-bottom: 12px;
}

.no-image-placeholder i {
    font-size: 2.5rem;
    color: var(--gray-300);
    margin-bottom: 8px;
}

.no-image-placeholder p {
    color: var(--gray-400);
    font-size: 0.85rem;
    margin: 0;
}

/* ---------- File Upload ---------- */
.file-upload-label {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 16px;
    background: var(--gray-100);
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
    color: var(--gray-700);
    transition: all 0.3s ease;
    width: 100%;
    border: 2px dashed var(--gray-300);
}

.file-upload-label:hover {
    background: var(--gray-200);
    border-color: var(--primary);
}

.file-input {
    display: none;
}

.image-preview {
    margin-top: 12px;
    text-align: center;
}

.image-preview img {
    max-width: 100%;
    max-height: 150px;
    border-radius: 8px;
    border: 2px solid var(--gray-200);
    object-fit: cover;
}

/* ---------- Checkbox ---------- */
.checkbox-group {
    padding: 4px 0;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    font-weight: 500;
    color: var(--gray-700);
    padding: 8px 12px;
    background: var(--gray-50);
    border-radius: 8px;
    transition: all 0.3s ease;
}

.checkbox-label:hover {
    background: var(--gray-100);
}

.checkbox-label input[type="checkbox"] {
    width: 18px;
    height: 18px;
    accent-color: var(--primary-light);
    cursor: pointer;
}

/* ---------- Statistics ---------- */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
}

.stat-item {
    text-align: center;
    padding: 8px;
    background: var(--gray-50);
    border-radius: 8px;
}

.stat-value {
    display: block;
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--primary);
}

.stat-label {
    font-size: 0.7rem;
    color: var(--gray-500);
}

/* ---------- Submit Button ---------- */
.btn-submit {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px 28px;
    background: var(--primary-gradient);
    color: var(--white);
    border: none;
    border-radius: 10px;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    width: 100%;
    font-family: inherit;
    box-shadow: 0 4px 15px rgba(4, 120, 87, 0.3);
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(4, 120, 87, 0.4);
}

.btn-submit:active {
    transform: translateY(0);
}

/* ---------- Select Styling ---------- */
select.form-control {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236b7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    padding-right: 36px;
    cursor: pointer;
}

/* ---------- Responsive ---------- */
@media (max-width: 1024px) {
    .form-grid {
        grid-template-columns: 1.5fr 1fr;
    }
}

@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .form-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .editor-toolbar {
        padding: 4px 8px;
    }
    
    .toolbar-btn {
        padding: 4px 6px;
        min-width: 28px;
        height: 28px;
        font-size: 0.75rem;
    }
    
    .stats-grid {
        grid-template-columns: repeat(3, 1fr);
    }
    
    .input-with-icon {
        flex-direction: column;
        align-items: stretch;
    }
    
    .input-with-icon .input-prefix {
        border-right: none;
        border-bottom: 1px solid var(--gray-200);
        padding: 8px 12px;
        font-size: 0.75rem;
    }
}

@media (max-width: 480px) {
    .form-header-left i {
        font-size: 1.25rem;
        padding: 8px;
    }
    
    .form-header-left h2 {
        font-size: 1rem;
    }
    
    .btn-back {
        font-size: 0.85rem;
        padding: 8px 16px;
    }
    
    .toolbar-divider {
        display: none;
    }
    
    .editor-content {
        min-height: 200px;
        padding: 12px;
    }
    
    .stats-grid {
        grid-template-columns: 1fr 1fr;
    }
}
</style>

<!-- ============================================= -->
<!-- JAVASCRIPT - WYSIWYG Editor                 -->
<!-- ============================================= -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ---------- Editor Elements ----------
    const editor = document.getElementById('editorContent');
    const contentHidden = document.getElementById('content');
    const toolbar = document.getElementById('editorToolbar');
    const form = document.getElementById('newsForm');
    
    // ---------- Word Count Elements ----------
    const wordCountEl = document.getElementById('wordCount');
    const charCountEl = document.getElementById('charCount');
    const readTimeEl = document.getElementById('readTime');
    
    // ---------- Image Preview ----------
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('imagePreview');

    // ---------- Editor State ----------
    let editorHistory = [];
    let historyIndex = -1;
    let isHtmlMode = false;
    let isPreviewMode = false;
    let savedSelection = null;

    // ---------- Initialize ----------
    function initEditor() {
        // Save initial state
        saveHistory();
        updateStats();
        syncContent();
        
        // Set up event listeners
        editor.addEventListener('input', function() {
            saveHistory();
            updateStats();
            syncContent();
        });
        
        editor.addEventListener('keydown', function(e) {
            // Tab key for indentation
            if (e.key === 'Tab') {
                e.preventDefault();
                document.execCommand('insertHTML', false, '&nbsp;&nbsp;&nbsp;&nbsp;');
            }
        });
        
        // Set up toolbar buttons
        document.querySelectorAll('.toolbar-btn').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const action = this.dataset.action;
                handleToolbarAction(action);
            });
        });
    }

    // ---------- Handle Toolbar Actions ----------
    function handleToolbarAction(action) {
        // Restore selection
        if (savedSelection) {
            restoreSelection();
        }
        
        switch(action) {
            case 'bold':
                document.execCommand('bold', false, null);
                break;
            case 'italic':
                document.execCommand('italic', false, null);
                break;
            case 'underline':
                document.execCommand('underline', false, null);
                break;
            case 'strikethrough':
                document.execCommand('strikeThrough', false, null);
                break;
            case 'h1':
                document.execCommand('formatBlock', false, '<h1>');
                break;
            case 'h2':
                document.execCommand('formatBlock', false, '<h2>');
                break;
            case 'h3':
                document.execCommand('formatBlock', false, '<h3>');
                break;
            case 'ul':
                document.execCommand('insertUnorderedList', false, null);
                break;
            case 'ol':
                document.execCommand('insertOrderedList', false, null);
                break;
            case 'blockquote':
                document.execCommand('formatBlock', false, '<blockquote>');
                break;
            case 'code':
                document.execCommand('formatBlock', false, '<pre><code>');
                break;
            case 'link':
                insertLink();
                break;
            case 'unlink':
                document.execCommand('unlink', false, null);
                break;
            case 'image':
                insertImage();
                break;
            case 'undo':
                undo();
                break;
            case 'redo':
                redo();
                break;
            case 'html':
                toggleHtmlMode();
                break;
            case 'preview':
                togglePreview();
                break;
        }
        
        // Save state after action
        saveHistory();
        updateStats();
        syncContent();
        editor.focus();
    }

    // ---------- Insert Link ----------
    function insertLink() {
        const url = prompt('Enter the URL:', 'https://');
        if (url && url !== 'https://') {
            const selection = window.getSelection();
            if (selection.rangeCount > 0) {
                const range = selection.getRangeAt(0);
                if (range.collapsed) {
                    document.execCommand('insertHTML', false, 
                        `<a href="${url}" target="_blank">${url}</a>`);
                } else {
                    document.execCommand('createLink', false, url);
                }
            }
        }
    }

    // ---------- Insert Image ----------
    function insertImage() {
        const url = prompt('Enter image URL:', 'https://');
        if (url && url !== 'https://') {
            document.execCommand('insertHTML', false, 
                `<img src="${url}" alt="Image" style="max-width:100%;height:auto;border-radius:8px;">`);
        }
    }

    // ---------- Undo/Redo ----------
    function saveHistory() {
        const content = editor.innerHTML;
        if (historyIndex < editorHistory.length - 1) {
            editorHistory = editorHistory.slice(0, historyIndex + 1);
        }
        editorHistory.push(content);
        historyIndex = editorHistory.length - 1;
        
        if (editorHistory.length > 50) {
            editorHistory.shift();
            historyIndex--;
        }
    }

    function undo() {
        if (historyIndex > 0) {
            historyIndex--;
            editor.innerHTML = editorHistory[historyIndex];
            updateStats();
            syncContent();
        }
    }

    function redo() {
        if (historyIndex < editorHistory.length - 1) {
            historyIndex++;
            editor.innerHTML = editorHistory[historyIndex];
            updateStats();
            syncContent();
        }
    }

    // ---------- HTML Mode Toggle ----------
    function toggleHtmlMode() {
        isHtmlMode = !isHtmlMode;
        const btn = document.querySelector('[data-action="html"]');
        
        if (isHtmlMode) {
            const html = editor.innerHTML;
            editor.contentEditable = false;
            editor.innerHTML = `<pre style="white-space:pre-wrap;font-family:monospace;font-size:0.9rem;color:#374151;">${escapeHtml(html)}</pre>`;
            btn.classList.add('active');
        } else {
            const content = editor.textContent;
            editor.contentEditable = true;
            editor.innerHTML = content;
            btn.classList.remove('active');
        }
        updateStats();
    }

    // ---------- Preview Mode Toggle ----------
    function togglePreview() {
        isPreviewMode = !isPreviewMode;
        const btn = document.querySelector('[data-action="preview"]');
        
        if (isPreviewMode) {
            const content = editor.innerHTML;
            const previewContainer = document.createElement('div');
            previewContainer.className = 'editor-preview';
            previewContainer.style.cssText = `
                position: absolute;
                inset: 0;
                background: white;
                padding: 20px;
                overflow-y: auto;
                z-index: 5;
                font-family: 'Georgia', serif;
                line-height: 1.8;
                color: #1f2937;
            `;
            previewContainer.innerHTML = content;
            editor.style.position = 'relative';
            editor.appendChild(previewContainer);
            btn.classList.add('active');
        } else {
            const preview = editor.querySelector('.editor-preview');
            if (preview) {
                preview.remove();
            }
            btn.classList.remove('active');
        }
    }

    // ---------- Utility Functions ----------
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function syncContent() {
        contentHidden.value = editor.innerHTML;
    }

    function updateStats() {
        const text = editor.textContent || '';
        const words = text.trim() ? text.trim().split(/\s+/).length : 0;
        const chars = text.length;
        const readTime = Math.max(1, Math.ceil(words / 200));
        
        wordCountEl.textContent = words;
        charCountEl.textContent = chars;
        readTimeEl.textContent = readTime + ' min';
    }

    // ---------- Selection Management ----------
    function saveSelection() {
        const sel = window.getSelection();
        if (sel.rangeCount > 0) {
            savedSelection = sel.getRangeAt(0).cloneRange();
        }
    }

    function restoreSelection() {
        if (savedSelection) {
            const sel = window.getSelection();
            sel.removeAllRanges();
            sel.addRange(savedSelection);
        }
    }

    // ---------- Image Upload Preview ----------
    if (imageInput) {
        imageInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    }

    // ---------- Slug Auto-Generation ----------
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');
    const originalSlug = slugInput.value;
    
    if (titleInput && slugInput) {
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
    }

    // ---------- Form Submit ----------
    if (form) {
        form.addEventListener('submit', function(e) {
            syncContent();
            if (!contentHidden.value || contentHidden.value === '<p>Start writing your article here...</p>') {
                e.preventDefault();
                alert('Please add some content to your article.');
                return false;
            }
        });
    }

    // ---------- Keyboard Shortcuts ----------
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'b') {
            e.preventDefault();
            handleToolbarAction('bold');
        }
        if ((e.ctrlKey || e.metaKey) && e.key === 'i') {
            e.preventDefault();
            handleToolbarAction('italic');
        }
        if ((e.ctrlKey || e.metaKey) && e.key === 'u') {
            e.preventDefault();
            handleToolbarAction('underline');
        }
        if ((e.ctrlKey || e.metaKey) && e.key === 'z') {
            e.preventDefault();
            undo();
        }
        if ((e.ctrlKey || e.metaKey) && e.shiftKey && e.key === 'Z') {
            e.preventDefault();
            redo();
        }
    });

    // ---------- Auto-save (every 30 seconds) ----------
    setInterval(function() {
        syncContent();
        console.log('📝 Auto-saved draft');
    }, 30000);

    // ---------- Auto-dismiss flash messages ----------
    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(function(msg) {
        setTimeout(function() {
            msg.style.opacity = '0';
            msg.style.transform = 'translateY(-10px)';
            msg.style.transition = 'all 0.5s ease';
            setTimeout(function() {
                msg.style.display = 'none';
            }, 500);
        }, 5000);
    });

    // ---------- Initialize ----------
    initEditor();
    console.log('✅ WYSIWYG Editor initialized successfully!');
});
</script>

<?php include 'includes/footer.php'; ?>