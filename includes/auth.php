<?php
// =====================================================
// AFUSTA SUG PORTAL - Authentication Helper
// =====================================================

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

/**
 * Login user
 */
function loginUser($adminId, $username, $role) {
    $_SESSION['admin_id'] = $adminId;
    $_SESSION['admin_username'] = $username;
    $_SESSION['admin_role'] = $role;
    $_SESSION['login_time'] = time();
    
    // Update last login
    dbUpdate('admins', ['last_login' => date('Y-m-d H:i:s')], 'id = ?', [$adminId]);
    
    // Log activity
    logActivity($adminId, 'login', 'User logged in');
}

/**
 * Logout user
 */
function logoutUser() {
    if (isLoggedIn()) {
        logActivity($_SESSION['admin_id'], 'logout', 'User logged out');
    }
    session_destroy();
    header('Location: ' . SITE_URL . 'admin/login.php');
    exit;
}

/**
 * Require login
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . 'admin/login.php');
        exit;
    }
}

/**
 * Check user role
 */
function hasPermission($role) {
    if (!isLoggedIn()) {
        return false;
    }
    return $_SESSION['admin_role'] === $role || $_SESSION['admin_role'] === 'super_admin';
}

/**
 * Require specific role
 */
function requireRole($role) {
    requireLogin();
    if (!hasPermission($role)) {
        header('Location: ' . SITE_URL . 'admin/');
        exit;
    }
}

/**
 * Log activity
 */
// function logActivity($adminId, $action, $details = '') {
//     $ip = $_SERVER['REMOTE_ADDR'] ?? '';
//     $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    
//     dbInsert('activity_logs', [
//         'admin_id' => $adminId,
//         'action' => $action,
//         'details' => $details,
//         'ip_address' => $ip,
//         'user_agent' => $userAgent
//     ]);
// }
// ?>