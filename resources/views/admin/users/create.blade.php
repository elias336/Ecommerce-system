@extends('layouts.admin')

@section('title', 'Create New User')

@section('content')
<style>
    /* Dark Theme Overrides for Create User Page Only */
    [data-theme="dark"] #createUserPage {
        background-color: #0f172a;
        color: #e2e8f0;
    }

    [data-theme="dark"] #createUserPage .header-gradient {
        background: linear-gradient(135deg, #1e40af 0%, #3730a3 100%);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }

    [data-theme="dark"] #createUserPage .header-gradient h1 {
        color: #ffffff;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    [data-theme="dark"] #createUserPage .header-gradient p {
        color: #bfdbfe;
    }

    [data-theme="dark"] #createUserPage .form-card {
        background: #1e293b;
        border: 1px solid #334155;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5);
    }

    [data-theme="dark"] #createUserPage .error-container {
        background: rgba(127, 29, 29, 0.2);
        border-color: #7f1d1d;
    }

    [data-theme="dark"] #createUserPage .error-container h3 {
        color: #fca5a5;
    }

    [data-theme="dark"] #createUserPage .error-container ul {
        color: #fecaca;
    }

    [data-theme="dark"] #createUserPage .error-icon {
        color: #f87171;
    }

    [data-theme="dark"] #createUserPage .form-label {
        color: #cbd5e1;
    }

    [data-theme="dark"] #createUserPage .required-star {
        color: #f87171;
    }

    [data-theme="dark"] #createUserPage .form-input {
        background: #0f172a;
        border-color: #475569;
        color: #f1f5f9;
    }

    [data-theme="dark"] #createUserPage .form-input:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        background: #0f172a;
    }

    [data-theme="dark"] #createUserPage .form-input::placeholder {
        color: #94a3b8;
        opacity: 0.7;
    }

    [data-theme="dark"] #createUserPage .form-input:hover:not(:focus) {
        border-color: #64748b;
    }

    [data-theme="dark"] #createUserPage .form-input-error {
        border-color: #ef4444;
        background: rgba(239, 68, 68, 0.05);
    }

    [data-theme="dark"] #createUserPage .form-input-error:focus {
        border-color: #dc2626;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
    }

    [data-theme="dark"] #createUserPage .error-message {
        color: #f87171;
    }

    [data-theme="dark"] #createUserPage .info-text {
        color: #94a3b8;
    }

    [data-theme="dark"] #createUserPage .icon-blue {
        color: #60a5fa;
    }

    [data-theme="dark"] #createUserPage .icon-red {
        color: #f87171;
    }

    [data-theme="dark"] #createUserPage .icon-green {
        color: #34d399;
    }

    [data-theme="dark"] #createUserPage .password-toggle {
        color: #94a3b8;
    }

    [data-theme="dark"] #createUserPage .password-toggle:hover {
        color: #60a5fa;
    }

    [data-theme="dark"] #createUserPage .file-upload {
        background: #0f172a;
        border-color: #475569;
        color: #f1f5f9;
    }

    [data-theme="dark"] #createUserPage .file-upload::file-selector-button {
        background: #1e293b;
        color: #e2e8f0;
        border: 1px solid #475569;
    }

    [data-theme="dark"] #createUserPage .file-upload::file-selector-button:hover {
        background: #334155;
        border-color: #64748b;
    }

    [data-theme="dark"] #createUserPage .image-preview-container {
        background: #1e293b;
        border-color: #475569;
    }

    [data-theme="dark"] #createUserPage .image-preview-inner {
        background: #0f172a;
        border-color: #475569;
    }

    [data-theme="dark"] #createUserPage .image-placeholder-icon {
        color: #475569;
    }

    [data-theme="dark"] #createUserPage .image-preview-text {
        color: #94a3b8;
    }

    [data-theme="dark"] #createUserPage .image-preview-container:hover {
        border-color: #60a5fa;
    }

    [data-theme="dark"] #createUserPage .btn-primary {
        background: linear-gradient(135deg, #1d4ed8 0%, #3730a3 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(29, 78, 216, 0.3);
    }

    [data-theme="dark"] #createUserPage .btn-primary:hover {
        background: linear-gradient(135deg, #1e40af 0%, #312e81 100%);
        box-shadow: 0 6px 20px rgba(29, 78, 216, 0.4);
    }

    [data-theme="dark"] #createUserPage .btn-secondary {
        background: linear-gradient(135deg, #475569 0%, #334155 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(71, 85, 105, 0.3);
    }

    [data-theme="dark"] #createUserPage .btn-secondary:hover {
        background: linear-gradient(135deg, #334155 0%, #1e293b 100%);
        box-shadow: 0 6px 20px rgba(71, 85, 105, 0.4);
    }

    [data-theme="dark"] #createUserPage .section-header {
        color: #e2e8f0;
    }

    [data-theme="dark"] #createUserPage .section-header-icon {
        color: #60a5fa;
    }

    [data-theme="dark"] #createUserPage .section-divider {
        border-color: #334155;
    }

    [data-theme="dark"] #createUserPage .text-blue-600 {
        color: #60a5fa !important;
    }

    [data-theme="dark"] #createUserPage .text-gray-700 {
        color: #cbd5e1 !important;
    }

    [data-theme="dark"] #createUserPage .text-gray-500 {
        color: #94a3b8 !important;
    }

    [data-theme="dark"] #createUserPage .border-blue-100 {
        border-color: #475569 !important;
    }

    [data-theme="dark"] #createUserPage .bg-white {
        background-color: #1e293b !important;
    }

    [data-theme="dark"] #createUserPage .bg-blue-50 {
        background-color: rgba(59, 130, 246, 0.1) !important;
    }

    [data-theme="dark"] #createUserPage .from-blue-600 {
        --tw-gradient-from: #1d4ed8 !important;
    }

    [data-theme="dark"] #createUserPage .to-indigo-600 {
        --tw-gradient-to: #3730a3 !important;
    }

    [data-theme="dark"] #createUserPage .text-red-500 {
        color: #f87171 !important;
    }

    [data-theme="dark"] #createUserPage .border-red-500 {
        border-color: #f87171 !important;
    }

    [data-theme="dark"] #createUserPage .bg-red-50 {
        background-color: rgba(248, 113, 113, 0.1) !important;
    }

    [data-theme="dark"] #createUserPage .text-red-800 {
        color: #fca5a5 !important;
    }

    [data-theme="dark"] #createUserPage .text-red-700 {
        color: #fecaca !important;
    }
</style>

<div class="max-w-4xl mx-auto py-12" id="createUserPage">

    <!-- Header -->
    <div class="header-gradient bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl shadow-lg p-6 mb-8 text-white">
        <h1 class="text-2xl font-bold flex items-center gap-3">
            <i class="fas fa-user-plus text-sm"></i>
            Welcome! Add a New User
        </h1>
        <p class="text-blue-100 mt-2 text-sm">Fill in all required fields to create a new user account</p>
    </div>

    <!-- Form Card -->
    <div class="form-card bg-white rounded-2xl shadow-xl p-8 border border-blue-50">
        <!-- Display Validation Errors -->
        @if ($errors->any())
        <div class="error-container mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded text-sm">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-red-500 text-sm"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Please check the form for errors</h3>
                    <div class="mt-2 text-sm text-red-700">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                            <li class="text-sm">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data" id="userForm">
            @csrf

            <!-- Hidden field to store combined name -->
            <input type="hidden" name="name" id="combinedName">

            <!-- Grid Layout -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Name Section Header -->
                <div class="col-span-2">
                    <h3 class="section-header text-base font-semibold text-gray-700 flex items-center gap-2 mb-4">
                        <i class="fas fa-user text-blue-500 text-sm"></i>
                        Name Information
                    </h3>
                </div>

                <!-- First Name -->
                <div class="space-y-2">
                    <label class="form-label block text-gray-700 font-semibold text-sm">
                        First Name <span class="required-star">*</span>
                    </label>
                    <input type="text" name="first_name" id="firstName" value="{{ old('first_name') }}"
                        placeholder="Enter first name"
                        class="form-input w-full px-4 py-3 border-2 {{ $errors->has('first_name') ? 'border-red-500 form-input-error' : 'border-blue-100' }} rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300 text-sm"
                        required>
                    @error('first_name')
                    <p class="error-message text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Middle Name -->
                <div class="space-y-2">
                    <label class="form-label block text-gray-700 font-semibold text-sm">
                        Middle Name
                    </label>
                    <input type="text" name="middle_name" id="middleName" value="{{ old('middle_name') }}"
                        placeholder="Enter middle name (optional)"
                        class="form-input w-full px-4 py-3 border-2 border-blue-100 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300 text-sm">
                </div>

                <!-- Last Name -->
                <div class="space-y-2">
                    <label class="form-label block text-gray-700 font-semibold text-sm">
                        Last Name <span class="required-star">*</span>
                    </label>
                    <input type="text" name="last_name" id="lastName" value="{{ old('last_name') }}"
                        placeholder="Enter last name"
                        class="form-input w-full px-4 py-3 border-2 {{ $errors->has('last_name') ? 'border-red-500 form-input-error' : 'border-blue-100' }} rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300 text-sm"
                        required>
                    @error('last_name')
                    <p class="error-message text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label class="form-label block text-gray-700 font-semibold text-sm">
                        <i class="fas fa-envelope text-blue-500 mr-2 text-sm"></i> Email <span class="required-star">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        placeholder="Enter email address"
                        class="form-input w-full px-4 py-3 border-2 {{ $errors->has('email') ? 'border-red-500 form-input-error' : 'border-blue-100' }} rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300 text-sm"
                        required>
                    @error('email')
                    <p class="error-message text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div class="space-y-2">
                    <label class="form-label block text-gray-700 font-semibold text-sm">
                        <i class="fas fa-phone text-blue-500 mr-2 text-sm"></i> Phone <span class="required-star">*</span>
                    </label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                        placeholder="Enter phone number"
                        class="form-input w-full px-4 py-3 border-2 {{ $errors->has('phone') ? 'border-red-500 form-input-error' : 'border-blue-100' }} rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300 text-sm"
                        required>
                    @error('phone')
                    <p class="error-message text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="info-text text-xs text-gray-500 mt-1">Must be unique</p>
                </div>

                <!-- Password with show/hide toggle -->
                <div class="space-y-2">
                    <label class="form-label block text-gray-700 font-semibold text-sm">
                        <i class="fas fa-lock text-blue-500 mr-2 text-sm"></i> Password <span class="required-star">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" name="password" id="password"
                            placeholder="Enter password"
                            class="form-input w-full px-4 py-3 pr-12 border-2 {{ $errors->has('password') ? 'border-red-500 form-input-error' : 'border-blue-100' }} rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300 text-sm"
                            required>
                        <button type="button" id="togglePassword"
                                class="password-toggle absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-blue-600 focus:outline-none text-sm">
                            <i class="fas fa-eye text-sm" id="passwordIcon"></i>
                        </button>
                    </div>
                    @error('password')
                    <p class="error-message text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="info-text text-xs text-blue-600 mt-1 flex items-center gap-1">
                        <i class="fas fa-info-circle text-xs"></i> Minimum 8 characters
                    </p>
                </div>

                <!-- Confirm Password with show/hide toggle -->
                <div class="space-y-2">
                    <label class="form-label block text-gray-700 font-semibold text-sm">
                        <i class="fas fa-lock text-blue-500 mr-2 text-sm"></i> Confirm Password <span class="required-star">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="confirmPassword"
                            placeholder="Confirm password"
                            class="form-input w-full px-4 py-3 pr-12 border-2 border-blue-100 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300 text-sm"
                            required>
                        <button type="button" id="toggleConfirmPassword"
                                class="password-toggle absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-blue-600 focus:outline-none text-sm">
                            <i class="fas fa-eye text-sm" id="confirmPasswordIcon"></i>
                        </button>
                    </div>
                </div>

            </div> <!-- End of grid -->

            <!-- Section Divider -->
            <div class="section-divider my-8 border-t border-blue-100"></div>

            <!-- Profile Photo with Preview -->
            <div class="mt-8">
                <label class="form-label block text-gray-700 font-semibold mb-2 flex items-center gap-2 text-sm">
                    <i class="fas fa-camera text-blue-500 text-sm"></i> Profile Photo
                </label>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- File Upload -->
                    <div class="col-span-2">
                        <input type="file" name="profile_photo" id="profilePhoto"
                            class="file-upload w-full px-4 py-3 border-2 border-dashed border-blue-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer text-sm"
                            accept="image/*">
                        <p class="info-text text-xs text-gray-500 mt-2">Upload a profile photo (JPG, PNG, GIF - Max 2MB)</p>
                        @error('profile_photo')
                        <p class="error-message text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Image Preview -->
                    <div>
                        <div class="image-preview-container border-2 border-dashed border-blue-200 rounded-xl p-4 h-full flex flex-col items-center justify-center">
                            <div class="image-preview-inner w-32 h-32 rounded-full overflow-hidden border-4 border-blue-100 bg-blue-50 flex items-center justify-center mb-3"
                                 id="imagePreviewContainer">
                                <img id="imagePreview" src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64' viewBox='0 0 24 24' fill='none' stroke='%233b82f6' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2'%3E%3C/path%3E%3Ccircle cx='12' cy='7' r='4'%3E%3C/circle%3E%3C/svg%3E"
                                     alt="Preview"
                                     class="w-full h-full object-cover hidden">
                                <i class="fas fa-user text-blue-300 text-4xl image-placeholder-icon" id="placeholderIcon"></i>
                            </div>
                            <p class="image-preview-text text-xs text-gray-500 text-center" id="previewText">No image selected</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section Divider -->
            <div class="section-divider mt-8 pt-8 border-t border-blue-100"></div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap gap-4 mt-10">
                <button type="submit"
                    class="btn-primary px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold rounded-xl shadow-lg hover:from-blue-700 hover:to-indigo-700 transform hover:-translate-y-1 transition-all duration-300 flex items-center gap-2 text-sm">
                    <i class="fas fa-user-plus text-sm"></i> Create User
                </button>
                <a href="{{ route('admin.users.index') }}"
                    class="btn-secondary px-8 py-3 bg-gradient-to-r from-gray-500 to-gray-600 text-white font-semibold rounded-xl shadow-lg hover:from-gray-600 hover:to-gray-700 transform hover:-translate-y-1 transition-all duration-300 flex items-center gap-2 text-sm">
                    <i class="fas fa-times text-sm"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
// Function to combine names
function combineNames() {
    const firstName = document.getElementById('firstName').value.trim();
    const middleName = document.getElementById('middleName').value.trim();
    const lastName = document.getElementById('lastName').value.trim();

    // Combine names, filter out empty values
    const nameParts = [firstName, middleName, lastName].filter(part => part.length > 0);
    const combinedName = nameParts.join(' ');

    // Update hidden field
    document.getElementById('combinedName').value = combinedName;
}

// Show/Hide Password functionality
document.getElementById('togglePassword').addEventListener('click', function() {
    const passwordInput = document.getElementById('password');
    const icon = document.getElementById('passwordIcon');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
});

document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
    const confirmPasswordInput = document.getElementById('confirmPassword');
    const icon = document.getElementById('confirmPasswordIcon');

    if (confirmPasswordInput.type === 'password') {
        confirmPasswordInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        confirmPasswordInput.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
});

// Image Preview functionality
document.getElementById('profilePhoto').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('imagePreview');
    const placeholderIcon = document.getElementById('placeholderIcon');
    const previewText = document.getElementById('previewText');

    if (file) {
        // Validate file type
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!validTypes.includes(file.type)) {
            alert('Please upload a valid image file (JPG, PNG, GIF).');
            e.target.value = '';
            return;
        }

        // Validate file size (2MB = 2 * 1024 * 1024 bytes)
        if (file.size > 2 * 1024 * 1024) {
            alert('File size should not exceed 2MB.');
            e.target.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function(event) {
            preview.src = event.target.result;
            preview.classList.remove('hidden');
            placeholderIcon.classList.add('hidden');
            previewText.textContent = file.name;
        };

        reader.readAsDataURL(file);
    } else {
        // Reset preview if no file
        preview.src = '';
        preview.classList.add('hidden');
        placeholderIcon.classList.remove('hidden');
        previewText.textContent = 'No image selected';
    }
});

// Listen for input changes on name fields
document.getElementById('firstName').addEventListener('input', combineNames);
document.getElementById('middleName').addEventListener('input', combineNames);
document.getElementById('lastName').addEventListener('input', combineNames);

// Form validation before submission
document.getElementById('userForm').addEventListener('submit', function(e) {
    combineNames(); // Ensure names are combined before submission

    // Validate that at least first and last name are provided
    const firstName = document.getElementById('firstName').value.trim();
    const lastName = document.getElementById('lastName').value.trim();
    const email = document.querySelector('input[name="email"]').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const phone = document.querySelector('input[name="phone"]').value.trim();

    let errors = [];

    if (!firstName || !lastName) {
        errors.push('Please enter both first name and last name');
    }

    if (!email) {
        errors.push('Email is required');
    }

    if (!phone) {
        errors.push('Phone number is required');
    }

    if (password.length < 8) {
        errors.push('Password must be at least 8 characters');
    }

    if (password !== confirmPassword) {
        errors.push('Passwords do not match');
    }

    if (errors.length > 0) {
        e.preventDefault();
        alert('Please fix the following errors:\n\n' + errors.join('\n'));
        return false;
    }
});

// Initial combine on page load
window.addEventListener('DOMContentLoaded', combineNames);

// Phone number formatting (optional)
document.querySelector('input[name="phone"]').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length > 0) {
        value = value.match(/.{1,4}/g).join(' ');
    }
    e.target.value = value;
});
</script>
@endsection
