<?php
// =====================================================
// AFUSTA SUG PORTAL - Senate Page
// =====================================================

require_once 'config/config.php';

$pageTitle = 'Senate';

// Get all senators
$senators = dbGetAll(
    "SELECT * FROM senators 
     WHERE status = 'active' 
     ORDER BY faculty, department, full_name"
);

// Get unique faculties for filter
$faculties = [];
foreach ($senators as $s) {
    if (!empty($s['faculty']) && !in_array($s['faculty'], $faculties)) {
        $faculties[] = $s['faculty'];
    }
}

include 'includes/header.php';
// include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">SUG Senate</h1>
        <p class="page-subtitle">The legislative arm of the Student Union Government</p>
        <?php getBreadcrumb(); ?>
    </div>
</section>

<!-- Senate Section -->
<section class="senate-section">
    <div class="container">
        <!-- Stats -->
        <div class="senate-stats">
            <div class="stat-box">
                <span class="stat-number"><?php echo count($senators); ?></span>
                <span class="stat-label">Total Senators</span>
            </div>
            <div class="stat-box">
                <span class="stat-number"><?php echo count($faculties); ?></span>
                <span class="stat-label">Faculties</span>
            </div>
        </div>

        <!-- Filter -->
        <div class="filter-container">
            <button class="filter-btn active" data-filter="all">All Senators</button>
            <?php foreach ($faculties as $faculty): ?>
            <button class="filter-btn" data-filter="<?php echo strtolower(str_replace(' ', '-', $faculty)); ?>">
                <?php echo escape($faculty); ?>
            </button>
            <?php endforeach; ?>
        </div>

        <!-- Senators Grid -->
        <?php if (!empty($senators)): ?>
        <div class="senate-grid" id="senateGrid">
            <?php foreach ($senators as $senator): ?>
            <div class="senator-card" data-faculty="<?php echo strtolower(str_replace(' ', '-', $senator['faculty'])); ?>">
                <div class="senator-avatar">
                    <img src="<?php echo getImage($senator['photo']); ?>" 
                         alt="<?php echo escape($senator['full_name']); ?>">
                </div>
                <div class="senator-info">
                    <h3 class="senator-name"><?php echo escape($senator['full_name']); ?></h3>
                    <p class="senator-faculty"><?php echo escape($senator['faculty']); ?></p>
                    <p class="senator-department"><?php echo escape($senator['department']); ?></p>
                    <p class="senator-level">Level: <?php echo escape($senator['level']); ?></p>
                    <?php if ($senator['email']): ?>
                    <a href="mailto:<?php echo escape($senator['email']); ?>" class="senator-email">
                        <i class="fas fa-envelope"></i> <?php echo escape($senator['email']); ?>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-users"></i>
            <p>No senators listed yet. Check back soon!</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<style>
/* Senate Page Styles */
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

.senate-section {
    padding: 60px 0;
    background: #f9fafb;
}

.senate-stats {
    display: flex;
    justify-content: center;
    gap: 40px;
    margin-bottom: 40px;
}

.stat-box {
    text-align: center;
    padding: 20px 40px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    min-width: 120px;
}

.stat-number {
    display: block;
    font-size: 2.5rem;
    font-weight: 800;
    color: #064e3b;
}

.stat-label {
    font-size: 0.85rem;
    color: #6b7280;
}

.filter-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
    margin-bottom: 32px;
}

.filter-btn {
    padding: 8px 20px;
    border-radius: 50px;
    background: #ffffff;
    color: #4b5563;
    border: 2px solid transparent;
    font-size: 0.875rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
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

.senate-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
}

.senator-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 24px 20px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    transition: all 0.3s ease;
}

.senator-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
}

.senator-avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    overflow: hidden;
    margin: 0 auto 12px;
    background: #d1fae5;
    border: 3px solid #e5e7eb;
    transition: border-color 0.3s ease;
}

.senator-card:hover .senator-avatar {
    border-color: #fbbf24;
}

.senator-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.senator-name {
    font-size: 1rem;
    font-weight: 700;
    color: #064e3b;
    margin: 0 0 4px;
}

.senator-faculty {
    font-size: 0.85rem;
    color: #f59e0b;
    font-weight: 600;
    margin: 0 0 2px;
}

.senator-department {
    font-size: 0.8rem;
    color: #6b7280;
    margin: 0 0 2px;
}

.senator-level {
    font-size: 0.75rem;
    color: #9ca3af;
    margin: 0 0 8px;
}

.senator-email {
    display: inline-block;
    font-size: 0.75rem;
    color: #064e3b;
    text-decoration: none;
    padding: 4px 12px;
    border-radius: 20px;
    background: #f3f4f6;
    transition: all 0.3s ease;
}

.senator-email:hover {
    background: #064e3b;
    color: #ffffff;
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
    .senate-grid {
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
    .senate-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .senate-stats {
        gap: 20px;
    }
    .stat-box {
        padding: 16px 24px;
        min-width: 80px;
    }
    .stat-number {
        font-size: 2rem;
    }
}

@media (max-width: 480px) {
    .senate-grid {
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    .senator-card {
        padding: 16px 12px;
    }
    .senator-avatar {
        width: 72px;
        height: 72px;
    }
    .filter-btn {
        padding: 6px 14px;
        font-size: 0.75rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter senators
    const filterBtns = document.querySelectorAll('.filter-btn');
    const senatorCards = document.querySelectorAll('.senator-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Update active button
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;

            senatorCards.forEach(card => {
                if (filter === 'all' || card.dataset.faculty === filter) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'scale(1)';
                    }, 50);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.8)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });

    // Animate cards on scroll
    const cards = document.querySelectorAll('.senator-card');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 50);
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