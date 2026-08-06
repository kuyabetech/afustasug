<?php
// =====================================================
// AFUSTA SUG PORTAL - News Details
// =====================================================

require_once 'config/config.php';

$slug = isset($_GET['slug']) ? sanitize($_GET['slug']) : null;

if (!$slug) {
    header('Location: news.php');
    exit;
}

// Get news article
$news = dbGetOne(
    "SELECT n.*, c.name as category_name, c.slug as category_slug 
     FROM news n 
     LEFT JOIN news_categories c ON n.category_id = c.id 
     WHERE n.slug = ? AND n.status = 'published'",
    [$slug]
);

if (!$news) {
    header('Location: news.php');
    exit;
}

// Update views
dbUpdate('news', ['views' => $news['views'] + 1], 'id = ?', [$news['id']]);

$pageTitle = $news['title'];

// Get related news
$related = dbGetAll(
    "SELECT * FROM news 
     WHERE status = 'published' 
     AND id != ? 
     AND (category_id = ? OR 1=1)
     ORDER BY published_at DESC 
     LIMIT 4",
    [$news['id'], $news['category_id']]
);

include 'includes/header.php';
// include 'includes/navbar.php';
?>

<!-- Article Section -->
<section class="article-section">
    <div class="container">
        <div class="article-wrapper">
            <!-- Breadcrumb -->
            <nav class="breadcrumb-nav">
                <a href="news.php" class="breadcrumb-link">News</a>
                <span class="breadcrumb-separator">/</span>
                <span class="breadcrumb-current"><?php echo escape($news['category_name']); ?></span>
            </nav>

            <!-- Header -->
            <div class="article-header">
                <h1 class="article-title"><?php echo escape($news['title']); ?></h1>
                <div class="article-meta">
                    <span><i class="far fa-calendar-alt"></i> <?php echo formatDate($news['published_at']); ?></span>
                    <span><i class="far fa-user"></i> <?php echo escape($news['author'] ?? 'SUG'); ?></span>
                    <span><i class="far fa-eye"></i> <?php echo $news['views']; ?> views</span>
                    <span class="article-category-badge"><?php echo escape($news['category_name']); ?></span>
                </div>
            </div>

            <!-- Featured Image -->
            <?php if ($news['image']): ?>
            <div class="article-image-wrapper">
                <img src="<?php echo getImage($news['image']); ?>" 
                     alt="<?php echo escape($news['title']); ?>" 
                     class="article-featured-image">
            </div>
            <?php endif; ?>

            <!-- Content -->
            <div class="article-content">
                <?php echo $news['content']; ?>
            </div>

            <!-- Share -->
            <div class="article-share">
                <p class="share-label">Share this article:</p>
                <div class="share-buttons">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(SITE_URL . 'news-details.php?slug=' . $news['slug']); ?>" 
                       target="_blank" class="share-btn facebook" aria-label="Share on Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(SITE_URL . 'news-details.php?slug=' . $news['slug']); ?>&text=<?php echo urlencode($news['title']); ?>" 
                       target="_blank" class="share-btn twitter" aria-label="Share on Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://wa.me/?text=<?php echo urlencode($news['title'] . ' - ' . SITE_URL . 'news-details.php?slug=' . $news['slug']); ?>" 
                       target="_blank" class="share-btn whatsapp" aria-label="Share on WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="mailto:?subject=<?php echo urlencode($news['title']); ?>&body=<?php echo urlencode(SITE_URL . 'news-details.php?slug=' . $news['slug']); ?>" 
                       class="share-btn email" aria-label="Share via Email">
                        <i class="fas fa-envelope"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related News -->
<?php if (!empty($related)): ?>
<section class="related-section">
    <div class="container">
        <h2 class="related-title">Related News</h2>
        <div class="related-grid">
            <?php foreach ($related as $item): ?>
            <div class="related-card">
                <?php if ($item['image']): ?>
                <div class="related-image">
                    <img src="<?php echo getImage($item['image']); ?>" 
                         alt="<?php echo escape($item['title']); ?>">
                </div>
                <?php endif; ?>
                <div class="related-body">
                    <h3 class="related-article-title">
                        <a href="news-details.php?slug=<?php echo $item['slug']; ?>">
                            <?php echo escape(truncateText($item['title'], 50)); ?>
                        </a>
                    </h3>
                    <p class="related-date"><?php echo formatDate($item['published_at']); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================= -->
<!-- STYLES                                      -->
<!-- ============================================= -->
<style>
/* =============================================
   NEWS DETAILS PAGE - Pure CSS
   ============================================= */

/* ---------- Article Section ---------- */
.article-section {
    padding: 50px 0 60px;
    background: #ffffff;
}

.article-wrapper {
    max-width: 900px;
    margin: 0 auto;
}

/* ---------- Breadcrumb ---------- */
.breadcrumb-nav {
    font-size: 0.9rem;
    color: #9ca3af;
    margin-bottom: 24px;
}

.breadcrumb-link {
    color: #064e3b;
    text-decoration: none;
    transition: color 0.3s ease;
}

.breadcrumb-link:hover {
    color: #f59e0b;
}

.breadcrumb-separator {
    margin: 0 8px;
}

.breadcrumb-current {
    color: #6b7280;
}

/* ---------- Article Header ---------- */
.article-header {
    margin-bottom: 32px;
}

.article-title {
    font-size: 2.5rem;
    font-weight: 800;
    color: #064e3b;
    margin: 0 0 16px;
    line-height: 1.2;
}

.article-meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 16px;
    font-size: 0.9rem;
    color: #6b7280;
}

.article-meta span {
    display: flex;
    align-items: center;
    gap: 6px;
}

.article-meta i {
    color: #fbbf24;
}

.article-category-badge {
    display: inline-block;
    background: rgba(251, 191, 36, 0.15);
    color: #f59e0b;
    font-size: 0.7rem;
    font-weight: 700;
    padding: 3px 12px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

@media (max-width: 768px) {
    .article-title {
        font-size: 1.75rem;
    }
    .article-meta {
        gap: 10px;
        font-size: 0.8rem;
    }
}

/* ---------- Featured Image ---------- */
.article-image-wrapper {
    margin-bottom: 32px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
}

.article-featured-image {
    width: 100%;
    max-height: 500px;
    object-fit: cover;
    display: block;
}

/* ---------- Article Content ---------- */
.article-content {
    font-size: 1.05rem;
    line-height: 1.8;
    color: #374151;
}

.article-content p {
    margin-bottom: 20px;
}

.article-content h2,
.article-content h3,
.article-content h4 {
    color: #064e3b;
    margin-top: 32px;
    margin-bottom: 16px;
}

.article-content h2 {
    font-size: 1.75rem;
    font-weight: 700;
}

.article-content h3 {
    font-size: 1.4rem;
    font-weight: 700;
}

.article-content ul,
.article-content ol {
    padding-left: 28px;
    margin-bottom: 20px;
}

.article-content li {
    margin-bottom: 8px;
}

.article-content blockquote {
    border-left: 4px solid #fbbf24;
    padding: 16px 24px;
    margin: 24px 0;
    background: #f9fafb;
    border-radius: 0 8px 8px 0;
    font-style: italic;
    color: #4b5563;
}

.article-content img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 20px 0;
}

.article-content table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
}

.article-content table th,
.article-content table td {
    padding: 10px 14px;
    border: 1px solid #e5e7eb;
    text-align: left;
}

.article-content table th {
    background: #f3f4f6;
    font-weight: 600;
}

@media (max-width: 768px) {
    .article-content {
        font-size: 0.95rem;
    }
    .article-content h2 {
        font-size: 1.5rem;
    }
    .article-content h3 {
        font-size: 1.25rem;
    }
}

/* ---------- Share Section ---------- */
.article-share {
    border-top: 1px solid #e5e7eb;
    margin-top: 40px;
    padding-top: 32px;
}

.share-label {
    font-size: 0.9rem;
    color: #6b7280;
    margin: 0 0 12px;
}

.share-buttons {
    display: flex;
    gap: 10px;
}

.share-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    color: #ffffff;
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 1rem;
}

.share-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

.share-btn.facebook {
    background: #1877f2;
}

.share-btn.facebook:hover {
    background: #166fe5;
}

.share-btn.twitter {
    background: #1da1f2;
}

.share-btn.twitter:hover {
    background: #1a8cd8;
}

.share-btn.whatsapp {
    background: #25d366;
}

.share-btn.whatsapp:hover {
    background: #20bd5a;
}

.share-btn.email {
    background: #6b7280;
}

.share-btn.email:hover {
    background: #4b5563;
}

/* ---------- Related Section ---------- */
.related-section {
    padding: 50px 0 60px;
    background: #f9fafb;
}

.related-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: #064e3b;
    text-align: center;
    margin: 0 0 36px;
    padding-bottom: 12px;
    position: relative;
}

.related-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: #fbbf24;
    border-radius: 3px;
}

.related-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
}

.related-card {
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    transition: all 0.3s ease;
}

.related-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
}

.related-image {
    height: 160px;
    overflow: hidden;
}

.related-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.related-card:hover .related-image img {
    transform: scale(1.05);
}

.related-body {
    padding: 16px 18px 18px;
}

.related-article-title {
    font-size: 0.95rem;
    font-weight: 700;
    color: #064e3b;
    margin: 0 0 6px;
    line-height: 1.3;
}

.related-article-title a {
    color: inherit;
    text-decoration: none;
    transition: color 0.3s ease;
}

.related-article-title a:hover {
    color: #f59e0b;
}

.related-date {
    font-size: 0.8rem;
    color: #9ca3af;
    margin: 0;
}

@media (max-width: 1024px) {
    .related-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 640px) {
    .related-section {
        padding: 30px 0 40px;
    }
    .related-grid {
        grid-template-columns: 1fr;
        max-width: 400px;
        margin: 0 auto;
    }
    .related-title {
        font-size: 1.5rem;
    }
}
</style>

<!-- ============================================= -->
<!-- JAVASCRIPT - Pure Vanilla JS                -->
<!-- ============================================= -->
<script>
// =============================================
// NEWS DETAILS JAVASCRIPT - Pure Vanilla JS
// =============================================

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ---------- ANIMATE ARTICLE CONTENT ----------
    const articleContent = document.querySelector('.article-content');
    const articleImage = document.querySelector('.article-featured-image');
    const articleHeader = document.querySelector('.article-header');
    
    if (articleHeader) {
        articleHeader.style.opacity = '0';
        articleHeader.style.transform = 'translateY(20px)';
        articleHeader.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
        
        setTimeout(() => {
            articleHeader.style.opacity = '1';
            articleHeader.style.transform = 'translateY(0)';
        }, 100);
    }
    
    if (articleImage) {
        articleImage.style.opacity = '0';
        articleImage.style.transform = 'scale(0.98)';
        articleImage.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
        
        setTimeout(() => {
            articleImage.style.opacity = '1';
            articleImage.style.transform = 'scale(1)';
        }, 300);
    }
    
    if (articleContent) {
        articleContent.style.opacity = '0';
        articleContent.style.transform = 'translateY(20px)';
        articleContent.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
        
        setTimeout(() => {
            articleContent.style.opacity = '1';
            articleContent.style.transform = 'translateY(0)';
        }, 500);
    }

    // ---------- ANIMATE RELATED CARDS ----------
    const relatedCards = document.querySelectorAll('.related-card');
    
    if ('IntersectionObserver' in window && relatedCards.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    const card = entry.target;
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, index * 100);
                    observer.unobserve(card);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        relatedCards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
            observer.observe(card);
        });
    } else {
        relatedCards.forEach(card => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        });
    }

    // ---------- SHARE BUTTONS TRACKING ----------
    const shareBtns = document.querySelectorAll('.share-btn');
    
    shareBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            const platform = this.classList.contains('facebook') ? 'Facebook' :
                            this.classList.contains('twitter') ? 'Twitter' :
                            this.classList.contains('whatsapp') ? 'WhatsApp' :
                            this.classList.contains('email') ? 'Email' : 'Unknown';
            
            console.log(`📤 Shared on ${platform}: ${document.title}`);
            // You can add analytics tracking here
        });
    });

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

    // ---------- IMAGE LAZY LOADING ----------
    if ('IntersectionObserver' in window) {
        const images = document.querySelectorAll('.related-image img, .article-featured-image');
        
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
            if (img.src && !img.src.includes('data:image') && !img.src.includes('base64')) {
                img.dataset.src = img.src;
                img.src = 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1 1"%3E%3C/svg%3E';
                imageObserver.observe(img);
            }
        });
    }

    // ---------- READING PROGRESS ----------
    const articleElement = document.querySelector('.article-content');
    
    if (articleElement) {
        window.addEventListener('scroll', function() {
            const scrollTop = window.pageYOffset;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const scrollPercent = (scrollTop / docHeight) * 100;
            
            // Update progress bar if it exists
            const progressBar = document.getElementById('reading-progress');
            if (progressBar) {
                progressBar.style.width = Math.min(scrollPercent, 100) + '%';
            }
        });
    }

    console.log('✅ News details page loaded successfully!');
});
</script>

<?php include 'includes/footer.php'; ?>