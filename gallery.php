<?php
// =====================================================
// AFUSTA SUG PORTAL - Gallery Page
// =====================================================

require_once 'config/config.php';

$pageTitle = 'Gallery';

// Get categories
$categories = dbGetAll("SELECT * FROM gallery_categories WHERE status = 'active' ORDER BY name");

// Get gallery items
$category = isset($_GET['category']) ? (int)$_GET['category'] : null;

$where = "g.status = 'active'"; // Specify table for status column
$params = [];

if ($category) {
    $where .= " AND g.category_id = ?";
    $params[] = $category;
}

$gallery = dbGetAll(
    "SELECT g.*, c.name as category_name 
     FROM gallery g 
     LEFT JOIN gallery_categories c ON g.category_id = c.id 
     WHERE {$where} 
     ORDER BY g.created_at DESC",
    $params
);

include 'includes/header.php';
// include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">Photo Gallery</h1>
        <p class="page-subtitle">Capturing moments from campus life and SUG activities</p>
        <?php getBreadcrumb(); ?>
    </div>
</section>

<!-- Gallery Section -->
<section class="gallery-section">
    <div class="container">
        <!-- Categories Filter -->
        <div class="filter-container">
            <a href="gallery.php" class="filter-btn <?php echo !$category ? 'active' : ''; ?>">
                All
            </a>
            <?php foreach ($categories as $cat): ?>
            <a href="gallery.php?category=<?php echo $cat['id']; ?>" 
               class="filter-btn <?php echo $category == $cat['id'] ? 'active' : ''; ?>">
                <?php echo escape($cat['name']); ?>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Gallery Grid -->
        <?php if (!empty($gallery)): ?>
        <div class="gallery-grid" id="galleryGrid">
            <?php foreach ($gallery as $index => $item): ?>
            <div class="gallery-item" 
                 data-category="<?php echo $item['category_id']; ?>"
                 data-index="<?php echo $index; ?>"
                 onclick="openLightbox('<?php echo getImage($item['image']); ?>', '<?php echo escape($item['title']); ?>')">
                <img src="<?php echo getImage($item['image']); ?>" 
                     alt="<?php echo escape($item['title']); ?>" 
                     loading="lazy">
                <?php if ($item['title']): ?>
                <div class="gallery-overlay">
                    <p><?php echo escape($item['title']); ?></p>
                </div>
                <?php endif; ?>
                <?php if ($item['category_name']): ?>
                <span class="gallery-badge"><?php echo escape($item['category_name']); ?></span>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-images"></i>
            <p>No gallery items found.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" class="lightbox" onclick="closeLightbox()">
    <div class="lightbox-content" onclick="event.stopPropagation()">
        <button class="lightbox-close" onclick="closeLightbox()" aria-label="Close lightbox">
            <i class="fas fa-times"></i>
        </button>
        <img id="lightbox-img" src="" alt="" class="lightbox-image">
        <p id="lightbox-caption" class="lightbox-caption"></p>
    </div>
</div>

<!-- ============================================= -->
<!-- STYLES                                      -->
<!-- ============================================= -->
<style>
/* =============================================
   GALLERY PAGE - Pure CSS
   ============================================= */

/* ---------- Page Header ---------- */
.page-header {
    background: linear-gradient(135deg, #064e3b 0%, #047857 50%, #10b981 100%);
    padding: 80px 0 60px;
    color: #ffffff;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.page-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 600px;
    height: 600px;
    background: rgba(255, 255, 255, 0.03);
    border-radius: 50%;
}

.page-header::after {
    content: '';
    position: absolute;
    bottom: -40%;
    left: -10%;
    width: 400px;
    height: 400px;
    background: rgba(255, 255, 255, 0.02);
    border-radius: 50%;
}

.page-title {
    font-size: 3rem;
    font-weight: 800;
    margin-bottom: 12px;
    position: relative;
    z-index: 1;
}

.page-subtitle {
    font-size: 1.25rem;
    color: rgba(255, 255, 255, 0.85);
    max-width: 700px;
    margin: 0 auto 20px;
    position: relative;
    z-index: 1;
}

.breadcrumb {
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.6);
    position: relative;
    z-index: 1;
}

.breadcrumb a {
    color: #fbbf24;
    text-decoration: none;
    transition: color 0.3s ease;
}

.breadcrumb a:hover {
    color: #fcd34d;
}

.breadcrumb span {
    color: rgba(255, 255, 255, 0.7);
}

@media (max-width: 768px) {
    .page-header {
        padding: 60px 0 40px;
    }
    .page-title {
        font-size: 2.25rem;
    }
    .page-subtitle {
        font-size: 1rem;
    }
}

/* ---------- Gallery Section ---------- */
.gallery-section {
    padding: 60px 0;
    background: #f9fafb;
}

/* ---------- Filter Container ---------- */
.filter-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
    margin-bottom: 40px;
}

.filter-btn {
    padding: 8px 20px;
    border-radius: 50px;
    background: #ffffff;
    color: #4b5563;
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
}

.filter-btn:hover {
    background: #f3f4f6;
    transform: translateY(-2px);
}

.filter-btn.active {
    background: #064e3b;
    color: #ffffff;
    border-color: #064e3b;
}

.filter-btn.active:hover {
    background: #047857;
}

@media (max-width: 640px) {
    .filter-container {
        gap: 6px;
    }
    .filter-btn {
        padding: 6px 14px;
        font-size: 0.75rem;
    }
}

/* ---------- Gallery Grid ---------- */
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}

.gallery-item {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    cursor: pointer;
    aspect-ratio: 1;
    background: #e5e7eb;
    transition: all 0.3s ease;
}

.gallery-item:hover {
    transform: scale(1.02);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    z-index: 2;
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.gallery-item:hover img {
    transform: scale(1.08);
}

.gallery-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(6, 78, 59, 0.85) 0%, rgba(6, 78, 59, 0.2) 60%, transparent 100%);
    display: flex;
    align-items: flex-end;
    padding: 20px;
    opacity: 0;
    transition: all 0.4s ease;
}

.gallery-item:hover .gallery-overlay {
    opacity: 1;
}

.gallery-overlay p {
    color: #ffffff;
    font-weight: 600;
    font-size: 0.95rem;
    margin: 0;
    transform: translateY(10px);
    transition: transform 0.4s ease;
}

.gallery-item:hover .gallery-overlay p {
    transform: translateY(0);
}

.gallery-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(4px);
    color: #ffffff;
    font-size: 0.65rem;
    font-weight: 600;
    padding: 4px 12px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Gallery Grid Responsive */
@media (max-width: 1024px) {
    .gallery-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }
}

@media (max-width: 768px) {
    .gallery-section {
        padding: 40px 0;
    }
    .gallery-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
}

@media (max-width: 480px) {
    .gallery-grid {
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    .gallery-overlay p {
        font-size: 0.8rem;
    }
    .gallery-badge {
        font-size: 0.55rem;
        padding: 3px 8px;
        top: 8px;
        right: 8px;
    }
}

/* ---------- Lightbox ---------- */
.lightbox {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.92);
    backdrop-filter: blur(8px);
    z-index: 99999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.lightbox.active {
    display: flex;
    opacity: 1;
}

.lightbox-content {
    position: relative;
    max-width: 90vw;
    max-height: 90vh;
    animation: lightboxIn 0.3s ease;
}

@keyframes lightboxIn {
    from {
        transform: scale(0.9);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

.lightbox-close {
    position: absolute;
    top: -48px;
    right: 0;
    background: none;
    border: none;
    color: #ffffff;
    font-size: 1.75rem;
    cursor: pointer;
    transition: all 0.3s ease;
    padding: 4px 8px;
}

.lightbox-close:hover {
    color: #fbbf24;
    transform: rotate(90deg);
}

.lightbox-image {
    max-width: 100%;
    max-height: 80vh;
    border-radius: 12px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
    display: block;
}

.lightbox-caption {
    color: rgba(255, 255, 255, 0.8);
    text-align: center;
    margin-top: 16px;
    font-size: 1.1rem;
    font-weight: 400;
}

@media (max-width: 640px) {
    .lightbox-content {
        max-width: 95vw;
    }
    .lightbox-image {
        max-height: 70vh;
    }
    .lightbox-close {
        top: -40px;
        font-size: 1.5rem;
    }
    .lightbox-caption {
        font-size: 0.9rem;
    }
}

/* ---------- Empty State ---------- */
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
</style>

<!-- ============================================= -->
<!-- JAVASCRIPT - Pure Vanilla JS                -->
<!-- ============================================= -->
<script>
// =============================================
// GALLERY PAGE JAVASCRIPT - Pure Vanilla JS
// =============================================

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ---------- LIGHTBOX ----------
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');

    // Open lightbox function (global)
    window.openLightbox = function(src, caption) {
        lightboxImg.src = src;
        lightboxCaption.textContent = caption || '';
        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden';
    };

    // Close lightbox function (global)
    window.closeLightbox = function() {
        lightbox.classList.remove('active');
        document.body.style.overflow = '';
    };

    // ---------- KEYBOARD SHORTCUTS ----------
    document.addEventListener('keydown', function(e) {
        // Escape key closes lightbox
        if (e.key === 'Escape') {
            closeLightbox();
        }
        
        // Left/Right arrow keys for navigation (if implemented)
        if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
            // Future: Navigate between images
        }
    });

    // ---------- GALLERY ITEM ANIMATION ----------
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    if ('IntersectionObserver' in window && galleryItems.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    const item = entry.target;
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'translateY(0)';
                    }, index * 60);
                    observer.unobserve(item);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        galleryItems.forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
            observer.observe(item);
        });
    } else {
        galleryItems.forEach(item => {
            item.style.opacity = '1';
            item.style.transform = 'translateY(0)';
        });
    }

    // ---------- FILTER BUTTON ANIMATION ----------
    const filterBtns = document.querySelectorAll('.filter-btn');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            // Remove active class from all
            filterBtns.forEach(b => b.classList.remove('active'));
            // Add active class to clicked
            this.classList.add('active');
        });
    });

    // ---------- IMAGE LAZY LOADING ----------
    if ('IntersectionObserver' in window) {
        const images = document.querySelectorAll('.gallery-item img');
        
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                    }
                    imageObserver.unobserve(img);
                }
            });
        }, {
            rootMargin: '50px'
        });

        images.forEach(img => {
            // Store original src as data-src and clear src if needed
            if (img.src && !img.src.includes('data:image') && !img.src.includes('base64')) {
                img.dataset.src = img.src;
                img.src = 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1 1"%3E%3C/svg%3E';
                imageObserver.observe(img);
            }
        });
    }

    // ---------- SMOOTH SCROLL ----------
    document.querySelectorAll('a[href^="#"]:not([href="#"])').forEach(function(anchor) {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            const target = document.querySelector(targetId);
            
            if (target) {
                e.preventDefault();
                const headerHeight = document.querySelector('.navbar')?.offsetHeight || 0;
                const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight - 20;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // ---------- PREVENT LIGHTBOX CLOSE ON IMAGE CLICK ----------
    const lightboxContent = document.querySelector('.lightbox-content');
    if (lightboxContent) {
        lightboxContent.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    }

    console.log('✅ Gallery page loaded successfully!');
});
</script>

<?php include 'includes/footer.php'; ?>