@extends('layouts.admin')

@section('content')
<style>
    .container-fluid {
        padding: 30px;
        max-width: 100%;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        min-height: 100vh;
           border-radius: 10px !important;
    }

    .header-section {
        margin-bottom: 40px;
        text-align: center;
        max-width: 100%;
    }

    .page-title {
        font-size: 32px;
        font-weight: 700;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 10px;
        letter-spacing: -0.5px;
    }

    .page-subtitle {
        color: #64748b;
        font-size: 16px;
        max-width: 100%;
        margin: 0 auto;
        line-height: 1.5;
        padding: 0 20px;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 24px;
        background: white;
        color: #475569;
        text-decoration: none;
        border-radius: 10px;
        font-weight: 500;
        font-size: 14px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0;
        margin-bottom: 30px;
    }

    .back-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        background: #f8fafc;
        color: #334155;
    }

    .form-container {
        max-width: 100%;
        width: 100%;
    }

    .form-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        padding: 40px;
        width: 100%;
        max-width: 100%;
        position: relative;
        overflow: hidden;
        border: 1px solid #f1f5f9;
           border-radius: 10px !important;
    }

    .form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    }

    .form-header {
        margin-bottom: 32px;
        width: 100%;
    }

    .form-title {
        font-size: 24px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .form-subtitle {
        color: #64748b;
        font-size: 14px;
        line-height: 1.5;
        max-width: 100%;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        width: 100%;
    }

    .form-group {
        margin-bottom: 28px;
        position: relative;
        width: 100%;
    }

    .form-label {
        display: block;
        font-weight: 500;
        color: #334155;
        margin-bottom: 10px;
        font-size: 14px;
        letter-spacing: 0.3px;
    }

    .required::after {
        content: '*';
        color: #ef4444;
        margin-left: 4px;
    }

    .form-input {
        width: 100%;
        padding: 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 15px;
        transition: all 0.3s ease;
        box-sizing: border-box;
        background: #f8fafc;
        color: #1e293b;
    }

    .form-input:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        transform: translateY(-1px);
    }

    .form-input::placeholder {
        color: #94a3b8;
    }

    .form-textarea {
        min-height: 140px;
        resize: vertical;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        line-height: 1.5;
        width: 100%;
    }

    .char-count {
        position: absolute;
        right: 12px;
        bottom: 12px;
        font-size: 12px;
        color: #94a3b8;
        background: white;
        padding: 2px 8px;
        border-radius: 4px;
    }

    .btn-primary {
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        color: white;
        width: 100%;
        padding: 18px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 16px;
        letter-spacing: 0.3px;
        border: none;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        margin-top: 20px;
        max-width: 100%;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
    }

    .btn-primary:active {
        transform: translateY(0);
    }

    .btn-primary::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 5px;
        height: 5px;
        background: rgba(255, 255, 255, 0.5);
        opacity: 0;
        border-radius: 100%;
        transform: scale(1, 1) translate(-50%);
        transform-origin: 50% 50%;
    }

    .btn-primary:focus:not(:active)::after {
        animation: ripple 1s ease-out;
    }

    @keyframes ripple {
        0% {
            transform: scale(0, 0);
            opacity: 0.5;
        }
        100% {
            transform: scale(20, 20);
            opacity: 0;
        }
    }

    .error-alert {
        background: linear-gradient(90deg, #fef2f2 0%, #fecaca 100%);
        border: 2px solid #fca5a5;
        color: #dc2626;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 30px;
        animation: slideIn 0.3s ease-out;
        max-width: 100%;
        width: 100%;
    }

    .error-alert ul {
        margin: 0;
        padding-left: 20px;
        list-style: none;
    }

    .error-alert li {
        padding: 4px 0;
        position: relative;
        padding-left: 24px;
    }

    .error-alert li::before {
        content: '⚠';
        position: absolute;
        left: 0;
        top: 4px;
        font-size: 14px;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .form-footer {
        margin-top: 40px;
        padding-top: 20px;
        border-top: 1px solid #f1f5f9;
        text-align: center;
        color: #64748b;
        font-size: 13px;
        width: 100%;
    }

    .additional-info {
        background: #f8fafc;
        border-radius: 10px;
        padding: 25px;
        margin-top: 30px;
        border: 1px solid #e2e8f0;
        width: 100%;
    }

    .info-title {
        font-size: 16px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .info-content {
        color: #64748b;
        font-size: 14px;
        line-height: 1.6;
    }

    .info-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .info-list li {
        padding: 6px 0;
        padding-left: 24px;
        position: relative;
    }

    .info-list li::before {
        content: '✓';
        position: absolute;
        left: 0;
        color: #667eea;
        font-weight: bold;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .container-fluid {
            padding: 20px;
        }

        .form-card {
            padding: 30px 20px;
            border-radius: 12px;
        }

        .page-title {
            font-size: 28px;
        }

        .page-subtitle {
            font-size: 14px;
            padding: 0 10px;
        }

        .btn-primary {
            padding: 16px;
        }

        .additional-info {
            padding: 20px;
        }
    }

    @media (max-width: 480px) {
        .container-fluid {
            padding: 15px;
        }

        .form-card {
            padding: 24px 16px;
        }

        .form-input {
            padding: 14px;
        }

        .page-title {
            font-size: 24px;
        }

        .form-title {
            font-size: 20px;
        }
    }

    .loading-spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 1s ease-in-out infinite;
        margin-right: 10px;
        vertical-align: middle;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Full width sections */
    .full-width-section {
        width: 100%;
        max-width: 100%;
        margin: 0 auto;
    }

    .text-center {
        width: 100%;
        max-width: 100%;
    }
</style>

<div class="container-fluid">
    <div class="header-section full-width-section">
        <h1 class="page-title">Edit Category</h1>
        <p class="page-subtitle">Update your category information with the form below. All changes will be saved instantly.</p>
    </div>

    <div class="text-center full-width-section">
        <a href="{{ route('admin.categories.index') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            <span>Back to Categories</span>
        </a>
    </div>

    @if ($errors->any())
        <div class="error-alert full-width-section">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-container full-width-section">
        <div class="form-card">
            <div class="form-header full-width-section">
                <h2 class="form-title">Category Details</h2>
                <p class="form-subtitle">Make changes to your category name and description</p>
            </div>

            <form action="{{ route('admin.categories.update', $category) }}" method="POST" id="categoryForm" class="full-width-section">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group">
                        <label for="name" class="form-label required">Category Name</label>
                        <input type="text"
                               name="name"
                               id="name"
                               class="form-input"
                               value="{{ old('name', $category->name) }}"
                               placeholder="e.g., Web Development"
                               required
                               maxlength="100">
                        <div class="char-count" id="nameCount">0/100</div>
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description"
                                  id="description"
                                  class="form-input form-textarea"
                                  placeholder="Describe your category (optional)"
                                  maxlength="500">{{ old('description', $category->description) }}</textarea>
                        <div class="char-count" id="descCount">0/500</div>
                    </div>
                </div>

                <div class="additional-info full-width-section">
                    <h3 class="info-title">
                        <i class="fas fa-lightbulb"></i>
                        Category Tips
                    </h3>
                    <div class="info-content">
                        <ul class="info-list">
                            <li>Use clear and descriptive names for better organization</li>
                            <li>Keep descriptions concise but informative</li>
                            <li>Consider how users will search for this category</li>
                            <li>Update related items if you change the category name</li>
                        </ul>
                    </div>
                </div>

                <button type="submit" class="btn-primary" id="submitBtn">
                    <span id="btnText">Update Category</span>
                    <span id="btnLoading" style="display: none;">
                        <span class="loading-spinner"></span> Updating...
                    </span>
                </button>
            </form>

            <div class="form-footer full-width-section">
                <i class="fas fa-info-circle"></i>
                Category will be updated immediately upon submission
            </div>
        </div>
    </div>
</div>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Set Inter font for all elements
        document.body.style.fontFamily = "'Inter', -apple-system, BlinkMacSystemFont, sans-serif";

        // Focus on name field
        const nameField = document.getElementById('name');
        if (nameField) {
            nameField.focus();
            nameField.select();
        }

        // Character counters
        const nameInput = document.getElementById('name');
        const descInput = document.getElementById('description');
        const nameCount = document.getElementById('nameCount');
        const descCount = document.getElementById('descCount');

        function updateCharCount(element, counter) {
            const maxLength = element.getAttribute('maxlength');
            const currentLength = element.value.length;
            counter.textContent = `${currentLength}/${maxLength}`;

            // Change color if nearing limit
            if (currentLength > maxLength * 0.9) {
                counter.style.color = '#ef4444';
            } else if (currentLength > maxLength * 0.7) {
                counter.style.color = '#f59e0b';
            } else {
                counter.style.color = '#94a3b8';
            }
        }

        // Initialize counters
        updateCharCount(nameInput, nameCount);
        updateCharCount(descInput, descCount);

        // Update counters on input
        nameInput.addEventListener('input', () => updateCharCount(nameInput, nameCount));
        descInput.addEventListener('input', () => updateCharCount(descInput, descCount));

        // Form submission loading state
        const form = document.getElementById('categoryForm');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = document.getElementById('btnText');
        const btnLoading = document.getElementById('btnLoading');

        form.addEventListener('submit', function() {
            submitBtn.disabled = true;
            btnText.style.display = 'none';
            btnLoading.style.display = 'inline';
            submitBtn.style.opacity = '0.9';
        });

        // Add floating animation to card
        const card = document.querySelector('.form-card');
        card.style.transform = 'translateY(20px)';
        card.style.opacity = '0';

        setTimeout(() => {
            card.style.transition = 'transform 0.6s ease-out, opacity 0.6s ease-out';
            card.style.transform = 'translateY(0)';
            card.style.opacity = '1';
        }, 100);

        // Add input focus animation
        const inputs = document.querySelectorAll('.form-input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
                this.parentElement.style.transition = 'transform 0.2s ease';
            });

            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });
    });
</script>
@endsection
