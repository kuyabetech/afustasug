<?php
// =====================================================
// AFUSTA SUG PORTAL - Privacy Policy
// =====================================================

require_once 'config/config.php';

$pageTitle = 'Privacy Policy';

include 'includes/header.php';
// include 'includes/navbar.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="page-title">Privacy Policy</h1>
        <p class="page-subtitle">How we protect and handle your information</p>
        <?php getBreadcrumb(); ?>
    </div>
</section>

<!-- Privacy Content -->
<section class="content-section">
    <div class="container">
        <div class="content-wrapper">
            <div class="content-block">
                <h2>Information We Collect</h2>
                <p>
                    We collect information that you voluntarily provide to us when you:
                </p>
                <ul>
                    <li>Register for SUG services</li>
                    <li>Submit contact forms</li>
                    <li>Sign up for newsletters</li>
                    <li>Participate in SUG activities and events</li>
                </ul>
            </div>

            <div class="content-block">
                <h2>How We Use Your Information</h2>
                <p>
                    The information we collect is used to:
                </p>
                <ul>
                    <li>Provide and improve SUG services</li>
                    <li>Communicate important updates and announcements</li>
                    <li>Process membership and registration</li>
                    <li>Respond to inquiries and support requests</li>
                </ul>
            </div>

            <div class="content-block">
                <h2>Data Protection</h2>
                <p>
                    We implement appropriate security measures to protect your personal information 
                    from unauthorized access, alteration, disclosure, or destruction. These include:
                </p>
                <ul>
                    <li>Secure database storage</li>
                    <li>Encrypted data transmission (SSL)</li>
                    <li>Regular security audits</li>
                    <li>Access controls and authentication</li>
                </ul>
            </div>

            <div class="content-block">
                <h2>Information Sharing</h2>
                <p>
                    We do not sell, trade, or rent your personal information to third parties. 
                    Information may be shared only:
                </p>
                <ul>
                    <li>With your consent</li>
                    <li>When required by law</li>
                    <li>To protect the rights and safety of the university community</li>
                </ul>
            </div>

            <div class="content-block">
                <h2>Cookies</h2>
                <p>
                    Our website uses cookies to enhance user experience. Cookies are small text files 
                    stored on your device that help us:
                </p>
                <ul>
                    <li>Remember your preferences</li>
                    <li>Analyze site usage</li>
                    <li>Improve site functionality</li>
                </ul>
                <p>
                    You can control cookie settings in your browser preferences.
                </p>
            </div>

            <div class="content-block">
                <h2>Your Rights</h2>
                <p>
                    You have the right to:
                </p>
                <ul>
                    <li>Access your personal information</li>
                    <li>Request corrections to your data</li>
                    <li>Request deletion of your data</li>
                    <li>Withdraw consent at any time</li>
                </ul>
                <p>
                    To exercise these rights, please contact us through the <a href="<?php echo SITE_URL; ?>contact.php">contact page</a>.
                </p>
            </div>

            <div class="content-block">
                <h2>Updates to Privacy Policy</h2>
                <p>
                    We may update this privacy policy periodically. Changes will be posted on this page 
                    with an updated effective date.
                </p>
                <p><strong>Last Updated: <?php echo date('F d, Y'); ?></strong></p>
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