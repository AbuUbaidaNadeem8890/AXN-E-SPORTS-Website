<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' | ' : ''; ?><?php echo SITE_NAME; ?></title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo isset($pageDescription) ? $pageDescription : 'AXN E-Sports - Premier VALORANT tournament organizer'; ?>">
    <meta name="keywords" content="VALORANT, esports, tournaments, gaming, competitive, AXN">
    
    <!-- Fonts & Icons -->
    <link rel="stylesheet" href="/../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="<?php echo SITE_URL; ?>assets/images/logo.png">
    
    <!-- CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/style.css">
    <?php if (isset($extraCss)): ?>
        <?php foreach ($extraCss as $css): ?>
            <link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/<?php echo $css; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- CSRF Token for AJAX -->
    <meta name="csrf-token" content="<?php echo generateCSRFToken(); ?>">
</head>
<body class="<?php echo isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'dark-mode'; ?>">
    <script>
document.addEventListener('DOMContentLoaded', () => {
    // ===== Mobile Menu Toggle =====
    const mobileBtn = document.getElementById('mobile-menu-btn');
    const navContainer = document.getElementById('nav-links-container');

    mobileBtn.addEventListener('click', () => {
        navContainer.classList.toggle('active');
        mobileBtn.setAttribute('aria-expanded', navContainer.classList.contains('active'));
    });

    // ===== Theme Toggle =====
    const themeBtn = document.getElementById('theme-toggle');
    const body = document.body;
    const themeIcon = themeBtn.querySelector('i');

    themeBtn.addEventListener('click', () => {
        if(body.classList.contains('dark-mode')){
            body.classList.replace('dark-mode', 'light-mode');
            themeIcon.classList.replace('fa-moon', 'fa-sun');
            document.cookie = "theme=light-mode; path=/; max-age=31536000";
        } else {
            body.classList.replace('light-mode', 'dark-mode');
            themeIcon.classList.replace('fa-sun', 'fa-moon');
            document.cookie = "theme=dark-mode; path=/; max-age=31536000";
        }
    });
});
</script>

    <!-- Toast Container -->
    <div class="toast-container" id="toast-container"></div>

    <!-- Loading Overlay -->
    <div class="loading-overlay hidden" id="loading-overlay">
        <div class="loading-spinner"></div>
    </div>

    <!-- Header & Navigation -->
    <header class="header" id="header">
        <nav class="navbar" aria-label="Main navigation">
            <div class="container nav-container">
                <a href="index.php" class="logo">
                    <i class="fas fa-crosshairs logo-icon" aria-hidden="true"></i>
                    <h1 class="logo-text">AXN <span class="logo-accent">E-SPORTS</span></h1>
                </a>
                
                <button class="mobile-menu-btn" aria-label="Toggle menu" aria-expanded="false" id="mobile-menu-btn">
                    <i class="fas fa-bars"></i>
                </button>
                
                <div class="nav-links-container" id="nav-links-container">
                    <ul class="nav-links">
                        <li><a href="index.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a></li>
                        <li><a href="tournaments.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'tournaments.php' ? 'active' : ''; ?>">Tournaments</a></li>
                        <li><a href="bracket.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'bracket.php' ? 'active' : ''; ?>">Bracket</a></li>
                        <li><a href="leaderboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'leaderboard.php' ? 'active' : ''; ?>">Leaderboard</a></li>
                        <li><a href="rules.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'rules.php' ? 'active' : ''; ?>">Rules</a></li>
                        <li><a href="about.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>">About</a></li>
                        <li><a href="contact.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">Contact</a></li>
                        
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li><a href="dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">Dashboard</a></li>
                            <li><a href="profile.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
                                <i class="fas fa-user"></i> Profile
                            </a></li>
                        <?php endif; ?>
                    </ul>
                    
                    <div class="nav-actions">
                        <button class="theme-toggle" aria-label="Toggle dark/light mode" id="theme-toggle">
                            <i class="fas fa-moon theme-icon"></i>
                        </button>
                        
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <div class="user-menu">
                                <div class="user-avatar">
                                    <?php if ($_SESSION['avatar']): ?>
                                        <img src="<?php echo SITE_URL . 'assets/uploads/avatars/' . $_SESSION['avatar']; ?>" alt="<?php echo $_SESSION['username']; ?>">
                                    <?php else: ?>
                                        <i class="fas fa-user"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="user-dropdown">
                                    <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
                                    <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                                    <?php if ($_SESSION['role'] === 'admin'): ?>
                                        <a href="admin/"><i class="fas fa-cog"></i> Admin Panel</a>
                                    <?php endif; ?>
                                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="auth-buttons">
                                <a href="login.php" class="btn btn-small">Login</a>
                                <a href="signup.php" class="btn btn-primary btn-small">Sign Up</a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="social-icons">
                            <a href="https://discord.gg/axnesports" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Join our Discord">
                                <i class="fab fa-discord"></i>
                            </a>
                            <a href="https://twitch.tv/axnesports" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Watch us on Twitch">
                                <i class="fab fa-twitch"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Display messages -->
    <?php if ($message = getMessage('error')): ?>
        <div class="message error">
            <i class="fas fa-exclamation-circle"></i>
            <span><?php echo htmlspecialchars($message); ?></span>
            <button class="message-close">&times;</button>
        </div>
    <?php endif; ?>
    
    <?php if ($message = getMessage('success')): ?>
        <div class="message success">
            <i class="fas fa-check-circle"></i>
            <span><?php echo htmlspecialchars($message); ?></span>
            <button class="message-close">&times;</button>
        </div>
    <?php endif; ?>