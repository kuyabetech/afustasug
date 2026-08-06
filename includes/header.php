<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - <?php echo isset($pageTitle) ? $pageTitle : 'Empowering Students, Building the Future'; ?></title>
    
    <!-- Meta Tags -->
    <meta name="description" content="<?php echo SITE_TAGLINE; ?>">
    <meta name="keywords" content="AFUSTA, SUG, Student Union, Education, Nigeria">
    <meta name="author" content="AFUSTA SUG">
    <meta name="theme-color" content="#064e3b">
    
    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="<?php echo ASSETS_URL; ?>images/logo.jpeg">
    <link rel="apple-touch-icon" href="<?php echo ASSETS_URL; ?>images/apple-touch-icon.png">
    
    <!-- Font Awesome (CDN - lightweight icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- CSS (Pure CSS - No Tailwind) -->
    <style>
        /* =============================================
           AFUSTA SUG PORTAL - MASTER STYLES
           Pure CSS - No Framework Dependencies
           ============================================= */

        /* ---------- CSS Variables ---------- */
        :root {
            --primary: #064e3b;
            --primary-light: #047857;
            --primary-dark: #022c22;
            --primary-gradient: linear-gradient(135deg, #064e3b 0%, #047857 50%, #10b981 100%);
            --secondary: #fbbf24;
            --secondary-light: #fcd34d;
            --secondary-gradient: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            --white: #ffffff;
            --black: #000000;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            --shadow-md: 0 8px 15px -3px rgba(0,0,0,0.1);
            --shadow-lg: 0 20px 40px -5px rgba(0,0,0,0.15);
            --shadow-xl: 0 25px 50px -12px rgba(0,0,0,0.25);
            --radius: 12px;
            --radius-lg: 20px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        /* ---------- Reset & Base ---------- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-family);
            color: var(--gray-800);
            background: var(--gray-50);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        /* ---------- Container ---------- */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 20px;
        }

        @media (max-width: 640px) {
            .container {
                padding: 0 16px;
            }
        }

        /* ---------- Loading Screen ---------- */
        #loading-screen {
            position: fixed;
            inset: 0;
            background: var(--primary-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            transition: opacity 0.6s ease, visibility 0.6s ease;
        }

        #loading-screen.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader {
            text-align: center;
            color: var(--white);
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(255,255,255,0.1);
            border-top-color: var(--secondary);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin: 0 auto 16px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .loader p {
            font-size: 0.875rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            opacity: 0.7;
        }

        /* ---------- Back to Top ---------- */
        #back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--primary-gradient);
            color: var(--white);
            width: 50px;
            height: 50px;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.25rem;
            box-shadow: var(--shadow-lg);
            transition: var(--transition);
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #back-to-top.visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        #back-to-top:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-xl);
        }

        @media (max-width: 640px) {
            #back-to-top {
                bottom: 20px;
                right: 20px;
                width: 44px;
                height: 44px;
                font-size: 1rem;
            }
        }

        /* ---------- Navbar ---------- */
        .navbar {
            background: var(--primary-dark);
            color: var(--white);
            position: sticky;
            top: 0;
            z-index: 9998;
            transition: var(--transition);
            border-bottom: 2px solid rgba(251, 191, 36, 0.1);
        }

        .navbar.scrolled {
            background: rgba(2, 44, 34, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow-lg);
        }

        .navbar-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            min-height: 70px;
        }

        .navbar-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .navbar-logo img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 2px solid var(--secondary);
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
        }

        .navbar-brand .brand-tagline {
            font-size: 0.65rem;
            color: var(--secondary-light);
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-menu a {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: var(--transition);
            color: rgba(255,255,255,0.8);
            position: relative;
        }

        .navbar-menu a:hover {
            color: var(--white);
            background: rgba(255,255,255,0.08);
        }

        .navbar-menu a.active {
            color: var(--secondary);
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
            background: var(--secondary);
            border-radius: 2px;
        }

        /* Mobile Toggle */
        .navbar-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--white);
            font-size: 1.5rem;
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
            transition: var(--transition);
        }

        .navbar-toggle:hover {
            background: rgba(255,255,255,0.08);
        }

        /* Mobile Menu */
        .navbar-mobile {
            display: none;
            background: var(--primary-dark);
            padding: 16px 0;
            border-top: 1px solid rgba(255,255,255,0.05);
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .navbar-mobile.open {
            max-height: 600px;
        }

        .navbar-mobile-inner {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .navbar-mobile a {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            color: rgba(255,255,255,0.8);
            transition: var(--transition);
        }

        .navbar-mobile a:hover {
            color: var(--white);
            background: rgba(255,255,255,0.06);
        }

        .navbar-mobile a.active {
            color: var(--secondary);
            background: rgba(251, 191, 36, 0.1);
        }

        /* Mobile Quick Links */
        .navbar-mobile-divider {
            border: none;
            border-top: 1px solid rgba(255,255,255,0.06);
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
            background: rgba(255,255,255,0.05);
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            color: rgba(255,255,255,0.7);
            transition: var(--transition);
        }

        .navbar-mobile-quick a:hover {
            background: rgba(251, 191, 36, 0.15);
            color: var(--secondary);
        }

        /* Responsive Navbar */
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
        }

        /* ---------- Utility Classes ---------- */
        .text-center { text-align: center; }
        .text-white { color: var(--white); }
        .text-gray-600 { color: var(--gray-600); }
        .text-gray-700 { color: var(--gray-700); }
        .text-gray-800 { color: var(--gray-800); }
        .text-primary { color: var(--primary); }
        .text-secondary { color: var(--secondary); }
        
        .bg-white { background: var(--white); }
        .bg-gray-50 { background: var(--gray-50); }
        .bg-gray-100 { background: var(--gray-100); }
        .bg-primary { background: var(--primary); }
        .bg-secondary { background: var(--secondary); }
        
        .fw-300 { font-weight: 300; }
        .fw-400 { font-weight: 400; }
        .fw-500 { font-weight: 500; }
        .fw-600 { font-weight: 600; }
        .fw-700 { font-weight: 700; }
        .fw-800 { font-weight: 800; }
        .fw-900 { font-weight: 900; }

        .mt-1 { margin-top: 4px; }
        .mt-2 { margin-top: 8px; }
        .mt-3 { margin-top: 12px; }
        .mt-4 { margin-top: 16px; }
        .mt-5 { margin-top: 20px; }
        .mt-6 { margin-top: 24px; }
        
        .mb-1 { margin-bottom: 4px; }
        .mb-2 { margin-bottom: 8px; }
        .mb-3 { margin-bottom: 12px; }
        .mb-4 { margin-bottom: 16px; }
        .mb-5 { margin-bottom: 20px; }
        .mb-6 { margin-bottom: 24px; }

        .py-1 { padding-top: 4px; padding-bottom: 4px; }
        .py-2 { padding-top: 8px; padding-bottom: 8px; }
        .py-3 { padding-top: 12px; padding-bottom: 12px; }
        .py-4 { padding-top: 16px; padding-bottom: 16px; }
        .py-5 { padding-top: 20px; padding-bottom: 20px; }
        .py-6 { padding-top: 24px; padding-bottom: 24px; }

        .px-1 { padding-left: 4px; padding-right: 4px; }
        .px-2 { padding-left: 8px; padding-right: 8px; }
        .px-3 { padding-left: 12px; padding-right: 12px; }
        .px-4 { padding-left: 16px; padding-right: 16px; }
        .px-5 { padding-left: 20px; padding-right: 20px; }
        .px-6 { padding-left: 24px; padding-right: 24px; }

        /* ---------- Scrollbar ---------- */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--gray-100);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-light);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }

        /* ---------- Selection ---------- */
        ::selection {
            background: var(--secondary);
            color: var(--primary-dark);
        }

        /* ---------- Focus ---------- */
        :focus-visible {
            outline: 2px solid var(--secondary);
            outline-offset: 2px;
        }
    </style>
</head>
<body>
    <!-- Loading Screen -->
    <div id="loading-screen" role="status" aria-label="Loading">
        <div class="loader">
            <div class="spinner"></div>
            <p>Loading...</p>
        </div>
    </div>

    <!-- Back to Top Button -->
    <button id="back-to-top" aria-label="Back to top">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Navbar -->
    <header class="navbar" id="navbar" role="banner">
        <div class="container">
            <div class="navbar-inner">
                <!-- Logo -->
                <a href="<?php echo SITE_URL; ?>" class="navbar-logo" aria-label="Home">
                    <img src="<?php echo ASSETS_URL; ?>images/logo.jpeg" alt="AFUSTA SUG Logo">
                    <div class="navbar-brand">
                        <span class="brand-name">SUG AFUSTA</span>
                        <span class="brand-tagline">Empowering Students, Building the Future</span>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <nav class="navbar-menu" role="navigation" aria-label="Main navigation">
                    <?php
                    $current_page = basename($_SERVER['PHP_SELF']);
                    $nav_items = [
                        'index.php' => 'Home',
                        'about.php' => 'About',
                        'executives.php' => 'Executives',
                        'senate.php' => 'Senate',
                        'judiciary.php' => 'Judiciary',
                        'news.php' => 'News',
                        'events.php' => 'Events',
                        'gallery.php' => 'Gallery',
                        'marketplace.php' => 'Marketplace',
                        'nelfund.php' => 'NELFund',
                        'contact.php' => 'Contact'
                    ];
                    foreach ($nav_items as $file => $label):
                        $is_active = ($current_page === $file) ? 'active' : '';
                    ?>
                    <a href="<?php echo SITE_URL . $file; ?>" class="<?php echo $is_active; ?>">
                        <?php echo $label; ?>
                    </a>
                    <?php endforeach; ?>
                </nav>

                <!-- Mobile Toggle -->
                <button class="navbar-toggle" id="navbarToggle" aria-label="Toggle navigation menu" aria-expanded="false">
                    <i class="fas fa-bars" id="toggleIcon"></i>
                </button>
            </div>

            <!-- Mobile Menu -->
            <nav class="navbar-mobile" id="navbarMobile" role="navigation" aria-label="Mobile navigation">
                <div class="navbar-mobile-inner">
                    <?php foreach ($nav_items as $file => $label):
                        $is_active = ($current_page === $file) ? 'active' : '';
                    ?>
                    <a href="<?php echo SITE_URL . $file; ?>" class="<?php echo $is_active; ?>">
                        <?php echo $label; ?>
                    </a>
                    <?php endforeach; ?>
                    
                    <hr class="navbar-mobile-divider">
                    
                    <div class="navbar-mobile-quick">
                        <a href="https://ksusta.safrecords.com/login" target="_blank">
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

    <!-- ============================================= -->
    <!-- JAVASCRIPT                                   -->
    <!-- ============================================= -->
    <script>
        // =============================================
        // AFUSTA SUG PORTAL - MASTER JAVASCRIPT
        // Pure Vanilla JS - No Dependencies
        // =============================================

        document.addEventListener('DOMContentLoaded', function() {
            'use strict';

            // ---------- LOADING SCREEN ----------
            const loadingScreen = document.getElementById('loading-screen');
            
            window.addEventListener('load', function() {
                setTimeout(function() {
                    loadingScreen.classList.add('hidden');
                }, 500);
            });

            // Fallback: hide loading screen after 3 seconds
            setTimeout(function() {
                if (!loadingScreen.classList.contains('hidden')) {
                    loadingScreen.classList.add('hidden');
                }
            }, 3000);

            // ---------- BACK TO TOP ----------
            const backToTop = document.getElementById('back-to-top');
            
            window.addEventListener('scroll', function() {
                if (window.scrollY > 300) {
                    backToTop.classList.add('visible');
                } else {
                    backToTop.classList.remove('visible');
                }
            });

            backToTop.addEventListener('click', function() {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });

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
            });

            // Toggle mobile menu
            toggleBtn.addEventListener('click', function() {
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
                    const navbar = document.querySelector('.navbar');
                    if (!navbar.contains(e.target)) {
                        isMenuOpen = false;
                        mobileMenu.classList.remove('open');
                        toggleBtn.setAttribute('aria-expanded', 'false');
                        toggleIcon.className = 'fas fa-bars';
                    }
                }
            });

            // ---------- SMOOTH SCROLL ----------
            document.querySelectorAll('a[href^="#"]:not([href="#"])').forEach(function(anchor) {
                anchor.addEventListener('click', function(e) {
                    const targetId = this.getAttribute('href');
                    const target = document.querySelector(targetId);
                    
                    if (target) {
                        e.preventDefault();
                        const headerHeight = document.querySelector('.navbar')?.offsetHeight || 0;
                        const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;
                        
                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // ---------- ACTIVE NAV LINK ----------
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.navbar-menu a, .navbar-mobile a');
            
            navLinks.forEach(function(link) {
                const href = link.getAttribute('href');
                if (href && currentPath.includes(href.replace(/^\.\//, ''))) {
                    link.classList.add('active');
                }
            });

            // ---------- KEYBOARD NAVIGATION ----------
            document.addEventListener('keydown', function(e) {
                // Escape key closes mobile menu
                if (e.key === 'Escape' && isMenuOpen) {
                    isMenuOpen = false;
                    mobileMenu.classList.remove('open');
                    toggleBtn.setAttribute('aria-expanded', 'false');
                    toggleIcon.className = 'fas fa-bars';
                }
            });

            // ---------- CONSOLE ----------
            console.log('✅ AFUSTA SUG Portal loaded successfully!');
            console.log('📱 Built with pure CSS & Vanilla JS');
            console.log('🚀 No frameworks or external dependencies');

        });
    </script>