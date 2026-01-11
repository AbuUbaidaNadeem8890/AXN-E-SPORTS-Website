# AXN Esports Website Setup Script
# Run this script in PowerShell to create the file structure

Write-Host "=== AXN Esports Website Setup ===" -ForegroundColor Cyan
Write-Host "Creating file structure and basic files..." -ForegroundColor Yellow

# Create root directory
New-Item -ItemType Directory -Force -Path ".\axn-esports"

# Change to project directory
Set-Location ".\axn-esports"

# Create main PHP files
$mainFiles = @(
    "index.php",
    "login.php", 
    "signup.php",
    "logout.php",
    "dashboard.php",
    "profile.php",
    "tournaments.php",
    "bracket.php",
    "leaderboard.php",
    "rules.php",
    "contact.php",
    "about.php"
)

foreach ($file in $mainFiles) {
    New-Item -ItemType File -Force -Path ".\$file"
}

# Create includes directory and files
New-Item -ItemType Directory -Force -Path ".\inc"
$incFiles = @(
    "config.php",
    "database.php",
    "auth.php",
    "functions.php",
    "header.php",
    "footer.php"
)

foreach ($file in $incFiles) {
    New-Item -ItemType File -Force -Path ".\inc\$file"
}

# Create assets directories
New-Item -ItemType Directory -Force -Path ".\assets\css"
New-Item -ItemType Directory -Force -Path ".\assets\js"
New-Item -ItemType Directory -Force -Path ".\assets\images\sponsors"
New-Item -ItemType Directory -Force -Path ".\assets\uploads\avatars"
New-Item -ItemType Directory -Force -Path ".\assets\uploads\team-logos"

# Create CSS files
$cssFiles = @(
    "style.css",
    "auth.css",
    "dashboard.css"
)

foreach ($file in $cssFiles) {
    New-Item -ItemType File -Force -Path ".\assets\css\$file"
}

# Create JS files
$jsFiles = @(
    "main.js",
    "auth.js", 
    "tournaments.js",
    "dashboard.js"
)

foreach ($file in $jsFiles) {
    New-Item -ItemType File -Force -Path ".\assets\js\$file"
}

# Create API directory and files
New-Item -ItemType Directory -Force -Path ".\api"
$apiFiles = @(
    "auth.php",
    "tournaments.php",
    "teams.php",
    "users.php"
)

foreach ($file in $apiFiles) {
    New-Item -ItemType File -Force -Path ".\api\$file"
}

# Create admin directory and files
New-Item -ItemType Directory -Force -Path ".\admin"
$adminFiles = @(
    "index.php",
    "tournaments.php",
    "users.php",
    "dashboard.php"
)

foreach ($file in $adminFiles) {
    New-Item -ItemType File -Force -Path ".\admin\$file"
}

# Create database directory
New-Item -ItemType Directory -Force -Path ".\database"
New-Item -ItemType File -Force -Path ".\database\axn_esports.sql"

# Create .htaccess for URL rewriting
$htaccessContent = @"
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]

# Security headers
Header set X-Frame-Options "SAMEORIGIN"
Header set X-Content-Type-Options "nosniff"
Header set X-XSS-Protection "1; mode=block"

# Prevent access to sensitive files
<FilesMatch "\.(htaccess|htpasswd|ini|log|sh|sql)$">
    Order Allow,Deny
    Deny from all
</FilesMatch>
"@

Set-Content -Path "\.htaccess" -Value $htaccessContent

# Create basic index.php
$indexContent = @"
<?php
require_once 'inc/config.php';
require_once 'inc/header.php';

// Redirect to dashboard if logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}
?>

<div class="hero">
    <!-- Hero content from previous design -->
</div>

<?php require_once 'inc/footer.php'; ?>
"@

Set-Content -Path ".\index.php" -Value $indexContent

# Create config.php
$configContent = @"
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
"@

Set-Content -Path ".\inc\config.php" -Value $configContent

Write-Host "`nFile structure created successfully!" -ForegroundColor Green
Write-Host "`nNext steps:" -ForegroundColor Yellow
Write-Host "1. Create MySQL database: axn_esports" -ForegroundColor White
Write-Host "2. Import database schema from database/axn_esports.sql" -ForegroundColor White
Write-Host "3. Update database credentials in inc/config.php" -ForegroundColor White
Write-Host "4. Start your local server (XAMPP/WAMP)" -ForegroundColor White
Write-Host "`nSetup complete!" -ForegroundColor Cyan