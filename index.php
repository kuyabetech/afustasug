<?php
// =====================================================
// AFUSTA SUG PORTAL - Home Page
// =====================================================

require_once 'config/config.php';
require_once 'includes/functions.php';

$pageTitle = 'Home';

// Get latest news
$news = dbGetAll(
    "SELECT n.*, c.name as category_name 
     FROM news n 
     LEFT JOIN news_categories c ON n.category_id = c.id 
     WHERE n.status = 'published' 
     ORDER BY n.published_at DESC 
     LIMIT 6"
);

// Get upcoming events
$events = dbGetAll(
    "SELECT * FROM events 
     WHERE status IN ('upcoming', 'ongoing') 
     ORDER BY event_date ASC 
     LIMIT 4"
);

// Get slider items
$slides = dbGetAll(
    "SELECT * FROM homepage_slider 
     WHERE status = 'active' 
     ORDER BY order_position ASC"
);

// Get announcements
$announcements = dbGetAll(
    "SELECT * FROM announcements 
     WHERE status = 'active' 
     AND (starts_at IS NULL OR starts_at <= NOW()) 
     AND (expires_at IS NULL OR expires_at >= NOW()) 
     ORDER BY 
         CASE priority 
             WHEN 'urgent' THEN 1 
             WHEN 'high' THEN 2 
             WHEN 'medium' THEN 3 
             ELSE 4 
         END 
     LIMIT 5"
);

// Get statistics
$stats = [
    'students' => dbCount('senators') + 12000,
    'executives' => dbCount('executives', "status = 'active'"),
    'events' => dbCount('events', "status IN ('upcoming', 'ongoing')"),
    'businesses' => dbCount('marketplace', "status = 'active'")
];

// Get marketplace highlights
$businesses = dbGetAll(
    "SELECT m.*, c.name as category_name 
     FROM marketplace m 
     LEFT JOIN business_categories c ON m.category_id = c.id 
     WHERE m.status = 'active' AND m.featured = 1 
     ORDER BY m.created_at DESC 
     LIMIT 6"
);

// Get gallery items
$gallery = dbGetAll(
    "SELECT * FROM gallery 
     WHERE status = 'active' 
     ORDER BY created_at DESC 
     LIMIT 8"
);

include 'includes/header.php';
// include 'includes/navbar.php';
?>

<!-- ============================================= -->
<!-- HERO SLIDER SECTION - ENHANCED              -->
<!-- ============================================= -->
<section class="hero-slider" id="heroSlider">
    <?php if (!empty($slides)): ?>
        <?php foreach ($slides as $index => $slide): ?>
        <div class="slide <?php echo $index === 0 ? 'active' : ''; ?>" 
             style="background-image: url('<?php echo UPLOADS_URL . $slide['image']; ?>');">
            <div class="slide-overlay">
                <div class="slide-content">
                    <?php if ($slide['title']): ?>
                    <h1 class="slide-title"><?php echo escape($slide['title']); ?></h1>
                    <?php endif; ?>
                    <?php if ($slide['subtitle']): ?>
                    <p class="slide-subtitle"><?php echo escape($slide['subtitle']); ?></p>
                    <?php endif; ?>
                    <?php if ($slide['description']): ?>
                    <p class="slide-description"><?php echo escape($slide['description']); ?></p>
                    <?php endif; ?>
                    <?php if ($slide['button_text'] && $slide['button_link']): ?>
                    <a href="<?php echo escape($slide['button_link']); ?>" class="slide-btn">
                        <?php echo escape($slide['button_text']); ?>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
        <!-- Slider Controls -->
        <button class="slider-btn slider-prev" aria-label="Previous slide">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button class="slider-btn slider-next" aria-label="Next slide">
            <i class="fas fa-chevron-right"></i>
        </button>
        
        <!-- Slider Dots -->
        <div class="slider-dots">
            <?php foreach ($slides as $index => $slide): ?>
            <button class="dot <?php echo $index === 0 ? 'active' : ''; ?>" 
                    data-index="<?php echo $index; ?>" 
                    aria-label="Go to slide <?php echo $index + 1; ?>"></button>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <!-- Default Hero -->
        <div class="slide active" style="background-image: url('<?php echo ASSETS_URL; ?>images/hero-bg.jpg');">
            <div class="slide-overlay">
                <div class="slide-content">
                    <h1 class="slide-title">Welcome to AFUSTA SUG</h1>
                    <p class="slide-subtitle">Empowering Students, Building the Future</p>
                    <p class="slide-description">The Student Union Government of Abdullahi Fodio University of Science and Technology, Aliero</p>
                    <a href="<?php echo SITE_URL; ?>about.php" class="slide-btn">Learn More</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>

<!-- ============================================= -->
<!-- ANNOUNCEMENTS TICKER                        -->
<!-- ============================================= -->
<?php if (!empty($announcements)): ?>
<section class="announcement-bar">
    <div class="container">
        <div class="announcement-wrapper">
            <span class="announcement-label">
                <i class="fas fa-bullhorn"></i> Announcements:
            </span>
            <div class="announcement-ticker">
                <div class="ticker-track">
                    <?php foreach ($announcements as $announcement): ?>
                    <span class="ticker-item">
                        <?php if ($announcement['priority'] === 'urgent'): ?>
                        <span class="urgent-badge">URGENT</span>
                        <?php endif; ?>
                        <?php echo escape($announcement['title']); ?>
                    </span>
                    <?php endforeach; ?>
                    <!-- Duplicate for seamless loop -->
                    <?php foreach ($announcements as $announcement): ?>
                    <span class="ticker-item">
                        <?php if ($announcement['priority'] === 'urgent'): ?>
                        <span class="urgent-badge">URGENT</span>
                        <?php endif; ?>
                        <?php echo escape($announcement['title']); ?>
                    </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================= -->
<!-- WELCOME SECTION                            -->
<!-- ============================================= -->
<section class="welcome-section" data-aos="fade-up">
    <div class="container">
        <div class="welcome-grid">
            <div class="welcome-content">
                <span class="section-tag">Welcome to</span>
                <h2 class="section-title">AFUSTA Student Union Government</h2>
                <p class="welcome-text">
                    The Student Union Government of Abdullahi Fodio University of Science and Technology, 
                    Aliero is the apex representative body of all students, dedicated to protecting 
                    students' rights, promoting welfare, and fostering academic excellence.
                </p>
                <p class="welcome-text">
                    We are committed to transparent leadership, student empowerment, and building a 
                    vibrant campus community where every student can thrive.
                </p>
                <div class="welcome-buttons">
                    <a href="<?php echo SITE_URL; ?>about.php" class="btn-primary">Read More</a>
                    <a href="<?php echo SITE_URL; ?>contact.php" class="btn-outline">Contact Us</a>
                </div>
            </div>
            
            <div class="president-card" data-aos="fade-left">
                <?php
                $president = dbGetOne(
                    "SELECT * FROM executives 
                     WHERE position LIKE '%President%' AND status = 'active' 
                     LIMIT 1"
                );
                ?>
                <?php if ($president): ?>
                <div class="president-profile">
                    <div class="president-image-wrapper">
                        <img src="<?php echo getImage($president['photo']); ?>" 
                             alt="<?php echo escape($president['full_name']); ?>" 
                             class="president-image">
                        <div class="president-badge">SUG President</div>
                    </div>
                    <h3 class="president-name"><?php echo escape($president['full_name']); ?></h3>
                    <p class="president-position"><?php echo escape($president['position']); ?></p>
                    <blockquote class="president-quote">
                        "<?php echo escape(truncateText($president['biography'], 120)); ?>"
                    </blockquote>
                </div>
                <?php else: ?>
                <div class="president-placeholder">
                    <i class="fas fa-user-tie"></i>
                    <h3>Student Union President</h3>
                    <p>Coming soon...</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- ============================================= -->
<!-- QUICK SERVICES                              -->
<!-- ============================================= -->
<section class="quick-services">
    <div class="container">
        <div class="services-grid">
            <?php
            $services = [
                ['url' => 'https://portal.afusta.edu.ng', 'icon' => 'fa-graduation-cap', 'label' => 'School Portal', 'color' => '#047857'],
                ['url' => SITE_URL . 'resources.php', 'icon' => 'fa-calendar-alt', 'label' => 'Academic Calendar', 'color' => '#2563eb'],
                ['url' => SITE_URL . 'resources.php', 'icon' => 'fa-book', 'label' => 'Library', 'color' => '#7c3aed'],
                ['url' => SITE_URL . 'downloads.php', 'icon' => 'fa-file-pdf', 'label' => 'Downloads', 'color' => '#dc2626'],
                ['url' => SITE_URL . 'nelfund.php', 'icon' => 'fa-hand-holding-usd', 'label' => 'NELFund', 'color' => '#059669'],
                ['url' => SITE_URL . 'scholarships.php', 'icon' => 'fa-trophy', 'label' => 'Scholarships', 'color' => '#d97706'],
                ['url' => SITE_URL . 'contact.php', 'icon' => 'fa-comment-dots', 'label' => 'Complaint', 'color' => '#8b5cf6'],
                ['url' => SITE_URL . 'marketplace.php', 'icon' => 'fa-store', 'label' => 'Marketplace', 'color' => '#f59e0b']
            ];
            foreach ($services as $service): ?>
            <a href="<?php echo $service['url']; ?>" 
               target="<?php echo strpos($service['url'], 'http') === 0 ? '_blank' : '_self'; ?>" 
               class="service-card">
                <div class="service-icon" style="background: <?php echo $service['color']; ?>20; color: <?php echo $service['color']; ?>;">
                    <i class="fas <?php echo $service['icon']; ?>"></i>
                </div>
                <p class="service-label"><?php echo $service['label']; ?></p>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================= -->
<!-- STATISTICS COUNTER                          -->
<!-- ============================================= -->
<section class="stats-section" data-aos="fade-up">
    <div class="container">
        <div class="stats-grid">
            <?php
            $statItems = [
                ['icon' => 'fa-users', 'count' => number_format($stats['students']), 'label' => 'Students', 'color' => '#fbbf24'],
                ['icon' => 'fa-user-tie', 'count' => $stats['executives'], 'label' => 'Executives', 'color' => '#34d399'],
                ['icon' => 'fa-calendar-check', 'count' => $stats['events'], 'label' => 'Events', 'color' => '#60a5fa'],
                ['icon' => 'fa-store', 'count' => $stats['businesses'], 'label' => 'Businesses', 'color' => '#f472b6']
            ];
            foreach ($statItems as $stat): ?>
            <div class="stat-card" data-aos="zoom-in">
                <div class="stat-icon" style="color: <?php echo $stat['color']; ?>;">
                    <i class="fas <?php echo $stat['icon']; ?>"></i>
                </div>
                <div class="stat-number counter" data-target="<?php echo preg_replace('/[^0-9]/', '', $stat['count']); ?>">
                    0
                </div>
                <p class="stat-label"><?php echo $stat['label']; ?></p>
                <div class="stat-bar" style="background: <?php echo $stat['color']; ?>;"></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================= -->
<!-- LATEST NEWS                                 -->
<!-- ============================================= -->
<section class="news-section">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="section-tag">Stay Informed</span>
                <h2 class="section-title">Latest News</h2>
            </div>
            <a href="<?php echo SITE_URL; ?>news.php" class="view-all">
                View All <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        
        <div class="news-grid">
            <?php foreach ($news as $item): ?>
            <article class="news-card" data-aos="fade-up">
                <?php if ($item['image']): ?>
                <div class="news-image">
                    <img src="<?php echo getImage($item['image']); ?>" 
                         alt="<?php echo escape($item['title']); ?>">
                    <?php if ($item['category_name']): ?>
                    <span class="news-category"><?php echo escape($item['category_name']); ?></span>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                <div class="news-body">
                    <h3 class="news-title">
                        <a href="<?php echo SITE_URL; ?>news-details.php?slug=<?php echo $item['slug']; ?>">
                            <?php echo escape($item['title']); ?>
                        </a>
                    </h3>
                    <p class="news-excerpt"><?php echo escape(truncateText($item['excerpt'] ?: strip_tags($item['content']), 120)); ?></p>
                    <div class="news-meta">
                        <span><i class="far fa-calendar-alt"></i> <?php echo formatDate($item['published_at']); ?></span>
                        <span><i class="far fa-eye"></i> <?php echo $item['views']; ?></span>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
            
            <?php if (empty($news)): ?>
            <div class="empty-state">
                <i class="fas fa-newspaper"></i>
                <p>No news articles found. Check back later!</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ============================================= -->
<!-- UPCOMING EVENTS                             -->
<!-- ============================================= -->
<section class="events-section">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="section-tag">Don't Miss Out</span>
                <h2 class="section-title">Upcoming Events</h2>
            </div>
            <a href="<?php echo SITE_URL; ?>events.php" class="view-all">
                View All <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        
        <div class="events-grid">
            <?php foreach ($events as $event): ?>
            <div class="event-card" data-aos="fade-up">
                <div class="event-date">
                    <span class="event-day"><?php echo date('d', strtotime($event['event_date'])); ?></span>
                    <span class="event-month"><?php echo date('M', strtotime($event['event_date'])); ?></span>
                </div>
                <div class="event-details">
                    <?php if ($event['image']): ?>
                    <img src="<?php echo getImage($event['image']); ?>" 
                         alt="<?php echo escape($event['title']); ?>" 
                         class="event-image">
                    <?php endif; ?>
                    <div class="event-info">
                        <h3 class="event-title">
                            <a href="<?php echo SITE_URL; ?>events.php"><?php echo escape($event['title']); ?></a>
                        </h3>
                        <?php if ($event['venue']): ?>
                        <p class="event-venue"><i class="fas fa-map-marker-alt"></i> <?php echo escape($event['venue']); ?></p>
                        <?php endif; ?>
                        <?php if ($event['event_time']): ?>
                        <p class="event-time"><i class="far fa-clock"></i> <?php echo date('g:i A', strtotime($event['event_time'])); ?></p>
                        <?php endif; ?>
                        <span class="event-status <?php echo $event['status']; ?>">
                            <?php echo ucfirst($event['status']); ?>
                        </span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            
            <?php if (empty($events)): ?>
            <div class="empty-state">
                <i class="fas fa-calendar-times"></i>
                <p>No upcoming events. Stay tuned!</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ============================================= -->
<!-- MARKETPLACE HIGHLIGHTS                      -->
<!-- ============================================= -->
<section class="marketplace-section">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="section-tag">Support Student Entrepreneurs</span>
                <h2 class="section-title">Student Marketplace</h2>
            </div>
            <a href="<?php echo SITE_URL; ?>marketplace.php" class="view-all">
                Explore All <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        
        <div class="marketplace-grid">
            <?php foreach ($businesses as $business): ?>
            <div class="business-card" data-aos="fade-up">
                <div class="business-logo">
                    <?php if ($business['logo']): ?>
                    <img src="<?php echo getImage($business['logo']); ?>" 
                         alt="<?php echo escape($business['business_name']); ?>">
                    <?php else: ?>
                    <i class="fas fa-store"></i>
                    <?php endif; ?>
                    <?php if ($business['verified']): ?>
                    <span class="verified-badge"><i class="fas fa-check-circle"></i></span>
                    <?php endif; ?>
                </div>
                <h4 class="business-name"><?php echo escape($business['business_name']); ?></h4>
                <p class="business-category"><?php echo escape($business['category_name']); ?></p>
            </div>
            <?php endforeach; ?>
            
            <?php if (empty($businesses)): ?>
            <div class="empty-state">
                <i class="fas fa-store"></i>
                <p>No businesses listed yet. Check back soon!</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ============================================= -->
<!-- GALLERY PREVIEW                             -->
<!-- ============================================= -->
<section class="gallery-section">
    <div class="container">
        <div class="section-header">
            <div>
                <span class="section-tag">Memories</span>
                <h2 class="section-title">Photo Gallery</h2>
            </div>
            <a href="<?php echo SITE_URL; ?>gallery.php" class="view-all">
                View All <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        
        <div class="gallery-grid">
            <?php foreach ($gallery as $item): ?>
            <div class="gallery-item" data-aos="zoom-in">
                <img src="<?php echo getImage($item['image']); ?>" 
                     alt="<?php echo escape($item['title']); ?>">
                <?php if ($item['title']): ?>
                <div class="gallery-overlay">
                    <p><?php echo escape($item['title']); ?></p>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================= -->
<!-- NEWSLETTER SECTION                          -->
<!-- ============================================= -->
<section class="newsletter-section">
    <div class="container">
        <div class="newsletter-wrapper" data-aos="fade-up">
            <div class="newsletter-content">
                <h2 class="newsletter-title">Stay Connected</h2>
                <p class="newsletter-text">
                    Subscribe to our newsletter for the latest updates, announcements, and opportunities.
                </p>
                <form action="<?php echo SITE_URL; ?>subscribe.php" method="POST" class="newsletter-form">
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Enter your email address" required>
                        <button type="submit" class="subscribe-btn">
                            Subscribe <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- ============================================= -->
<!-- STYLES                                      -->
<!-- ============================================= -->
<style>
/* =============================================
   AFUSTA SUG PORTAL - HOME PAGE STYLES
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
    --shadow-sm: 0 1px 2px 0 rgba(0,0,0,0.05);
    --shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    --shadow-md: 0 8px 15px -3px rgba(0,0,0,0.1);
    --shadow-lg: 0 20px 40px -5px rgba(0,0,0,0.15);
    --shadow-xl: 0 25px 50px -12px rgba(0,0,0,0.25);
    --radius: 12px;
    --radius-lg: 20px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* ---------- Container ---------- */
.container {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 20px;
}

/* ---------- Section Tags ---------- */
.section-tag {
    display: inline-block;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--secondary);
    background: rgba(251, 191, 36, 0.15);
    padding: 4px 12px;
    border-radius: 20px;
    margin-bottom: 8px;
}

.section-title {
    font-size: 2.25rem;
    font-weight: 800;
    color: var(--primary);
    margin: 0 0 4px 0;
    line-height: 1.2;
}

@media (max-width: 768px) {
    .section-title {
        font-size: 1.75rem;
    }
}

/* ---------- Section Header ---------- */
.section-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 40px;
    flex-wrap: wrap;
    gap: 16px;
}

.view-all {
    color: var(--primary);
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: var(--transition);
}

.view-all:hover {
    color: var(--secondary);
    transform: translateX(4px);
}

.view-all i {
    transition: var(--transition);
}

/* ============================================= */
/* 1. HERO SLIDER                              */
/* ============================================= */
.hero-slider {
    position: relative;
    width: 100%;
    height: 100vh;
    min-height: 500px;
    max-height: 800px;
    overflow: hidden;
    background: var(--primary-dark);
}

.slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    opacity: 0;
    transition: opacity 1.2s ease-in-out;
    z-index: 1;
}

.slide.active {
    opacity: 1;
    z-index: 2;
}

.slide-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.55);
    background: linear-gradient(135deg, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
}

.slide-content {
    text-align: center;
    color: var(--white);
    padding: 0 20px;
    max-width: 900px;
    animation: slideUp 1s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.slide-title {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 16px;
    line-height: 1.1;
    text-shadow: 0 4px 20px rgba(0,0,0,0.3);
}

.slide-subtitle {
    font-size: 1.5rem;
    color: var(--secondary);
    margin-bottom: 16px;
    font-weight: 500;
}

.slide-description {
    font-size: 1.125rem;
    color: rgba(255,255,255,0.85);
    margin-bottom: 32px;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.7;
}

.slide-btn {
    display: inline-block;
    background: var(--secondary-gradient);
    color: var(--primary-dark);
    padding: 14px 40px;
    border-radius: 50px;
    font-weight: 700;
    text-decoration: none;
    transition: var(--transition);
    box-shadow: 0 8px 25px rgba(251, 191, 36, 0.35);
}

.slide-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(251, 191, 36, 0.5);
}

@media (max-width: 768px) {
    .slide-title {
        font-size: 2.25rem;
    }
    .slide-subtitle {
        font-size: 1.125rem;
    }
    .slide-description {
        font-size: 0.95rem;
    }
}

/* Slider Controls */
.slider-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 10;
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    color: var(--white);
    width: 52px;
    height: 52px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: var(--transition);
    font-size: 1.25rem;
}

.slider-btn:hover {
    background: rgba(255,255,255,0.25);
    transform: translateY(-50%) scale(1.05);
}

.slider-prev {
    left: 24px;
}

.slider-next {
    right: 24px;
}

@media (max-width: 640px) {
    .slider-btn {
        width: 40px;
        height: 40px;
        font-size: 0.875rem;
    }
    .slider-prev {
        left: 12px;
    }
    .slider-next {
        right: 12px;
    }
}

/* Slider Dots */
.slider-dots {
    position: absolute;
    bottom: 32px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 10;
    display: flex;
    gap: 12px;
}

.dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: rgba(255,255,255,0.4);
    border: none;
    cursor: pointer;
    transition: var(--transition);
    padding: 0;
}

.dot:hover {
    background: rgba(255,255,255,0.7);
    transform: scale(1.2);
}

.dot.active {
    background: var(--secondary);
    width: 32px;
    border-radius: 6px;
}

/* ============================================= */
/* 2. ANNOUNCEMENT BAR                         */
/* ============================================= */
.announcement-bar {
    background: var(--secondary-gradient);
    padding: 10px 0;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.announcement-wrapper {
    display: flex;
    align-items: center;
    gap: 16px;
    overflow: hidden;
}

.announcement-label {
    font-weight: 700;
    color: var(--primary-dark);
    white-space: nowrap;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.875rem;
}

.announcement-ticker {
    flex: 1;
    overflow: hidden;
    position: relative;
}

.ticker-track {
    display: flex;
    animation: tickerScroll 25s linear infinite;
    white-space: nowrap;
}

@keyframes tickerScroll {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}

.ticker-item {
    padding: 0 30px;
    color: var(--primary-dark);
    font-weight: 500;
    font-size: 0.875rem;
}

.urgent-badge {
    background: #dc2626;
    color: white;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 0.65rem;
    font-weight: 700;
    margin-right: 8px;
    text-transform: uppercase;
}

/* ============================================= */
/* 3. WELCOME SECTION                          */
/* ============================================= */
.welcome-section {
    padding: 80px 0;
    background: var(--white);
}

.welcome-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
}

.welcome-content {
    max-width: 600px;
}

.welcome-text {
    color: var(--gray-600);
    line-height: 1.8;
    font-size: 1.05rem;
    margin-bottom: 16px;
}

.welcome-buttons {
    display: flex;
    gap: 16px;
    margin-top: 24px;
    flex-wrap: wrap;
}

.btn-primary {
    display: inline-block;
    background: var(--primary-gradient);
    color: var(--white);
    padding: 12px 32px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    transition: var(--transition);
    border: none;
    cursor: pointer;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(4, 120, 87, 0.35);
}

.btn-outline {
    display: inline-block;
    background: transparent;
    color: var(--primary);
    padding: 12px 32px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    transition: var(--transition);
    border: 2px solid var(--primary);
}

.btn-outline:hover {
    background: var(--primary);
    color: var(--white);
    transform: translateY(-2px);
}

/* President Card */
.president-card {
    background: var(--gray-50);
    border-radius: var(--radius-lg);
    padding: 40px;
    box-shadow: var(--shadow-lg);
    border: 1px solid rgba(0,0,0,0.05);
    transition: var(--transition);
}

.president-card:hover {
    box-shadow: var(--shadow-xl);
    transform: translateY(-4px);
}

.president-profile {
    text-align: center;
}

.president-image-wrapper {
    position: relative;
    display: inline-block;
}

.president-image {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid var(--secondary);
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
}

.president-badge {
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    background: var(--secondary-gradient);
    color: var(--primary-dark);
    font-size: 0.65rem;
    font-weight: 700;
    padding: 4px 14px;
    border-radius: 20px;
    white-space: nowrap;
}

.president-name {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--primary);
    margin: 16px 0 4px;
}

.president-position {
    color: var(--secondary);
    font-weight: 600;
    font-size: 0.875rem;
}

.president-quote {
    color: var(--gray-600);
    font-style: italic;
    margin-top: 16px;
    padding: 16px;
    background: rgba(251, 191, 36, 0.08);
    border-radius: var(--radius);
    border-left: 3px solid var(--secondary);
    font-size: 0.95rem;
    line-height: 1.6;
}

.president-placeholder {
    text-align: center;
    padding: 40px 20px;
}

.president-placeholder i {
    font-size: 4rem;
    color: var(--gray-300);
    margin-bottom: 16px;
}

.president-placeholder h3 {
    color: var(--gray-700);
    font-size: 1.25rem;
}

.president-placeholder p {
    color: var(--gray-400);
}

@media (max-width: 1024px) {
    .welcome-grid {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    .welcome-content {
        max-width: 100%;
    }
}

/* ============================================= */
/* 4. QUICK SERVICES                           */
/* ============================================= */
.quick-services {
    padding: 40px 0;
    background: var(--gray-50);
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(8, 1fr);
    gap: 16px;
}

.service-card {
    background: var(--white);
    padding: 20px 12px;
    border-radius: var(--radius);
    text-align: center;
    text-decoration: none;
    transition: var(--transition);
    box-shadow: var(--shadow-sm);
    border: 1px solid rgba(0,0,0,0.04);
}

.service-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-lg);
}

.service-icon {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
    font-size: 1.25rem;
    transition: var(--transition);
}

.service-card:hover .service-icon {
    transform: scale(1.1);
}

.service-label {
    font-size: 0.7rem;
    font-weight: 600;
    color: var(--gray-700);
    margin: 0;
    line-height: 1.2;
}

@media (max-width: 1024px) {
    .services-grid {
        grid-template-columns: repeat(4, 1fr);
    }
}

@media (max-width: 640px) {
    .services-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }
    .service-card {
        padding: 16px 8px;
    }
    .service-icon {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }
    .service-label {
        font-size: 0.6rem;
    }
}

/* ============================================= */
/* 5. STATISTICS SECTION                       */
/* ============================================= */
.stats-section {
    padding: 80px 0;
    background: var(--primary);
    background: var(--primary-gradient);
    position: relative;
    overflow: hidden;
}

.stats-section::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 600px;
    height: 600px;
    background: rgba(255,255,255,0.03);
    border-radius: 50%;
}

.stats-section::after {
    content: '';
    position: absolute;
    bottom: -40%;
    left: -10%;
    width: 400px;
    height: 400px;
    background: rgba(255,255,255,0.02);
    border-radius: 50%;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
    position: relative;
    z-index: 1;
}

.stat-card {
    text-align: center;
    padding: 30px 20px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
    border-radius: var(--radius);
    border: 1px solid rgba(255,255,255,0.1);
    transition: var(--transition);
    position: relative;
}

.stat-card:hover {
    transform: translateY(-8px);
    background: rgba(255,255,255,0.15);
}

.stat-icon {
    font-size: 2.5rem;
    margin-bottom: 12px;
}

.stat-number {
    font-size: 3rem;
    font-weight: 800;
    color: var(--white);
    margin-bottom: 4px;
    font-variant-numeric: tabular-nums;
}

.stat-label {
    color: rgba(255,255,255,0.75);
    font-size: 1rem;
    font-weight: 500;
    margin: 0;
}

.stat-bar {
    width: 40px;
    height: 3px;
    border-radius: 3px;
    margin: 12px auto 0;
    opacity: 0.6;
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    .stat-number {
        font-size: 2.25rem;
    }
}

@media (max-width: 480px) {
    .stats-grid {
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .stat-card {
        padding: 20px 12px;
    }
    .stat-number {
        font-size: 1.75rem;
    }
    .stat-icon {
        font-size: 1.75rem;
    }
}

/* ============================================= */
/* 6. NEWS SECTION                             */
/* ============================================= */
.news-section {
    padding: 80px 0;
    background: var(--white);
}

.news-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}

.news-card {
    background: var(--white);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: var(--transition);
    border: 1px solid rgba(0,0,0,0.04);
}

.news-card:hover {
    box-shadow: var(--shadow-lg);
    transform: translateY(-6px);
}

.news-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.news-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition);
}

.news-card:hover .news-image img {
    transform: scale(1.05);
}

.news-category {
    position: absolute;
    top: 12px;
    left: 12px;
    background: var(--secondary-gradient);
    color: var(--primary-dark);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.news-body {
    padding: 20px;
}

.news-title {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--gray-800);
    margin: 0 0 10px;
    line-height: 1.3;
}

.news-title a {
    color: inherit;
    text-decoration: none;
    transition: var(--transition);
}

.news-title a:hover {
    color: var(--secondary);
}

.news-excerpt {
    color: var(--gray-500);
    font-size: 0.9rem;
    line-height: 1.6;
    margin: 0 0 16px;
}

.news-meta {
    display: flex;
    gap: 16px;
    font-size: 0.8rem;
    color: var(--gray-400);
}

.news-meta span {
    display: flex;
    align-items: center;
    gap: 4px;
}

@media (max-width: 1024px) {
    .news-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 640px) {
    .news-grid {
        grid-template-columns: 1fr;
    }
}

/* ============================================= */
/* 7. EVENTS SECTION                           */
/* ============================================= */
.events-section {
    padding: 80px 0;
    background: var(--gray-50);
}

.events-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 24px;
}

.event-card {
    background: var(--white);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    display: flex;
    transition: var(--transition);
    border: 1px solid rgba(0,0,0,0.04);
}

.event-card:hover {
    box-shadow: var(--shadow-lg);
    transform: translateY(-4px);
}

.event-date {
    background: var(--primary-gradient);
    color: var(--white);
    padding: 20px 16px;
    min-width: 80px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.event-day {
    font-size: 2rem;
    font-weight: 800;
    line-height: 1;
}

.event-month {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-top: 4px;
}

.event-details {
    display: flex;
    flex: 1;
    padding: 16px 20px;
    gap: 16px;
    align-items: center;
}

.event-image {
    width: 80px;
    height: 80px;
    border-radius: var(--radius);
    object-fit: cover;
    flex-shrink: 0;
}

.event-info {
    flex: 1;
}

.event-title {
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--gray-800);
    margin: 0 0 4px;
}

.event-title a {
    color: inherit;
    text-decoration: none;
    transition: var(--transition);
}

.event-title a:hover {
    color: var(--secondary);
}

.event-venue,
.event-time {
    font-size: 0.8rem;
    color: var(--gray-500);
    margin: 2px 0;
}

.event-venue i,
.event-time i {
    margin-right: 6px;
    color: var(--secondary);
}

.event-status {
    display: inline-block;
    padding: 2px 12px;
    border-radius: 20px;
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    margin-top: 4px;
}

.event-status.upcoming {
    background: #dbeafe;
    color: #2563eb;
}

.event-status.ongoing {
    background: #d1fae5;
    color: #059669;
}

.event-status.past {
    background: var(--gray-200);
    color: var(--gray-500);
}

.event-status.cancelled {
    background: #fee2e2;
    color: #dc2626;
}

@media (max-width: 768px) {
    .events-grid {
        grid-template-columns: 1fr;
    }
    .event-card {
        flex-direction: column;
    }
    .event-date {
        flex-direction: row;
        padding: 12px 20px;
        gap: 12px;
        min-width: unset;
    }
    .event-day {
        font-size: 1.25rem;
    }
    .event-details {
        flex-direction: column;
        align-items: flex-start;
    }
}

/* ============================================= */
/* 8. MARKETPLACE SECTION                      */
/* ============================================= */
.marketplace-section {
    padding: 80px 0;
    background: var(--white);
}

.marketplace-grid {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 20px;
}

.business-card {
    background: var(--gray-50);
    border-radius: var(--radius);
    padding: 24px 16px;
    text-align: center;
    transition: var(--transition);
    border: 1px solid rgba(0,0,0,0.04);
    cursor: pointer;
}

.business-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-lg);
    background: var(--white);
}

.business-logo {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: var(--white);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 12px;
    box-shadow: var(--shadow);
    position: relative;
    overflow: hidden;
}

.business-logo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.business-logo i {
    font-size: 2rem;
    color: var(--gray-300);
}

.verified-badge {
    position: absolute;
    bottom: -2px;
    right: -2px;
    background: #2563eb;
    color: white;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
    border: 2px solid var(--white);
}

.business-name {
    font-size: 0.9rem;
    font-weight: 700;
    color: var(--gray-800);
    margin: 0 0 2px;
}

.business-category {
    font-size: 0.75rem;
    color: var(--gray-500);
    margin: 0;
}

@media (max-width: 1024px) {
    .marketplace-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 640px) {
    .marketplace-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    .business-card {
        padding: 16px 12px;
    }
    .business-logo {
        width: 60px;
        height: 60px;
    }
}

/* ============================================= */
/* 9. GALLERY SECTION                          */
/* ============================================= */
.gallery-section {
    padding: 80px 0;
    background: var(--gray-50);
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
}

.gallery-item {
    position: relative;
    border-radius: var(--radius);
    overflow: hidden;
    cursor: pointer;
    aspect-ratio: 1;
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: var(--transition);
}

.gallery-item:hover img {
    transform: scale(1.08);
}

.gallery-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(6, 78, 59, 0.8) 0%, rgba(4, 120, 87, 0.6) 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: var(--transition);
}

.gallery-item:hover .gallery-overlay {
    opacity: 1;
}

.gallery-overlay p {
    color: var(--white);
    font-weight: 600;
    text-align: center;
    padding: 20px;
    transform: translateY(20px);
    transition: var(--transition);
}

.gallery-item:hover .gallery-overlay p {
    transform: translateY(0);
}

@media (max-width: 1024px) {
    .gallery-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 640px) {
    .gallery-grid {
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
}

/* ============================================= */
/* 10. NEWSLETTER SECTION                      */
/* ============================================= */
.newsletter-section {
    padding: 80px 0;
    background: var(--primary-gradient);
    position: relative;
    overflow: hidden;
}

.newsletter-wrapper {
    max-width: 700px;
    margin: 0 auto;
    text-align: center;
    position: relative;
    z-index: 1;
}

.newsletter-title {
    font-size: 2.5rem;
    font-weight: 800;
    color: var(--white);
    margin: 0 0 12px;
}

.newsletter-text {
    color: rgba(255,255,255,0.8);
    font-size: 1.1rem;
    margin: 0 0 32px;
    line-height: 1.7;
}

.newsletter-form {
    display: flex;
    justify-content: center;
}

.form-group {
    display: flex;
    gap: 12px;
    width: 100%;
    max-width: 500px;
}

.form-group input {
    flex: 1;
    padding: 14px 20px;
    border: none;
    border-radius: 50px;
    font-size: 1rem;
    outline: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.form-group input:focus {
    box-shadow: 0 4px 25px rgba(0,0,0,0.2);
}

.subscribe-btn {
    background: var(--secondary-gradient);
    color: var(--primary-dark);
    padding: 14px 32px;
    border: none;
    border-radius: 50px;
    font-weight: 700;
    font-size: 1rem;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
}

.subscribe-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(251, 191, 36, 0.4);
}

@media (max-width: 640px) {
    .form-group {
        flex-direction: column;
    }
    .subscribe-btn {
        justify-content: center;
    }
}

/* ============================================= */
/* 11. EMPTY STATE                             */
/* ============================================= */
.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    background: var(--gray-50);
    border-radius: var(--radius);
}

.empty-state i {
    font-size: 3rem;
    color: var(--gray-300);
    margin-bottom: 16px;
}

.empty-state p {
    color: var(--gray-400);
    font-size: 1rem;
}

/* ============================================= */
/* 12. ANIMATIONS                              */
/* ============================================= */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
}

.animate-fade-up {
    animation: fadeInUp 0.8s ease forwards;
}

/* ============================================= */
/* 13. RESPONSIVE OVERRIDES                    */
/* ============================================= */
@media (max-width: 768px) {
    .section-title {
        font-size: 1.75rem;
    }
    .newsletter-title {
        font-size: 1.75rem;
    }
    .welcome-section,
    .stats-section,
    .news-section,
    .events-section,
    .marketplace-section,
    .gallery-section,
    .newsletter-section {
        padding: 50px 0;
    }
}

@media (max-width: 480px) {
    .section-title {
        font-size: 1.5rem;
    }
    .welcome-text {
        font-size: 0.95rem;
    }
}
</style>

<!-- ============================================= -->
<!-- JAVASCRIPT                                   -->
<!-- ============================================= -->
<script>
// =============================================
// AFUSTA SUG PORTAL - HOME PAGE JAVASCRIPT
// Pure Vanilla JS - No Dependencies
// =============================================

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ---------- SLIDER ----------
    const slider = {
        slides: document.querySelectorAll('.slide'),
        dots: document.querySelectorAll('.dot'),
        prevBtn: document.querySelector('.slider-prev'),
        nextBtn: document.querySelector('.slider-next'),
        current: 0,
        interval: null,
        speed: 5000,

        init() {
            if (this.slides.length <= 1) return;
            this.start();
            this.bindEvents();
        },

        goTo(index) {
            // Remove active from all
            this.slides.forEach(s => s.classList.remove('active'));
            this.dots.forEach(d => d.classList.remove('active'));
            
            // Set active
            this.slides[index].classList.add('active');
            this.dots[index].classList.add('active');
            this.current = index;
        },

        next() {
            const next = (this.current + 1) % this.slides.length;
            this.goTo(next);
        },

        prev() {
            const prev = (this.current - 1 + this.slides.length) % this.slides.length;
            this.goTo(prev);
        },

        start() {
            this.stop();
            this.interval = setInterval(() => this.next(), this.speed);
        },

        stop() {
            if (this.interval) {
                clearInterval(this.interval);
                this.interval = null;
            }
        },

        bindEvents() {
            // Dots
            this.dots.forEach((dot, i) => {
                dot.addEventListener('click', () => {
                    this.goTo(i);
                    this.start();
                });
            });

            // Prev/Next
            if (this.prevBtn) {
                this.prevBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.prev();
                    this.start();
                });
            }

            if (this.nextBtn) {
                this.nextBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    this.next();
                    this.start();
                });
            }

            // Keyboard
            document.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowLeft') {
                    this.prev();
                    this.start();
                } else if (e.key === 'ArrowRight') {
                    this.next();
                    this.start();
                }
            });

            // Pause on hover
            const container = document.querySelector('.hero-slider');
            if (container) {
                container.addEventListener('mouseenter', () => this.stop());
                container.addEventListener('mouseleave', () => this.start());
            }

            // Touch swipe
            let startX = 0;
            let startY = 0;
            
            container.addEventListener('touchstart', (e) => {
                startX = e.touches[0].clientX;
                startY = e.touches[0].clientY;
            }, { passive: true });
            
            container.addEventListener('touchend', (e) => {
                const endX = e.changedTouches[0].clientX;
                const endY = e.changedTouches[0].clientY;
                const diffX = startX - endX;
                const diffY = startY - endY;
                
                if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 50) {
                    if (diffX > 0) {
                        this.next();
                    } else {
                        this.prev();
                    }
                    this.start();
                }
            }, { passive: true });
        }
    };

    slider.init();

    // ---------- COUNTER ANIMATION ----------
    const counters = document.querySelectorAll('.counter');

    const animateCounter = (counter) => {
        const target = parseInt(counter.dataset.target);
        if (isNaN(target)) return;
        
        const duration = 2000;
        const startTime = performance.now();
        const startValue = 0;

        const updateCounter = (currentTime) => {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            
            // Ease out quadratic
            const eased = 1 - Math.pow(1 - progress, 2);
            const current = Math.floor(eased * target);
            
            counter.textContent = current.toLocaleString();
            
            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target.toLocaleString();
            }
        };

        requestAnimationFrame(updateCounter);
    };

    // Intersection Observer for counters
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    animateCounter(counter);
                    observer.unobserve(counter);
                }
            });
        }, { threshold: 0.3 });

        counters.forEach(counter => observer.observe(counter));
    } else {
        // Fallback
        counters.forEach(counter => animateCounter(counter));
    }

    // ---------- STICKY HEADER ----------
    const header = document.querySelector('header');
    let lastScroll = 0;

    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset;
        
        if (currentScroll > 100) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
        
        lastScroll = currentScroll;
    });

    // ---------- SMOOTH SCROLL ----------
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                const headerHeight = document.querySelector('header')?.offsetHeight || 0;
                const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // ---------- PARALLAX EFFECT ON SLIDER ----------
    const heroSlider = document.querySelector('.hero-slider');
    if (heroSlider) {
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            if (scrolled < window.innerHeight) {
                heroSlider.style.transform = `translateY(${scrolled * 0.3}px)`;
                heroSlider.style.opacity = 1 - (scrolled / window.innerHeight);
            }
        });
    }

    console.log('AFUSTA SUG Portal - Home page loaded successfully!');
});
</script>

<?php include 'includes/footer.php'; ?>