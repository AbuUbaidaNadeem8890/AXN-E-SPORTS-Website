<?php
require_once 'inc/config.php';
require_once 'inc/header.php';

$pageTitle = 'Login';
$extraCss = ['auth.css'];

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    // $remember = isset($_POST['remember']);
    
    $auth = new Auth();
    $result = $auth->login($email, $password);
    
    if ($result['success']) {
        if (!validateCSRFToken($_POST['csrf_token'])) {
            setMessage('error', 'Invalid CSRF token');
            redirect('login.php');
        }
        // Set remember me cookie
        if ($remember) {
            setcookie('remember_token', bin2hex(random_bytes(32)), time() + (86400 * 30), "/");
        }
        
        setMessage('success', $result['message']);
        header('Location: dashboard.php');
        exit();
    } else {
        setMessage('error', $result['message']);
    }
}
?>
<link rel="stylesheet" href="assets/css/style.css">
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h2>Welcome Back</h2>
            <p>Sign in to your AXN E-Sports account</p>
        </div>
        
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="auth-form">
            <div class="form-group">
                <label for="email">
                    <i class="fas fa-envelope"></i> Email or Username
                </label>
                <input type="text" id="email" name="email" required 
                       placeholder="Enter your email or username"
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="password">
                    <i class="fas fa-lock"></i> Password
                </label>
                <div class="password-input">
                    <input type="password" id="password" name="password" required 
                           placeholder="Enter your password">
                    <button type="button" class="toggle-password" aria-label="Show password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>
            
            <div class="form-options">
                <label class="checkbox">
                    <input type="checkbox" name="remember" id="remember">
                    <span>Remember me</span>
                </label>
                <a href="forgot-password.php" class="forgot-link">Forgot password?</a>
            </div>
            
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            
            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
        </form>
        
        <div class="auth-divider">
            <span>or continue with</span>
        </div>
        
        <div class="social-login">
            <a href="#" class="social-btn discord">
                <i class="fab fa-discord"></i> Discord
            </a>
            <a href="#" class="social-btn google">
                <i class="fab fa-google"></i> Google
            </a>
        </div>
        
        <div class="auth-footer">
            <p>Don't have an account? <a href="signup.php">Sign up here</a></p>
            <p>Return to <a href="index.php">Homepage</a></p>
        </div>
    </div>
    
    <div class="auth-info">
        <div class="info-content">
            <i class="fas fa-trophy"></i>
            <h3>Join the Competition</h3>
            <p>Access tournaments, track your progress, and connect with the community.</p>
            
            <div class="features">
                <div class="feature">
                    <i class="fas fa-gamepad"></i>
                    <span>Compete in tournaments</span>
                </div>
                <div class="feature">
                    <i class="fas fa-chart-line"></i>
                    <span>Track your stats</span>
                </div>
                <div class="feature">
                    <i class="fas fa-users"></i>
                    <span>Connect with teams</span>
                </div>
                <div class="feature">
                    <i class="fas fa-gift"></i>
                    <span>Win prizes</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo SITE_URL; ?>assets/js/auth.js"></script>

<?php require_once 'inc/footer.php'; ?>