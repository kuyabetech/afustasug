<?php
// =====================================================
// AFUSTA SUG PORTAL - Admin Logout
// =====================================================

require_once '../config/config.php';
require_once '../includes/functions.php';

// Log activity
if (isAdminLoggedIn()) {
    logActivity($_SESSION['admin_id'], 'logout', 'Admin logged out');
}

// Destroy session
session_destroy();

// Redirect to login
header('Location: login.php');
exit;