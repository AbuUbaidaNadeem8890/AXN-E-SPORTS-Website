<?php
// Sanitize input
function sanitize($input) {
    if (is_array($input)) {
        foreach ($input as $key => $value) {
            $input[$key] = sanitize($value);
        }
    } else {
        $input = trim($input);
        $input = stripslashes($input);
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    }
    return $input;
}

// Generate CSRF token
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Validate CSRF token
function validateCSRFToken($token) {
    if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    return true;
}

// Redirect function
function redirect($url) {
    header("Location: $url");
    exit();
}

// Get error/success messages
function getMessage($type = 'error') {
    if (isset($_SESSION[$type])) {
        $message = $_SESSION[$type];
        unset($_SESSION[$type]);
        return $message;
    }
    return null;
}

// Set error/success messages
function setMessage($type, $message) {
    $_SESSION[$type] = $message;
}

// Check if user can access page
function requireLogin($redirect = 'login.php') {
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['error'] = 'Please login to access this page';
        redirect($redirect);
    }
}

// Check if user is admin
function requireAdmin($redirect = 'index.php') {
    requireLogin($redirect);
    
    if ($_SESSION['role'] !== 'admin') {
        $_SESSION['error'] = 'Access denied. Admin privileges required.';
        redirect($redirect);
    }
}

// Format date
function formatDate($date, $format = 'F j, Y g:i A') {
    return date($format, strtotime($date));
}

// Format prize money
function formatPrize($amount) {
    if ($amount >= 1000) {
        return '$' . number_format($amount / 1000, 1) . 'K';
    }
    return '$' . number_format($amount);
}

// Get tournament status badge
function getStatusBadge($status) {
    $badges = [
        'upcoming' => 'secondary',
        'registration_open' => 'success',
        'in_progress' => 'warning',
        'completed' => 'info',
        'cancelled' => 'danger'
    ];
    
    return $badges[$status] ?? 'secondary';
}

// Upload file
function uploadFile($file, $directory, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif']) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload failed with error code: ' . $file['error']];
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File size exceeds maximum limit'];
    }
    
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($fileExtension, $allowedTypes)) {
        return ['success' => false, 'message' => 'File type not allowed'];
    }
    
    $fileName = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9\.]/', '_', $file['name']);
    $uploadPath = UPLOAD_PATH . $directory . '/' . $fileName;
    
    if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return ['success' => false, 'message' => 'Failed to move uploaded file'];
    }
    
    return ['success' => true, 'filename' => $fileName, 'path' => $uploadPath];
}

// Send email
function sendEmail($to, $subject, $body) {
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . SITE_NAME . " <" . SITE_EMAIL . ">\r\n";
    $headers .= "Reply-To: " . SITE_EMAIL . "\r\n";
    
    return mail($to, $subject, $body, $headers);
}