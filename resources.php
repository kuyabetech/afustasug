<?php
// =====================================================
// AFUSTA SUG PORTAL - Resources Page
// =====================================================

require_once 'config/config.php';

$pageTitle = 'Student Resources';

include 'includes/header.php';
// include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">Student Resources</h1>
        <p class="page-subtitle">Essential resources for every AFUSTA student</p>
        <?php getBreadcrumb(); ?>
    </div>
</section>

<!-- Resources Section -->
<section class="resources-section">
    <div class="container">
        <div class="resources-grid">
            <!-- Past Questions -->
            <div class="resource-card">
                <div class="resource-icon">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <h3>Past Questions</h3>
                <p>Access past examination questions for various departments and courses</p>
                <a href="<?php echo SITE_URL; ?>downloads.php" class="resource-link">
                    Browse <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- Lecture Notes -->
            <div class="resource-card">
                <div class="resource-icon">
                    <i class="fas fa-book"></i>
                </div>
                <h3>Lecture Notes</h3>
                <p>Download lecture notes and study materials from various courses</p>
                <a href="<?php echo SITE_URL; ?>downloads.php" class="resource-link">
                    Browse <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- Academic Calendar -->
            <div class="resource-card">
                <div class="resource-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h3>Academic Calendar</h3>
                <p>View the official AFUSTA academic calendar for the current session</p>
                <a href="#" class="resource-link">
                    View <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- Student Handbook -->
            <div class="resource-card">
                <div class="resource-icon">
                    <i class="fas fa-id-card"></i>
                </div>
                <h3>Student Handbook</h3>
                <p>Download the official student handbook with all essential information</p>
                <a href="<?php echo SITE_URL; ?>downloads.php" class="resource-link">
                    Browse <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- Library -->
            <div class="resource-card">
                <div class="resource-icon">
                    <i class="fas fa-university"></i>
                </div>
                <h3>Library</h3>
                <p>Access the university library catalog and digital resources</p>
                <a href="#" class="resource-link">
                    Visit <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- Useful Links -->
            <div class="resource-card">
                <div class="resource-icon">
                    <i class="fas fa-link"></i>
                </div>
                <h3>Useful Links</h3>
                <p>Quick access to important university and educational portals</p>
                <a href="#" class="resource-link">
                    Explore <i class="fas fa-arrow-right"></i>
                </a>
            </div>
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

.resources-section {
    padding: 60px 0;
    background: #f9fafb;
}

.resources-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    max-width: 1100px;
    margin: 0 auto;
}

.resource-card {
    background: #ffffff;
    border-radius: 12px;
    padding: 32px 24px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    transition: all 0.3s ease;
}

.resource-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
}

.resource-icon {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    background: rgba(6, 78, 59, 0.08);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
    font-size: 2rem;
    color: #064e3b;
    transition: all 0.3s ease;
}

.resource-card:hover .resource-icon {
    background: #064e3b;
    color: #ffffff;
}

.resource-card h3 {
    font-size: 1.25rem;
    font-weight: 700;
    color: #064e3b;
    margin: 0 0 8px;
}

.resource-card p {
    color: #6b7280;
    font-size: 0.9rem;
    line-height: 1.6;
    margin: 0 0 16px;
}

.resource-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #064e3b;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
}

.resource-link:hover {
    color: #f59e0b;
    gap: 10px;
}

@media (max-width: 1024px) {
    .resources-grid {
        grid-template-columns: repeat(2, 1fr);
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
    .resources-grid {
        grid-template-columns: 1fr;
        max-width: 400px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.resource-card');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 80);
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