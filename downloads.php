V<?php
// =====================================================
// AFUSTA SUG PORTAL - Downloads Page
// =====================================================

require_once 'config/config.php';

$pageTitle = 'Downloads';

// Get downloads
$downloads = dbGetAll(
    "SELECT * FROM downloads 
     WHERE status = 'active' 
     ORDER BY created_at DESC"
);

include 'includes/header.php';
// include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">Downloads</h1>
        <p class="page-subtitle">Access important documents and resources</p>
        <?php getBreadcrumb(); ?>
    </div>
</section>

<!-- Downloads Section -->
<section class="downloads-section">
    <div class="container">
        <?php if (!empty($downloads)): ?>
        <div class="downloads-grid">
            <?php 
            $categories = [
                'constitution' => ['icon' => 'fa-gavel', 'label' => 'Constitution'],
                'circulars' => ['icon' => 'fa-bullhorn', 'label' => 'Circulars'],
                'forms' => ['icon' => 'fa-file-alt', 'label' => 'Forms'],
                'handbook' => ['icon' => 'fa-book', 'label' => 'Handbook'],
                'other' => ['icon' => 'fa-file', 'label' => 'Other']
            ];
            foreach ($downloads as $item): 
                $cat = $categories[$item['category']] ?? $categories['other'];
            ?>
            <div class="download-card">
                <div class="download-icon">
                    <i class="fas <?php echo $cat['icon']; ?>"></i>
                </div>
                <div class="download-info">
                    <h3 class="download-title"><?php echo escape($item['title']); ?></h3>
                    <p class="download-description"><?php echo escape($item['description']); ?></p>
                    <div class="download-meta">
                        <span><i class="fas fa-tag"></i> <?php echo $cat['label']; ?></span>
                        <?php if ($item['file_size']): ?>
                        <span><i class="fas fa-weight-hanging"></i> <?php echo escape($item['file_size']); ?></span>
                        <?php endif; ?>
                        <span><i class="fas fa-download"></i> <?php echo $item['downloads_count']; ?> downloads</span>
                    </div>
                    <a href="<?php echo UPLOADS_URL . 'downloads/' . $item['file_name']; ?>" 
                       class="download-btn" 
                       download>
                        <i class="fas fa-download"></i> Download
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-download"></i>
            <p>No downloads available at the moment.</p>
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

.downloads-section {
    padding: 60px 0;
    background: #f9fafb;
}

.downloads-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
    max-width: 1000px;
    margin: 0 auto;
}

.download-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 24px;
    display: flex;
    gap: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    transition: all 0.3s ease;
}

.download-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
}

.download-icon {
    width: 64px;
    height: 64px;
    border-radius: 12px;
    background: rgba(6, 78, 59, 0.08);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1.75rem;
    color: #064e3b;
}

.download-info {
    flex: 1;
}

.download-title {
    font-size: 1.1rem;
    font-weight: 700;
    color: #064e3b;
    margin: 0 0 4px;
}

.download-description {
    font-size: 0.9rem;
    color: #6b7280;
    margin: 0 0 12px;
    line-height: 1.5;
}

.download-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    font-size: 0.8rem;
    color: #9ca3af;
    margin-bottom: 12px;
}

.download-meta span {
    display: flex;
    align-items: center;
    gap: 4px;
}

.download-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #064e3b;
    color: #ffffff;
    padding: 8px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.download-btn:hover {
    background: #047857;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(4, 120, 87, 0.3);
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
    .downloads-grid {
        grid-template-columns: 1fr;
    }
    .download-card {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    .download-meta {
        justify-content: center;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animate download cards
    const cards = document.querySelectorAll('.download-card');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100);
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