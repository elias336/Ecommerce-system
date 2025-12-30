@extends('admin.layouts.app')

@section('title', 'Admin Login')

@section('styles')
<style>
    /* ===== CUSTOM PROPERTIES ===== */
    :root {
        --primary-color: #3b82f6;
        --primary-dark: #2563eb;
        --text-dark: #1f2937;
        --text-light: #6b7280;
        --border-color: #e5e7eb;
        --radius-lg: 16px;
        --transition: all 0.3s ease;
    }

    /* ===== BASE RESET ===== */
    body, html {
        margin: 0;
        padding: 0;
    }

    /* ===== LOGIN CONTAINER ===== */
    .login-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    /* ===== AUTH CARD ===== */
    .auth-card {
        width: 100%;
        max-width: 420px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: var(--radius-lg);
        padding: 40px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        position: relative;
    }

    .auth-card h1 {
        text-align: center;
        margin-bottom: 8px;
        color: var(--text-dark);
        font-size: 2rem;
        font-weight: 700;
    }

    .auth-card h2 {
        text-align: center;
        margin-bottom: 24px;
        color: var(--text-light);
        font-size: 1.1rem;
        font-weight: 400;
    }

    /* ===== FORM ELEMENTS ===== */
    .auth-form input {
        width: 100%;
        padding: 12px 14px;
        margin-bottom: 16px;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        font-family: inherit;
        font-size: 0.95rem;
        box-sizing: border-box;
        transition: var(--transition);
    }

    /* ===== INPUT WITH ICON ===== */
    .input-with-icon {
        position: relative;
    }

    .input-with-icon i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #a0aec0;
        transition: var(--transition);
        pointer-events: none;
    }

    .input-with-icon input {
        padding-left: 40px;
    }

    .input-with-icon input:focus {
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    /* ===== SUBMIT BUTTON ===== */
    .submit-btn {
        width: 100%;
        padding: 12px;
        background: var(--primary-color);
        color: #fff;
        font-weight: 600;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: var(--transition);
        font-family: inherit;
        font-size: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .submit-btn:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    .submit-btn:active {
        transform: translateY(0);
    }

    /* ===== ALERTS ===== */
    .alert {
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 16px;
        display: flex;
        gap: 8px;
        align-items: flex-start;
        font-size: 0.9rem;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border-left: 4px solid #dc2626;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        border-left: 4px solid #16a34a;
    }

    /* ===== REMEMBER ME CHECKBOX ===== */
    label.flex {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
        color: var(--text-light);
        font-size: 0.9rem;
        cursor: pointer;
    }

    label.flex input[type="checkbox"] {
        width: auto;
        margin: 0;
        cursor: pointer;
    }

    /* ===== ERROR LIST ===== */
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
</style>
@endsection

@section('content')
<div class="login-container">
    <div class="auth-card">
        <!-- Header -->
        <h1>Admin Panel</h1>
        <h2>Sign In</h2>

        <!-- Messages -->
        @if(session('error'))
            <div class="alert alert-error">
                <i class="fa fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <i class="fa fa-exclamation-circle"></i>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Login Form -->
        <form method="POST"
              action="{{ route('admin.login.post') }}"
              class="auth-form"
              id="loginForm">
            @csrf

            <!-- Email Field -->
            <div class="mb-4 input-with-icon">
                <i class="fa fa-envelope"></i>
                <input type="email"
                       name="email"
                       placeholder="Email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       autocomplete="email">
            </div>

            <!-- Password Field -->
            <div class="mb-4 input-with-icon">
                <i class="fa fa-lock"></i>
                <input type="password"
                       name="password"
                       placeholder="Password"
                       required
                       minlength="8"
                       autocomplete="current-password">
            </div>

            <!-- Remember Me -->
            <label class="flex items-center gap-2 mb-4">
                <input type="checkbox"
                       name="remember"
                       {{ old('remember') ? 'checked' : '' }}>
                <span>Remember Me</span>
            </label>

            <!-- Submit Button -->
            <button type="submit" class="submit-btn">
                <i class="fa fa-sign-in-alt"></i>
                <span>Login</span>
            </button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // ===== INPUT FOCUS EFFECT =====
    document.querySelectorAll('.input-with-icon input').forEach(input => {
        input.addEventListener('focus', () => {
            input.previousElementSibling.style.color = '#3b82f6';
        });

        input.addEventListener('blur', () => {
            if (!input.value) {
                input.previousElementSibling.style.color = '#a0aec0';
            }
        });

        // Initialize icon color based on existing value
        if (input.value) {
            input.previousElementSibling.style.color = '#3b82f6';
        }
    });

    // ===== FRONTEND VALIDATION =====
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const passwordInput = this.querySelector('input[name="password"]');
        const password = passwordInput.value;

        if (password.length < 8) {
            e.preventDefault();

            // Show visual feedback
            passwordInput.style.borderColor = '#ef4444';
            passwordInput.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.1)';

            // Create and show error message
            let errorAlert = document.createElement('div');
            errorAlert.className = 'alert alert-error';
            errorAlert.innerHTML = `
                <i class="fa fa-exclamation-circle"></i>
                <span>Password must be at least 8 characters long.</span>
            `;

            // Insert after form or before submit button
            const submitBtn = this.querySelector('.submit-btn');
            this.insertBefore(errorAlert, submitBtn);

            // Scroll to error
            errorAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });

            // Focus the password field
            passwordInput.focus();
        }
    });

    // ===== CLEAR VALIDATION ON INPUT =====
    document.querySelector('input[name="password"]').addEventListener('input', function() {
        if (this.style.borderColor === 'rgb(239, 68, 68)') {
            this.style.borderColor = '';
            this.style.boxShadow = '';

            // Remove any existing error alerts
            const existingAlert = this.closest('.auth-form').querySelector('.alert-error');
            if (existingAlert && existingAlert.textContent.includes('Password must be')) {
                existingAlert.remove();
            }
        }
    });
</script>
@endsection
