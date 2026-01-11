// Main JavaScript file for AXN Esports website

document.addEventListener('DOMContentLoaded', function() {
    // Theme toggle
    const themeToggle = document.getElementById('theme-toggle');
    const themeIcon = document.querySelector('.theme-icon');
    
    if (themeToggle) {
        themeToggle.addEventListener('click', function() {
            const isDark = document.body.classList.contains('dark-mode');
            
            if (isDark) {
                document.body.classList.remove('dark-mode');
                document.body.classList.add('light-mode');
                themeIcon.classList.remove('fa-moon');
                themeIcon.classList.add('fa-sun');
                localStorage.setItem('theme', 'light');
                Toast.show('Switched to light mode', 'info', 2000);
            } else {
                document.body.classList.remove('light-mode');
                document.body.classList.add('dark-mode');
                themeIcon.classList.remove('fa-sun');
                themeIcon.classList.add('fa-moon');
                localStorage.setItem('theme', 'dark');
                Toast.show('Switched to dark mode', 'info', 2000);
            }
        });
    }
    
    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const navLinksContainer = document.getElementById('nav-links-container');
    
    if (mobileMenuBtn && navLinksContainer) {
        mobileMenuBtn.addEventListener('click', function() {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', !isExpanded);
            navLinksContainer.classList.toggle('active');
            
            if (!isExpanded) {
                this.innerHTML = '<i class="fas fa-times"></i>';
                document.body.style.overflow = 'hidden';
            } else {
                this.innerHTML = '<i class="fas fa-bars"></i>';
                document.body.style.overflow = 'auto';
            }
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!mobileMenuBtn.contains(event.target) && 
                !navLinksContainer.contains(event.target) && 
                navLinksContainer.classList.contains('active')) {
                mobileMenuBtn.click();
            }
        });
    }
    
    // Back to top button
    const backToTopBtn = document.getElementById('back-to-top');
    
    if (backToTopBtn) {
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopBtn.classList.add('show');
            } else {
                backToTopBtn.classList.remove('show');
            }
        });
        
        backToTopBtn.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
    
    // Close message buttons
    document.querySelectorAll('.message-close').forEach(button => {
        button.addEventListener('click', function() {
            this.closest('.message').style.display = 'none';
        });
    });
    
    // Auto-hide messages after 5 seconds
    setTimeout(() => {
        document.querySelectorAll('.message').forEach(message => {
            message.style.display = 'none';
        });
    }, 5000);
    
    // Form validation enhancements
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        // Real-time validation
        const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
        
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            input.addEventListener('input', function() {
                if (this.classList.contains('invalid')) {
                    validateField(this);
                }
            });
        });
        
        // Form submission
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
                Toast.show('Please fix the errors in the form', 'error', 5000);
            }
        });
    });
    
    // Countdown timer update
    function updateCountdown() {
        const countdownElements = document.querySelectorAll('.countdown-value');
        
        if (countdownElements.length === 0) return;
        
        // Example countdown logic - replace with actual target date
        const targetDate = new Date('2024-12-31T23:59:59').getTime();
        const now = new Date().getTime();
        const timeRemaining = targetDate - now;
        
        if (timeRemaining < 0) return;
        
        const days = Math.floor(timeRemaining / (1000 * 60 * 60 * 24));
        const hours = Math.floor((timeRemaining % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);
        
        countdownElements[0].textContent = days.toString().padStart(2, '0');
        countdownElements[1]?.textContent = hours.toString().padStart(2, '0');
        countdownElements[2]?.textContent = minutes.toString().padStart(2, '0');
        countdownElements[3]?.textContent = seconds.toString().padStart(2, '0');
    }
    
    // Update countdown every second
    setInterval(updateCountdown, 1000);
    updateCountdown();
    
    // Tournament filter functionality
    const filterSelects = document.querySelectorAll('.filter-select');
    
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            filterTournaments();
        });
    });
    
    // Tournament registration buttons
    document.querySelectorAll('.register-tournament-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            if (this.disabled) {
                e.preventDefault();
                Toast.show('This tournament is full', 'warning', 3000);
            }
        });
    });
    
    // Password toggle functionality
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.previousElementSibling;
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
    });
    
    // Load more functionality for lists
    const loadMoreButtons = document.querySelectorAll('.load-more');
    
    loadMoreButtons.forEach(button => {
        button.addEventListener('click', async function() {
            const container = this.closest('[data-load-container]');
            const currentPage = parseInt(this.dataset.page || '1');
            const nextPage = currentPage + 1;
            
            this.disabled = true;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
            
            try {
                const response = await fetch(`${this.dataset.url}?page=${nextPage}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                
                if (!response.ok) throw new Error('Network response was not ok');
                
                const data = await response.json();
                
                if (data.success && data.html) {
                    container.insertAdjacentHTML('beforeend', data.html);
                    this.dataset.page = nextPage;
                    
                    if (!data.hasMore) {
                        this.style.display = 'none';
                    }
                } else {
                    Toast.show('Failed to load more content', 'error', 3000);
                }
            } catch (error) {
                console.error('Load more error:', error);
                Toast.show('Failed to load more content', 'error', 3000);
            } finally {
                this.disabled = false;
                this.innerHTML = 'Load More';
            }
        });
    });
});

// Form validation functions
function validateField(field) {
    const value = field.value.trim();
    const errorElement = document.getElementById(`${field.name}-error`) || 
                        field.parentElement.querySelector('.form-error');
    
    if (!errorElement) return true;
    
    let isValid = true;
    let errorMessage = '';
    
    // Required validation
    if (field.required && !value) {
        isValid = false;
        errorMessage = 'This field is required';
    }
    
    // Email validation
    if (field.type === 'email' && value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            isValid = false;
            errorMessage = 'Please enter a valid email address';
        }
    }
    
    // Pattern validation
    if (field.pattern && value) {
        const pattern = new RegExp(field.pattern);
        if (!pattern.test(value)) {
            isValid = false;
            errorMessage = field.title || 'Invalid format';
        }
    }
    
    // Password confirmation
    if (field.name === 'confirm_password') {
        const password = document.getElementById('password');
        if (password && value !== password.value) {
            isValid = false;
            errorMessage = 'Passwords do not match';
        }
    }
    
    // Update UI
    if (!isValid) {
        field.classList.remove('valid');
        field.classList.add('invalid');
        errorElement.textContent = errorMessage;
        errorElement.style.display = 'block';
    } else {
        field.classList.remove('invalid');
        field.classList.add('valid');
        errorElement.textContent = '';
        errorElement.style.display = 'none';
    }
    
    return isValid;
}

function validateForm(form) {
    let isValid = true;
    const requiredFields = form.querySelectorAll('[required]');
    
    requiredFields.forEach(field => {
        if (!validateField(field)) {
            isValid = false;
        }
    });
    
    return isValid;
}

// Tournament filtering
function filterTournaments() {
    const dateFilter = document.getElementById('date-filter')?.value;
    const typeFilter = document.getElementById('type-filter')?.value;
    const prizeFilter = document.getElementById('prize-filter')?.value;
    
    // This would make an AJAX call in production
    Toast.show('Filters applied', 'info', 2000);
}

// AJAX helper function
async function makeRequest(url, method = 'GET', data = null) {
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    };
    
    if (data && (method === 'POST' || method === 'PUT')) {
        options.body = JSON.stringify(data);
    }
    
    try {
        const response = await fetch(url, options);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        return await response.json();
    } catch (error) {
        console.error('Request failed:', error);
        throw error;
    }
}

// File upload helper
function uploadFile(file, url, onProgress = null) {
    return new Promise((resolve, reject) => {
        const formData = new FormData();
        formData.append('file', file);
        formData.append('csrf_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
        
        const xhr = new XMLHttpRequest();
        
        xhr.upload.addEventListener('progress', (e) => {
            if (onProgress && e.lengthComputable) {
                onProgress(Math.round((e.loaded * 100) / e.total));
            }
        });
        
        xhr.addEventListener('load', () => {
            if (xhr.status >= 200 && xhr.status < 300) {
                try {
                    resolve(JSON.parse(xhr.responseText));
                } catch (error) {
                    reject(new Error('Invalid JSON response'));
                }
            } else {
                reject(new Error(`Upload failed with status ${xhr.status}`));
            }
        });
        
        xhr.addEventListener('error', () => reject(new Error('Network error')));
        xhr.addEventListener('abort', () => reject(new Error('Upload aborted')));
        
        xhr.open('POST', url);
        xhr.send(formData);
    });
}