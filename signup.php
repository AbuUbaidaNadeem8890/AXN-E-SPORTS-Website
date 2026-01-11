<?php
require_once 'inc/config.php';
require_once 'inc/header.php';

$pageTitle = 'Sign Up';
$extraCss = ['auth.css'];

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$auth = new Auth();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'username' => sanitize($_POST['username']),
        'email' => sanitize($_POST['email']),
        'password' => $_POST['password'],
        'confirm_password' => $_POST['confirm_password'],
        'full_name' => sanitize($_POST['full_name']),
        'discord_id' => sanitize($_POST['discord_id']),
        'riot_id' => sanitize($_POST['riot_id']),
        'region' => sanitize($_POST['region'])
    ];
    if (!validateCSRFToken($_POST['csrf_token'])) {
        setMessage('error', 'Invalid CSRF token');
        redirect('signup.php');
    }

    // Validate passwords match
    if ($data['password'] !== $data['confirm_password']) {
        setMessage('error', 'Passwords do not match');
    } else {
        $result = $auth->register($data);
        
        if ($result['success']) {
            setMessage('success', $result['message']);
            header('Location: login.php');
            exit();
        } else {
            setMessage('error', $result['message']);
        }
    }
}
?>
<link rel="stylesheet" href="assets/css/style.css">
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h2>Create Account</h2>
            <p>Join the AXN E-Sports community</p>
        </div>
        
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="auth-form" id="signup-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="username">
                        <i class="fas fa-user"></i> Username *
                    </label>
                    <input type="text" id="username" name="username" required 
                           placeholder="Choose a username"
                           pattern="^[a-zA-Z0-9_]{3,20}$"
                           title="3-20 characters, letters, numbers, and underscores only"
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                    <small class="form-hint">3-20 characters, letters, numbers, underscores</small>
                </div>
                
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email *
                    </label>
                    <input type="email" id="email" name="email" required 
                           placeholder="Your email address"
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i> Password *
                    </label>
                    <div class="password-input">
                        <input type="password" id="password" name="password" required 
                               placeholder="Create a password"
                               pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$"
                               title="Minimum 8 characters, 1 uppercase, 1 lowercase, 1 number, 1 special character">
                        <button type="button" class="toggle-password" aria-label="Show password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <small class="form-hint">8+ chars with uppercase, lowercase, number, special</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">
                        <i class="fas fa-lock"></i> Confirm Password *
                    </label>
                    <div class="password-input">
                        <input type="password" id="confirm_password" name="confirm_password" required 
                               placeholder="Confirm your password">
                        <button type="button" class="toggle-password" aria-label="Show password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="full_name">
                    <i class="fas fa-id-card"></i> Full Name
                </label>
                <input type="text" id="full_name" name="full_name" 
                       placeholder="Your full name (optional)"
                       value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="discord_id">
                        <i class="fab fa-discord"></i> Discord ID *
                    </label>
                    <input type="text" id="discord_id" name="discord_id" required 
                           placeholder="username#1234"
                           pattern="^.{2,32}#\d{4}$"
                           value="<?php echo isset($_POST['discord_id']) ? htmlspecialchars($_POST['discord_id']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="riot_id">
                        <i class="fas fa-crosshairs"></i> Riot ID *
                    </label>
                    <input type="text" id="riot_id" name="riot_id" required 
                           placeholder="username#tag"
                           pattern="^.{3,16}#[A-Za-z0-9]{2,5}$"
                           value="<?php echo isset($_POST['riot_id']) ? htmlspecialchars($_POST['riot_id']) : ''; ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label for="region">
                    <i class="fas fa-globe"></i> Region *
                </label>
                <select id="region" name="region" required>
                    <option value="" disabled selected>Select your region</option>
                    <option value="na" <?php echo (isset($_POST['region']) && $_POST['region'] == 'na') ? 'selected' : ''; ?>>North America</option>
                    <option value="eu" <?php echo (isset($_POST['region']) && $_POST['region'] == 'eu') ? 'selected' : ''; ?>>Europe</option>
                    <option value="asia" <?php echo (isset($_POST['region']) && $_POST['region'] == 'asia') ? 'selected' : ''; ?>>Asia</option>
                    <option value="oce" <?php echo (isset($_POST['region']) && $_POST['region'] == 'oce') ? 'selected' : ''; ?>>Oceania</option>
                    <option value="sa" <?php echo (isset($_POST['region']) && $_POST['region'] == 'sa') ? 'selected' : ''; ?>>South America</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="checkbox">
                    <input type="checkbox" name="terms" id="terms" required>
                    <span>I agree to the <a href="terms.php" target="_blank">Terms of Service</a> and <a href="privacy.php" target="_blank">Privacy Policy</a> *</span>
                </label>
            </div>
            
            <div class="form-group">
                <label class="checkbox">
                    <input type="checkbox" name="newsletter" id="newsletter">
                    <span>Subscribe to newsletter for tournament updates</span>
                </label>
            </div>
            
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            
            <div class="form-footer">
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
                <div class="captcha-note">
                    <i class="fas fa-shield-alt"></i> This site is protected by reCAPTCHA
                </div>
            </div>
        </form>
        
        <div class="auth-footer">
            <p>Already have an account? <a href="login.php">Sign in here</a></p>
            <p>Return to <a href="index.php">Homepage</a></p>
        </div>
    </div>
    
    <div class="auth-info">
        <div class="info-content">
            <i class="fas fa-star"></i>
            <h3>Why Join AXN E-Sports?</h3>
            <p>Get access to exclusive features and benefits:</p>
            
            <div class="benefits">
                <div class="benefit">
                    <i class="fas fa-trophy"></i>
                    <div>
                        <h4>Compete for Prizes</h4>
                        <p>Win cash prizes and exclusive rewards</p>
                    </div>
                </div>
                <div class="benefit">
                    <i class="fas fa-chart-bar"></i>
                    <div>
                        <h4>Track Your Stats</h4>
                        <p>Detailed statistics and performance tracking</p>
                    </div>
                </div>
                <div class="benefit">
                    <i class="fas fa-users"></i>
                    <div>
                        <h4>Build Teams</h4>
                        <p>Create or join competitive teams</p>
                    </div>
                </div>
                <div class="benefit">
                    <i class="fas fa-calendar-alt"></i>
                    <div>
                        <h4>Regular Tournaments</h4>
                        <p>Weekly and monthly competitions</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo SITE_URL; ?>assets/js/auth.js"></script>

<?php require_once 'inc/footer.php'; ?>