<?php
// Start session
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'axn_esports');

// Site configuration
define('SITE_NAME', 'AXN E-Sports');
define('SITE_URL', 'http://localhost/axn-esports/');
define('SITE_EMAIL', 'admin@axnesports.com');

// File upload configuration
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif']);
define('UPLOAD_PATH', __DIR__ . '/../assets/uploads/');

// Timezone
date_default_timezone_set('America/New_York');

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include other required files
require_once 'database.php';
require_once 'auth.php';
require_once 'functions.php';
?>
