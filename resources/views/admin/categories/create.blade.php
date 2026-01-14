@extends('layouts.admin')

@section('title', 'Create Category')
@section('page-title', 'Create Category')

@section('content')
<style>
    /* Main Container */
    .main-container {
        max-width: 100%;
        margin: 0 auto;
        padding: 2rem ;
        min-height: 100vh;
    }

    /* Form Container Styles */
    .form-container {
        width: 100%;
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(59, 130, 246, 0.15);
        border: 3px solid #93c5fd;
        overflow: hidden;
        padding: 3rem;
        max-width: 100%;
        margin: 0 auto;
        position: relative;
        animation: fadeIn 0.8s ease-out;
    }

    .form-header {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        margin-bottom: 2.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid #e5e7eb;
    }

    .form-icon {
        width: 70px;
        height: 70px;
        border-radius: 15px;
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
        box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
    }

    .form-header-content h3 {
        font-size: 1.75rem;
        font-weight: 800;
        color: #1e293b;
        margin: 0 0 0.5rem 0;
    }

    .form-header-content p {
        color: #64748b;
        margin: 0;
        font-size: 1rem;
    }

    /* Form Styles */
    .form-group {
        margin-bottom: 2rem;
        position: relative;
    }

    .form-label {
        display: block;
        font-size: 1rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-label-required::after {
        content: '*';
        color: #ef4444;
        margin-left: 4px;
    }

    .form-control {
        width: 100%;
        padding: 1rem 1.25rem;
        border: 2px solid #dbeafe;
        border-radius: 12px;
        font-size: 1rem;
        color: #1e293b;
        background: #f8fafc;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .form-control:focus {
        outline: none;
        border-color: #3b82f6;
        background: white;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
        transform: translateY(-2px);
    }

    .form-control::placeholder {
        color: #94a3b8;
        font-weight: 400;
    }

    .form-textarea {
        min-height: 120px;
        resize: vertical;
    }

    /* Character Counter */
    .char-counter {
        position: absolute;
        right: 1rem;
        bottom: 1rem;
        font-size: 0.875rem;
        color: #64748b;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.9);
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
        border: 1px solid #e5e7eb;
    }

    /* Error Styles */
    .error-container {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        border: 2px solid #fca5a5;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        animation: slideIn 0.5s ease-out;
    }

    .error-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .error-icon {
        color: #dc2626;
        font-size: 1.5rem;
    }

    .error-title {
        color: #7f1d1d;
        font-weight: 700;
        margin: 0;
        font-size: 1.125rem;
    }

    .error-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .error-list li {
        color: #991b1b;
        padding: 0.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 500;
    }

    .error-list li::before {
        content: '⚠️';
        font-size: 0.875rem;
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

    /* Form Actions */
    .form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 2rem;
        margin-top: 2rem;
        border-top: 2px solid #e5e7eb;
    }

    .btn {
        padding: 0.875rem 2rem;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 700;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .btn-cancel {
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        color: #4b5563;
        border: 2px solid #d1d5db;
    }

    .btn-cancel:hover {
        background: linear-gradient(135deg, #e5e7eb 0%, #d1d5db 100%);
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        color: #374151;
    }

    .btn-submit {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        border: 2px solid #2563eb;
    }

    .btn-submit:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
    }

    .btn-submit:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    /* Preview */
    .preview-container {
        background: linear-gradient(135deg, #dbeafe 0%, #e0e7ff 100%);
        border: 2px solid #3b82f6;
        border-radius: 12px;
        padding: 1.5rem;
        margin-top: 2rem;
        display: none;
    }

    .preview-container.show {
        display: block;
        animation: fadeIn 0.5s ease-out;
    }

    .preview-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .preview-icon {
        color: #3b82f6;
        font-size: 1.5rem;
    }

    .preview-title {
        color: #1e40af;
        font-weight: 700;
        margin: 0;
        font-size: 1.125rem;
    }

    .preview-content {
        color: #374151;
        font-weight: 500;
        line-height: 1.6;
    }

    .preview-category {
        background: white;
        padding: 1rem;
        border-radius: 8px;
        margin-top: 1rem;
        border-left: 4px solid #3b82f6;
    }

    .preview-category-name {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.5rem;
    }

    .preview-category-desc {
        color: #64748b;
        font-size: 0.9375rem;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Loading Animation */
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .loading-spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 1s ease-in-out infinite;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .form-container {
            padding: 2rem 1.5rem;
            margin: 0 1rem;
        }

        .form-header {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }

        .form-actions {
            flex-direction: column;
            gap: 1rem;
        }

        .btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="main-container">
    <!-- Form Container -->
    <div class="form-container">
        <div class="form-header">
            <div class="form-icon">
                <i class="fas fa-plus"></i>
            </div>
            <div class="form-header-content">
                <h3>You Can Create New Category Here</h3>
                <p></p>
            </div>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
        <div class="error-container">
            <div class="error-header">
                <i class="fas fa-exclamation-triangle error-icon"></i>
                <h4 class="error-title">Please fix the following errors:</h4>
            </div>
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('admin.categories.store') }}" id="categoryForm">
            @csrf

            <!-- Name Field -->
            <div class="form-group">
                <label for="name" class="form-label">
                    <i class="fas fa-tag" style="color: #3b82f6;"></i>
                    <span>Category Name</span>
                    <span class="form-label-required"></span>
                </label>
                <input type="text"
                       name="name"
                       id="name"
                       class="form-control"
                       placeholder="Enter a descriptive category name (e.g., Electronics, Clothing, Books)"
                       required
                       value="{{ old('name') }}"
                       oninput="updatePreview()">
                <div class="char-counter">
                    <span id="nameCount">0</span>/100
                </div>
            </div>

            <!-- Description Field -->
            <div class="form-group">
                <label for="description" class="form-label">
                    <i class="fas fa-align-left" style="color: #3b82f6;"></i>
                    <span>Description</span>
                    <span class="text-muted" style="font-weight: 400; margin-left: 0.5rem;">(Optional)</span>
                </label>
                <textarea name="description"
                          id="description"
                          class="form-control form-textarea"
                          placeholder="Describe this category to help users understand what products belong here..."
                          rows="5"
                          oninput="updatePreview()">{{ old('description') }}</textarea>
                <div class="char-counter">
                    <span id="descCount">0</span>/500
                </div>
            </div>

            <!-- Preview -->
            <div id="previewContainer" class="preview-container">
                <div class="preview-header">
                    <i class="fas fa-eye preview-icon"></i>
                    <h4 class="preview-title">Category Preview</h4>
                </div>
                <div class="preview-content">
                    Here's how your category will appear:
                </div>
                <div class="preview-category">
                    <div class="preview-category-name" id="previewName">Category Name</div>
                    <div class="preview-category-desc" id="previewDesc">Category description will appear here...</div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-cancel">
                    <i class="fas fa-arrow-left"></i>
                    Back to Categories
                </a>
                <button type="submit" class="btn btn-submit" id="submitBtn">
                    <i class="fas fa-plus-circle"></i>
                    Create Category
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize character counters
    updateCounters();

    // Update preview on initial load
    updatePreview();

    // Add input event listeners
    const nameInput = document.getElementById('name');
    const descInput = document.getElementById('description');

    nameInput.addEventListener('input', function() {
        updateCounters();
        updatePreview();
    });

    descInput.addEventListener('input', function() {
        updateCounters();
        updatePreview();
    });

    // Form submission handler
    const form = document.getElementById('categoryForm');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', function(e) {
        const nameValue = nameInput.value.trim();

        if (!nameValue) {
            e.preventDefault();
            showError('Please enter a category name');
            return;
        }

        // Show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="loading-spinner"></span> Creating...';
    });

    // Add some interactive effects
    const formControls = document.querySelectorAll('.form-control');
    formControls.forEach(control => {
        control.addEventListener('focus', function() {
            this.style.boxShadow = '0 0 0 4px rgba(59, 130, 246, 0.25)';
        });

        control.addEventListener('blur', function() {
            this.style.boxShadow = 'none';
        });
    });

    // Add floating label effect
    const labels = document.querySelectorAll('.form-label');
    labels.forEach(label => {
        label.addEventListener('click', function() {
            const inputId = this.getAttribute('for');
            if (inputId) {
                const input = document.getElementById(inputId);
                if (input) {
                    input.focus();
                }
            }
        });
    });
});

function updateCounters() {
    const nameInput = document.getElementById('name');
    const descInput = document.getElementById('description');
    const nameCount = document.getElementById('nameCount');
    const descCount = document.getElementById('descCount');

    if (nameInput) {
        nameCount.textContent = nameInput.value.length;
        if (nameInput.value.length > 100) {
            nameCount.style.color = '#ef4444';
            nameInput.style.borderColor = '#ef4444';
        } else if (nameInput.value.length > 80) {
            nameCount.style.color = '#f59e0b';
            nameInput.style.borderColor = '#f59e0b';
        } else {
            nameCount.style.color = '#3b82f6';
            nameInput.style.borderColor = '#dbeafe';
        }
    }

    if (descInput) {
        descCount.textContent = descInput.value.length;
        if (descInput.value.length > 500) {
            descCount.style.color = '#ef4444';
            descInput.style.borderColor = '#ef4444';
        } else if (descInput.value.length > 400) {
            descCount.style.color = '#f59e0b';
            descInput.style.borderColor = '#f59e0b';
        } else {
            descCount.style.color = '#3b82f6';
            descInput.style.borderColor = '#dbeafe';
        }
    }
}

function updatePreview() {
    const nameInput = document.getElementById('name');
    const descInput = document.getElementById('description');
    const previewContainer = document.getElementById('previewContainer');
    const previewName = document.getElementById('previewName');
    const previewDesc = document.getElementById('previewDesc');

    if (nameInput && previewName) {
        const name = nameInput.value.trim() || 'Category Name';
        previewName.textContent = name;

        // Show/hide preview container
        if (nameInput.value.trim() || descInput.value.trim()) {
            previewContainer.classList.add('show');
        } else {
            previewContainer.classList.remove('show');
        }
    }

    if (descInput && previewDesc) {
        const desc = descInput.value.trim() || 'Category description will appear here...';
        previewDesc.textContent = desc;
    }
}

function showError(message) {
    // Create error toast
    const toast = document.createElement('div');
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 10px;
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
        z-index: 1000;
        animation: slideInRight 0.3s ease-out;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    `;

    toast.innerHTML = `
        <i class="fas fa-info-circle" style="font-size: 1.25rem;"></i>
        <span style="font-weight: 600;">${message}</span>
    `;

    document.body.appendChild(toast);

    // Remove toast after 3 seconds
    setTimeout(() => {
        toast.style.animation = 'slideOutRight 0.3s ease-out forwards';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Add CSS for toast animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(100%);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes slideOutRight {
        from {
            opacity: 1;
            transform: translateX(0);
        }
        to {
            opacity: 0;
            transform: translateX(100%);
        }
    }
`;
document.head.appendChild(style);
</script>
@endsection
