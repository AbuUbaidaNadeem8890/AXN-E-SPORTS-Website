<?php
require_once 'inc/config.php';
require_once 'inc/header.php';

$pageTitle = 'Contact Us';
$extraCss = ['contact.css']; // optional if you want extra styling
$extraJs = ['contact.js'];   // optional JS for form validation or toast messages

$auth = new Auth();
$user = $auth->getCurrentUser();
?>

<div class="section">
    <div class="container">
        <h2 class="section-title" data-subtitle="GET IN TOUCH">CONTACT US</h2>
        <p class="section-subtitle">Have questions, suggestions, or need help? Send us a message.</p>

        <div class="contact-wrapper">
            <!-- Contact Form -->
            <div class="contact-form-card">
                <h3>Send Us a Message</h3>
                <form id="contact-form" method="post" action="process_contact.php">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Name *</label>
                            <input type="text" id="name" name="name" required
                                   value="<?php echo $user ? htmlspecialchars($user['username']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required
                                   value="<?php echo $user ? htmlspecialchars($user['email']) : ''; ?>">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <input type="text" id="subject" name="subject" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="6" required></textarea>
                    </div>

                    <!-- CSRF Token -->
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">

                    <div class="form-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                        <button type="reset" class="btn btn-secondary">Clear</button>
                    </div>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="contact-info-card">
                <h3>Contact Info</h3>
                <p>Reach out to us and we'll respond as soon as possible!</p>
                <ul class="contact-info-list">
                    <li><i class="fas fa-envelope"></i> support@axnesports.com</li>
                    <li><i class="fas fa-phone"></i> +1 (555) 123-4567</li>
                    <li><i class="fas fa-map-marker-alt"></i> 123 Esports Avenue, Gaming City, USA</li>
                </ul>
                <h4>Follow Us</h4>
                <div class="social-icons">
                    <a href="#" class="social-icon"><i class="fab fa-discord"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* ===== Contact Page Styles ===== */
.contact-wrapper {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
    margin-top: 40px;
}
.contact-form-card, .contact-info-card {
    flex: 1 1 400px;
    background: var(--card-bg);
    border-radius: 10px;
    padding: 25px 20px;
    box-shadow: 0 8px 20px var(--card-shadow);
}
.contact-form-card h3, .contact-info-card h3 {
    margin-bottom: 20px;
    color: var(--primary-color);
}
.form-row { display: flex; gap: 20px; flex-wrap: wrap; }
.form-group { flex: 1 1 100%; margin-bottom: 15px; }
.contact-info-list { list-style: none; padding-left: 0; }
.contact-info-list li { margin-bottom: 10px; font-size: 0.95rem; }
.contact-info-list li i { color: var(--primary-color); margin-right: 8px; }
.social-icons { margin-top: 15px; }
.social-icon {
    display: inline-block;
    margin-right: 10px;
    font-size: 1.2rem;
    color: var(--secondary-color);
    transition: 0.3s;
}
.social-icon:hover { color: var(--primary-color); }

/* Responsive */
@media (max-width: 992px) {
    .contact-wrapper { flex-direction: column; }
}
</style>

<script>
// Optional JS: simple form validation or toast messages
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('contact-form');
    form.addEventListener('submit', e => {
        const name = form.name.value.trim();
        const email = form.email.value.trim();
        const subject = form.subject.value.trim();
        const message = form.message.value.trim();

        if (!name || !email || !subject || !message) {
            e.preventDefault();
            alert('Please fill in all required fields.');
            return false;
        }
    });
});
</script>

<?php require_once 'inc/footer.php'; ?>
