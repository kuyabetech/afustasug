<?php
// =====================================================
// AFUSTA SUG PORTAL - Executives Page
// =====================================================

require_once 'config/config.php';

$pageTitle = 'Executives';

// Get all executives
$executives = dbGetAll(
    "SELECT * FROM executives 
     WHERE status = 'active' 
     ORDER BY order_position ASC, position ASC"
);

// Group by position type
$presidents = array_filter($executives, function($e) {
    return strpos(strtolower($e['position']), 'president') !== false;
});

$vicePresidents = array_filter($executives, function($e) {
    return strpos(strtolower($e['position']), 'vice president') !== false;
});

$otherExecutives = array_filter($executives, function($e) {
    return strpos(strtolower($e['position']), 'president') === false;
});

include 'includes/header.php';
// include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">SUG Executives</h1>
        <p class="page-subtitle">Meet the dedicated leaders serving the AFUSTA student community</p>
        <?php getBreadcrumb(); ?>
    </div>
</section>

<!-- Executives Grid -->
<section class="executives-section">
    <div class="container">
        
        <!-- President -->
        <?php if (!empty($presidents)): ?>
        <div class="executive-group" data-delay="0">
            <h2 class="group-title">SUG President</h2>
            <div class="president-grid">
                <?php foreach ($presidents as $exec): ?>
                <div class="executive-card president-card">
                    <div class="executive-image">
                        <img src="<?php echo getImage($exec['photo']); ?>" 
                             alt="<?php echo escape($exec['full_name']); ?>">
                        <div class="executive-overlay">
                            <h3 class="executive-name"><?php echo escape($exec['full_name']); ?></h3>
                            <p class="executive-position"><?php echo escape($exec['position']); ?></p>
                        </div>
                    </div>
                    <div class="executive-details">
                        <?php if ($exec['department']): ?>
                        <p class="executive-dept">
                            <i class="fas fa-graduation-cap"></i> <?php echo escape($exec['department']); ?>
                        </p>
                        <?php endif; ?>
                        <?php if ($exec['faculty']): ?>
                        <p class="executive-faculty">
                            <i class="fas fa-university"></i> <?php echo escape($exec['faculty']); ?>
                        </p>
                        <?php endif; ?>
                        <?php if ($exec['biography']): ?>
                        <p class="executive-bio"><?php echo escape(truncateText($exec['biography'], 100)); ?></p>
                        <?php endif; ?>
                        <div class="executive-social">
                            <?php if ($exec['email']): ?>
                            <a href="mailto:<?php echo escape($exec['email']); ?>" class="social-link" aria-label="Email">
                                <i class="fas fa-envelope"></i>
                            </a>
                            <?php endif; ?>
                            <?php if ($exec['phone']): ?>
                            <a href="tel:<?php echo escape($exec['phone']); ?>" class="social-link" aria-label="Phone">
                                <i class="fas fa-phone"></i>
                            </a>
                            <?php endif; ?>
                            <?php if ($exec['whatsapp']): ?>
                            <a href="https://wa.me/<?php echo escape($exec['whatsapp']); ?>" target="_blank" class="social-link" aria-label="WhatsApp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            <?php endif; ?>
                            <?php if ($exec['facebook']): ?>
                            <a href="<?php echo escape($exec['facebook']); ?>" target="_blank" class="social-link" aria-label="Facebook">
                                <i class="fab fa-facebook"></i>
                            </a>
                            <?php endif; ?>
                            <?php if ($exec['instagram']): ?>
                            <a href="<?php echo escape($exec['instagram']); ?>" target="_blank" class="social-link" aria-label="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Vice Presidents -->
        <?php if (!empty($vicePresidents)): ?>
        <div class="executive-group" data-delay="100">
            <h2 class="group-title">Vice Presidents</h2>
            <div class="vice-president-grid">
                <?php foreach ($vicePresidents as $exec): ?>
                <div class="executive-card vice-card">
                    <div class="executive-image-small">
                        <img src="<?php echo getImage($exec['photo']); ?>" 
                             alt="<?php echo escape($exec['full_name']); ?>">
                    </div>
                    <div class="executive-details">
                        <h3 class="executive-name-small"><?php echo escape($exec['full_name']); ?></h3>
                        <p class="executive-position-small"><?php echo escape($exec['position']); ?></p>
                        <?php if ($exec['department']): ?>
                        <p class="executive-dept-small">
                            <i class="fas fa-graduation-cap"></i> <?php echo escape($exec['department']); ?>
                        </p>
                        <?php endif; ?>
                        <div class="executive-social-small">
                            <?php if ($exec['email']): ?>
                            <a href="mailto:<?php echo escape($exec['email']); ?>" class="social-link" aria-label="Email">
                                <i class="fas fa-envelope"></i>
                            </a>
                            <?php endif; ?>
                            <?php if ($exec['phone']): ?>
                            <a href="tel:<?php echo escape($exec['phone']); ?>" class="social-link" aria-label="Phone">
                                <i class="fas fa-phone"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Other Executives -->
        <?php if (!empty($otherExecutives)): ?>
        <div class="executive-group" data-delay="200">
            <h2 class="group-title">Executive Council</h2>
            <div class="council-grid">
                <?php foreach ($otherExecutives as $exec): ?>
                <div class="council-card">
                    <div class="council-avatar">
                        <img src="<?php echo getImage($exec['photo']); ?>" 
                             alt="<?php echo escape($exec['full_name']); ?>">
                    </div>
                    <h4 class="council-name"><?php echo escape($exec['full_name']); ?></h4>
                    <p class="council-position"><?php echo escape($exec['position']); ?></p>
                    <?php if ($exec['department']): ?>
                    <p class="council-dept"><?php echo escape($exec['department']); ?></p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if (empty($executives)): ?>
        <div class="empty-state">
            <i class="fas fa-user-tie"></i>
            <p>No executives listed yet. Check back soon!</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ============================================= -->
<!-- STYLES                                      -->
<!-- ============================================= -->
<style>
/* =============================================
   EXECUTIVES PAGE - Pure CSS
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

/* ---------- Executives Section ---------- */
.executives-section {
    padding: 60px 0;
    background: #f9fafb;
}

.executive-group {
    margin-bottom: 60px;
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

.executive-group.visible {
    opacity: 1;
    transform: translateY(0);
}

.group-title {
    text-align: center;
    font-size: 2rem;
    font-weight: 700;
    color: #064e3b;
    margin-bottom: 32px;
    padding-bottom: 12px;
    position: relative;
}

.group-title::after {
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

@media (max-width: 640px) {
    .group-title {
        font-size: 1.5rem;
    }
}

/* ---------- President Card ---------- */
.president-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    max-width: 1100px;
    margin: 0 auto;
}

.executive-card {
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
    transition: all 0.3s ease;
}

.executive-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
}

.president-card .executive-image {
    position: relative;
    height: 280px;
    background: #d1fae5;
    overflow: hidden;
}

.president-card .executive-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.president-card:hover .executive-image img {
    transform: scale(1.05);
}

.executive-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 20px 24px;
    background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, transparent 100%);
}

.executive-name {
    font-size: 1.25rem;
    font-weight: 700;
    color: #ffffff;
    margin: 0;
}

.executive-position {
    color: #fbbf24;
    font-size: 0.9rem;
    margin: 4px 0 0;
}

.executive-details {
    padding: 20px 24px 24px;
}

.executive-dept,
.executive-faculty {
    font-size: 0.85rem;
    color: #6b7280;
    margin: 0 0 4px;
}

.executive-dept i,
.executive-faculty i {
    color: #fbbf24;
    margin-right: 8px;
    width: 16px;
}

.executive-bio {
    font-size: 0.9rem;
    color: #6b7280;
    line-height: 1.6;
    margin: 8px 0 0;
}

.executive-social {
    display: flex;
    gap: 12px;
    margin-top: 16px;
}

.executive-social .social-link {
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
    font-size: 0.9rem;
}

.executive-social .social-link:hover {
    background: #064e3b;
    color: #ffffff;
    transform: translateY(-2px);
}

@media (max-width: 1024px) {
    .president-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
    }
}

@media (max-width: 640px) {
    .president-grid {
        grid-template-columns: 1fr;
        max-width: 400px;
    }
    .president-card .executive-image {
        height: 220px;
    }
}

/* ---------- Vice President Cards ---------- */
.vice-president-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    max-width: 1100px;
    margin: 0 auto;
}

.vice-card {
    display: flex;
    align-items: center;
    padding: 16px 20px;
    gap: 16px;
}

.vice-card .executive-image-small {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    overflow: hidden;
    flex-shrink: 0;
    background: #d1fae5;
    border: 3px solid #fbbf24;
}

.vice-card .executive-image-small img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.vice-card .executive-details {
    padding: 0;
    flex: 1;
}

.executive-name-small {
    font-size: 1rem;
    font-weight: 700;
    color: #064e3b;
    margin: 0;
}

.executive-position-small {
    color: #f59e0b;
    font-size: 0.8rem;
    font-weight: 600;
    margin: 2px 0;
}

.executive-dept-small {
    font-size: 0.8rem;
    color: #6b7280;
    margin: 4px 0 0;
}

.executive-dept-small i {
    color: #fbbf24;
    margin-right: 6px;
}

.executive-social-small {
    display: flex;
    gap: 8px;
    margin-top: 8px;
}

.executive-social-small .social-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #f3f4f6;
    color: #064e3b;
    transition: all 0.3s ease;
    text-decoration: none;
    font-size: 0.8rem;
}

.executive-social-small .social-link:hover {
    background: #064e3b;
    color: #ffffff;
}

@media (max-width: 1024px) {
    .vice-president-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 640px) {
    .vice-president-grid {
        grid-template-columns: 1fr;
        max-width: 400px;
    }
    .vice-card {
        flex-direction: column;
        text-align: center;
    }
    .executive-social-small {
        justify-content: center;
    }
}

/* ---------- Council Cards ---------- */
.council-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    max-width: 1200px;
    margin: 0 auto;
}

.council-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 24px 16px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    transition: all 0.3s ease;
}

.council-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
}

.council-avatar {
    width: 96px;
    height: 96px;
    border-radius: 50%;
    overflow: hidden;
    margin: 0 auto 12px;
    background: #d1fae5;
    border: 3px solid #e5e7eb;
    transition: border-color 0.3s ease;
}

.council-card:hover .council-avatar {
    border-color: #fbbf24;
}

.council-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.council-name {
    font-weight: 700;
    color: #064e3b;
    font-size: 0.95rem;
    margin: 0 0 2px;
}

.council-position {
    color: #f59e0b;
    font-size: 0.8rem;
    font-weight: 600;
    margin: 0 0 2px;
}

.council-dept {
    color: #9ca3af;
    font-size: 0.75rem;
    margin: 0;
}

@media (max-width: 1024px) {
    .council-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .council-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .council-grid {
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    .council-card {
        padding: 16px 12px;
    }
    .council-avatar {
        width: 72px;
        height: 72px;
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
// EXECUTIVES PAGE JAVASCRIPT - Pure Vanilla JS
// =============================================

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ---------- ANIMATE EXECUTIVE GROUPS ----------
    const executiveGroups = document.querySelectorAll('.executive-group');
    
    if ('IntersectionObserver' in window && executiveGroups.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const group = entry.target;
                    const delay = parseInt(group.dataset.delay) || 0;
                    
                    setTimeout(() => {
                        group.classList.add('visible');
                    }, delay);
                    
                    observer.unobserve(group);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        executiveGroups.forEach(group => {
            observer.observe(group);
        });
    } else {
        executiveGroups.forEach(group => {
            group.classList.add('visible');
        });
    }

    // ---------- ANIMATE COUNCIL CARDS ----------
    const councilCards = document.querySelectorAll('.council-card');
    
    if ('IntersectionObserver' in window && councilCards.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    const card = entry.target;
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, index * 60);
                    observer.unobserve(card);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        councilCards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
            observer.observe(card);
        });
    } else {
        councilCards.forEach(card => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        });
    }

    // ---------- SOCIAL LINKS TRACKING ----------
    const socialLinks = document.querySelectorAll('.social-link');
    socialLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const platform = this.getAttribute('aria-label') || 'unknown';
            const executive = this.closest('.executive-card')?.querySelector('.executive-name, .executive-name-small')?.textContent || 'Unknown';
            console.log(`🔗 Social link clicked: ${platform} - ${executive}`);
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
        const images = document.querySelectorAll('.executive-image img, .executive-image-small img, .council-avatar img');
        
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
        });

        images.forEach(img => {
            if (!img.src || img.src === '') {
                img.dataset.src = img.src;
                img.src = '';
                imageObserver.observe(img);
            }
        });
    }

    console.log('✅ Executives page loaded successfully!');
});
</script>

<?php include 'includes/footer.php'; ?>