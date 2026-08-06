<?php
// =====================================================
// AFUSTA SUG PORTAL - Configuration File
// =====================================================

// Error Reporting (Disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session Configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 for HTTPS

// Timezone
date_default_timezone_set('Africa/Lagos');

// define('SITE_URL', 'https://afustasug.com.ng/')
// Site Configuration
define('SITE_NAME', 'AFUSTA SUG Portal');
define('SITE_TAGLINE', 'Empowering Students, Building the Future');
define('SITE_URL', 'http://localhost/AFUSTA-SUG/');
define('ADMIN_URL', SITE_URL . 'admin/');
define('ASSETS_URL', SITE_URL . 'assets/');
define('UPLOADS_URL', SITE_URL . 'uploads/');

// File Upload Paths
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('EXECUTIVES_PATH', UPLOAD_PATH . 'executives/');
define('GALLERY_PATH', UPLOAD_PATH . 'gallery/');
define('NEWS_PATH', UPLOAD_PATH . 'news/');
define('MARKETPLACE_PATH', UPLOAD_PATH . 'marketplace/');
define('DOWNLOADS_PATH', UPLOAD_PATH . 'downloads/');

// Allowed File Extensions
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'svg', 'pdf', 'doc', 'docx', 'zip']);
define('MAX_FILE_SIZE', 5242880); // 5MB

// Session Keys
define('SESSION_USER_ID', 'admin_id');
define('SESSION_USERNAME', 'admin_username');
define('SESSION_ROLE', 'admin_role');

// CSRF Token
define('CSRF_TOKEN_NAME', 'csrf_token');

// Pagination
define('ITEMS_PER_PAGE', 10);

// Security
define('SALT', 'YOUR_SECURE_SALT_HERE');

// Maintenance Mode
define('MAINTENANCE_MODE', false);

// Start Session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load Database FIRST
require_once __DIR__ . '/database.php';

// Then load Functions
require_once __DIR__ . '/../includes/functions.php';
?>