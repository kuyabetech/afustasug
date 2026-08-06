<?php
// =====================================================
// AFUSTA SUG PORTAL - Marketplace Page
// =====================================================

require_once 'config/config.php';

$pageTitle = 'Marketplace';

// Get categories
$categories = dbGetAll("SELECT * FROM business_categories WHERE status = 'active' ORDER BY name");

// Get businesses
$category = isset($_GET['category']) ? (int)$_GET['category'] : null;

$where = "m.status = 'active'";
$params = [];

if ($category) {
    $where .= " AND m.category_id = ?";
    $params[] = $category;
}

$businesses = dbGetAll(
    "SELECT m.*, c.name as category_name, c.slug as category_slug 
     FROM marketplace m 
     LEFT JOIN business_categories c ON m.category_id = c.id 
     WHERE {$where} 
     ORDER BY m.featured DESC, m.created_at DESC",
    $params
);

include 'includes/header.php';
// include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">Student Marketplace</h1>
        <p class="page-subtitle">Support student entrepreneurs and discover amazing businesses</p>
        <?php getBreadcrumb(); ?>
    </div>
</section>

<!-- Marketplace Section -->
<section class="marketplace-section">
    <div class="container">
        <!-- Categories -->
        <div class="category-filter">
            <a href="marketplace.php" class="filter-btn <?php echo !$category ? 'active' : ''; ?>">
                All Categories
            </a>
            <?php foreach ($categories as $cat): ?>
            <a href="marketplace.php?category=<?php echo $cat['id']; ?>" 
               class="filter-btn <?php echo $category == $cat['id'] ? 'active' : ''; ?>">
                <i class="fas <?php echo $cat['icon'] ?? 'fa-store'; ?>"></i>
                <?php echo escape($cat['name']); ?>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Businesses Grid -->
        <?php if (!empty($businesses)): ?>
        <div class="business-grid">
            <?php foreach ($businesses as $business): ?>
            <div class="business-card" data-aos="fade-up">
                <div class="business-header">
                    <div class="business-logo">
                        <?php if ($business['logo']): ?>
                        <img src="<?php echo getImage($business['logo']); ?>" 
                             alt="<?php echo escape($business['business_name']); ?>">
                        <?php else: ?>
                        <i class="fas fa-store"></i>
                        <?php endif; ?>
                        <?php if ($business['verified']): ?>
                        <span class="verified-badge"><i class="fas fa-check-circle"></i> Verified</span>
                        <?php endif; ?>
                    </div>
                    <?php if ($business['featured']): ?>
                    <span class="featured-badge">Featured</span>
                    <?php endif; ?>
                </div>
                <div class="business-body">
                    <h3 class="business-name"><?php echo escape($business['business_name']); ?></h3>
                    <p class="business-category"><?php echo escape($business['category_name']); ?></p>
                    <p class="business-owner"><i class="fas fa-user"></i> <?php echo escape($business['owner_name']); ?></p>
                    <?php if ($business['description']): ?>
                    <p class="business-description"><?php echo escape(truncateText($business['description'], 80)); ?></p>
                    <?php endif; ?>
                    <div class="business-contact">
                        <?php if ($business['phone']): ?>
                        <a href="tel:<?php echo escape($business['phone']); ?>" class="contact-link">
                            <i class="fas fa-phone"></i>
                        </a>
                        <?php endif; ?>
                        <?php if ($business['whatsapp']): ?>
                        <a href="https://wa.me/<?php echo escape($business['whatsapp']); ?>" target="_blank" class="contact-link whatsapp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <?php endif; ?>
                        <?php if ($business['email']): ?>
                        <a href="mailto:<?php echo escape($business['email']); ?>" class="contact-link">
                            <i class="fas fa-envelope"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-store"></i>
            <p>No businesses found in this category.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<style>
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

.marketplace-section {
    padding: 60px 0;
    background: #f9fafb;
}

.category-filter {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
    margin-bottom: 40px;
}

.filter-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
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

.filter-btn i {
    font-size: 0.8rem;
}

.business-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
}

.business-card {
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    transition: all 0.3s ease;
}

.business-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
}

.business-header {
    padding: 20px 20px 0;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    position: relative;
}

.business-logo {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    overflow: hidden;
    background: #f3f4f6;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 3px solid #e5e7eb;
    transition: border-color 0.3s ease;
}

.business-card:hover .business-logo {
    border-color: #fbbf24;
}

.business-logo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.business-logo i {
    font-size: 2rem;
    color: #d1d5db;
}

.verified-badge {
    position: absolute;
    bottom: -4px;
    left: 50%;
    transform: translateX(-50%);
    background: #2563eb;
    color: #ffffff;
    font-size: 0.55rem;
    font-weight: 700;
    padding: 2px 10px;
    border-radius: 20px;
    white-space: nowrap;
}

.featured-badge {
    background: #fbbf24;
    color: #064e3b;
    font-size: 0.6rem;
    font-weight: 700;
    padding: 3px 12px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.business-body {
    padding: 16px 20px 20px;
}

.business-name {
    font-size: 1.05rem;
    font-weight: 700;
    color: #064e3b;
    margin: 0 0 2px;
}

.business-category {
    font-size: 0.8rem;
    color: #f59e0b;
    font-weight: 600;
    margin: 0 0 6px;
}

.business-owner {
    font-size: 0.8rem;
    color: #6b7280;
    margin: 0 0 6px;
}

.business-owner i {
    margin-right: 4px;
}

.business-description {
    font-size: 0.85rem;
    color: #6b7280;
    line-height: 1.5;
    margin: 0 0 12px;
}

.business-contact {
    display: flex;
    gap: 8px;
}

.contact-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #f3f4f6;
    color: #064e3b;
    transition: all 0.3s ease;
    text-decoration: none;
}

.contact-link:hover {
    background: #064e3b;
    color: #ffffff;
    transform: translateY(-2px);
}

.contact-link.whatsapp:hover {
    background: #25d366;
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

@media (max-width: 1024px) {
    .business-grid {
        grid-template-columns: repeat(3, 1fr);
    }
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
    .business-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .filter-btn {
        padding: 6px 14px;
        font-size: 0.75rem;
    }
}

@media (max-width: 480px) {
    .business-grid {
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    .business-header {
        padding: 16px 16px 0;
    }
    .business-logo {
        width: 60px;
        height: 60px;
    }
    .business-body {
        padding: 12px 16px 16px;
    }
    .business-name {
        font-size: 0.9rem;
    }
    .category-filter {
        gap: 6px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animate cards on scroll
    const cards = document.querySelectorAll('.business-card');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 80);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
            observer.observe(card);
        });
    } else {
        cards.forEach(card => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>