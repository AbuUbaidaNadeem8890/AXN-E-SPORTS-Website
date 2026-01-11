    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <a href="index.php" class="logo">
                        <i class="fas fa-crosshairs logo-icon"></i>
                        <h2 class="logo-text">AXN <span class="logo-accent">E-SPORTS</span></h2>
                    </a>
                    <p class="footer-description">
                        Premier VALORANT tournament organizer providing competitive experiences for players worldwide.
                    </p>
                    <div class="social-icons">
                        <a href="https://discord.gg/axnesports" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Join our Discord">
                            <i class="fab fa-discord"></i>
                        </a>
                        <a href="https://twitter.com/axnesports" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://instagram.com/axnesports" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Follow us on Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://twitch.tv/axnesports" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Watch us on Twitch">
                            <i class="fab fa-twitch"></i>
                        </a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3 class="footer-heading">Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="tournaments.php">Tournaments</a></li>
                        <li><a href="leaderboard.php">Leaderboard</a></li>
                        <li><a href="rules.php">Rules</a></li>
                        <li><a href="about.php">About Us</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3 class="footer-heading">Resources</h3>
                    <ul class="footer-links">
                        <li><a href="faq.php">FAQ</a></li>
                        <li><a href="contact.php">Contact</a></li>
                        <li><a href="privacy.php">Privacy Policy</a></li>
                        <li><a href="terms.php">Terms of Service</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3 class="footer-heading">Newsletter</h3>
                    <form id="footer-newsletter" class="newsletter-form">
                        <p>Subscribe for tournament updates</p>
                        <div class="newsletter-input">
                            <input type="email" placeholder="Your email" required>
                            <button type="submit" class="btn btn-primary">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> AXN E-Sports Tournaments. All rights reserved.</p>
                <p>VALORANT is a registered trademark of Riot Games, Inc. AXN E-Sports is not affiliated with Riot Games.</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="back-to-top" aria-label="Back to top">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- JavaScript -->
    <script src="<?php echo SITE_URL; ?>assets/js/main.js"></script>
    
    <?php if (isset($_SESSION['user_id'])): ?>
        <script src="<?php echo SITE_URL; ?>assets/js/dashboard.js"></script>
    <?php endif; ?>
    
    <?php if (isset($extraJs)): ?>
        <?php foreach ($extraJs as $js): ?>
            <script src="<?php echo SITE_URL; ?>assets/js/<?php echo $js; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <script>
        // Initialize theme
        const currentTheme = localStorage.getItem('theme') || 'dark';
        document.body.className = currentTheme;
        
        // Update theme icon
        const themeIcon = document.querySelector('.theme-icon');
        if (currentTheme === 'dark') {
            themeIcon.className = 'fas fa-moon theme-icon';
        } else {
            themeIcon.className = 'fas fa-sun theme-icon';
        }
        
        // CSRF token for AJAX
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // Toast system
        window.Toast = {
            show(message, type = 'info', duration = 5000) {
                const container = document.getElementById('toast-container');
                const toast = document.createElement('div');
                toast.className = `toast ${type}`;
                toast.innerHTML = `
                    <i class="fas fa-${this.getIcon(type)} toast-icon"></i>
                    <div class="toast-content">
                        <div class="toast-message">${message}</div>
                    </div>
                    <button class="toast-close">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                
                container.appendChild(toast);
                setTimeout(() => toast.classList.add('show'), 10);
                
                const closeBtn = toast.querySelector('.toast-close');
                closeBtn.addEventListener('click', () => this.hide(toast));
                
                if (duration > 0) {
                    setTimeout(() => this.hide(toast), duration);
                }
                
                return toast;
            },
            
            hide(toast) {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            },
            
            getIcon(type) {
                const icons = {
                    success: 'check-circle',
                    error: 'exclamation-circle',
                    warning: 'exclamation-triangle',
                    info: 'info-circle'
                };
                return icons[type] || 'info-circle';
            }
        };
    </script>
</body>
</html>