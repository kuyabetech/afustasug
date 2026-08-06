<?php
// =====================================================
// AFUSTA SUG PORTAL - 404 Page
// =====================================================

require_once 'config/config.php';

$pageTitle = 'Page Not Found';

include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="error-section">
    <div class="container">
        <div class="error-content">
            <div class="error-code">404</div>
            <h1 class="error-title">Page Not Found</h1>
            <p class="error-text">
                Oops! The page you're looking for doesn't exist or has been moved.
            </p>
            <a href="<?php echo SITE_URL; ?>" class="error-btn">
                <i class="fas fa-home"></i> Return Home
            </a>
        </div>
    </div>
</section>

<style>
.error-section {
    min-height: 60vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 60px 20px;
    background: #f9fafb;
}

.error-content {
    text-align: center;
    max-width: 600px;
}

.error-code {
    font-size: 8rem;
    font-weight: 900;
    color: #064e3b;
    line-height: 1;
    margin-bottom: 8px;
    background: linear-gradient(135deg, #064e3b 0%, #047857 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.error-title {
    font-size: 2rem;
    font-weight: 700;
    color: #1f2937;
    margin: 0 0 12px;
}

.error-text {
    font-size: 1.1rem;
    color: #6b7280;
    margin: 0 0 32px;
}

.error-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #064e3b;
    color: #ffffff;
    padding: 14px 36px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.error-btn:hover {
    background: #047857;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(4, 120, 87, 0.3);
}

@media (max-width: 768px) {
    .error-code {
        font-size: 5rem;
    }
    .error-title {
        font-size: 1.5rem;
    }
}
</style>

<?php include 'includes/footer.php'; ?>