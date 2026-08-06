<?php
// =====================================================
// AFUSTA SUG PORTAL - Scholarships Page
// =====================================================

require_once 'config/config.php';

$pageTitle = 'Scholarships';

// Get scholarships
$scholarships = dbGetAll(
    "SELECT * FROM scholarships 
     WHERE status = 'active' 
     ORDER BY featured DESC, deadline ASC"
);

include 'includes/header.php';
// include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">Scholarships</h1>
        <p class="page-subtitle">Discover scholarship opportunities for AFUSTA students</p>
        <?php getBreadcrumb(); ?>
    </div>
</section>

<!-- Scholarships Section -->
<section class="scholarships-section">
    <div class="container">
        <?php if (!empty($scholarships)): ?>
        <div class="scholarships-grid">
            <?php foreach ($scholarships as $scholarship): 
                $typeColors = [
                    'federal' => 'blue',
                    'state' => 'green',
                    'international' => 'purple',
                    'private' => 'orange'
                ];
                $color = $typeColors[$scholarship['type']] ?? 'gray';
            ?>
            <div class="scholarship-card <?php echo $scholarship['featured'] ? 'featured' : ''; ?>">
                <?php if ($scholarship['featured']): ?>
                <div class="featured-ribbon">Featured</div>
                <?php endif; ?>
                <div class="scholarship-header">
                    <span class="scholarship-type type-<?php echo $color; ?>">
                        <?php echo ucfirst($scholarship['type']); ?>
                    </span>
                    <?php if ($scholarship['amount']): ?>
                    <span class="scholarship-amount"><?php echo escape($scholarship['amount']); ?></span>
                    <?php endif; ?>
                </div>
                <h3 class="scholarship-title"><?php echo escape($scholarship['title']); ?></h3>
                <?php if ($scholarship['provider']): ?>
                <p class="scholarship-provider"><i class="fas fa-building"></i> <?php echo escape($scholarship['provider']); ?></p>
                <?php endif; ?>
                <p class="scholarship-description"><?php echo escape(truncateText($scholarship['description'], 150)); ?></p>
                <?php if ($scholarship['deadline']): ?>
                <p class="scholarship-deadline">
                    <i class="fas fa-calendar-alt"></i> 
                    Deadline: <?php echo formatDate($scholarship['deadline']); ?>
                </p>
                <?php endif; ?>
                <a href="<?php echo escape($scholarship['apply_link'] ?: '#'); ?>" 
                   target="_blank" 
                   class="scholarship-btn <?php echo $scholarship['apply_link'] ? '' : 'disabled'; ?>">
                    <?php echo $scholarship['apply_link'] ? 'Apply Now' : 'Coming Soon'; ?>
                    <?php if ($scholarship['apply_link']): ?>
                    <i class="fas fa-external-link-alt"></i>
                    <?php endif; ?>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-trophy"></i>
            <p>No scholarships available at the moment.</p>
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

.scholarships-section {
    padding: 60px 0;
    background: #f9fafb;
}

.scholarships-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    max-width: 1100px;
    margin: 0 auto;
}

.scholarship-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    transition: all 0.3s ease;
    position: relative;
}

.scholarship-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
}

.scholarship-card.featured {
    border: 2px solid #fbbf24;
}

.featured-ribbon {
    position: absolute;
    top: 12px;
    right: -8px;
    background: #fbbf24;
    color: #064e3b;
    font-size: 0.6rem;
    font-weight: 700;
    padding: 3px 12px 3px 16px;
    border-radius: 0 4px 4px 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.featured-ribbon::before {
    content: '';
    position: absolute;
    left: -8px;
    top: 0;
    width: 0;
    height: 0;
    border-top: 10px solid transparent;
    border-right: 8px solid #fbbf24;
    border-bottom: 10px solid transparent;
}

.scholarship-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
}

.scholarship-type {
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    padding: 3px 12px;
    border-radius: 20px;
    letter-spacing: 0.5px;
}

.type-blue { background: #dbeafe; color: #2563eb; }
.type-green { background: #d1fae5; color: #059669; }
.type-purple { background: #ede9fe; color: #7c3aed; }
.type-orange { background: #fef3c7; color: #d97706; }

.scholarship-amount {
    font-size: 0.85rem;
    font-weight: 700;
    color: #064e3b;
}

.scholarship-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: #064e3b;
    margin: 0 0 4px;
}

.scholarship-provider {
    font-size: 0.85rem;
    color: #6b7280;
    margin: 0 0 8px;
}

.scholarship-provider i {
    margin-right: 4px;
}

.scholarship-description {
    font-size: 0.9rem;
    color: #6b7280;
    line-height: 1.6;
    margin: 0 0 12px;
}

.scholarship-deadline {
    font-size: 0.85rem;
    color: #dc2626;
    margin: 0 0 16px;
}

.scholarship-deadline i {
    margin-right: 4px;
}

.scholarship-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #064e3b;
    color: #ffffff;
    padding: 8px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.scholarship-btn:hover:not(.disabled) {
    background: #047857;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(4, 120, 87, 0.3);
}

.scholarship-btn.disabled {
    background: #9ca3af;
    cursor: not-allowed;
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
    .scholarships-grid {
        grid-template-columns: repeat(2, 1fr);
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
    .scholarships-grid {
        grid-template-columns: 1fr;
        max-width: 500px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.scholarship-card');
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