<?php
// =====================================================
// AFUSTA SUG PORTAL - Judiciary Page
// =====================================================

require_once 'config/config.php';

$pageTitle = 'Judiciary';

// Get judiciary members
$members = dbGetAll(
    "SELECT * FROM judiciary 
     WHERE status = 'active' 
     ORDER BY position"
);

include 'includes/header.php';
// include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">SUG Judiciary</h1>
        <p class="page-subtitle">The judicial arm of the Student Union Government</p>
        <?php getBreadcrumb(); ?>
    </div>
</section>

<!-- Judiciary Section -->
<section class="judiciary-section">
    <div class="container">
        <!-- Info -->
        <div class="judiciary-info">
            <div class="info-box">
                <i class="fas fa-gavel"></i>
                <h3>About the Judiciary</h3>
                <p>
                    The SUG Judiciary is the judicial arm of the Student Union Government, 
                    responsible for interpreting the SUG constitution, resolving disputes, 
                    and ensuring justice within the student community.
                </p>
            </div>
        </div>

        <!-- Members -->
        <?php if (!empty($members)): ?>
        <div class="judiciary-grid">
            <?php 
            $chiefJudge = null;
            $associateJudges = [];
            
            foreach ($members as $member) {
                if (strpos(strtolower($member['position']), 'chief') !== false) {
                    $chiefJudge = $member;
                } else {
                    $associateJudges[] = $member;
                }
            }
            ?>

            <!-- Chief Judge -->
            <?php if ($chiefJudge): ?>
            <div class="chief-judge">
                <div class="chief-card">
                    <div class="chief-avatar">
                        <img src="<?php echo getImage($chiefJudge['photo']); ?>" 
                             alt="<?php echo escape($chiefJudge['full_name']); ?>">
                        <span class="chief-badge">Chief Judge</span>
                    </div>
                    <div class="chief-info">
                        <h2 class="chief-name"><?php echo escape($chiefJudge['full_name']); ?></h2>
                        <p class="chief-position"><?php echo escape($chiefJudge['position']); ?></p>
                        <?php if ($chiefJudge['biography']): ?>
                        <p class="chief-bio"><?php echo escape($chiefJudge['biography']); ?></p>
                        <?php endif; ?>
                        <div class="chief-contact">
                            <?php if ($chiefJudge['email']): ?>
                            <a href="mailto:<?php echo escape($chiefJudge['email']); ?>">
                                <i class="fas fa-envelope"></i> <?php echo escape($chiefJudge['email']); ?>
                            </a>
                            <?php endif; ?>
                            <?php if ($chiefJudge['phone']): ?>
                            <a href="tel:<?php echo escape($chiefJudge['phone']); ?>">
                                <i class="fas fa-phone"></i> <?php echo escape($chiefJudge['phone']); ?>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Associate Judges -->
            <?php if (!empty($associateJudges)): ?>
            <h3 class="associate-title">Associate Judges</h3>
            <div class="associate-grid">
                <?php foreach ($associateJudges as $member): ?>
                <div class="associate-card">
                    <div class="associate-avatar">
                        <img src="<?php echo getImage($member['photo']); ?>" 
                             alt="<?php echo escape($member['full_name']); ?>">
                    </div>
                    <h4 class="associate-name"><?php echo escape($member['full_name']); ?></h4>
                    <p class="associate-position"><?php echo escape($member['position']); ?></p>
                    <?php if ($member['email']): ?>
                    <a href="mailto:<?php echo escape($member['email']); ?>" class="associate-email">
                        <i class="fas fa-envelope"></i>
                    </a>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-gavel"></i>
            <p>No judiciary members listed yet. Check back soon!</p>
        </div>
        <?php endif; ?>

        <!-- Constitution -->
        <div class="constitution-section">
            <h3>SUG Constitution</h3>
            <p>Download the official SUG Constitution and other legal documents</p>
            <a href="<?php echo SITE_URL; ?>downloads.php" class="btn-primary">
                <i class="fas fa-file-pdf"></i> View Documents
            </a>
        </div>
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

.judiciary-section {
    padding: 60px 0;
    background: #f9fafb;
}

.judiciary-info {
    max-width: 800px;
    margin: 0 auto 48px;
}

.info-box {
    text-align: center;
    padding: 40px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
}

.info-box i {
    font-size: 3rem;
    color: #fbbf24;
    margin-bottom: 16px;
}

.info-box h3 {
    font-size: 1.5rem;
    color: #064e3b;
    margin: 0 0 12px;
}

.info-box p {
    color: #6b7280;
    line-height: 1.7;
    margin: 0;
}

.chief-judge {
    margin-bottom: 48px;
}

.chief-card {
    display: flex;
    gap: 32px;
    background: #ffffff;
    border-radius: 12px;
    padding: 32px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    max-width: 800px;
    margin: 0 auto;
}

.chief-avatar {
    position: relative;
    flex-shrink: 0;
    width: 160px;
    height: 160px;
}

.chief-avatar img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #fbbf24;
}

.chief-badge {
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    background: #064e3b;
    color: #ffffff;
    font-size: 0.65rem;
    font-weight: 700;
    padding: 4px 16px;
    border-radius: 20px;
    white-space: nowrap;
}

.chief-info {
    flex: 1;
}

.chief-name {
    font-size: 1.5rem;
    font-weight: 700;
    color: #064e3b;
    margin: 0 0 4px;
}

.chief-position {
    color: #f59e0b;
    font-weight: 600;
    margin: 0 0 8px;
}

.chief-bio {
    color: #6b7280;
    line-height: 1.6;
    margin: 0 0 12px;
}

.chief-contact {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
}

.chief-contact a {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #064e3b;
    text-decoration: none;
    font-size: 0.85rem;
    padding: 4px 12px;
    background: #f3f4f6;
    border-radius: 20px;
    transition: all 0.3s ease;
}

.chief-contact a:hover {
    background: #064e3b;
    color: #ffffff;
}

.associate-title {
    text-align: center;
    font-size: 1.5rem;
    font-weight: 700;
    color: #064e3b;
    margin: 0 0 32px;
    padding-bottom: 12px;
    position: relative;
}

.associate-title::after {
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

.associate-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    max-width: 900px;
    margin: 0 auto;
}

.associate-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 24px 16px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    transition: all 0.3s ease;
}

.associate-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
}

.associate-avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    overflow: hidden;
    margin: 0 auto 12px;
    border: 3px solid #e5e7eb;
}

.associate-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.associate-name {
    font-weight: 700;
    color: #064e3b;
    font-size: 1rem;
    margin: 0 0 2px;
}

.associate-position {
    color: #6b7280;
    font-size: 0.85rem;
    margin: 0 0 8px;
}

.associate-email {
    display: inline-block;
    color: #064e3b;
    padding: 4px 12px;
    border-radius: 20px;
    background: #f3f4f6;
    transition: all 0.3s ease;
}

.associate-email:hover {
    background: #064e3b;
    color: #ffffff;
}

.constitution-section {
    text-align: center;
    padding: 40px;
    background: #ffffff;
    border-radius: 12px;
    margin-top: 48px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
}

.constitution-section h3 {
    font-size: 1.5rem;
    color: #064e3b;
    margin: 0 0 8px;
}

.constitution-section p {
    color: #6b7280;
    margin: 0 0 20px;
}

.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #064e3b;
    color: #ffffff;
    padding: 12px 28px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary:hover {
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

@media (max-width: 1024px) {
    .associate-grid {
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
    .chief-card {
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 24px;
    }
    .chief-avatar {
        width: 120px;
        height: 120px;
    }
    .chief-contact {
        justify-content: center;
    }
    .associate-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .associate-grid {
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    .associate-card {
        padding: 16px 12px;
    }
    .associate-avatar {
        width: 64px;
        height: 64px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animate cards on scroll
    const cards = document.querySelectorAll('.associate-card');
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