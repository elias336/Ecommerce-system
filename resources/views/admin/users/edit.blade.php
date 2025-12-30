@extends('layouts.admin')

@section('title', 'Edit User')
@section('page-title', 'Edit User')

@section('content')
<div class="max-w-3xl mx-auto py-12">

    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-xl shadow-lg p-6 mb-8 text-white">
        <h1 class="text-3xl font-bold flex items-center gap-3">
            <i class="fas fa-user-edit"></i>
            Edit User: {{ $user->full_name }}
        </h1>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl shadow-xl p-8 border border-blue-50">
        <!-- Display Validation Errors -->
        @if ($errors->any())
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-red-500"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Please check the form for errors</h3>
                    <div class="mt-2 text-sm text-red-700">
                        <ul class="list-disc pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data" id="userForm">
            @csrf
            @method('PUT')

            <!-- Hidden field to store combined name -->
            <input type="hidden" name="name" id="combinedName">

            <!-- Grid Layout -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Name Section Header -->
                <div class="col-span-2">
                    <h3 class="text-lg font-semibold text-gray-700 flex items-center gap-2 mb-4">
                        <i class="fas fa-user text-blue-500"></i>
                        Name Information
                    </h3>
                </div>

                <!-- First Name -->
                <div class="space-y-2">
                    <label class="block text-gray-700 font-semibold">
                        First Name *
                    </label>
                    <input type="text" name="first_name" id="firstName"
                        value="{{ old('first_name', $first_name ?? '') }}"
                        placeholder="Enter first name"
                        class="w-full px-4 py-3 border-2 {{ $errors->has('first_name') ? 'border-red-500' : 'border-blue-100' }} rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300"
                        required>
                    @error('first_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Middle Name -->
                <div class="space-y-2">
                    <label class="block text-gray-700 font-semibold">
                        Middle Name
                    </label>
                    <input type="text" name="middle_name" id="middleName"
                        value="{{ old('middle_name', $middle_name ?? '') }}"
                        placeholder="Enter middle name (optional)"
                        class="w-full px-4 py-3 border-2 border-blue-100 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300">
                </div>

                <!-- Last Name -->
                <div class="space-y-2">
                    <label class="block text-gray-700 font-semibold">
                        Last Name *
                    </label>
                    <input type="text" name="last_name" id="lastName"
                        value="{{ old('last_name', $last_name ?? '') }}"
                        placeholder="Enter last name"
                        class="w-full px-4 py-3 border-2 {{ $errors->has('last_name') ? 'border-red-500' : 'border-blue-100' }} rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300"
                        required>
                    @error('last_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="space-y-2">
                    <label class="block text-gray-700 font-semibold">
                        <i class="fas fa-envelope text-blue-500 mr-2"></i> Email *
                    </label>
                    <input type="email" name="email"
                        value="{{ old('email', $user->email) }}"
                        placeholder="Enter email address"
                        class="w-full px-4 py-3 border-2 {{ $errors->has('email') ? 'border-red-500' : 'border-blue-100' }} rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300"
                        required>
                    @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone -->
                <div class="space-y-2">
                    <label class="block text-gray-700 font-semibold">
                        <i class="fas fa-phone text-blue-500 mr-2"></i> Phone
                    </label>
                    <input type="text" name="phone"
                        value="{{ old('phone', $user->phone) }}"
                        placeholder="Enter phone number"
                        class="w-full px-4 py-3 border-2 border-blue-100 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300">
                    @error('phone')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password with show/hide toggle -->
                <div class="space-y-2">
                    <label class="block text-gray-700 font-semibold">
                        <i class="fas fa-lock text-blue-500 mr-2"></i> Password (Leave blank to keep current)
                    </label>
                    <div class="relative">
                        <input type="password" name="password" id="password"
                            placeholder="Enter new password"
                            class="w-full px-4 py-3 pr-12 border-2 border-blue-100 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300">
                        <button type="button" id="togglePassword"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-blue-600 focus:outline-none">
                            <i class="fas fa-eye" id="passwordIcon"></i>
                        </button>
                    </div>
                    @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-sm text-blue-600 mt-1 flex items-center gap-1">
                        <i class="fas fa-info-circle"></i> Minimum 8 characters if changing
                    </p>
                </div>

                <!-- Confirm Password with show/hide toggle -->
                <div class="space-y-2">
                    <label class="block text-gray-700 font-semibold">
                        <i class="fas fa-lock text-blue-500 mr-2"></i> Confirm Password
                    </label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="confirmPassword"
                            placeholder="Confirm new password"
                            class="w-full px-4 py-3 pr-12 border-2 border-blue-100 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300">
                        <button type="button" id="toggleConfirmPassword"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-blue-600 focus:outline-none">
                            <i class="fas fa-eye" id="confirmPasswordIcon"></i>
                        </button>
                    </div>
                </div>

            </div>

            <!-- Profile Photo with Preview -->
            <div class="mt-8">
                <label class="block text-gray-700 font-semibold mb-2 flex items-center gap-2">
                    <i class="fas fa-camera text-blue-500"></i> Profile Photo
                </label>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Current Photo -->
                    <div>
                        <div class="border-2 border-dashed border-blue-200 rounded-xl p-4 h-full flex flex-col items-center justify-center">
                            <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-blue-100 bg-blue-50 flex items-center justify-center mb-3" id="imagePreviewContainer">
                                @if($user->profile_picture)
                                    <img id="imagePreview"
                                        src="{{ Storage::url($user->profile_picture) }}"
                                        alt="Current Profile Photo"
                                        class="w-full h-full object-cover">
                                    <i class="fas fa-user text-blue-300 text-4xl" id="placeholderIcon" style="display: none;"></i>
                                @else
                                    <img id="imagePreview"
                                        src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64' viewBox='0 0 24 24' fill='none' stroke='%233b82f6' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2'%3E%3C/path%3E%3Ccircle cx='12' cy='7' r='4'%3E%3C/circle%3E%3C/svg%3E"
                                        alt="Default Avatar"
                                        class="w-full h-full object-cover hidden">
                                    <i class="fas fa-user text-blue-300 text-4xl" id="placeholderIcon"></i>
                                @endif
                            </div>
                            <p class="text-sm text-gray-500 text-center" id="previewText">
                                @if($user->profile_picture)
                                    Current Photo
                                @else
                                    No photo uploaded
                                @endif
                            </p>

                            @if($user->profile_picture)
                                <div class="mt-2">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="remove_profile_photo" value="1" class="h-4 w-4 text-red-600 rounded">
                                        <span class="ml-2 text-sm text-red-600">Remove current photo</span>
                                    </label>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- File Upload -->
                    <div class="col-span-2">
                        <input type="file" name="profile_photo" id="profilePhoto"
                            class="w-full px-4 py-3 border-2 border-dashed border-blue-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer"
                            accept="image/*">
                        <p class="text-sm text-gray-500 mt-2">Upload a new profile photo (JPG, PNG, GIF - Max 2MB)</p>
                        @error('profile_photo')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap gap-4 mt-10 pt-8 border-t border-blue-100">
                <a href="{{ route('admin.users.index') }}"
                    class="px-8 py-3 bg-gradient-to-r from-gray-500 to-gray-600 text-white font-semibold rounded-xl shadow-lg hover:from-gray-600 hover:to-gray-700 transform hover:-translate-y-1 transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <button type="submit"
                    class="px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold rounded-xl shadow-lg hover:from-blue-700 hover:to-indigo-700 transform hover:-translate-y-1 transition-all duration-300 flex items-center gap-2">
                    <i class="fas fa-save"></i> Update User
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Custom styles for image preview */
    #imagePreviewContainer {
        transition: all 0.3s ease;
    }

    #imagePreviewContainer:hover {
        border-color: #3b82f6;
        transform: scale(1.05);
    }
</style>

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
    const removeCheckbox = document.querySelector('input[name="remove_profile_photo"]');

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
            placeholderIcon.style.display = 'none';
            previewText.textContent = 'New photo preview';

            // Uncheck remove checkbox if selecting new photo
            if (removeCheckbox) {
                removeCheckbox.checked = false;
            }
        };

        reader.readAsDataURL(file);
    } else {
        // Reset to current photo
        const currentPhoto = "{{ $user->profile_picture ? Storage::url($user->profile_picture) : '' }}";
        if (currentPhoto) {
            preview.src = currentPhoto;
            preview.classList.remove('hidden');
            placeholderIcon.style.display = 'none';
            previewText.textContent = 'Current Photo';
        } else {
            preview.src = '';
            preview.classList.add('hidden');
            placeholderIcon.style.display = 'flex';
            previewText.textContent = 'No photo uploaded';
        }
    }
});

// Handle remove checkbox
document.querySelector('input[name="remove_profile_photo"]')?.addEventListener('change', function() {
    const fileInput = document.getElementById('profilePhoto');
    const preview = document.getElementById('imagePreview');
    const placeholderIcon = document.getElementById('placeholderIcon');
    const previewText = document.getElementById('previewText');

    if (this.checked) {
        // Clear file input
        fileInput.value = '';

        // Show default avatar
        preview.src = '';
        preview.classList.add('hidden');
        placeholderIcon.style.display = 'flex';
        previewText.textContent = 'Photo will be removed';
    } else {
        // Reset to current photo
        const currentPhoto = "{{ $user->profile_picture ? Storage::url($user->profile_picture) : '' }}";
        if (currentPhoto) {
            preview.src = currentPhoto;
            preview.classList.remove('hidden');
            placeholderIcon.style.display = 'none';
            previewText.textContent = 'Current Photo';
        }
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
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;

    let errors = [];

    if (!firstName || !lastName) {
        errors.push('Please enter both first name and last name');
    }

    if (password && password.length < 8) {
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
window.addEventListener('DOMContentLoaded', function() {
    combineNames();

    // Initialize name fields if they weren't pre-filled by controller
    @if(!isset($first_name) && $user->full_name)
        const fullName = "{{ $user->full_name }}";
        const nameParts = fullName.split(' ');

        if (nameParts.length > 0) {
            document.getElementById('firstName').value = nameParts[0];
        }

        if (nameParts.length > 2) {
            document.getElementById('middleName').value = nameParts.slice(1, -1).join(' ');
            document.getElementById('lastName').value = nameParts[nameParts.length - 1];
        } else if (nameParts.length === 2) {
            document.getElementById('lastName').value = nameParts[1];
        }

        combineNames();
    @endif
});
</script>
@endsection
