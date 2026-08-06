<?php
// =====================================================
// AFUSTA SUG PORTAL - News Page
// =====================================================

require_once 'config/config.php';

$pageTitle = 'News';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 9;
$offset = ($page - 1) * $perPage;

// Category filter
$category = isset($_GET['category']) ? sanitize($_GET['category']) : null;
$categoryId = null;

if ($category) {
    $cat = dbGetOne("SELECT id FROM news_categories WHERE slug = ?", [$category]);
    if ($cat) {
        $categoryId = $cat['id'];
    }
}

// Build query
$where = "n.status = 'published'";
$params = [];

if ($categoryId) {
    $where .= " AND n.category_id = ?";
    $params[] = $categoryId;
}

// Get total count
$countSql = "SELECT COUNT(*) as total FROM news n WHERE {$where}";
$total = dbGetOne($countSql, $params);
$totalItems = $total['total'] ?? 0;
$totalPages = ceil($totalItems / $perPage);

// Get news
$sql = "SELECT n.*, c.name as category_name, c.slug as category_slug 
        FROM news n 
        LEFT JOIN news_categories c ON n.category_id = c.id 
        WHERE {$where} 
        ORDER BY n.published_at DESC 
        LIMIT ? OFFSET ?";

$params[] = $perPage;
$params[] = $offset;

$news = dbGetAll($sql, $params);

// Get categories for filter
$categories = dbGetAll("SELECT * FROM news_categories WHERE status = 'active' ORDER BY name");

// Get featured news
$featured = dbGetAll(
    "SELECT n.*, c.name as category_name 
     FROM news n 
     LEFT JOIN news_categories c ON n.category_id = c.id 
     WHERE n.status = 'published' AND n.featured = 1 
     ORDER BY n.published_at DESC 
     LIMIT 3"
);

include 'includes/header.php';
// include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">News & Announcements</h1>
        <p class="page-subtitle">Stay informed with the latest updates from the Student Union Government</p>
        <?php getBreadcrumb(); ?>
    </div>
</section>

<!-- Featured News -->
<?php if (!empty($featured)): ?>
<section class="featured-section">
    <div class="container">
        <h2 class="section-heading">Featured News</h2>
        <div class="featured-grid">
            <?php foreach ($featured as $item): ?>
            <div class="featured-card">
                <?php if ($item['image']): ?>
                <div class="featured-image">
                    <img src="<?php echo getImage($item['image']); ?>" 
                         alt="<?php echo escape($item['title']); ?>">
                </div>
                <?php endif; ?>
                <div class="featured-body">
                    <span class="featured-category"><?php echo escape($item['category_name']); ?></span>
                    <h3 class="featured-title">
                        <a href="news-details.php?slug=<?php echo $item['slug']; ?>">
                            <?php echo escape($item['title']); ?>
                        </a>
                    </h3>
                    <p class="featured-excerpt"><?php echo escape(truncateText($item['excerpt'] ?? strip_tags($item['content']), 120)); ?></p>
                    <div class="featured-meta">
                        <span><i class="far fa-calendar-alt"></i> <?php echo formatDate($item['published_at']); ?></span>
                        <span><i class="far fa-eye"></i> <?php echo $item['views']; ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- News List -->
<section class="news-section">
    <div class="container">
        <div class="news-layout">
            <!-- Main Content -->
            <div class="news-main">
                <?php if (!empty($news)): ?>
                    <?php foreach ($news as $item): ?>
                    <article class="news-article">
                        <?php if ($item['image']): ?>
                        <div class="article-image">
                            <img src="<?php echo getImage($item['image']); ?>" 
                                 alt="<?php echo escape($item['title']); ?>">
                        </div>
                        <?php endif; ?>
                        <div class="article-body">
                            <span class="article-category"><?php echo escape($item['category_name']); ?></span>
                            <h3 class="article-title">
                                <a href="news-details.php?slug=<?php echo $item['slug']; ?>">
                                    <?php echo escape($item['title']); ?>
                                </a>
                            </h3>
                            <p class="article-excerpt"><?php echo escape(truncateText($item['excerpt'] ?? strip_tags($item['content']), 150)); ?></p>
                            <div class="article-meta">
                                <span><i class="far fa-calendar-alt"></i> <?php echo formatDate($item['published_at']); ?></span>
                                <span><i class="far fa-user"></i> <?php echo escape($item['author'] ?? 'SUG'); ?></span>
                                <span><i class="far fa-eye"></i> <?php echo $item['views']; ?></span>
                                <a href="news-details.php?slug=<?php echo $item['slug']; ?>" class="read-more">
                                    Read More <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>

                    <!-- Pagination -->
                    <?php if ($totalPages > 1): ?>
                    <div class="pagination-wrapper">
                        <?php echo paginate($totalItems, $page, $perPage, 'news.php' . ($category ? '?category=' . $category . '&' : '?')); ?>
                    </div>
                    <?php endif; ?>
                <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-newspaper"></i>
                    <p>No news articles found.</p>
                </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <aside class="news-sidebar">
                <!-- Categories -->
                <div class="sidebar-widget">
                    <h3 class="widget-title">Categories</h3>
                    <ul class="widget-list">
                        <li>
                            <a href="news.php" class="<?php echo !$category ? 'active' : ''; ?>">
                                All News
                            </a>
                        </li>
                        <?php foreach ($categories as $cat): ?>
                        <li>
                            <a href="news.php?category=<?php echo $cat['slug']; ?>" 
                               class="<?php echo $category === $cat['slug'] ? 'active' : ''; ?>">
                                <?php echo escape($cat['name']); ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Recent Posts -->
                <?php
                $recent = dbGetAll(
                    "SELECT * FROM news 
                     WHERE status = 'published' 
                     ORDER BY published_at DESC 
                     LIMIT 5"
                );
                ?>
                <?php if (!empty($recent)): ?>
                <div class="sidebar-widget">
                    <h3 class="widget-title">Recent Posts</h3>
                    <ul class="recent-list">
                        <?php foreach ($recent as $item): ?>
                        <li>
                            <a href="news-details.php?slug=<?php echo $item['slug']; ?>">
                                <p class="recent-title"><?php echo escape($item['title']); ?></p>
                                <span class="recent-date"><?php echo formatDate($item['published_at']); ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>
</section>

<!-- ============================================= -->
<!-- STYLES                                      -->
<!-- ============================================= -->
<style>
/* =============================================
   NEWS PAGE - Pure CSS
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

/* ---------- Section Heading ---------- */
.section-heading {
    font-size: 2rem;
    font-weight: 700;
    color: #064e3b;
    margin-bottom: 32px;
    padding-bottom: 12px;
    border-bottom: 2px solid rgba(251, 191, 36, 0.3);
    position: relative;
}

.section-heading::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 60px;
    height: 3px;
    background: #fbbf24;
    border-radius: 3px;
}

@media (max-width: 640px) {
    .section-heading {
        font-size: 1.5rem;
    }
}

/* ---------- Featured Section ---------- */
.featured-section {
    padding: 50px 0 30px;
    background: #ffffff;
}

.featured-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}

.featured-card {
    background: #f9fafb;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    transition: all 0.3s ease;
}

.featured-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
}

.featured-image {
    height: 200px;
    overflow: hidden;
}

.featured-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.featured-card:hover .featured-image img {
    transform: scale(1.05);
}

.featured-body {
    padding: 20px 24px 24px;
}

.featured-category {
    display: inline-block;
    background: rgba(251, 191, 36, 0.15);
    color: #f59e0b;
    font-size: 0.65rem;
    font-weight: 700;
    padding: 3px 12px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.featured-title {
    font-size: 1.125rem;
    font-weight: 700;
    color: #064e3b;
    margin: 10px 0 8px;
    line-height: 1.3;
}

.featured-title a {
    color: inherit;
    text-decoration: none;
    transition: color 0.3s ease;
}

.featured-title a:hover {
    color: #f59e0b;
}

.featured-excerpt {
    color: #6b7280;
    font-size: 0.9rem;
    line-height: 1.6;
    margin: 0 0 12px;
}

.featured-meta {
    display: flex;
    gap: 16px;
    font-size: 0.8rem;
    color: #9ca3af;
}

.featured-meta span {
    display: flex;
    align-items: center;
    gap: 4px;
}

@media (max-width: 1024px) {
    .featured-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 640px) {
    .featured-section {
        padding: 30px 0 20px;
    }
    .featured-grid {
        grid-template-columns: 1fr;
        max-width: 500px;
        margin: 0 auto;
    }
    .featured-body {
        padding: 16px 18px 20px;
    }
}

/* ---------- News Section ---------- */
.news-section {
    padding: 40px 0 60px;
    background: #f9fafb;
}

.news-layout {
    display: flex;
    gap: 32px;
}

.news-main {
    flex: 1;
}

/* ---------- News Article ---------- */
.news-article {
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    margin-bottom: 24px;
    display: flex;
    transition: all 0.3s ease;
}

.news-article:hover {
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    transform: translateY(-2px);
}

.article-image {
    width: 33.333%;
    min-height: 200px;
    overflow: hidden;
    flex-shrink: 0;
}

.article-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.news-article:hover .article-image img {
    transform: scale(1.05);
}

.article-body {
    padding: 24px 28px;
    flex: 1;
}

.article-category {
    display: inline-block;
    background: rgba(251, 191, 36, 0.15);
    color: #f59e0b;
    font-size: 0.65rem;
    font-weight: 700;
    padding: 3px 12px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.article-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #064e3b;
    margin: 10px 0 8px;
    line-height: 1.3;
}

.article-title a {
    color: inherit;
    text-decoration: none;
    transition: color 0.3s ease;
}

.article-title a:hover {
    color: #f59e0b;
}

.article-excerpt {
    color: #6b7280;
    font-size: 0.95rem;
    line-height: 1.7;
    margin: 0 0 16px;
}

.article-meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 16px;
    font-size: 0.8rem;
    color: #9ca3af;
}

.article-meta span {
    display: flex;
    align-items: center;
    gap: 4px;
}

.read-more {
    color: #064e3b;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.3s ease;
}

.read-more:hover {
    color: #f59e0b;
    gap: 10px;
}

@media (max-width: 768px) {
    .news-article {
        flex-direction: column;
    }
    .article-image {
        width: 100%;
        height: 200px;
    }
    .article-body {
        padding: 18px 20px 20px;
    }
    .article-title {
        font-size: 1.1rem;
    }
}

/* ---------- Sidebar ---------- */
.news-sidebar {
    width: 280px;
    flex-shrink: 0;
}

.sidebar-widget {
    background: #ffffff;
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    margin-bottom: 24px;
}

.widget-title {
    font-size: 1.125rem;
    font-weight: 700;
    color: #064e3b;
    margin: 0 0 16px;
    padding-bottom: 10px;
    border-bottom: 2px solid rgba(251, 191, 36, 0.2);
}

.widget-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.widget-list li {
    margin-bottom: 6px;
}

.widget-list a {
    display: block;
    padding: 6px 12px;
    border-radius: 6px;
    color: #4b5563;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.widget-list a:hover {
    background: #f3f4f6;
    color: #064e3b;
}

.widget-list a.active {
    background: rgba(6, 78, 59, 0.08);
    color: #064e3b;
    font-weight: 600;
}

.recent-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.recent-list li {
    padding: 10px 0;
    border-bottom: 1px solid #f3f4f6;
}

.recent-list li:last-child {
    border-bottom: none;
}

.recent-list a {
    text-decoration: none;
    display: block;
}

.recent-title {
    font-weight: 600;
    color: #1f2937;
    font-size: 0.9rem;
    margin: 0 0 4px;
    transition: color 0.3s ease;
}

.recent-list a:hover .recent-title {
    color: #f59e0b;
}

.recent-date {
    font-size: 0.75rem;
    color: #9ca3af;
}

@media (max-width: 1024px) {
    .news-sidebar {
        width: 240px;
    }
}

@media (max-width: 768px) {
    .news-layout {
        flex-direction: column;
    }
    .news-sidebar {
        width: 100%;
    }
}

/* ---------- Pagination ---------- */
.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 32px;
}

.pagination-wrapper ul {
    display: flex;
    gap: 6px;
    list-style: none;
    padding: 0;
    margin: 0;
}

.pagination-wrapper ul li {
    margin: 0;
}

.pagination-wrapper ul li a,
.pagination-wrapper ul li span {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 8px;
    background: #ffffff;
    color: #4b5563;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all 0.3s ease;
    border: 1px solid #e5e7eb;
}

.pagination-wrapper ul li a:hover {
    background: #064e3b;
    color: #ffffff;
    border-color: #064e3b;
}

.pagination-wrapper ul li.active span {
    background: #064e3b;
    color: #ffffff;
    border-color: #064e3b;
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
// NEWS PAGE JAVASCRIPT - Pure Vanilla JS
// =============================================

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ---------- ANIMATE NEWS ARTICLES ----------
    const articles = document.querySelectorAll('.news-article, .featured-card');
    
    if ('IntersectionObserver' in window && articles.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    const article = entry.target;
                    setTimeout(() => {
                        article.style.opacity = '1';
                        article.style.transform = 'translateY(0)';
                    }, index * 80);
                    observer.unobserve(article);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        articles.forEach((article, index) => {
            article.style.opacity = '0';
            article.style.transform = 'translateY(20px)';
            article.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
            observer.observe(article);
        });
    } else {
        articles.forEach(article => {
            article.style.opacity = '1';
            article.style.transform = 'translateY(0)';
        });
    }

    // ---------- CATEGORY FILTER ANIMATION ----------
    const categoryLinks = document.querySelectorAll('.widget-list a');
    
    categoryLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Remove active class from all
            categoryLinks.forEach(l => l.classList.remove('active'));
            // Add active class to clicked
            this.classList.add('active');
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
        const images = document.querySelectorAll('.article-image img, .featured-image img');
        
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

    console.log('✅ News page loaded successfully!');
});
</script>

<?php include 'includes/footer.php'; ?>