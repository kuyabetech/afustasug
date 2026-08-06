<?php
// =====================================================
// AFUSTA SUG PORTAL - Logout
// =====================================================

require_once 'config/config.php';

// Destroy session
session_destroy();

// Redirect to home
header('Location: ' . SITE_URL);
exit;