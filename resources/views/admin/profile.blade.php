@extends('layouts.admin')

@section('title', 'Admin Profile')
@section('page-title', 'My Profile')

@section('content')
<style>
    /* ==================== */
    /* DARK THEME OVERRIDES */
    /* ==================== */
    [data-theme="dark"] .profile-container {
        background: #0f172a;
        color: #e2e8f0;
    }

    [data-theme="dark"] .sidebar-card {
        background: #1e293b;
        border: 1px solid #334155;
    }

    [data-theme="dark"] .content-card {
        background: #1e293b;
        border: 1px solid #334155;
    }

    [data-theme="dark"] .form-control {
        background: #334155;
        border-color: #475569;
        color: #f1f5f9;
    }

    [data-theme="dark"] .form-control:disabled {
        background: #475569;
        color: #94a3b8;
        cursor: not-allowed;
    }

    [data-theme="dark"] .is-invalid {
        border-color: #f87171 !important;
    }

    [data-theme="dark"] .section-title {
        color: #f1f5f9;
        border-bottom-color: #334155;
    }

    [data-theme="dark"] .form-label {
        color: #cbd5e1;
    }

    [data-theme="dark"] .user-info h3 {
        color: #f1f5f9;
    }

    [data-theme="dark"] .user-role {
        color: #94a3b8;
    }

    [data-theme="dark"] .user-location {
        color: #94a3b8;
    }

    /* ==================== */
    /* MAIN LAYOUT - Like TailAdmin */
    /* ==================== */
    .profile-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 2rem 1rem;
    }

    .profile-wrapper {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 2rem;
        margin-top: 1rem;
    }

    @media (max-width: 992px) {
        .profile-wrapper {
            grid-template-columns: 1fr;
        }
    }

    /* Sidebar Card */
    .sidebar-card {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        height: fit-content;
        position: sticky;
        top: 2rem;
    }

    .user-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        margin: 0 auto 1.5rem;
        border: 4px solid #e2e8f0;
        overflow: hidden;
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: white;
        font-weight: bold;
    }

    .user-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .user-info h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.5rem;
        text-align: center;
    }

    .user-role {
        color: #64748b;
        font-size: 0.875rem;
        text-align: center;
        margin-bottom: 1rem;
        font-weight: 500;
    }

    .user-location {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        color: #64748b;
        font-size: 0.875rem;
        margin-bottom: 2rem;
    }

    /* Stats in Sidebar */
    .user-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin: 2rem 0;
        padding: 1rem 0;
        border-top: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        font-size: 1.25rem;
        font-weight: 700;
        color: #3b82f6;
        display: block;
    }

    .stat-label {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 0.25rem;
    }

    /* Content Area */
    .content-area {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .content-card {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #f1f5f9;
    }

    /* Form Styles */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #374151;
        font-size: 0.875rem;
    }

    .form-control {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        font-size: 0.875rem;
        transition: all 0.2s;
        background: white;
        color: #1f2937;
    }

    .form-control:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .is-invalid {
        border-color: #ef4444 !important;
    }

    .invalid-feedback {
        color: #ef4444;
        font-size: 0.75rem;
        margin-top: 0.25rem;
        display: block;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid #e5e7eb;
    }

    .btn-primary {
        background: #3b82f6;
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-primary:hover {
        background: #2563eb;
        transform: translateY(-1px);
    }

    .btn-secondary {
        background: white;
        color: #374151;
        border: 1px solid #d1d5db;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
    }

    .btn-secondary:hover {
        background: #f9fafb;
        border-color: #9ca3af;
    }

    /* Status Badge */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.375rem 0.75rem;
        background: #d1fae5;
        color: #065f46;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-badge.active {
        background: #d1fae5;
        color: #065f46;
    }

    .status-badge.inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    /* Status Indicator */
    .status-indicator {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-indicator.online {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }

    .status-indicator.offline {
        background: rgba(107, 114, 128, 0.1);
        color: #6b7280;
    }

    /* Avatar Upload */
    .avatar-upload {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
        margin-top: 1rem;
    }

    .avatar-preview {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 3px solid #e2e8f0;
        overflow: hidden;
        margin-bottom: 0.5rem;
    }

    .avatar-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .avatar-actions {
        display: flex;
        gap: 0.5rem;
    }

    /* Alert Styles */
    .alert-success {
        background: #d1fae5;
        border: 1px solid #10b981;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: #065f46;
    }

    .alert-danger {
        background: #fee2e2;
        border: 1px solid #ef4444;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1.5rem;
        color: #991b1b;
    }
</style>

<div class="profile-container">
    <!-- Page Header -->
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 1.875rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem;">Profile</h1>
        <p style="color: #64748b; font-size: 0.875rem;">Manage your personal information and account settings</p>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="alert-success">
        <i class="fas fa-check-circle"></i>
        {{ session('success') }}
    </div>
    @endif

    <!-- Error Message -->
    @if($errors->any())
    <div class="alert-danger">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
            <i class="fas fa-exclamation-circle"></i>
            <strong>Please fix the following errors:</strong>
        </div>
        <ul style="margin: 0; padding-left: 1.5rem; font-size: 0.875rem;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="profile-wrapper">
        <!-- Left Sidebar -->
        <div class="sidebar-card">
            <!-- User Avatar -->
            <div class="user-avatar">
                @if($admin->avatar)
                    <img src="{{ Storage::url($admin->avatar) }}"
                         alt="{{ $admin->name }}"
                         onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($admin->name) }}&background=3b82f6&color=fff&size=100'">
                @else
                    {{ strtoupper(substr($admin->name, 0, 1)) }}
                @endif
            </div>

            <!-- User Info -->
            <div class="user-info">
                <h3>{{ $admin->name }}</h3>
                <div class="user-role">{{ ucfirst($admin->role) }}</div>
                <div class="user-location">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>{{ $admin->address ? Str::limit($admin->address, 20) : 'No address set' }}</span>
                </div>
            </div>

            <!-- Account Status -->
            <div style="text-align: center; margin-bottom: 2rem;">
                @if($admin->is_active)
                    <div class="status-badge active">
                        <i class="fas fa-check-circle"></i>
                        Active Account
                    </div>
                @else
                    <div class="status-badge inactive">
                        <i class="fas fa-times-circle"></i>
                        Inactive Account
                    </div>
                @endif

                @if($admin->email_verified_at)
                    <div class="status-indicator online" style="margin-top: 0.5rem;">
                        <i class="fas fa-envelope"></i>
                        Email Verified
                    </div>
                @else
                    <div class="status-indicator offline" style="margin-top: 0.5rem;">
                        <i class="fas fa-envelope"></i>
                        Email Not Verified
                    </div>
                @endif
            </div>

            <!-- Account Stats -->
            <div class="user-stats">
                <div class="stat-item">
                    <span class="stat-number">{{ $admin->id }}</span>
                    <span class="stat-label">User ID</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">
                        {{ $admin->created_at->diffForHumans() }}
                    </span>
                    <span class="stat-label">Joined</span>
                </div>
            </div>

            <!-- Member Since -->
            <div style="text-align: center; margin-top: 1rem;">
                <p style="font-size: 0.75rem; color: #64748b;">
                    <i class="fas fa-calendar-alt me-1"></i>
                    Member since {{ $admin->created_at->format('M d, Y') }}
                </p>
            </div>
        </div>

        <!-- Right Content Area -->
        <div class="content-area">
            <!-- Personal Information Card -->
            <div class="content-card">
                <h3 class="section-title">
                    <i class="fas fa-user-circle me-2"></i>
                    Personal Information
                </h3>

                <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" id="profileForm">
                    @csrf
                    @method('PUT')

                    <!-- Hidden field for avatar removal -->
                    <input type="hidden" name="remove_avatar" value="0" id="removeAvatarField">

                    <!-- Avatar Upload Section -->
                    <div class="avatar-upload">
                        <div class="avatar-preview">
                            @if($admin->avatar)
                                <img src="{{ Storage::url($admin->avatar) }}"
                                     id="avatarPreview"
                                     alt="{{ $admin->name }}"
                                     onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($admin->name) }}&background=3b82f6&color=fff&size=120'">
                            @else
                                <div id="avatarInitials" style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: white; font-size: 3rem; font-weight: bold;">
                                    {{ strtoupper(substr($admin->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>

                        <div class="avatar-actions">
                            <label for="avatar" class="btn-secondary" style="cursor: pointer;">
                                <i class="fas fa-upload"></i> Change Avatar
                            </label>
                            <input type="file" id="avatar" name="avatar" accept="image/*" style="display: none;" onchange="previewAvatar(this)">

                            @if($admin->avatar)
                            <button type="button" class="btn-secondary" onclick="removeAvatar()">
                                <i class="fas fa-trash"></i> Remove
                            </button>
                            @endif
                        </div>
                        <small style="color: #64748b; font-size: 0.75rem;">Allowed: JPG, PNG, GIF, WEBP. Max: 5MB</small>
                    </div>

                    <div class="form-grid" style="margin-top: 2rem;">
                        <!-- Full Name Field -->
                        <div class="form-group">
                            <label class="form-label">Full Name *</label>
                            <input type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   name="name"
                                   value="{{ old('name', $admin->name) }}"
                                   required
                                   placeholder="Enter your full name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email Field -->
                        <div class="form-group">
                            <label class="form-label">Email Address *</label>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   name="email"
                                   value="{{ old('email', $admin->email) }}"
                                   required
                                   placeholder="Enter your email address">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Phone Field - FIXED: Properly handle old data -->
                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="tel"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   name="phone"
                                   value="{{ old('phone') !== null ? old('phone') : $admin->phone }}"
                                   placeholder="+1 234 567 8900">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Role Field -->
                        <div class="form-group">
                            <label class="form-label">Role</label>
                            <select class="form-control @error('role') is-invalid @enderror" name="role" {{ auth()->guard('admin')->user()->id !== $admin->id ? 'disabled' : '' }}>
                                <option value="admin" {{ (old('role') !== null ? old('role') : $admin->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="super_admin" {{ (old('role') !== null ? old('role') : $admin->role) == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                                <option value="moderator" {{ (old('role') !== null ? old('role') : $admin->role) == 'moderator' ? 'selected' : '' }}>Moderator</option>
                            </select>
                            @if(auth()->guard('admin')->user()->id !== $admin->id)
                                <input type="hidden" name="role" value="{{ $admin->role }}">
                                <small style="color: #64748b; font-size: 0.75rem; display: block; margin-top: 0.25rem;">You cannot change other users' roles</small>
                            @endif
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Address Field - FIXED: Properly handle old data -->
                    <div class="form-group">
                        <label class="form-label">Address</label>
                        <textarea class="form-control @error('address') is-invalid @enderror"
                                  name="address"
                                  rows="3"
                                  placeholder="Enter your complete address">{{ old('address') !== null ? old('address') : $admin->address }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Account Status -->
                    <div class="form-group">
                        <label class="form-label">Account Status</label>
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <label class="switch">
                                <input type="checkbox" name="is_active" value="1"
                                       {{ (old('is_active') !== null ? old('is_active') : $admin->is_active) ? 'checked' : '' }}
                                       {{ auth()->guard('admin')->user()->id !== $admin->id ? '' : 'disabled' }}>
                                <span class="slider"></span>
                            </label>
                            <span style="font-size: 0.875rem; color: #374151;">
                                {{ $admin->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        @if(auth()->guard('admin')->user()->id === $admin->id)
                            <input type="hidden" name="is_active" value="{{ $admin->is_active }}">
                            <small style="color: #64748b; font-size: 0.75rem; display: block; margin-top: 0.25rem;">
                                You cannot change your own account status
                            </small>
                        @endif
                        @error('is_active')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- 2FA Setting -->
                    <div class="form-group">
                        <label class="form-label">Two-Factor Authentication</label>
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <label class="switch">
                                <input type="checkbox" name="two_factor" value="1"
                                       {{ (old('two_factor') !== null ? old('two_factor') : $admin->two_factor_enabled) ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                            <span style="font-size: 0.875rem; color: #374151;">
                                {{ $admin->two_factor_enabled ? 'Enabled' : 'Disabled' }}
                            </span>
                        </div>
                        @if($admin->two_factor_enabled && $admin->two_factor_secret)
                            <small style="color: #64748b; font-size: 0.75rem; display: block; margin-top: 0.25rem;">
                                Secret: {{ $admin->two_factor_secret }}
                            </small>
                        @endif
                    </div>

                    <!-- PIN Field -->
                    <div class="form-group">
                        <label class="form-label">4-Digit PIN (Optional)</label>
                        <input type="password"
                               class="form-control @error('pin') is-invalid @enderror"
                               name="pin"
                               value="{{ old('pin') }}"
                               placeholder="Enter 4-digit PIN"
                               pattern="\d{4}"
                               maxlength="4"
                               autocomplete="new-password">
                        @error('pin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small style="color: #64748b; font-size: 0.75rem; display: block; margin-top: 0.25rem;">
                            Leave empty to keep current PIN
                        </small>
                    </div>

                    <div class="action-buttons">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                        <button type="button" class="btn-secondary" onclick="resetForm()">
                            <i class="fas fa-redo"></i> Reset
                        </button>
                    </div>
                </form>
            </div>

            <!-- Account Security Card -->
            <div class="content-card">
                <h3 class="section-title">
                    <i class="fas fa-shield-alt me-2"></i>
                    Account Security
                </h3>

                <div class="form-grid">
                    <!-- Password Section -->
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 1rem;">
                            <i class="fas fa-lock me-1"></i>
                            Last changed: {{ $admin->updated_at->diffForHumans() }}
                        </p>
                        <button type="button" class="btn-secondary" onclick="showPasswordModal()" style="width: 100%;">
                            <i class="fas fa-key"></i> Change Password
                        </button>
                    </div>

                    <!-- Email Verification -->
                    <div class="form-group">
                        <label class="form-label">Email Verification</label>
                        <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 1rem;">
                            <i class="fas fa-envelope me-1"></i>
                            {{ $admin->email_verified_at ? 'Verified on ' . $admin->email_verified_at->format('M d, Y') : 'Not verified' }}
                        </p>
                        @if(!$admin->email_verified_at)
                            <button type="button" class="btn-secondary" onclick="resendVerificationEmail()" style="width: 100%;">
                                <i class="fas fa-paper-plane"></i> Resend Verification Email
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Danger Zone -->
                <div style="margin-top: 2.5rem; padding-top: 1.5rem; border-top: 2px solid #fee2e2;">
                    <h4 style="font-size: 1rem; font-weight: 600; color: #dc2626; margin-bottom: 1rem;">
                        <i class="fas fa-exclamation-triangle me-2"></i>Danger Zone
                    </h4>

                    <div style="background: #fef2f2; border-radius: 8px; padding: 1rem;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <strong style="color: #991b1b; display: block;">Delete Account</strong>
                                <p style="color: #b91c1c; font-size: 0.875rem; margin: 0.25rem 0 0 0;">
                                    Once you delete your account, there is no going back. Please be certain.
                                </p>
                            </div>
                            <button type="button" class="btn-secondary" onclick="showDeleteConfirmation()" style="background: #ef4444; color: white; border-color: #ef4444;">
                                <i class="fas fa-trash"></i> Delete Account
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Password Change Modal -->
<div class="modal fade" id="passwordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Change Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
<form id="passwordForm" method="POST" action="{{ route('admin.profile.update') . '/password' }}">                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label class="form-label">Current Password</label>
                        <input type="password" class="form-control" name="current_password" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">New Password</label>
                        <input type="password" class="form-control" name="new_password" required minlength="8">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" name="new_password_confirmation" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="passwordForm" class="btn-primary">Update Password</button>
            </div>
        </div>
    </div>
</div>

<!-- Switch Toggle Styles -->
<style>
    .switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 24px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 34px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 16px;
        width: 16px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }

    input:checked + .slider {
        background-color: #10b981;
    }

    input:checked + .slider:before {
        transform: translateX(26px);
    }
</style>

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Debug: Log initial values
    console.log('Admin phone:', "{{ $admin->phone }}");
    console.log('Admin address:', "{{ $admin->address }}");
    console.log('Old phone:', "{{ old('phone') }}");
    console.log('Old address:', "{{ old('address') }}");

    // Avatar preview
    window.previewAvatar = function(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('avatarPreview');
                const initials = document.getElementById('avatarInitials');

                if (preview) {
                    preview.src = e.target.result;
                } else if (initials) {
                    // Replace initials with image
                    const avatarDiv = document.querySelector('.avatar-preview');
                    const img = document.createElement('img');
                    img.id = 'avatarPreview';
                    img.src = e.target.result;
                    img.style.width = '100%';
                    img.style.height = '100%';
                    img.style.objectFit = 'cover';
                    avatarDiv.innerHTML = '';
                    avatarDiv.appendChild(img);
                }

                // Clear remove avatar flag since we're uploading new one
                document.getElementById('removeAvatarField').value = '0';
            };
            reader.readAsDataURL(input.files[0]);
        }
    };

    // Remove avatar
    window.removeAvatar = function() {
        if (confirm('Are you sure you want to remove your avatar?')) {
            const avatarDiv = document.querySelector('.avatar-preview');
            const initials = "{{ strtoupper(substr($admin->name, 0, 1)) }}";

            // Set remove avatar flag
            document.getElementById('removeAvatarField').value = '1';

            // Update preview to show initials
            avatarDiv.innerHTML = `
                <div id="avatarInitials" style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #3b82f6, #1d4ed8); color: white; font-size: 3rem; font-weight: bold;">
                    ${initials}
                </div>
            `;

            // Clear file input
            document.getElementById('avatar').value = '';

            showAlert('info', 'Avatar will be removed when you save changes.');
        }
    };

    // Reset form
    window.resetForm = function() {
        const form = document.getElementById('profileForm');
        if (form && confirm('Reset all changes?')) {
            // Get current admin values (not old values)
            const originalName = "{{ $admin->name }}";
            const originalEmail = "{{ $admin->email }}";
            const originalPhone = "{{ $admin->phone }}";
            const originalAddress = `{!! addslashes($admin->address) !!}`;
            const originalRole = "{{ $admin->role }}";
            const originalIsActive = {{ $admin->is_active ? 'true' : 'false' }};
            const originalTwoFactor = {{ $admin->two_factor_enabled ? 'true' : 'false' }};

            // Reset form values
            form.querySelector('[name="name"]').value = originalName;
            form.querySelector('[name="email"]').value = originalEmail;
            form.querySelector('[name="phone"]').value = originalPhone || '';
            form.querySelector('[name="address"]').value = originalAddress || '';
            form.querySelector('[name="role"]').value = originalRole;
            form.querySelector('[name="is_active"]').checked = originalIsActive;
            form.querySelector('[name="two_factor"]').checked = originalTwoFactor;
            form.querySelector('[name="pin"]').value = '';

            // Reset avatar removal
            document.getElementById('removeAvatarField').value = '0';

            // Clear validation errors
            form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            form.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

            showAlert('info', 'Form has been reset to original values');
        }
    };

    // Show password modal
    window.showPasswordModal = function() {
        const modalElement = document.getElementById('passwordModal');
        if (modalElement) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        }
    };

    // Alert function
    window.showAlert = function(type, message) {
        // Remove existing alerts
        document.querySelectorAll('.custom-alert').forEach(el => el.remove());

        const alertDiv = document.createElement('div');
        alertDiv.className = 'custom-alert';
        alertDiv.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            z-index: 9999;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            animation: slideIn 0.3s ease-out;
            max-width: 400px;
        `;

        if (type === 'success') {
            alertDiv.style.background = '#10b981';
        } else if (type === 'error') {
            alertDiv.style.background = '#ef4444';
        } else if (type === 'info') {
            alertDiv.style.background = '#3b82f6';
        } else if (type === 'warning') {
            alertDiv.style.background = '#f59e0b';
        }

        alertDiv.innerHTML = `
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'}"></i>
                <span>${message}</span>
            </div>
        `;

        document.body.appendChild(alertDiv);

        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.style.animation = 'slideOut 0.3s ease-out forwards';
                setTimeout(() => {
                    if (alertDiv.parentNode) {
                        alertDiv.parentNode.removeChild(alertDiv);
                    }
                }, 300);
            }
        }, 5000);
    };

    // Add animations for alert
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);

    // Form validation
    const form = document.getElementById('profileForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            // Clear previous errors
            form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            form.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

            let isValid = true;

            // Validate name
            const nameField = form.querySelector('[name="name"]');
            if (!nameField.value.trim()) {
                nameField.classList.add('is-invalid');
                showInlineError(nameField, 'Name is required');
                isValid = false;
            }

            // Validate email
            const emailField = form.querySelector('[name="email"]');
            if (!emailField.value.trim()) {
                emailField.classList.add('is-invalid');
                showInlineError(emailField, 'Email is required');
                isValid = false;
            } else if (!isValidEmail(emailField.value)) {
                emailField.classList.add('is-invalid');
                showInlineError(emailField, 'Please enter a valid email address');
                isValid = false;
            }

            // Validate PIN if provided
            const pinField = form.querySelector('[name="pin"]');
            if (pinField.value.trim() && !/^\d{4}$/.test(pinField.value.trim())) {
                pinField.classList.add('is-invalid');
                showInlineError(pinField, 'PIN must be exactly 4 digits');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                showAlert('error', 'Please fix the form errors before submitting.');
                // Scroll to first error
                const firstError = form.querySelector('.is-invalid');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    }

    function showInlineError(field, message) {
        // Remove existing error
        const existingError = field.parentElement.querySelector('.invalid-feedback');
        if (existingError) {
            existingError.remove();
        }

        // Add new error
        const errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback';
        errorDiv.textContent = message;
        field.parentElement.appendChild(errorDiv);
    }

    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
});
</script>
@endsection
