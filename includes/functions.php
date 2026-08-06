<?php
// =====================================================
// AFUSTA SUG PORTAL - Core Functions
// =====================================================

// ---------- SECURITY FUNCTIONS ----------

/**
 * Sanitize input data
 */
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Generate CSRF token
 */
function generateCSRFToken() {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && 
           hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * Hash password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Verify password
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Generate random string
 */
function generateRandomString($length = 32) {
    return bin2hex(random_bytes($length));
}

/**
 * Escape string for output
 */
function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// ---------- DATE FUNCTIONS ----------

/**
 * Format date
 */
function formatDate($date, $format = 'M d, Y') {
    return date($format, strtotime($date));
}

/**
 * Format time ago
 */
function timeAgo($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    
    $units = [
        31536000 => 'year',
        2592000 => 'month',
        604800 => 'week',
        86400 => 'day',
        3600 => 'hour',
        60 => 'minute',
        1 => 'second'
    ];
    
    foreach ($units as $seconds => $unit) {
        if ($diff >= $seconds) {
            $count = floor($diff / $seconds);
            return $count . ' ' . $unit . ($count > 1 ? 's' : '') . ' ago';
        }
    }
    return 'just now';
}

// ---------- FILE FUNCTIONS ----------

/**
 * Upload file
 */
function uploadFile($file, $targetDir, $allowedTypes = null, $maxSize = null) {
    if ($allowedTypes === null) {
        $allowedTypes = ALLOWED_EXTENSIONS;
    }
    if ($maxSize === null) {
        $maxSize = MAX_FILE_SIZE;
    }
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Upload error'];
    }
    
    // Check file size
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'error' => 'File too large'];
    }
    
    // Check file type
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedTypes)) {
        return ['success' => false, 'error' => 'Invalid file type'];
    }
    
    // Generate unique filename
    $filename = date('Ymd_His_') . bin2hex(random_bytes(8)) . '.' . $ext;
    $path = $targetDir . $filename;
    
    // Create directory if not exists
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    
    // Move file
    if (move_uploaded_file($file['tmp_name'], $path)) {
        return ['success' => true, 'filename' => $filename, 'path' => $path];
    }
    
    return ['success' => false, 'error' => 'Failed to upload file'];
}

/**
 * Delete file
 */
function deleteFile($path) {
    if (file_exists($path)) {
        return unlink($path);
    }
    return false;
}

/**
 * Get file size in human readable format
 */
function getFileSize($bytes) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $i = 0;
    while ($bytes >= 1024 && $i < count($units) - 1) {
        $bytes /= 1024;
        $i++;
    }
    return round($bytes, 2) . ' ' . $units[$i];
}

// ---------- DATABASE FUNCTIONS ----------

/**
 * Execute query and return results
 */
function dbQuery($sql, $params = []) {
    $db = getDB();
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

/**
 * Get single record
 */
function dbGetOne($sql, $params = []) {
    $stmt = dbQuery($sql, $params);
    return $stmt->fetch();
}

/**
 * Get all records
 */
function dbGetAll($sql, $params = []) {
    $stmt = dbQuery($sql, $params);
    return $stmt->fetchAll();
}

/**
 * Insert record and return ID
 */
function dbInsert($table, $data) {
    $db = getDB();
    $fields = array_keys($data);
    $placeholders = array_fill(0, count($fields), '?');
    
    $sql = "INSERT INTO {$table} (" . implode(', ', $fields) . ") 
            VALUES (" . implode(', ', $placeholders) . ")";
    
    $stmt = $db->prepare($sql);
    $stmt->execute(array_values($data));
    return $db->lastInsertId();
}

/**
 * Update record
 */
function dbUpdate($table, $data, $where, $whereParams = []) {
    $db = getDB();
    $sets = [];
    foreach (array_keys($data) as $field) {
        $sets[] = "{$field} = ?";
    }
    
    $sql = "UPDATE {$table} SET " . implode(', ', $sets) . " WHERE {$where}";
    $params = array_merge(array_values($data), $whereParams);
    
    $stmt = $db->prepare($sql);
    return $stmt->execute($params);
}

/**
 * Delete record
 */
function dbDelete($table, $where, $params = []) {
    $sql = "DELETE FROM {$table} WHERE {$where}";
    $stmt = dbQuery($sql, $params);
    return $stmt->rowCount();
}

/**
 * Count records
 */
function dbCount($table, $where = '1=1', $params = []) {
    $sql = "SELECT COUNT(*) as count FROM {$table} WHERE {$where}";
    $result = dbGetOne($sql, $params);
    return (int)$result['count'];
}

// ---------- PAGINATION ----------

/**
 * Generate pagination links
 */
function paginate($total, $currentPage, $perPage = ITEMS_PER_PAGE, $url = '?') {
    $totalPages = ceil($total / $perPage);
    
    if ($totalPages <= 1) {
        return '';
    }
    
    $html = '<nav><ul class="pagination">';
    
    // Previous
    if ($currentPage > 1) {
        $html .= '<li><a href="' . $url . 'page=' . ($currentPage - 1) . '">&laquo;</a></li>';
    }
    
    // Page numbers
    $start = max(1, $currentPage - 2);
    $end = min($totalPages, $currentPage + 2);
    
    if ($start > 1) {
        $html .= '<li><a href="' . $url . 'page=1">1</a></li>';
        if ($start > 2) {
            $html .= '<li><span>...</span></li>';
        }
    }
    
    for ($i = $start; $i <= $end; $i++) {
        $active = ($i === $currentPage) ? 'active' : '';
        $html .= '<li class="' . $active . '">';
        if ($i === $currentPage) {
            $html .= '<span>' . $i . '</span>';
        } else {
            $html .= '<a href="' . $url . 'page=' . $i . '">' . $i . '</a>';
        }
        $html .= '</li>';
    }
    
    if ($end < $totalPages) {
        if ($end < $totalPages - 1) {
            $html .= '<li><span>...</span></li>';
        }
        $html .= '<li><a href="' . $url . 'page=' . $totalPages . '">' . $totalPages . '</a></li>';
    }
    
    // Next
    if ($currentPage < $totalPages) {
        $html .= '<li><a href="' . $url . 'page=' . ($currentPage + 1) . '">&raquo;</a></li>';
    }
    
    $html .= '</ul></nav>';
    return $html;
}

// ---------- DISPLAY FUNCTIONS ----------

/**
 * Truncate text
 */
function truncateText($text, $length = 150, $suffix = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . $suffix;
}

/**
 * Get setting value
 */
function getSetting($key) {
    try {
        $result = dbGetOne("SELECT setting_value FROM settings WHERE setting_key = ?", [$key]);
        return $result ? $result['setting_value'] : null;
    } catch (PDOException $e) {
        return null; // Return null if table doesn't exist yet
    }
}

/**
 * Get active page
 */
function isActive($page) {
    $current = basename($_SERVER['PHP_SELF']);
    return ($current === $page) ? 'active' : '';
}

/**
 * Generate breadcrumb
 */
function getBreadcrumb() {
    $current = basename($_SERVER['PHP_SELF'], '.php');
    $name = ucwords(str_replace('-', ' ', $current));
    
    echo '<nav class="breadcrumb">';
    echo '<a href="' . SITE_URL . '">Home</a>';
    if ($current !== 'index') {
        echo ' / <span>' . $name . '</span>';
    }
    echo '</nav>';
}

// ---------- SESSION FUNCTIONS ----------

/**
 * Check if admin is logged in
 */
function isAdminLoggedIn() {
    return isset($_SESSION[SESSION_USER_ID]);
}

/**
 * Check admin role
 */
function hasRole($roles) {
    if (!isAdminLoggedIn()) {
        return false;
    }
    if (!is_array($roles)) {
        $roles = [$roles];
    }
    return in_array($_SESSION[SESSION_ROLE], $roles);
}

/**
 * Redirect if not admin
 */
function requireAdmin() {
    if (!isAdminLoggedIn()) {
        header('Location: ' . SITE_URL . 'admin/login.php');
        exit;
    }
}

/**
 * Redirect if no permission
 */
// function requireRole($roles) {
//     requireAdmin();
//     if (!hasRole($roles)) {
//         header('Location: ' . SITE_URL . 'admin/');
//         exit;
//     }
// }

// ---------- IMAGE FUNCTIONS ----------

/**
 * Get image URL
 */
function getImage($path, $default = 'default.jpg') {
    if (!empty($path) && file_exists(UPLOAD_PATH . $path)) {
        return UPLOADS_URL . $path;
    }
    return ASSETS_URL . 'images/' . $default;
}

/**
 * Generate thumbnail
 */
function createThumbnail($source, $target, $width = 300, $height = 200) {
    if (!file_exists($source)) {
        return false;
    }
    
    list($origWidth, $origHeight, $type) = getimagesize($source);
    
    switch ($type) {
        case IMAGETYPE_JPEG:
            $image = imagecreatefromjpeg($source);
            break;
        case IMAGETYPE_PNG:
            $image = imagecreatefrompng($source);
            break;
        case IMAGETYPE_GIF:
            $image = imagecreatefromgif($source);
            break;
        default:
            return false;
    }
    
    $thumbnail = imagecreatetruecolor($width, $height);
    imagecopyresampled($thumbnail, $image, 0, 0, 0, 0, $width, $height, $origWidth, $origHeight);
    
    switch ($type) {
        case IMAGETYPE_JPEG:
            imagejpeg($thumbnail, $target, 80);
            break;
        case IMAGETYPE_PNG:
            imagepng($thumbnail, $target, 8);
            break;
        case IMAGETYPE_GIF:
            imagegif($thumbnail, $target);
            break;
    }
    
    imagedestroy($image);
    imagedestroy($thumbnail);
    return true;
}

// ---------- RESPONSE FUNCTIONS ----------

/**
 * Return JSON response
 */
function jsonResponse($data, $status = 200) {
    header('Content-Type: application/json');
    http_response_code($status);
    echo json_encode($data);
    exit;
}

/**
 * Set flash message
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

/**
 * Get flash message
 */
function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Display flash message
 */
function displayFlash() {
    $flash = getFlash();
    if ($flash) {
        $class = $flash['type'] === 'success' ? 'success' : 'error';
        echo '<div class="flash-message ' . $class . '">';
        echo $flash['message'];
        echo '</div>';
    }
}

// ---------- AUTH FUNCTIONS ----------

/**
 * Check if user is logged in
 */
// function isLoggedIn() {
//     return isset($_SESSION['admin_id']);
// }

/**
 * Login user
 */
// function loginUser($adminId, $username, $role) {
//     $_SESSION['admin_id'] = $adminId;
//     $_SESSION['admin_username'] = $username;
//     $_SESSION['admin_role'] = $role;
//     $_SESSION['login_time'] = time();
    
//     // Update last login
//     dbUpdate('admins', ['last_login' => date('Y-m-d H:i:s')], 'id = ?', [$adminId]);
    
//     // Log activity
//     logActivity($adminId, 'login', 'User logged in');
// }

/**
 * Logout user
 */
// function logoutUser() {
//     if (isLoggedIn()) {
//         logActivity($_SESSION['admin_id'], 'logout', 'User logged out');
//     }
//     session_destroy();
//     header('Location: ' . SITE_URL . 'admin/login.php');
//     exit;
// }

/**
 * Require login
 */
// function requireLogin() {
//     if (!isLoggedIn()) {
//         header('Location: ' . SITE_URL . 'admin/login.php');
//         exit;
//     }
// }

/**
 * Check user role
 */
// function hasPermission($role) {
//     if (!isLoggedIn()) {
//         return false;
//     }
//     return $_SESSION['admin_role'] === $role || $_SESSION['admin_role'] === 'super_admin';
// }


/**
 * Log activity
 */
function logActivity($adminId, $action, $details = '') {
    try {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        
        dbInsert('activity_logs', [
            'admin_id' => $adminId,
            'action' => $action,
            'details' => $details,
            'ip_address' => $ip,
            'user_agent' => $userAgent
        ]);
    } catch (PDOException $e) {
        // Silently fail if table doesn't exist yet
    }
}
?>