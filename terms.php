<?php
// =====================================================
// AFUSTA SUG PORTAL - Terms of Service
// =====================================================

require_once 'config/config.php';

$pageTitle = 'Terms of Service';

include 'includes/header.php';
// include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">Terms of Service</h1>
        <p class="page-subtitle">Terms and conditions for using the AFUSTA SUG Portal</p>
        <?php getBreadcrumb(); ?>
    </div>
</section>

<!-- Terms Content -->
<section class="content-section">
    <div class="container">
        <div class="content-wrapper">
            <div class="content-block">
                <h2>Acceptance of Terms</h2>
                <p>
                    By accessing and using the AFUSTA SUG Portal, you agree to comply with and be bound 
                    by these Terms of Service. If you do not agree to these terms, please do not use this website.
                </p>
            </div>

            <div class="content-block">
                <h2>User Accounts</h2>
                <p>
                    Certain features of the portal may require you to create an account. You are responsible for:
                </p>
                <ul>
                    <li>Maintaining the confidentiality of your account credentials</li>
                    <li>All activities that occur under your account</li>
                    <li>Notifying us immediately of any unauthorized use</li>
                </ul>
            </div>

            <div class="content-block">
                <h2>Acceptable Use</h2>
                <p>
                    You agree to use the portal for lawful purposes only. You may not:
                </p>
                <ul>
                    <li>Post or transmit harmful, offensive, or illegal content</li>
                    <li>Attempt to gain unauthorized access to the system</li>
                    <li>Interfere with the operation of the website</li>
                    <li>Misrepresent your identity or affiliation</li>
                </ul>
            </div>

            <div class="content-block">
                <h2>Content Ownership</h2>
                <p>
                    All content on the AFUSTA SUG Portal, including text, graphics, logos, and images, 
                    is the property of the Student Union Government or its content providers and is 
                    protected by copyright laws.
                </p>
                <p>
                    You may not reproduce, distribute, or create derivative works from the content 
                    without explicit permission.
                </p>
            </div>

            <div class="content-block">
                <h2>User-Generated Content</h2>
                <p>
                    By submitting content to the portal, you grant the SUG a non-exclusive, royalty-free 
                    license to use, display, and distribute your content. You represent that you have 
                    the rights to any content you submit.
                </p>
            </div>

            <div class="content-block">
                <h2>Disclaimer of Warranties</h2>
                <p>
                    The portal is provided "as is" without warranties of any kind. We do not guarantee:
                </p>
                <ul>
                    <li>Uninterrupted or error-free operation</li>
                    <li>Accuracy or completeness of information</li>
                    <li>Fitness for a particular purpose</li>
                </ul>
            </div>

            <div class="content-block">
                <h2>Limitation of Liability</h2>
                <p>
                    The SUG shall not be liable for any damages arising from the use of the portal, 
                    including but not limited to direct, indirect, incidental, or consequential damages.
                </p>
            </div>

            <div class="content-block">
                <h2>Changes to Terms</h2>
                <p>
                    We reserve the right to modify these terms at any time. Changes will be effective 
                    immediately upon posting on this page.
                </p>
                <p><strong>Last Updated: <?php echo date('F d, Y'); ?></strong></p>
            </div>

            <div class="content-block">
                <h2>Contact</h2>
                <p>
                    If you have questions about these terms, please <a href="<?php echo SITE_URL; ?>contact.php">contact us</a>.
                </p>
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

.content-section {
    padding: 60px 0;
    background: #ffffff;
}

.content-wrapper {
    max-width: 800px;
    margin: 0 auto;
}

.content-block {
    margin-bottom: 40px;
}

.content-block:last-child {
    margin-bottom: 0;
}

.content-block h2 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #064e3b;
    margin: 0 0 12px;
    padding-bottom: 8px;
    border-bottom: 2px solid rgba(251, 191, 36, 0.3);
}

.content-block p {
    color: #4b5563;
    line-height: 1.8;
    margin: 0 0 12px;
}

.content-block ul {
    padding-left: 24px;
    margin: 0 0 12px;
}

.content-block li {
    color: #4b5563;
    line-height: 1.8;
    margin-bottom: 4px;
}

.content-block a {
    color: #064e3b;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.content-block a:hover {
    color: #f59e0b;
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
    .content-section {
        padding: 40px 0;
    }
    .content-block h2 {
        font-size: 1.25rem;
    }
}
</style>

<?php include 'includes/footer.php'; ?>