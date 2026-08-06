<?php
// =====================================================
// AFUSTA SUG PORTAL - About Page
// =====================================================

require_once 'config/config.php';

$pageTitle = 'About Us';

// Get past leaders
$pastLeaders = dbGetAll(
    "SELECT * FROM past_leaders WHERE status = 'active' ORDER BY tenure DESC"
);

// Get current administration stats
$currentExecutives = dbCount('executives', "status = 'active'");

include 'includes/header.php';
// include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">About AFUSTA SUG</h1>
        <p class="page-subtitle">Empowering students, building the future through transparent leadership and student welfare</p>
        <?php getBreadcrumb(); ?>
    </div>
</section>

<!-- History Section -->
<section class="history-section">
    <div class="container">
        <div class="history-grid">
            <div class="history-content">
                <span class="section-tag">Our Story</span>
                <h2 class="section-title">History of SUG</h2>
                <div class="history-text">
                    <p>
                        The Student Union Government (SUG) of Abdullahi Fodio University of Science and 
                        Technology, Aliero (AFUSTA) was established to serve as the apex representative 
                        body of all students. Since its inception, the SUG has been at the forefront of 
                        advocating for students' rights, welfare, and academic excellence.
                    </p>
                    <p>
                        Over the years, the SUG has grown to become a formidable institution that bridges 
                        the gap between students and university management, ensuring that the voices of 
                        students are heard and their concerns addressed.
                    </p>
                    <p>
                        Our journey has been marked by significant achievements in student welfare, 
                        infrastructure development, and academic support services.
                    </p>
                </div>
            </div>
            <div class="history-image-wrapper">
                <div class="history-image">
                    <img src="<?php echo ASSETS_URL; ?>images/hero.jpeg" 
                         alt="SUG History" 
                         onerror="this.src='<?php echo ASSETS_URL; ?>images/hero.jpeg'">
                    <div class="history-badge">
                        <span class="badge-number"><?php echo date('Y') - 2000; ?>+</span>
                        <span class="badge-label">Years of Service</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission, Vision, Values -->
<section class="mission-section">
    <div class="container">
        <div class="mission-grid">
            <!-- Mission -->
            <div class="mission-card" data-delay="0">
                <div class="mission-icon green">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h3 class="mission-title">Our Mission</h3>
                <p class="mission-text">
                    To advocate for students' rights, promote academic excellence, and foster a vibrant 
                    campus community through transparent leadership and inclusive governance.
                </p>
            </div>

            <!-- Vision -->
            <div class="mission-card" data-delay="100">
                <div class="mission-icon yellow">
                    <i class="fas fa-eye"></i>
                </div>
                <h3 class="mission-title">Our Vision</h3>
                <p class="mission-text">
                    To be a model of student governance in Nigeria, empowering students to become 
                    leaders and change-makers in their communities.
                </p>
            </div>

            <!-- Values -->
            <div class="mission-card" data-delay="200">
                <div class="mission-icon green">
                    <i class="fas fa-heart"></i>
                </div>
                <h3 class="mission-title">Core Values</h3>
                <ul class="mission-values">
                    <li>• Transparency &amp; Accountability</li>
                    <li>• Unity &amp; Inclusivity</li>
                    <li>• Excellence &amp; Innovation</li>
                    <li>• Integrity &amp; Service</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Objectives -->
<section class="objectives-section">
    <div class="container">
        <div class="section-header-center">
            <span class="section-tag">What We Do</span>
            <h2 class="section-title">Our Objectives</h2>
        </div>
        <div class="objectives-grid">
            <div class="objective-item">
                <div class="objective-icon green">
                    <i class="fas fa-gavel"></i>
                </div>
                <div class="objective-content">
                    <h4>Advocacy</h4>
                    <p>Protect and promote students' rights and welfare</p>
                </div>
            </div>
            <div class="objective-item">
                <div class="objective-icon yellow">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="objective-content">
                    <h4>Academic Excellence</h4>
                    <p>Promote and support academic achievement</p>
                </div>
            </div>
            <div class="objective-item">
                <div class="objective-icon green">
                    <i class="fas fa-handshake"></i>
                </div>
                <div class="objective-content">
                    <h4>Student Welfare</h4>
                    <p>Ensure student welfare and well-being</p>
                </div>
            </div>
            <div class="objective-item">
                <div class="objective-icon yellow">
                    <i class="fas fa-users"></i>
                </div>
                <div class="objective-content">
                    <h4>Community Building</h4>
                    <p>Foster unity and community spirit</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Current Administration -->
<section class="admin-section">
    <div class="container">
        <div class="section-header-center">
            <span class="section-tag">Leadership</span>
            <h2 class="section-title">Current Administration</h2>
            <p class="section-subtitle"><?php echo $currentExecutives; ?> dedicated executives serving the student body</p>
        </div>
        <div class="admin-cta">
            <a href="<?php echo SITE_URL; ?>executives.php" class="btn-primary">
                Meet Our Executives <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Past Leadership -->
<?php if (!empty($pastLeaders)): ?>
<section class="past-leaders-section">
    <div class="container">
        <div class="section-header-center">
            <span class="section-tag">Legacy</span>
            <h2 class="section-title">Past Leadership</h2>
        </div>
        <div class="leaders-grid">
            <?php foreach ($pastLeaders as $leader): ?>
            <div class="leader-card">
                <div class="leader-image">
                    <img src="<?php echo getImage($leader['photo']); ?>" 
                         alt="<?php echo escape($leader['full_name']); ?>">
                </div>
                <h4 class="leader-name"><?php echo escape($leader['full_name']); ?></h4>
                <p class="leader-position"><?php echo escape($leader['position']); ?></p>
                <p class="leader-tenure"><?php echo escape($leader['tenure']); ?></p>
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
   ABOUT PAGE - Pure CSS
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

/* ---------- Section Utilities ---------- */
.section-tag {
    display: inline-block;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #fbbf24;
    background: rgba(251, 191, 36, 0.15);
    padding: 4px 14px;
    border-radius: 20px;
    margin-bottom: 8px;
}

.section-title {
    font-size: 2.25rem;
    font-weight: 800;
    color: #064e3b;
    margin: 0 0 4px;
    line-height: 1.2;
}

.section-subtitle {
    color: #6b7280;
    font-size: 1.05rem;
    margin-top: 8px;
}

.section-header-center {
    text-align: center;
    margin-bottom: 40px;
}

/* ---------- History Section ---------- */
.history-section {
    padding: 80px 0;
    background: #ffffff;
}

.history-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
    max-width: 1200px;
    margin: 0 auto;
}

.history-content {
    max-width: 600px;
}

.history-text {
    color: #4b5563;
    line-height: 1.8;
    font-size: 1.05rem;
}

.history-text p {
    margin-bottom: 16px;
}

.history-image-wrapper {
    position: relative;
}

.history-image {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.history-image img {
    width: 100%;
    height: 400px;
    object-fit: cover;
    display: block;
}

.history-badge {
    position: absolute;
    bottom: -20px;
    right: -20px;
    background: #fbbf24;
    color: #064e3b;
    padding: 20px 24px;
    border-radius: 12px;
    box-shadow: 0 8px 30px rgba(251, 191, 36, 0.4);
    text-align: center;
    min-width: 100px;
}

.badge-number {
    font-size: 2rem;
    font-weight: 800;
    display: block;
    line-height: 1;
}

.badge-label {
    font-size: 0.75rem;
    font-weight: 600;
    display: block;
    margin-top: 4px;
}

@media (max-width: 1024px) {
    .history-grid {
        gap: 40px;
    }
}

@media (max-width: 768px) {
    .history-section {
        padding: 50px 0;
    }
    .history-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    .history-content {
        max-width: 100%;
    }
    .history-image img {
        height: 280px;
    }
    .history-badge {
        bottom: -15px;
        right: -10px;
        padding: 16px 20px;
        min-width: 80px;
    }
    .badge-number {
        font-size: 1.5rem;
    }
}

/* ---------- Mission Section ---------- */
.mission-section {
    padding: 80px 0;
    background: #f9fafb;
}

.mission-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
}

.mission-card {
    background: #ffffff;
    padding: 32px 28px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
    transition: all 0.4s ease;
    opacity: 0;
    transform: translateY(30px);
}

.mission-card.visible {
    opacity: 1;
    transform: translateY(0);
}

.mission-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
}

.mission-icon {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
    font-size: 1.75rem;
}

.mission-icon.green {
    background: rgba(4, 120, 87, 0.1);
    color: #047857;
}

.mission-icon.yellow {
    background: rgba(251, 191, 36, 0.15);
    color: #f59e0b;
}

.mission-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #064e3b;
    margin-bottom: 12px;
}

.mission-text {
    color: #6b7280;
    line-height: 1.7;
    font-size: 0.95rem;
    margin: 0;
}

.mission-values {
    list-style: none;
    padding: 0;
    margin: 0;
    color: #6b7280;
    font-size: 0.95rem;
    line-height: 1.8;
    text-align: left;
    display: inline-block;
}

.mission-values li {
    text-align: left;
}

@media (max-width: 1024px) {
    .mission-grid {
        gap: 24px;
    }
}

@media (max-width: 768px) {
    .mission-section {
        padding: 50px 0;
    }
    .mission-grid {
        grid-template-columns: 1fr;
        max-width: 500px;
    }
    .mission-card {
        padding: 28px 20px;
    }
}

/* ---------- Objectives Section ---------- */
.objectives-section {
    padding: 80px 0;
    background: #ffffff;
}

.objectives-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    max-width: 900px;
    margin: 0 auto;
}

.objective-item {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 16px 20px;
    border-radius: 8px;
    transition: all 0.3s ease;
    cursor: default;
}

.objective-item:hover {
    background: #f9fafb;
    transform: translateX(6px);
}

.objective-icon {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1.1rem;
}

.objective-icon.green {
    background: rgba(4, 120, 87, 0.1);
    color: #047857;
}

.objective-icon.yellow {
    background: rgba(251, 191, 36, 0.15);
    color: #f59e0b;
}

.objective-content h4 {
    font-weight: 700;
    color: #064e3b;
    margin: 0 0 2px;
    font-size: 1rem;
}

.objective-content p {
    color: #6b7280;
    font-size: 0.9rem;
    margin: 0;
}

@media (max-width: 640px) {
    .objectives-section {
        padding: 50px 0;
    }
    .objectives-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    .objective-item {
        padding: 14px 16px;
    }
}

/* ---------- Admin Section ---------- */
.admin-section {
    padding: 60px 0 80px;
    background: #f9fafb;
}

.admin-cta {
    text-align: center;
}

.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #064e3b 0%, #047857 100%);
    color: #ffffff;
    padding: 14px 36px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(4, 120, 87, 0.3);
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(4, 120, 87, 0.4);
}

.btn-primary i {
    transition: transform 0.3s ease;
}

.btn-primary:hover i {
    transform: translateX(4px);
}

/* ---------- Past Leaders Section ---------- */
.past-leaders-section {
    padding: 80px 0;
    background: #ffffff;
}

.leaders-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
}

.leader-card {
    text-align: center;
    transition: all 0.3s ease;
    padding: 20px 16px;
    border-radius: 12px;
    background: #f9fafb;
}

.leader-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
}

.leader-image {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    overflow: hidden;
    margin: 0 auto 12px;
    border: 4px solid #e5e7eb;
    transition: border-color 0.3s ease;
}

.leader-card:hover .leader-image {
    border-color: #fbbf24;
}

.leader-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.leader-name {
    font-weight: 700;
    color: #064e3b;
    font-size: 1rem;
    margin: 0 0 2px;
}

.leader-position {
    color: #6b7280;
    font-size: 0.85rem;
    margin: 0 0 2px;
}

.leader-tenure {
    color: #9ca3af;
    font-size: 0.75rem;
    margin: 0;
}

@media (max-width: 1024px) {
    .leaders-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
    }
}

@media (max-width: 640px) {
    .past-leaders-section {
        padding: 50px 0;
    }
    .leaders-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }
    .leader-image {
        width: 80px;
        height: 80px;
    }
    .leader-name {
        font-size: 0.9rem;
    }
}

@media (max-width: 480px) {
    .section-title {
        font-size: 1.75rem;
    }
    .leaders-grid {
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .leader-card {
        padding: 14px 10px;
    }
    .leader-image {
        width: 70px;
        height: 70px;
    }
}
</style>

<!-- ============================================= -->
<!-- JAVASCRIPT - Pure Vanilla JS                -->
<!-- ============================================= -->
<script>
// =============================================
// ABOUT PAGE JAVASCRIPT - Pure Vanilla JS
// =============================================

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ---------- ANIMATE MISSION CARDS ----------
    const missionCards = document.querySelectorAll('.mission-card');
    
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const card = entry.target;
                    const delay = parseInt(card.dataset.delay) || 0;
                    
                    setTimeout(() => {
                        card.classList.add('visible');
                    }, delay);
                    
                    observer.unobserve(card);
                }
            });
        }, {
            threshold: 0.15,
            rootMargin: '0px 0px -50px 0px'
        });

        missionCards.forEach(card => {
            observer.observe(card);
        });
    } else {
        // Fallback: show all cards
        missionCards.forEach(card => {
            card.classList.add('visible');
        });
    }

    // ---------- ANIMATE OBJECTIVES ----------
    const objectiveItems = document.querySelectorAll('.objective-item');
    
    if ('IntersectionObserver' in window && objectiveItems.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    const item = entry.target;
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'translateX(0)';
                    }, index * 100);
                    observer.unobserve(item);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        objectiveItems.forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateX(-20px)';
            item.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
            observer.observe(item);
        });
    } else {
        objectiveItems.forEach(item => {
            item.style.opacity = '1';
            item.style.transform = 'translateX(0)';
        });
    }

    // ---------- ANIMATE LEADER CARDS ----------
    const leaderCards = document.querySelectorAll('.leader-card');
    
    if ('IntersectionObserver' in window && leaderCards.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    const card = entry.target;
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, index * 80);
                    observer.unobserve(card);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        leaderCards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
            observer.observe(card);
        });
    } else {
        leaderCards.forEach(card => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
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

    // ---------- IMAGE LAZY LOADING ----------
    if ('IntersectionObserver' in window) {
        const images = document.querySelectorAll('.history-image img, .leader-image img');
        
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

    console.log('✅ About page loaded successfully!');
});
</script>

<?php include 'includes/footer.php'; ?>