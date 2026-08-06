<!-- Footer Section -->
<footer class="footer" role="contentinfo">
    <div class="container">
        <div class="footer-grid">
            <!-- About -->
            <div class="footer-col">
                <h3 class="footer-title">AFUSTA SUG</h3>
                <p class="footer-text">
                    Empowering students and building the future through transparent leadership, 
                    student welfare, and academic excellence at Abdullahi Fodio University.
                </p>
                <div class="footer-social">
                    <a href="<?php echo getSetting('site_facebook'); ?>" class="social-link" aria-label="Facebook" target="_blank">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="<?php echo getSetting('site_twitter'); ?>" class="social-link" aria-label="Twitter" target="_blank">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="<?php echo getSetting('site_instagram'); ?>" class="social-link" aria-label="Instagram" target="_blank">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-link" aria-label="YouTube" target="_blank">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="footer-col">
                <h3 class="footer-title">Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="<?php echo SITE_URL; ?>about.php">About Us</a></li>
                    <li><a href="<?php echo SITE_URL; ?>executives.php">Executives</a></li>
                    <li><a href="<?php echo SITE_URL; ?>news.php">News</a></li>
                    <li><a href="<?php echo SITE_URL; ?>events.php">Events</a></li>
                    <li><a href="<?php echo SITE_URL; ?>marketplace.php">Marketplace</a></li>
                    <li><a href="<?php echo SITE_URL; ?>nelfund.php">NELFund</a></li>
                </ul>
            </div>
            
            <!-- Resources -->
            <div class="footer-col">
                <h3 class="footer-title">Resources</h3>
                <ul class="footer-links">
                    <li><a href="<?php echo SITE_URL; ?>resources.php">Student Resources</a></li>
                    <li><a href="<?php echo SITE_URL; ?>downloads.php">Downloads</a></li>
                    <li><a href="<?php echo SITE_URL; ?>scholarships.php">Scholarships</a></li>
                    <li><a href="<?php echo SITE_URL; ?>faq.php">FAQs</a></li>
                    <li><a href="https://ksusta.safrecords.com/login" target="_blank">School Portal</a></li>
                    <li><a href="#">Academic Calendar</a></li>
                </ul>
            </div>
            
            <!-- Contact -->
            <div class="footer-col">
                <h3 class="footer-title">Contact Us</h3>
                <ul class="footer-contact">
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo getSetting('site_address'); ?></span>
                    </li>
                    <li>
                        <i class="fas fa-phone"></i>
                        <span><?php echo getSetting('site_phone'); ?></span>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <span><?php echo getSetting('site_email'); ?></span>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Bottom Bar -->
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Student Union Government, AFUSTA. All rights reserved.</p>
            <div class="footer-credit">
                <p>Developed by <strong>KVERIFY DIGITAL SOLUTIONS</strong></p>
                <div class="developer-links">
                    <a href="https://wa.me/2347011632616" class="dev-link whatsapp" aria-label="WhatsApp" target="_blank" title="Contact via WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="https://github.com/kuyabetech" class="dev-link github" aria-label="GitHub" target="_blank" title="Visit GitHub">
                        <i class="fab fa-github"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- ============================================= -->
<!-- FOOTER STYLES - Pure CSS                    -->
<!-- ============================================= -->
<style>
/* =============================================
   FOOTER STYLES - Pure CSS
   ============================================= */

.footer {
    background: #064e3b;
    color: #ffffff;
    padding: 60px 0 20px;
    margin-top: 60px;
    border-top: 4px solid rgba(251, 191, 36, 0.15);
}

.footer-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 40px;
    padding-bottom: 40px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
}

/* Footer Columns */
.footer-col {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.footer-title {
    font-size: 1.125rem;
    font-weight: 700;
    margin-bottom: 8px;
    color: #ffffff;
    position: relative;
    padding-bottom: 10px;
}

.footer-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 30px;
    height: 2px;
    background: #fbbf24;
    border-radius: 2px;
}

.footer-text {
    color: rgba(255, 255, 255, 0.7);
    line-height: 1.7;
    font-size: 0.9rem;
    margin: 0;
}

/* Social Links */
.footer-social {
    display: flex;
    gap: 12px;
    margin-top: 8px;
}

.social-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.06);
    color: rgba(255, 255, 255, 0.8);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    text-decoration: none;
    font-size: 1rem;
}

.social-link:hover {
    background: #fbbf24;
    color: #064e3b;
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(251, 191, 36, 0.3);
}

/* Footer Links */
.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.footer-links li {
    margin: 0;
}

.footer-links a {
    color: rgba(255, 255, 255, 0.7);
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    font-size: 0.9rem;
    display: inline-flex;
    align-items: center;
}

.footer-links a::before {
    content: '›';
    margin-right: 8px;
    color: #fbbf24;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.footer-links a:hover {
    color: #fbbf24;
    transform: translateX(4px);
}

.footer-links a:hover::before {
    transform: translateX(2px);
}

/* Contact Info */
.footer-contact {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.footer-contact li {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.9rem;
    line-height: 1.6;
}

.footer-contact li i {
    color: #fbbf24;
    font-size: 1rem;
    margin-top: 4px;
    flex-shrink: 0;
    width: 18px;
}

.footer-contact li span {
    flex: 1;
}

/* Footer Bottom */
.footer-bottom {
    padding-top: 24px;
    text-align: center;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.footer-bottom p {
    color: rgba(255, 255, 255, 0.5);
    font-size: 0.85rem;
    margin: 0;
}

.footer-credit {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.footer-credit p {
    margin: 0;
    font-size: 0.9rem;
    color: rgba(255, 255, 255, 0.8);
}

.footer-credit strong {
    color: #fbbf24;
    font-weight: 600;
}

.developer-links {
    display: flex;
    gap: 10px;
    align-items: center;
}

.dev-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.08);
    color: rgba(255, 255, 255, 0.8);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    text-decoration: none;
    font-size: 0.95rem;
}

.dev-link:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
}

.dev-link.whatsapp:hover {
    background: #25d366;
    color: #ffffff;
}

.dev-link.github:hover {
    background: #ffffff;
    color: #064e3b;
}

@keyframes heartbeat {
    0%, 100% {
        transform: scale(1);
    }
    14% {
        transform: scale(1.3);
    }
    28% {
        transform: scale(1);
    }
    42% {
        transform: scale(1.3);
    }
    70% {
        transform: scale(1);
    }
}

/* Responsive Footer */
@media (max-width: 1024px) {
    .footer-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 32px;
    }
}

@media (max-width: 640px) {
    .footer {
        padding: 40px 0 16px;
        margin-top: 40px;
    }
    
    .footer-grid {
        grid-template-columns: 1fr;
        gap: 28px;
        padding-bottom: 28px;
    }
    
    .footer-col {
        text-align: center;
    }
    
    .footer-title::after {
        left: 50%;
        transform: translateX(-50%);
    }
    
    .footer-social {
        justify-content: center;
    }
    
    .footer-links a {
        justify-content: center;
    }
    
    .footer-contact li {
        justify-content: center;
    }
    
    .footer-bottom {
        flex-direction: column;
        text-align: center;
        gap: 12px;
    }
    
    .footer-credit {
        justify-content: center;
    }
    
    .developer-links {
        justify-content: center;
    }
}

/* Animation for footer links on scroll */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.footer-col {
    animation: fadeInUp 0.6s ease forwards;
}

.footer-col:nth-child(1) { animation-delay: 0.1s; }
.footer-col:nth-child(2) { animation-delay: 0.2s; }
.footer-col:nth-child(3) { animation-delay: 0.3s; }
.footer-col:nth-child(4) { animation-delay: 0.4s; }
</style>

<!-- ============================================= -->
<!-- JAVASCRIPT - Pure Vanilla JS                -->
<!-- ============================================= -->
<script>
// =============================================
// FOOTER JAVASCRIPT - Pure Vanilla JS
// =============================================

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ---------- FOOTER ANIMATION ----------
    // Intersection Observer for footer animation
    if ('IntersectionObserver' in window) {
        const footerCols = document.querySelectorAll('.footer-col');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        footerCols.forEach((col, index) => {
            col.style.opacity = '0';
            col.style.transform = 'translateY(20px)';
            col.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
            col.style.transitionDelay = (index * 0.1) + 's';
            observer.observe(col);
        });
    }

    // ---------- CURRENT YEAR IN FOOTER ----------
    const yearElements = document.querySelectorAll('.footer-bottom p');
    yearElements.forEach(el => {
        const text = el.textContent;
        if (text.includes('©')) {
            el.textContent = text.replace(/\d{4}/, new Date().getFullYear());
        }
    });

    // ---------- SOCIAL LINKS TRACKING ----------
    const socialLinks = document.querySelectorAll('.social-link');
    socialLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const platform = this.getAttribute('aria-label') || 'unknown';
            console.log(`🔗 Social link clicked: ${platform}`);
            // You can add analytics tracking here
        });
    });

    // ---------- FOOTER LINK TRACKING ----------
    const footerLinks = document.querySelectorAll('.footer-links a, .footer-contact a');
    footerLinks.forEach(link => {
        link.addEventListener('click', function() {
            const href = this.getAttribute('href');
            const text = this.textContent.trim();
            console.log(`📎 Footer link clicked: ${text} -> ${href}`);
            // You can add analytics tracking here
        });
    });

    console.log('✅ Footer loaded successfully!');
});

// ---------- LOADING SCREEN ----------
// Handle loading screen
document.addEventListener('DOMContentLoaded', function() {
    const loadingScreen = document.getElementById('loading-screen');
    
    if (loadingScreen) {
        // Hide loading screen after page load
        window.addEventListener('load', function() {
            setTimeout(function() {
                loadingScreen.classList.add('hidden');
            }, 500);
        });

        // Fallback: hide after 3 seconds
        setTimeout(function() {
            if (!loadingScreen.classList.contains('hidden')) {
                loadingScreen.classList.add('hidden');
            }
        }, 3000);
    }
});

// ---------- BACK TO TOP ----------
document.addEventListener('DOMContentLoaded', function() {
    const backToTop = document.getElementById('back-to-top');
    
    if (backToTop) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        }, { passive: true });

        backToTop.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
});

// ---------- AOS FALLBACK (Remove AOS dependency) ----------
// If your pages still use AOS data attributes, this provides a fallback
document.addEventListener('DOMContentLoaded', function() {
    const aosElements = document.querySelectorAll('[data-aos]');
    
    if (aosElements.length > 0) {
        // Simple fade-in for AOS elements
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const el = entry.target;
                        const delay = parseInt(el.dataset.aosDelay) || 0;
                        
                        setTimeout(() => {
                            el.style.opacity = '1';
                            el.style.transform = 'translateY(0)';
                        }, delay);
                        
                        observer.unobserve(el);
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            aosElements.forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
                observer.observe(el);
            });
        } else {
            // Fallback: show all elements
            aosElements.forEach(el => {
                el.style.opacity = '1';
                el.style.transform = 'translateY(0)';
            });
        }
    }
});
</script>
</body>
</html>