<?php
// =====================================================
// AFUSTA SUG PORTAL - Events Page
// =====================================================

require_once 'config/config.php';

$pageTitle = 'Events';

// Get events
$upcoming = dbGetAll(
    "SELECT * FROM events 
     WHERE status IN ('upcoming', 'ongoing') 
     ORDER BY event_date ASC"
);

$past = dbGetAll(
    "SELECT * FROM events 
     WHERE status = 'past' 
     ORDER BY event_date DESC 
     LIMIT 10"
);

include 'includes/header.php';
// include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">Events</h1>
        <p class="page-subtitle">Stay updated with all SUG and campus events</p>
        <?php getBreadcrumb(); ?>
    </div>
</section>

<!-- Upcoming Events -->
<section class="events-section">
    <div class="container">
        <h2 class="section-heading">Upcoming Events</h2>
        
        <?php if (!empty($upcoming)): ?>
        <div class="events-grid">
            <?php foreach ($upcoming as $event): ?>
            <div class="event-card">
                <?php if ($event['image']): ?>
                <div class="event-image">
                    <img src="<?php echo getImage($event['image']); ?>" 
                         alt="<?php echo escape($event['title']); ?>">
                </div>
                <?php endif; ?>
                <div class="event-body">
                    <div class="event-header">
                        <span class="event-status <?php echo $event['status']; ?>">
                            <?php echo ucfirst($event['status']); ?>
                        </span>
                        <div class="event-date-badge">
                            <span class="event-day"><?php echo date('d', strtotime($event['event_date'])); ?></span>
                            <span class="event-month"><?php echo date('M', strtotime($event['event_date'])); ?></span>
                        </div>
                    </div>
                    <h3 class="event-title"><?php echo escape($event['title']); ?></h3>
                    <div class="event-meta">
                        <?php if ($event['venue']): ?>
                        <p><i class="fas fa-map-marker-alt"></i> <?php echo escape($event['venue']); ?></p>
                        <?php endif; ?>
                        <?php if ($event['event_time']): ?>
                        <p><i class="far fa-clock"></i> <?php echo date('g:i A', strtotime($event['event_time'])); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php if ($event['description']): ?>
                    <p class="event-description"><?php echo escape(truncateText($event['description'], 100)); ?></p>
                    <?php endif; ?>
                    <?php if ($event['capacity'] > 0): ?>
                    <div class="event-capacity">
                        <div class="capacity-bar">
                            <div class="capacity-fill" style="width: <?php echo min(100, ($event['registered'] / $event['capacity']) * 100); ?>%;"></div>
                        </div>
                        <p class="capacity-text"><?php echo $event['registered']; ?> / <?php echo $event['capacity']; ?> registered</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-calendar-times"></i>
            <p>No upcoming events. Stay tuned!</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Past Events -->
<?php if (!empty($past)): ?>
<section class="past-events-section">
    <div class="container">
        <h2 class="section-heading">Past Events</h2>
        <div class="past-events-grid">
            <?php foreach ($past as $event): ?>
            <div class="past-event-card">
                <div class="past-event-date">
                    <span class="past-event-day"><?php echo date('d', strtotime($event['event_date'])); ?></span>
                    <span class="past-event-month"><?php echo date('M Y', strtotime($event['event_date'])); ?></span>
                </div>
                <div class="past-event-info">
                    <h4 class="past-event-title"><?php echo escape($event['title']); ?></h4>
                    <?php if ($event['venue']): ?>
                    <p class="past-event-venue"><i class="fas fa-map-marker-alt"></i> <?php echo escape($event['venue']); ?></p>
                    <?php endif; ?>
                    <span class="past-event-status">Completed</span>
                </div>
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
   EVENTS PAGE - Pure CSS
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

/* ---------- Section Heading ---------- */
.section-heading {
    font-size: 2rem;
    font-weight: 700;
    color: #064e3b;
    margin-bottom: 32px;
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

@media (max-width: 640px) {
    .section-heading {
        font-size: 1.5rem;
    }
}

/* ---------- Events Section ---------- */
.events-section {
    padding: 60px 0;
    background: #ffffff;
}

.events-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}

/* ---------- Event Card ---------- */
.event-card {
    background: #f9fafb;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
    transition: all 0.3s ease;
}

.event-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
}

.event-image {
    width: 100%;
    height: 200px;
    overflow: hidden;
}

.event-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.event-card:hover .event-image img {
    transform: scale(1.05);
}

.event-body {
    padding: 20px 24px 24px;
}

.event-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 12px;
}

.event-status {
    display: inline-block;
    padding: 3px 12px;
    border-radius: 20px;
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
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
    background: #e5e7eb;
    color: #6b7280;
}

.event-status.cancelled {
    background: #fee2e2;
    color: #dc2626;
}

.event-date-badge {
    background: #fbbf24;
    color: #064e3b;
    padding: 4px 12px;
    border-radius: 8px;
    text-align: center;
    min-width: 48px;
}

.event-day {
    display: block;
    font-size: 1.25rem;
    font-weight: 800;
    line-height: 1.2;
}

.event-month {
    display: block;
    font-size: 0.6rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.event-title {
    font-size: 1.125rem;
    font-weight: 700;
    color: #064e3b;
    margin: 0 0 8px;
    line-height: 1.3;
}

.event-meta {
    display: flex;
    flex-direction: column;
    gap: 4px;
    font-size: 0.85rem;
    color: #6b7280;
}

.event-meta p {
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.event-meta i {
    color: #fbbf24;
    width: 16px;
}

.event-description {
    color: #6b7280;
    font-size: 0.9rem;
    line-height: 1.6;
    margin: 12px 0 0;
}

.event-capacity {
    margin-top: 12px;
}

.capacity-bar {
    width: 100%;
    height: 4px;
    background: #e5e7eb;
    border-radius: 4px;
    overflow: hidden;
}

.capacity-fill {
    height: 100%;
    background: #047857;
    border-radius: 4px;
    transition: width 0.6s ease;
}

.capacity-text {
    font-size: 0.7rem;
    color: #9ca3af;
    margin: 4px 0 0;
}

@media (max-width: 1024px) {
    .events-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 24px;
    }
}

@media (max-width: 640px) {
    .events-section {
        padding: 40px 0;
    }
    .events-grid {
        grid-template-columns: 1fr;
        max-width: 500px;
        margin: 0 auto;
    }
    .event-body {
        padding: 16px 18px 20px;
    }
}

/* ---------- Past Events Section ---------- */
.past-events-section {
    padding: 60px 0;
    background: #f9fafb;
}

.past-events-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.past-event-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    transition: all 0.3s ease;
}

.past-event-card:hover {
    transform: translateX(6px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
}

.past-event-date {
    background: #f3f4f6;
    padding: 10px 14px;
    border-radius: 8px;
    text-align: center;
    min-width: 60px;
    flex-shrink: 0;
}

.past-event-day {
    display: block;
    font-size: 1.25rem;
    font-weight: 800;
    color: #064e3b;
    line-height: 1.2;
}

.past-event-month {
    display: block;
    font-size: 0.65rem;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.past-event-info {
    flex: 1;
}

.past-event-title {
    font-weight: 700;
    color: #064e3b;
    margin: 0 0 2px;
    font-size: 1rem;
}

.past-event-venue {
    font-size: 0.85rem;
    color: #6b7280;
    margin: 0 0 4px;
}

.past-event-venue i {
    color: #fbbf24;
    margin-right: 6px;
}

.past-event-status {
    display: inline-block;
    font-size: 0.65rem;
    color: #9ca3af;
    font-weight: 500;
}

@media (max-width: 768px) {
    .past-events-section {
        padding: 40px 0;
    }
    .past-events-grid {
        grid-template-columns: 1fr;
    }
    .past-event-card {
        padding: 14px 16px;
        gap: 14px;
    }
}

@media (max-width: 480px) {
    .past-event-date {
        min-width: 50px;
        padding: 8px 10px;
    }
    .past-event-day {
        font-size: 1rem;
    }
    .past-event-title {
        font-size: 0.9rem;
    }
}

/* ---------- Empty State ---------- */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: #f9fafb;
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

/* ---------- Responsive ---------- */
@media (max-width: 480px) {
    .page-title {
        font-size: 1.75rem;
    }
}
</style>

<!-- ============================================= -->
<!-- JAVASCRIPT - Pure Vanilla JS                -->
<!-- ============================================= -->
<script>
// =============================================
// EVENTS PAGE JAVASCRIPT - Pure Vanilla JS
// =============================================

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // ---------- ANIMATE EVENT CARDS ----------
    const eventCards = document.querySelectorAll('.event-card');
    
    if ('IntersectionObserver' in window && eventCards.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    const card = entry.target;
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, index * 100);
                    observer.unobserve(card);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        eventCards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
            observer.observe(card);
        });
    } else {
        eventCards.forEach(card => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        });
    }

    // ---------- ANIMATE PAST EVENT CARDS ----------
    const pastCards = document.querySelectorAll('.past-event-card');
    
    if ('IntersectionObserver' in window && pastCards.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    const card = entry.target;
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateX(0)';
                    }, index * 80);
                    observer.unobserve(card);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        pastCards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateX(-20px)';
            card.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
            observer.observe(card);
        });
    } else {
        pastCards.forEach(card => {
            card.style.opacity = '1';
            card.style.transform = 'translateX(0)';
        });
    }

    // ---------- CAPACITY BAR ANIMATION ----------
    const capacityBars = document.querySelectorAll('.capacity-fill');
    
    if ('IntersectionObserver' in window && capacityBars.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const bar = entry.target;
                    const width = bar.style.width;
                    bar.style.width = '0%';
                    
                    setTimeout(() => {
                        bar.style.width = width;
                    }, 200);
                    
                    observer.unobserve(bar);
                }
            });
        }, {
            threshold: 0.1
        });

        capacityBars.forEach(bar => {
            observer.observe(bar);
        });
    }

    // ---------- COUNTDOWN TIMER FOR UPCOMING EVENTS ----------
    function updateCountdown() {
        const now = new Date().getTime();
        const eventDates = document.querySelectorAll('.event-card .event-date-badge');
        
        // This is a placeholder - you can implement actual countdowns
        // if you add data attributes with event dates
    }

    // Run countdown update every minute
    setInterval(updateCountdown, 60000);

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

    console.log('✅ Events page loaded successfully!');
});
</script>

<?php include 'includes/footer.php'; ?>