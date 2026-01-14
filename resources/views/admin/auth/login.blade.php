<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ===== CUSTOM PROPERTIES ===== */
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
            --accent: #f72585;
            --text-dark: #1a1a2e;
            --text-light: #6c757d;
            --light: #f8f9fa;
            --white: #ffffff;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --radius: 16px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --gradient: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        }

        /* ===== BASE RESET ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* ===== BACKGROUND DECORATION ===== */
        .bg-decoration {
            position: fixed;
            z-index: 0;
            border-radius: 50%;
            opacity: 0.15;
            filter: blur(40px);
        }

        .bg-1 {
            width: 300px;
            height: 300px;
            background: var(--primary);
            top: 10%;
            left: 10%;
            animation: float 20s infinite ease-in-out;
        }

        .bg-2 {
            width: 250px;
            height: 250px;
            background: var(--secondary);
            bottom: 10%;
            right: 10%;
            animation: float 25s infinite ease-in-out reverse;
        }

        .bg-3 {
            width: 200px;
            height: 200px;
            background: var(--accent);
            top: 60%;
            left: 5%;
            animation: float 30s infinite ease-in-out;
        }

        /* ===== LOGIN CONTAINER ===== */
        .login-container {
            width: 100%;
            max-width: 460px;
            z-index: 1;
            animation: fadeInUp 0.8s ease-out;
        }

        /* ===== AUTH CARD ===== */
        .auth-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 48px 40px;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient);
        }

        /* ===== HEADER ===== */
        .auth-header {
            text-align: center;
            margin-bottom: 36px;
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .logo-icon {
            width: 48px;
            height: 48px;
            background: var(--gradient);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
        }

        .logo-icon i {
            font-size: 22px;
            color: var(--white);
        }

        .logo-text {
            font-size: 28px;
            font-weight: 700;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

.auth-header h1 {
            font-size: 2rem;
            color: var(--text-dark);
            margin-bottom: 8px;
            font-weight: 700;
        }

        .auth-header p {
            color: var(--text-light);
            font-size: 1rem;
            font-weight: 400;
        }

        /* ===== ALERTS ===== */
        .alert {
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 24px;
            display: flex;
            gap: 12px;
            align-items: flex-start;
            font-size: 0.95rem;
            animation: slideIn 0.5s ease-out;
            position: relative;
            overflow: hidden;
        }

        .alert::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }

        .alert-error {
            background: linear-gradient(to right, rgba(254, 226, 226, 0.95), rgba(254, 226, 226, 0.7));
            color: #991b1b;
            border: 1px solid rgba(220, 38, 38, 0.2);
        }

        .alert-error::before {
            background: #dc2626;
        }

        .alert-success {
            background: linear-gradient(to right, rgba(220, 252, 231, 0.95), rgba(220, 252, 231, 0.7));
            color: #166534;
            border: 1px solid rgba(22, 163, 74, 0.2);
        }

        .alert-success::before {
            background: #16a34a;
        }

        .alert i {
            font-size: 18px;
            margin-top: 1px;
        }

        .alert-error ul {
            margin: 0;
            padding-left: 20px;
            list-style-type: disc;
        }

        .alert-error li {
            margin-bottom: 4px;
        }

        .alert-error li:last-child {
            margin-bottom: 0;
        }

        /* ===== FORM ELEMENTS ===== */
        .auth-form {
            margin-top: 8px;
        }

        .form-group {
            margin-bottom: 24px;
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 18px;
            transition: var(--transition);
            pointer-events: none;
            z-index: 1;
        }

        .form-input {
            width: 100%;
            padding: 16px 52px 16px 52px;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            background: var(--white);
            font-size: 1rem;
            color: var(--text-dark);
            transition: var(--transition);
            position: relative;
            z-index: 0;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
        }

        .form-input:focus + .input-icon {
            color: var(--primary);
        }

        .form-input:focus + .input-icon + .input-label {
            color: var(--primary);
            transform: translateY(-40px) scale(0.85);
            opacity: 1;
        }

        .form-input:not(:placeholder-shown) + .input-icon + .input-label {
            transform: translateY(-40px) scale(0.85);
            opacity: 1;
        }

        .input-label {
            position: absolute;
            left: 52px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--white);
            padding: 0 8px;
            color: var(--text-light);
            font-size: 1rem;
            transition: var(--transition);
            pointer-events: none;
            z-index: 2;
            opacity: 0;
        }
/* ===== PASSWORD TOGGLE BUTTON ===== */
        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: var(--text-light);
            font-size: 18px;
            cursor: pointer;
            transition: var(--transition);
            padding: 4px;
            z-index: 3;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 6px;
        }

        .password-toggle:hover {
            color: var(--primary);
            background: rgba(67, 97, 238, 0.1);
        }

        .password-toggle:focus {
            outline: none;
            color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        /* ===== REMEMBER ME ===== */
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            cursor: pointer;
            position: relative;
        }

        .checkbox-container input {
            position: absolute;
            opacity: 0;
            cursor: pointer;
            height: 0;
            width: 0;
        }

        .checkmark {
            height: 20px;
            width: 20px;
            background-color: var(--white);
            border: 2px solid #cbd5e0;
            border-radius: 6px;
            margin-right: 10px;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .checkbox-container:hover .checkmark {
            border-color: var(--primary);
        }

        .checkbox-container input:checked ~ .checkmark {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .checkmark:after {
            content: "";
            display: none;
            width: 5px;
            height: 10px;
            border: solid white;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
            margin-top: -2px;
        }

        .checkbox-container input:checked ~ .checkmark:after {
            display: block;
        }

        .checkbox-text {
            color: var(--text-dark);
            font-size: 0.95rem;
            font-weight: 500;
        }

        .forgot-link {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: var(--transition);
        }

        .forgot-link:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        /* ===== SUBMIT BUTTON ===== */
        .submit-btn {
            width: 100%;
            padding: 18px;
            background: var(--gradient);
            color: var(--white);
            font-weight: 600;
            font-size: 1.05rem;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-dark) 0%, #5a08a9 100%);
            z-index: -1;
            opacity: 0;
            transition: var(--transition);
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.25);
        }

.submit-btn:hover::before {
            opacity: 1;
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .submit-btn i {
            font-size: 18px;
        }

        /* ===== FOOTER ===== */
        .auth-footer {
            text-align: center;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 1px solid #e2e8f0;
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .auth-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            33% {
                transform: translateY(-20px) rotate(120deg);
            }
            66% {
                transform: translateY(20px) rotate(240deg);
            }
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 576px) {
            .auth-card {
                padding: 36px 24px;
            }

            .logo-text {
                font-size: 24px;
            }

            .auth-header h1 {
                font-size: 1.75rem;
            }

            .remember-forgot {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }

            .forgot-link {
                align-self: flex-end;
            }
        }
    </style>
</head>
<body>
    <!-- Background Decorations -->
    <div class="bg-decoration bg-1"></div>
    <div class="bg-decoration bg-2"></div>
    <div class="bg-decoration bg-3"></div>

    <!-- Login Container -->
    <div class="login-container">
        <div class="auth-card">
            <!-- Header -->
            <div class="auth-header">
                <div class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="logo-text">AdminPanel</div>
                </div>
                <h1>Welcome Back</h1>
                <p>Sign in to your admin account</p>
            </div>

            <!-- Messages -->
            <div id="formMessages"></div>

            <!-- Login Form -->
            <form method="POST" action="{{ route('admin.login.post') }}" class="auth-form" id="loginForm">
                @csrf

                <!-- Email Field -->
                <div class="form-group">
                    <input type="email"
                           name="email"
                           class="form-input"
                           placeholder=" "
                           value="{{ old('email') }}"
                           required
                           autofocus
                           autocomplete="email"
                           id="emailInput">
                    <i class="fas fa-envelope input-icon"></i>
                    <span class="input-label">Email Address</span>
                </div>

<!-- Password Field -->
                <div class="form-group">
                    <input type="password"
                           name="password"
                           class="form-input"
                           id="passwordInput"
                           placeholder=" "
                           required
                           minlength="8"
                           autocomplete="current-password">
                    <i class="fas fa-lock input-icon"></i>
                    <span class="input-label">Password</span>
                    <button type="button" class="password-toggle" id="passwordToggle" aria-label="Show password">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="remember-forgot">
                    <label class="checkbox-container">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} id="rememberCheckbox">
                        <span class="checkmark"></span>
                        <span class="checkbox-text">Remember Me</span>
                    </label>
                    <a href="#" class="forgot-link" id="forgotPasswordLink">Forgot Password?</a>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="submit-btn">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Sign In</span>
                </button>
            </form>

            <!-- Footer -->
            <div class="auth-footer">
                <p>Secure login with enhanced protection &copy; {{ date('Y') }}</p>
            </div>
        </div>
    </div>

    <script>
        // ===== PASSWORD TOGGLE FUNCTIONALITY =====
        const passwordToggle = document.getElementById('passwordToggle');
        const passwordInput = document.getElementById('passwordInput');
        const eyeIcon = passwordToggle.querySelector('i');

        passwordToggle.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            // Toggle eye icon with animation
            if (type === 'text') {
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
                passwordToggle.setAttribute('aria-label', 'Hide password');

                // Visual feedback
                passwordToggle.style.color = 'var(--primary)';
                passwordToggle.style.background = 'rgba(67, 97, 238, 0.15)';

                // Reset after 1 second
                setTimeout(() => {
                    passwordToggle.style.background = '';
                }, 1000);
            } else {
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
                passwordToggle.setAttribute('aria-label', 'Show password');
                passwordToggle.style.color = '';
            }
        });

        // ===== INPUT ANIMATIONS =====
        document.querySelectorAll('.form-input').forEach(input => {
            // Initialize label position if input has value
            if (input.value) {
                input.nextElementSibling.nextElementSibling.style.transform = 'translateY(-40px) scale(0.85)';
                input.nextElementSibling.nextElementSibling.style.opacity = '1';
                input.nextElementSibling.style.color = 'var(--primary)';
            }

            // Focus effect
            input.addEventListener('focus', function() {
                this.nextElementSibling.style.color = 'var(--primary)';
                const label = this.nextElementSibling.nextElementSibling;
                if (label.classList.contains('input-label')) {
                    label.style.color = 'var(--primary)';
                }
            });

// Blur effect
            input.addEventListener('blur', function() {
                if (!this.value) {
                    this.nextElementSibling.style.color = 'var(--text-light)';
                    const label = this.nextElementSibling.nextElementSibling;
                    if (label.classList.contains('input-label')) {
                        label.style.color = 'var(--text-light)';
                    }
                }
            });

            // Real-time validation for password
if (input.type === 'password' || input.id === 'passwordInput') {
                input.addEventListener('input', function() {
                    if (this.value.length > 0 && this.value.length < 8) {
                        this.style.borderColor = '#ef4444';
                        this.style.boxShadow = '0 0 0 4px rgba(239, 68, 68, 0.1)';
                    } else {
                        this.style.borderColor = this.value.length >= 8 ? '#10b981' : '#e2e8f0';
                        this.style.boxShadow = this.value.length >= 8 ? '0 0 0 4px rgba(16, 185, 129, 0.1)' : '';
                    }
                });
            }
        });

        // ===== FORM VALIDATION =====
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const passwordInput = this.querySelector('input[name="password"]');
            const password = passwordInput.value;
            const emailInput = this.querySelector('input[name="email"]');
            const email = emailInput.value;
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            let isValid = true;
            let errors = [];

            // Email validation
            if (!emailPattern.test(email)) {
                isValid = false;
                errors.push('Please enter a valid email address.');
                emailInput.style.borderColor = '#ef4444';
                emailInput.style.boxShadow = '0 0 0 4px rgba(239, 68, 68, 0.1)';
            } else {
                emailInput.style.borderColor = '#10b981';
                emailInput.style.boxShadow = '0 0 0 4px rgba(16, 185, 129, 0.1)';
            }

            // Password validation
            if (password.length < 8) {
                isValid = false;
                errors.push('Password must be at least 8 characters long.');
                passwordInput.style.borderColor = '#ef4444';
                passwordInput.style.boxShadow = '0 0 0 4px rgba(239, 68, 68, 0.1)';
            } else {
                passwordInput.style.borderColor = '#10b981';
                passwordInput.style.boxShadow = '0 0 0 4px rgba(16, 185, 129, 0.1)';
            }

            if (!isValid) {
                e.preventDefault();

                // Clear previous error messages
                const formMessages = document.getElementById('formMessages');
                formMessages.innerHTML = '';

                // Create error alert
                let errorAlert = document.createElement('div');
                errorAlert.className = 'alert alert-error';

                let errorHTML = '<i class="fas fa-exclamation-circle"></i><div>';
                errors.forEach(error => {
                    errorHTML += `<div>${error}</div>`;
                });
                errorHTML += '</div>';

                errorAlert.innerHTML = errorHTML;

                // Add to DOM
                formMessages.appendChild(errorAlert);

                // Scroll to error
                errorAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });

                // Focus the first field with error
                if (!emailPattern.test(email)) {
                    emailInput.focus();
                } else if (password.length < 8) {
                    passwordInput.focus();
                }

                return false;
            }

            // Show loading state
            const submitBtn = this.querySelector('.submit-btn');
            const originalText = submitBtn.innerHTML;

submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Signing in...</span>';
            submitBtn.disabled = true;

            return true;
        });

        // ===== FORGOT PASSWORD LINK =====
        document.getElementById('forgotPasswordLink').addEventListener('click', function(e) {
            e.preventDefault();

            const emailInput = document.getElementById('emailInput');
            const email = emailInput.value.trim();
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

if (!email || !emailPattern.test(email)) {
                // Prompt for email if not valid
                const userEmail = prompt('Please enter your email address to reset your password:');
                if (userEmail && emailPattern.test(userEmail)) {
                    // Simulate API call
                    showMessage('Password reset instructions have been sent to ' + userEmail, 'success');
                } else if (userEmail) {
                    showMessage('Please enter a valid email address.', 'error');
                }
            } else {
                // Use existing email
                showMessage('Password reset instructions have been sent to ' + email, 'success');
            }
        });

        // ===== SHOW MESSAGE FUNCTION =====
        function showMessage(message, type) {
            const formMessages = document.getElementById('formMessages');

            // Clear previous messages
            formMessages.innerHTML = '';

            // Create message element
            const messageEl = document.createElement('div');
messageEl.className = `alert alert-${type}`;
            messageEl.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <div>${message}</div>
            `;

            // Add to DOM
            formMessages.appendChild(messageEl);

            // Auto-remove after 5 seconds for success messages
            if (type === 'success') {
                setTimeout(() => {
                    messageEl.style.opacity = '0';
                    messageEl.style.transform = 'translateX(-20px)';
                    setTimeout(() => {
                        if (messageEl.parentNode) {
                            messageEl.parentNode.removeChild(messageEl);
                        }
                    }, 300);
                }, 5000);
            }
        }

        // ===== ENTER KEY SUBMIT =====
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    document.getElementById('loginForm').dispatchEvent(new Event('submit'));
                }
            });
        });

// ===== PASSWORD STRENGTH INDICATOR (OPTIONAL) =====
        passwordInput.addEventListener('input', function() {
            const strengthIndicator = document.createElement('div');
            strengthIndicator.id = 'passwordStrength';

            if (!document.getElementById('passwordStrength')) {
                this.parentNode.appendChild(strengthIndicator);
            }

            const strength = checkPasswordStrength(this.value);
            const indicator = document.getElementById('passwordStrength');

            if (this.value.length === 0) {
                indicator.style.display = 'none';
                return;
            }

            indicator.style.display = 'block';
            indicator.style.marginTop = '8px';
            indicator.style.fontSize = '0.85rem';
            indicator.style.transition = 'var(--transition)';

            switch(strength) {
                case 'weak':
                    indicator.innerHTML = '🔴 Password strength: Weak';
                    indicator.style.color = '#dc2626';
                    break;
                case 'medium':
                    indicator.innerHTML = '🟡 Password strength: Medium';
                    indicator.style.color = '#eab308';
                    break;
                case 'strong':
                    indicator.innerHTML = '🟢 Password strength: Strong';
                    indicator.style.color = '#16a34a';
                    break;
            }
        });

        function checkPasswordStrength(password) {
            if (password.length < 8) return 'weak';
            if (password.length < 12) return 'medium';

            // Check for character variety
            const hasUpper = /[A-Z]/.test(password);
            const hasLower = /[a-z]/.test(password);
            const hasNumbers = /\d/.test(password);
            const hasSpecial = /[!@#$%^&*(),.?":{}|<>]/.test(password);

            const varietyCount = [hasUpper, hasLower, hasNumbers, hasSpecial].filter(Boolean).length;

            if (varietyCount >= 3 && password.length >= 12) return 'strong';
            if (varietyCount >= 2) return 'medium';
            return 'weak';
        }
    </script>
</body>
</html>
