<?php
// =====================================================
// AFUSTA SUG PORTAL - NELFUND Page
// =====================================================

require_once 'config/config.php';

$pageTitle = 'NELFund';

// Get NELFUND content
$contents = dbGetAll(
    "SELECT * FROM nelfund WHERE status = 'active' ORDER BY type, created_at"
);

// Group by type
$guides = array_filter($contents, function($c) { return $c['type'] === 'guide'; });
$eligibility = array_filter($contents, function($c) { return $c['type'] === 'eligibility'; });
$faqs = array_filter($contents, function($c) { return $c['type'] === 'faq'; });
$updates = array_filter($contents, function($c) { return $c['type'] === 'update'; });

include 'includes/header.php';
// include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">NELFund</h1>
        <p class="page-subtitle">Nigerian Education Loan Fund - Empowering Students through Education</p>
        <?php getBreadcrumb(); ?>
    </div>
</section>

<!-- NELFUND Info -->
<section class="section-content">
    <div class="container">
        <div class="content-wrapper">
            <!-- What is NELFund -->
            <div class="info-box">
                <h2 class="section-heading">What is NELFund?</h2>
                <p class="info-text">
                    The Nigerian Education Loan Fund (NELFund) is a federal government initiative 
                    designed to provide interest-free loans to Nigerian students in tertiary institutions. 
                    The program aims to remove financial barriers to education and empower students to 
                    achieve their academic goals.
                </p>
            </div>

            <!-- Application Guide -->
            <?php if (!empty($guides)): ?>
            <div class="content-section">
                <h2 class="section-heading">Application Guide</h2>
                <?php foreach ($guides as $guide): ?>
                <div class="content-body">
                    <?php echo $guide['content']; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Eligibility -->
            <?php if (!empty($eligibility)): ?>
            <div class="content-section">
                <h2 class="section-heading">Eligibility Criteria</h2>
                <?php foreach ($eligibility as $item): ?>
                <div class="content-body">
                    <?php echo $item['content']; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- FAQs -->
            <?php if (!empty($faqs)): ?>
            <div class="content-section">
                <h2 class="section-heading">Frequently Asked Questions</h2>
                <div class="faq-container">
                    <?php foreach ($faqs as $index => $faq): ?>
                    <div class="faq-item">
                        <button class="faq-toggle" data-target="faq-<?php echo $index; ?>" aria-expanded="false">
                            <span class="faq-question"><?php echo escape($faq['title']); ?></span>
                            <i class="fas fa-chevron-down faq-icon"></i>
                        </button>
                        <div class="faq-content" id="faq-<?php echo $index; ?>">
                            <?php echo $faq['content']; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Updates -->
            <?php if (!empty($updates)): ?>
            <div class="content-section">
                <h2 class="section-heading">Latest Updates</h2>
                <div class="updates-container">
                    <?php foreach ($updates as $update): ?>
                    <div class="update-item">
                        <h4 class="update-title"><?php echo escape($update['title']); ?></h4>
                        <div class="update-content">
                            <?php echo $update['content']; ?>
                        </div>
                        <p class="update-date"><?php echo formatDate($update['created_at']); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- CTA -->
            <div class="cta-box">
                <h3 class="cta-title">Ready to Apply?</h3>
                <p class="cta-text">
                    Visit the official NELFund portal to submit your application
                </p>
                <a href="https://www.nelfund.gov.ng" target="_blank" class="cta-button">
                    Apply Now <i class="fas fa-external-link-alt"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ============================================= -->
<!-- STYLES                                      -->
<!-- ============================================= -->
<style>
/* =============================================
   NELFUND PAGE - Pure CSS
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

/* ---------- Content Section ---------- */
.section-content {
    padding: 60px 0;
    background: #ffffff;
}

.content-wrapper {
    max-width: 900px;
    margin: 0 auto;
}

/* ---------- Info Box ---------- */
.info-box {
    background: #f0fdf4;
    border-left: 4px solid #047857;
    padding: 24px 28px;
    border-radius: 8px;
    margin-bottom: 40px;
}

.info-box .section-heading {
    color: #064e3b;
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 12px;
}

.info-text {
    color: #374151;
    line-height: 1.8;
    font-size: 1.05rem;
}

/* ---------- Content Section ---------- */
.content-section {
    margin-bottom: 48px;
}

.section-heading {
    color: #064e3b;
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 20px;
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

.content-body {
    color: #374151;
    line-height: 1.8;
    font-size: 1rem;
}

.content-body p {
    margin-bottom: 16px;
}

.content-body ul,
.content-body ol {
    padding-left: 24px;
    margin-bottom: 16px;
}

.content-body li {
    margin-bottom: 8px;
}

.content-body h3,
.content-body h4 {
    color: #064e3b;
    margin-top: 24px;
    margin-bottom: 12px;
}

/* ---------- FAQ Section ---------- */
.faq-container {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.faq-item {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.faq-item:hover {
    border-color: #d1d5db;
}

.faq-toggle {
    width: 100%;
    padding: 16px 20px;
    background: #f9fafb;
    border: none;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 1rem;
    font-weight: 500;
    color: #1f2937;
    transition: all 0.3s ease;
    text-align: left;
    font-family: inherit;
}

.faq-toggle:hover {
    background: #f3f4f6;
}

.faq-toggle:focus-visible {
    outline: 2px solid #fbbf24;
    outline-offset: -2px;
}

.faq-question {
    flex: 1;
    padding-right: 16px;
}

.faq-icon {
    color: #9ca3af;
    transition: transform 0.3s ease;
    font-size: 1rem;
    flex-shrink: 0;
}

.faq-toggle.active .faq-icon {
    transform: rotate(180deg);
    color: #fbbf24;
}

.faq-content {
    padding: 0 20px;
    max-height: 0;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    color: #4b5563;
    line-height: 1.7;
    font-size: 0.95rem;
}

.faq-content.open {
    padding: 16px 20px 20px;
    max-height: 1000px;
}

.faq-content p {
    margin-bottom: 12px;
}

.faq-content p:last-child {
    margin-bottom: 0;
}

/* ---------- Updates ---------- */
.updates-container {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.update-item {
    background: #f9fafb;
    padding: 20px 24px;
    border-radius: 8px;
    border-left: 3px solid #fbbf24;
    transition: all 0.3s ease;
}

.update-item:hover {
    background: #f3f4f6;
    transform: translateX(4px);
}

.update-title {
    color: #064e3b;
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 8px;
}

.update-content {
    color: #4b5563;
    line-height: 1.7;
    font-size: 0.95rem;
}

.update-date {
    color: #9ca3af;
    font-size: 0.8rem;
    margin-top: 8px;
}

/* ---------- CTA Box ---------- */
.cta-box {
    text-align: center;
    background: linear-gradient(135deg, #064e3b 0%, #047857 100%);
    padding: 48px 32px;
    border-radius: 12px;
    margin-top: 20px;
    box-shadow: 0 8px 30px rgba(4, 120, 87, 0.3);
}

.cta-title {
    color: #ffffff;
    font-size: 1.75rem;
    font-weight: 700;
    margin-bottom: 12px;
}

.cta-text {
    color: rgba(255, 255, 255, 0.8);
    font-size: 1.1rem;
    margin-bottom: 24px;
}

.cta-button {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #fbbf24;
    color: #064e3b;
    padding: 14px 36px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 1.05rem;
    text-decoration: none;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(251, 191, 36, 0.3);
}

.cta-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 30px rgba(251, 191, 36, 0.5);
    background: #fcd34d;
}

.cta-button i {
    transition: transform 0.3s ease;
}

.cta-button:hover i {
    transform: translateX(4px);
}

/* ---------- Responsive ---------- */
@media (max-width: 768px) {
    .section-content {
        padding: 40px 0;
    }
    
    .section-heading {
        font-size: 1.5rem;
    }
    
    .info-box {
        padding: 20px;
    }
    
    .info-box .section-heading {
        font-size: 1.25rem;
    }
    
    .faq-toggle {
        padding: 14px 16px;
        font-size: 0.9rem;
    }
    
    .faq-content.open {
        padding: 12px 16px 16px;
    }
    
    .cta-box {
        padding: 32px 20px;
    }
    
    .cta-title {
        font-size: 1.5rem;
    }
    
    .update-item {
        padding: 16px 18px;
    }
}

@media (max-width: 480px) {
    .page-title {
        font-size: 1.75rem;
    }
    
    .section-heading {
        font-size: 1.25rem;
    }
    
    .cta-button {
        padding: 12px 28px;
        font-size: 0.95rem;
    }
}
</style>

<!-- ============================================= -->
<!-- JAVASCRIPT - Pure Vanilla JS                -->
<!-- ============================================= -->
<script>
// =============================================
// NELFUND PAGE JAVASCRIPT - Pure Vanilla JS
// =============================================

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ---------- FAQ ACCORDION ----------
    const faqToggles = document.querySelectorAll('.faq-toggle');
    
    faqToggles.forEach(function(toggle) {
        toggle.addEventListener('click', function() {
            const content = this.nextElementSibling;
            const icon = this.querySelector('.faq-icon');
            const isOpen = content.classList.contains('open');
            
            // Close all other FAQs
            faqToggles.forEach(function(otherToggle) {
                if (otherToggle !== toggle) {
                    const otherContent = otherToggle.nextElementSibling;
                    const otherIcon = otherToggle.querySelector('.faq-icon');
                    otherContent.classList.remove('open');
                    otherToggle.classList.remove('active');
                    otherToggle.setAttribute('aria-expanded', 'false');
                    if (otherIcon) {
                        otherIcon.style.transform = 'rotate(0deg)';
                    }
                }
            });
            
            // Toggle current FAQ
            if (isOpen) {
                content.classList.remove('open');
                this.classList.remove('active');
                this.setAttribute('aria-expanded', 'false');
                if (icon) {
                    icon.style.transform = 'rotate(0deg)';
                }
            } else {
                content.classList.add('open');
                this.classList.add('active');
                this.setAttribute('aria-expanded', 'true');
                if (icon) {
                    icon.style.transform = 'rotate(180deg)';
                }
            }
        });
    });

    // ---------- SMOOTH SCROLL FOR ANCHOR LINKS ----------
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

    // ---------- OPEN FAQ FROM URL HASH ----------
    if (window.location.hash) {
        const hash = window.location.hash.replace('#', '');
        const targetFaq = document.querySelector(`.faq-toggle[data-target="${hash}"]`);
        
        if (targetFaq) {
            setTimeout(function() {
                targetFaq.click();
                targetFaq.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, 500);
        }
    }

    // ---------- KEYBOARD SUPPORT ----------
    document.addEventListener('keydown', function(e) {
        // Enter or Space on FAQ toggle
        if (e.key === 'Enter' || e.key === ' ') {
            const target = e.target;
            if (target.classList.contains('faq-toggle')) {
                e.preventDefault();
                target.click();
            }
        }
    });

    console.log('✅ NELFUND page loaded successfully!');
});
</script>

<?php include 'includes/footer.php'; ?>