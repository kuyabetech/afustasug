<?php
// Active page detection
$current_page = basename($_SERVER['PHP_SELF']);
?>
<header class="navbar" id="navbar" role="banner">
    <div class="container">
        <div class="navbar-inner">
            <!-- Logo -->
            <a href="<?php echo SITE_URL; ?>" class="navbar-logo" aria-label="Home">
                <img src="<?php echo ASSETS_URL; ?>images/logo.png" alt="AFUSTA SUG Logo">
                <div class="navbar-brand">
                    <span class="brand-name">AFUSTA SUG</span>
                    <span class="brand-tagline">Empowering Students, Building the Future</span>
                </div>
            </a>
            
            <!-- Desktop Navigation -->
            <nav class="navbar-menu" role="navigation" aria-label="Main navigation">
                <a href="<?php echo SITE_URL; ?>" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Home</a>
                <a href="<?php echo SITE_URL; ?>about.php" class="<?php echo $current_page == 'about.php' ? 'active' : ''; ?>">About</a>
                <a href="<?php echo SITE_URL; ?>executives.php" class="<?php echo $current_page == 'executives.php' ? 'active' : ''; ?>">Executives</a>
                <a href="<?php echo SITE_URL; ?>senate.php" class="<?php echo $current_page == 'senate.php' ? 'active' : ''; ?>">Senate</a>
                <a href="<?php echo SITE_URL; ?>judiciary.php" class="<?php echo $current_page == 'judiciary.php' ? 'active' : ''; ?>">Judiciary</a>
                <a href="<?php echo SITE_URL; ?>news.php" class="<?php echo $current_page == 'news.php' ? 'active' : ''; ?>">News</a>
                <a href="<?php echo SITE_URL; ?>events.php" class="<?php echo $current_page == 'events.php' ? 'active' : ''; ?>">Events</a>
                <a href="<?php echo SITE_URL; ?>gallery.php" class="<?php echo $current_page == 'gallery.php' ? 'active' : ''; ?>">Gallery</a>
                <a href="<?php echo SITE_URL; ?>marketplace.php" class="<?php echo $current_page == 'marketplace.php' ? 'active' : ''; ?>">Marketplace</a>
                <a href="<?php echo SITE_URL; ?>nelfund.php" class="<?php echo $current_page == 'nelfund.php' ? 'active' : ''; ?>">NELFund</a>
                <a href="<?php echo SITE_URL; ?>contact.php" class="<?php echo $current_page == 'contact.php' ? 'active' : ''; ?>">Contact</a>
            </nav>
            
            <!-- Mobile Menu Button -->
            <button class="navbar-toggle" id="navbarToggle" aria-label="Toggle navigation menu" aria-expanded="false">
                <i class="fas fa-bars" id="toggleIcon"></i>
            </button>
        </div>
        
        <!-- Mobile Navigation -->
        <nav class="navbar-mobile" id="navbarMobile" role="navigation" aria-label="Mobile navigation">
            <div class="navbar-mobile-inner">
                <a href="<?php echo SITE_URL; ?>" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Home</a>
                <a href="<?php echo SITE_URL; ?>about.php" class="<?php echo $current_page == 'about.php' ? 'active' : ''; ?>">About</a>
                <a href="<?php echo SITE_URL; ?>executives.php" class="<?php echo $current_page == 'executives.php' ? 'active' : ''; ?>">Executives</a>
                <a href="<?php echo SITE_URL; ?>senate.php" class="<?php echo $current_page == 'senate.php' ? 'active' : ''; ?>">Senate</a>
                <a href="<?php echo SITE_URL; ?>judiciary.php" class="<?php echo $current_page == 'judiciary.php' ? 'active' : ''; ?>">Judiciary</a>
                <a href="<?php echo SITE_URL; ?>news.php" class="<?php echo $current_page == 'news.php' ? 'active' : ''; ?>">News</a>
                <a href="<?php echo SITE_URL; ?>events.php" class="<?php echo $current_page == 'events.php' ? 'active' : ''; ?>">Events</a>
                <a href="<?php echo SITE_URL; ?>gallery.php" class="<?php echo $current_page == 'gallery.php' ? 'active' : ''; ?>">Gallery</a>
                <a href="<?php echo SITE_URL; ?>marketplace.php" class="<?php echo $current_page == 'marketplace.php' ? 'active' : ''; ?>">Marketplace</a>
                <a href="<?php echo SITE_URL; ?>nelfund.php" class="<?php echo $current_page == 'nelfund.php' ? 'active' : ''; ?>">NELFund</a>
                <a href="<?php echo SITE_URL; ?>contact.php" class="<?php echo $current_page == 'contact.php' ? 'active' : ''; ?>">Contact</a>
                
                <!-- Quick Links in Mobile -->
                <hr class="navbar-mobile-divider">
                <div class="navbar-mobile-quick">
                    <a href="https://portal.afusta.edu.ng" target="_blank">
                        <i class="fas fa-external-link-alt"></i> School Portal
                    </a>
                    <a href="<?php echo SITE_URL; ?>resources.php">
                        <i class="fas fa-book"></i> Resources
                    </a>
                    <a href="<?php echo SITE_URL; ?>downloads.php">
                        <i class="fas fa-download"></i> Downloads
                    </a>
                </div>
            </div>
        </nav>
    </div>
</header>

<style>
/* =============================================
   NAVBAR STYLES - Pure CSS
   ============================================= */

.navbar {
    background: #064e3b;
    color: #ffffff;
    position: sticky;
    top: 0;
    z-index: 9998;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border-bottom: 2px solid rgba(251, 191, 36, 0.1);
}

.navbar.scrolled {
    background: rgba(2, 44, 34, 0.95);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
}

.navbar-inner {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    min-height: 70px;
}

/* Logo */
.navbar-logo {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    flex-shrink: 0;
}

.navbar-logo img {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    border: 2px solid #fbbf24;
    object-fit: cover;
}

.navbar-brand {
    display: flex;
    flex-direction: column;
}

.navbar-brand .brand-name {
    font-size: 1.25rem;
    font-weight: 800;
    letter-spacing: 0.5px;
    line-height: 1.2;
    color: #ffffff;
}

.navbar-brand .brand-tagline {
    font-size: 0.65rem;
    color: #fcd34d;
    font-weight: 500;
    letter-spacing: 0.3px;
}

/* Desktop Menu */
.navbar-menu {
    display: flex;
    align-items: center;
    gap: 4px;
}

.navbar-menu a {
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    position: relative;
}

.navbar-menu a:hover {
    color: #ffffff;
    background: rgba(255, 255, 255, 0.08);
}

.navbar-menu a.active {
    color: #fbbf24;
    background: rgba(251, 191, 36, 0.12);
}

.navbar-menu a.active::after {
    content: '';
    position: absolute;
    bottom: 2px;
    left: 50%;
    transform: translateX(-50%);
    width: 20px;
    height: 2px;
    background: #fbbf24;
    border-radius: 2px;
}

/* Mobile Toggle Button */
.navbar-toggle {
    display: none;
    background: none;
    border: none;
    color: #ffffff;
    font-size: 1.5rem;
    cursor: pointer;
    padding: 8px 10px;
    border-radius: 8px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.navbar-toggle:hover {
    background: rgba(255, 255, 255, 0.08);
}

.navbar-toggle:focus-visible {
    outline: 2px solid #fbbf24;
    outline-offset: 2px;
}

/* Mobile Menu */
.navbar-mobile {
    display: none;
    background: #064e3b;
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.navbar-mobile.open {
    max-height: 800px;
    padding-bottom: 16px;
}

.navbar-mobile-inner {
    display: flex;
    flex-direction: column;
    gap: 2px;
    padding-top: 8px;
}

.navbar-mobile-inner a {
    padding: 12px 16px;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 500;
    color: rgba(255, 255, 255, 0.8);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    text-decoration: none;
}

.navbar-mobile-inner a:hover {
    color: #ffffff;
    background: rgba(255, 255, 255, 0.06);
}

.navbar-mobile-inner a.active {
    color: #fbbf24;
    background: rgba(251, 191, 36, 0.1);
}

.navbar-mobile-divider {
    border: none;
    border-top: 1px solid rgba(255, 255, 255, 0.06);
    margin: 8px 16px;
}

.navbar-mobile-quick {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    padding: 0 16px;
}

.navbar-mobile-quick a {
    padding: 8px 14px;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 500;
    color: rgba(255, 255, 255, 0.7);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.navbar-mobile-quick a:hover {
    background: rgba(251, 191, 36, 0.15);
    color: #fbbf24;
}

.navbar-mobile-quick a i {
    font-size: 0.7rem;
}

/* Responsive */
@media (max-width: 1024px) {
    .navbar-menu {
        display: none;
    }
    
    .navbar-toggle {
        display: block;
    }
    
    .navbar-mobile {
        display: block;
    }
}

@media (max-width: 640px) {
    .navbar-brand .brand-tagline {
        display: none;
    }
    
    .navbar-logo img {
        width: 40px;
        height: 40px;
    }
    
    .navbar-brand .brand-name {
        font-size: 1rem;
    }
    
    .navbar-inner {
        min-height: 60px;
        padding: 8px 0;
    }
    
    .navbar-mobile-inner a {
        padding: 10px 14px;
        font-size: 0.85rem;
    }
}

/* Animation for mobile menu */
@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.navbar-mobile.open .navbar-mobile-inner a {
    animation: slideDown 0.3s ease forwards;
}

.navbar-mobile.open .navbar-mobile-inner a:nth-child(1) { animation-delay: 0.02s; }
.navbar-mobile.open .navbar-mobile-inner a:nth-child(2) { animation-delay: 0.04s; }
.navbar-mobile.open .navbar-mobile-inner a:nth-child(3) { animation-delay: 0.06s; }
.navbar-mobile.open .navbar-mobile-inner a:nth-child(4) { animation-delay: 0.08s; }
.navbar-mobile.open .navbar-mobile-inner a:nth-child(5) { animation-delay: 0.10s; }
.navbar-mobile.open .navbar-mobile-inner a:nth-child(6) { animation-delay: 0.12s; }
.navbar-mobile.open .navbar-mobile-inner a:nth-child(7) { animation-delay: 0.14s; }
.navbar-mobile.open .navbar-mobile-inner a:nth-child(8) { animation-delay: 0.16s; }
.navbar-mobile.open .navbar-mobile-inner a:nth-child(9) { animation-delay: 0.18s; }
.navbar-mobile.open .navbar-mobile-inner a:nth-child(10) { animation-delay: 0.20s; }
.navbar-mobile.open .navbar-mobile-inner a:nth-child(11) { animation-delay: 0.22s; }
</style>

<script>
// =============================================
// NAVBAR JAVASCRIPT - Pure Vanilla JS
// =============================================

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ---------- NAVBAR ----------
    const navbar = document.getElementById('navbar');
    const toggleBtn = document.getElementById('navbarToggle');
    const mobileMenu = document.getElementById('navbarMobile');
    const toggleIcon = document.getElementById('toggleIcon');
    
    let isMenuOpen = false;

    // Sticky navbar on scroll
    let lastScroll = 0;
    
    window.addEventListener('scroll', function() {
        const currentScroll = window.pageYOffset;
        
        if (currentScroll > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
        
        lastScroll = currentScroll;
    }, { passive: true });

    // Toggle mobile menu
    toggleBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        isMenuOpen = !isMenuOpen;
        mobileMenu.classList.toggle('open', isMenuOpen);
        toggleBtn.setAttribute('aria-expanded', isMenuOpen);
        toggleIcon.className = isMenuOpen ? 'fas fa-times' : 'fas fa-bars';
    });

    // Close mobile menu on link click
    mobileMenu.querySelectorAll('a').forEach(function(link) {
        link.addEventListener('click', function() {
            isMenuOpen = false;
            mobileMenu.classList.remove('open');
            toggleBtn.setAttribute('aria-expanded', 'false');
            toggleIcon.className = 'fas fa-bars';
        });
    });

    // Close mobile menu on outside click
    document.addEventListener('click', function(e) {
        if (isMenuOpen) {
            const navbarEl = document.querySelector('.navbar');
            if (navbarEl && !navbarEl.contains(e.target)) {
                isMenuOpen = false;
                mobileMenu.classList.remove('open');
                toggleBtn.setAttribute('aria-expanded', 'false');
                toggleIcon.className = 'fas fa-bars';
            }
        }
    });

    // Close mobile menu on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && isMenuOpen) {
            isMenuOpen = false;
            mobileMenu.classList.remove('open');
            toggleBtn.setAttribute('aria-expanded', 'false');
            toggleIcon.className = 'fas fa-bars';
            toggleBtn.focus();
        }
    });

    // ---------- ACTIVE NAV LINK ----------
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.navbar-menu a, .navbar-mobile-inner a:not(.navbar-mobile-quick a)');
    
    navLinks.forEach(function(link) {
        const href = link.getAttribute('href');
        if (href && href !== '#') {
            // Check if current URL matches link
            if (currentPath === href || 
                currentPath === '/' + href || 
                currentPath.endsWith('/' + href)) {
                link.classList.add('active');
            }
        }
    });

    console.log('✅ Navbar loaded successfully!');
});
</script>