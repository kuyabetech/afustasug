<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" type="image/jpeg" href="<?php echo ASSETS_URL; ?>images/logo.jpeg">
    <style>
        /* =============================================
           ADMIN PANEL - Master Styles
           ============================================= */
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f3f4f6;
            color: #1f2937;
            display: flex;
            min-height: 100vh;
        }
        
        /* ---------- Sidebar ---------- */
        .sidebar {
            width: 260px;
            background: #064e3b;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            overflow-y: auto;
            z-index: 100;
            transition: transform 0.3s ease;
        }
        
        .sidebar::-webkit-scrollbar {
            width: 4px;
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.2);
            border-radius: 4px;
        }
        
        .sidebar-brand {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        
        .sidebar-brand img {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            border: 2px solid #fbbf24;
            margin-bottom: 8px;
        }
        
        .sidebar-brand h2 {
            color: #ffffff;
            font-size: 1.1rem;
            font-weight: 700;
            margin: 0;
        }
        
        .sidebar-brand p {
            color: rgba(255,255,255,0.5);
            font-size: 0.7rem;
            margin: 0;
        }
        
        .sidebar-nav {
            padding: 12px 12px 20px;
        }
        
        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            border-radius: 8px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-bottom: 2px;
        }
        
        .sidebar-nav a:hover {
            background: rgba(255,255,255,0.08);
            color: #ffffff;
        }
        
        .sidebar-nav a.active {
            background: rgba(251,191,36,0.15);
            color: #fbbf24;
        }
        
        .sidebar-nav a i {
            width: 20px;
            text-align: center;
            font-size: 0.95rem;
        }
        
        .sidebar-nav .nav-divider {
            height: 1px;
            background: rgba(255,255,255,0.06);
            margin: 8px 16px;
        }
        
        .sidebar-nav .nav-label {
            color: rgba(255,255,255,0.3);
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 8px 16px 4px;
            font-weight: 600;
        }
        
        /* ---------- Main Content ---------- */
        .main-content {
            margin-left: 260px;
            flex: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .topbar {
            background: #ffffff;
            padding: 16px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.06);
            position: sticky;
            top: 0;
            z-index: 50;
        }
        
        .topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .topbar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.25rem;
            color: #4b5563;
            cursor: pointer;
            padding: 4px;
        }
        
        .topbar-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }
        
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .topbar-user {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            color: #4b5563;
        }
        
        .topbar-user .avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #064e3b;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.8rem;
        }
        
        .topbar-logout {
            color: #dc2626;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .topbar-logout:hover {
            color: #b91c1c;
        }
        
        .content {
            padding: 24px 30px 40px;
            flex: 1;
        }
        
        /* ---------- Flash Messages ---------- */
        .flash-message {
            padding: 12px 18px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .flash-message.success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        
        .flash-message.error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        
        .flash-message i {
            font-size: 1.1rem;
        }
        
        /* ---------- Responsive ---------- */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .topbar-toggle {
                display: block;
            }
            .content {
                padding: 20px;
            }
        }
        
        @media (max-width: 640px) {
            .topbar {
                padding: 12px 16px;
            }
            .topbar-title {
                font-size: 0.95rem;
            }
            .topbar-user span {
                display: none;
            }
            .content {
                padding: 16px;
            }
        }
        
        /* ---------- Overlay ---------- */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            z-index: 99;
        }
        
        .sidebar-overlay.active {
            display: block;
        }
    </style>
</head>
<body>
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <img src="<?php echo ASSETS_URL; ?>images/logo.jpeg" alt="AFUSTA SUG">
            <h2>SUG AFUSTA</h2>
            <p>Admin Panel</p>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-label">Main</div>
            <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                <i class="fas fa-dashboard"></i> Dashboard
            </a>
            
            <div class="nav-label">Content</div>
            <a href="news.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'news.php') !== false ? 'active' : ''; ?>">
                <i class="fas fa-newspaper"></i> News
            </a>
            <a href="events.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'events.php') !== false ? 'active' : ''; ?>">
                <i class="fas fa-calendar"></i> Events
            </a>
            <a href="gallery.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'gallery.php') !== false ? 'active' : ''; ?>">
                <i class="fas fa-images"></i> Gallery
            </a>
            <a href="downloads.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'downloads.php') !== false ? 'active' : ''; ?>">
                <i class="fas fa-download"></i> Downloads
            </a>
            <a href="slider.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'slider.php') !== false ? 'active' : ''; ?>">
                <i class="fas fa-sliders-h"></i> Slider
            </a>
            <a href="announcements.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'announcements.php') !== false ? 'active' : ''; ?>">
                <i class="fas fa-bullhorn"></i> Announcements
            </a>
            
            <div class="nav-label">People</div>
            <a href="executives.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'executives.php') !== false ? 'active' : ''; ?>">
                <i class="fas fa-user-tie"></i> Executives
            </a>
            <a href="senate.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'senate.php') !== false ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> Senate
            </a>
            <a href="judiciary.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'judiciary.php') !== false ? 'active' : ''; ?>">
                <i class="fas fa-gavel"></i> Judiciary
            </a>
            
            <div class="nav-label">Services</div>
            <a href="marketplace.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'marketplace.php') !== false ? 'active' : ''; ?>">
                <i class="fas fa-store"></i> Marketplace
            </a>
            <a href="scholarships.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'scholarships.php') !== false ? 'active' : ''; ?>">
                <i class="fas fa-trophy"></i> Scholarships
            </a>
            <a href="nelfund.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'nelfund.php') !== false ? 'active' : ''; ?>">
                <i class="fas fa-hand-holding-usd"></i> NELFund
            </a>
            <a href="sponsors.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'sponsors.php') !== false ? 'active' : ''; ?>">
                <i class="fas fa-handshake"></i> Sponsors
            </a>
            
            <div class="nav-label">System</div>
            <a href="messages.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'messages.php') !== false ? 'active' : ''; ?>">
                <i class="fas fa-envelope"></i> Messages
                <?php 
                $unread = dbCount('contact_messages', "status = 'unread'");
                if ($unread > 0): ?>
                <span style="background:#dc2626;color:#fff;border-radius:50%;padding:1px 8px;font-size:0.65rem;margin-left:auto;"><?php echo $unread; ?></span>
                <?php endif; ?>
            </a>
            <a href="settings.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'settings.php') !== false ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i> Settings
            </a>
            <a href="backup.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'backup.php') !== false ? 'active' : ''; ?>">
                <i class="fas fa-database"></i> Backup
            </a>
            <a href="profile.php" class="<?php echo strpos($_SERVER['PHP_SELF'], 'profile.php') !== false ? 'active' : ''; ?>">
                <i class="fas fa-user"></i> Profile
            </a>
            
            <div class="nav-divider"></div>
            <a href="logout.php" style="color:#f87171;">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </aside>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <header class="topbar">
            <div class="topbar-left">
                <button class="topbar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="topbar-title"><?php echo $pageTitle ?? 'Dashboard'; ?></h1>
            </div>
            <div class="topbar-right">
                <div class="topbar-user">
                    <div class="avatar"><?php echo substr($_SESSION['admin_name'] ?? 'A', 0, 1); ?></div>
                    <span><?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></span>
                </div>
                <a href="logout.php" class="topbar-logout">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </header>
        
        <!-- Content -->
        <div class="content">