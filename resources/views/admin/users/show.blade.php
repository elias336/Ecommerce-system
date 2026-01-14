@extends('layouts.admin')

@section('title', 'User Profile')
@section('page-title', 'User Management')

@section('content')
<style>
    /* ==================== */
    /* DARK THEME OVERRIDES */
    /* ==================== */
    [data-theme="dark"] .card {
        background: #1a1d23;
        border-color: #2a2d33;
    }

    [data-theme="dark"] .card-body {
        color: #f0f0f0;
    }

    [data-theme="dark"] h2.fw-bold,
    [data-theme="dark"] h5.fw-bold,
    [data-theme="dark"] h6.fw-semibold,
    [data-theme="dark"] .modal-title {
        color: #f0f0f0;
    }

    [data-theme="dark"] .text-muted {
        color: #b0b0b0 !important;
    }

    [data-theme="dark"] .btn-outline-secondary {
        border-color: #555;
        color: #b0b0b0;
    }

    [data-theme="dark"] .btn-outline-secondary:hover {
        background-color: #2a2d33;
        border-color: #666;
        color: #f0f0f0;
    }

    [data-theme="dark"] .btn-outline-primary {
        border-color: #4e73df;
        color: #4e73df;
    }

    [data-theme="dark"] .btn-outline-primary:hover {
        background-color: #4e73df;
        color: white;
    }

    [data-theme="dark"] .dropdown-menu {
        background-color: #2a2d33;
        border-color: #444;
    }

    [data-theme="dark"] .dropdown-item {
        color: #f0f0f0;
    }

    [data-theme="dark"] .dropdown-item:hover {
        background-color: #3a3d43;
        color: #ffffff;
    }

    [data-theme="dark"] .dropdown-item.text-danger {
        color: #ff6b6b !important;
    }

    [data-theme="dark"] .dropdown-divider {
        border-color: #444;
    }

    [data-theme="dark"] .badge.bg-light {
        background-color: #2a2d33 !important;
        color: #f0f0f0 !important;
    }

    [data-theme="dark"] .bg-light {
        background-color: #2a2d33 !important;
        color: #f0f0f0;
    }

    [data-theme="dark"] .bg-primary.bg-opacity-10 {
        background-color: rgba(78, 115, 223, 0.1) !important;
    }

    [data-theme="dark"] .bg-info.bg-opacity-10 {
        background-color: rgba(23, 162, 184, 0.1) !important;
    }

    [data-theme="dark"] .icon.bg-primary.bg-opacity-10 {
        background-color: rgba(78, 115, 223, 0.15) !important;
    }

    [data-theme="dark"] .icon.bg-info.bg-opacity-10 {
        background-color: rgba(23, 162, 184, 0.15) !important;
    }

    [data-theme="dark"] .text-primary {
        color: #8ba1f5 !important;
    }

    [data-theme="dark"] .text-info {
        color: #6ad2ff !important;
    }

    [data-theme="dark"] .fas.fa-user {
        color: #b0b0b0;
    }

    [data-theme="dark"] .rounded-circle.bg-light {
        background-color: #2a2d33 !important;
    }

    [data-theme="dark"] .list-group-item {
        background-color: transparent;
        color: #f0f0f0;
    }

    [data-theme="dark"] .list-group-item:hover {
        background-color: rgba(255, 255, 255, 0.05);
    }

    [data-theme="dark"] .form-control,
    [data-theme="dark"] .form-select {
        background-color: #1a1d23;
        border-color: #444;
        color: #f0f0f0;
    }

    [data-theme="dark"] .form-control:focus,
    [data-theme="dark"] .form-select:focus {
        background-color: #1a1d23;
        border-color: #8ba1f5;
        color: #f0f0f0;
        box-shadow: 0 0 0 0.25rem rgba(139, 161, 245, 0.25);
    }

    [data-theme="dark"] .modal-content {
        background-color: #2a2d33;
        color: #f0f0f0;
        border-color: #444;
    }

    [data-theme="dark"] .modal-header {
        border-bottom-color: #444;
    }

    [data-theme="dark"] .modal-footer {
        border-top-color: #444;
    }

    [data-theme="dark"] .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }

    [data-theme="dark"] .alert-warning {
        background-color: rgba(255, 193, 7, 0.1) !important;
        border-color: rgba(255, 193, 7, 0.3) !important;
        color: #ffc107;
    }

    [data-theme="dark"] .btn-danger {
        background-color: #e74a3b;
        border-color: #e74a3b;
    }

    [data-theme="dark"] .btn-danger:hover {
        background-color: #d62c1a;
        border-color: #d62c1a;
    }

    [data-theme="dark"] .btn-primary {
        background-color: #4e73df;
        border-color: #4e73df;
    }

    [data-theme="dark"] .btn-primary:hover {
        background-color: #2e59d9;
        border-color: #2e59d9;
    }

    [data-theme="dark"] .border-0 {
        border-color: transparent !important;
    }

    [data-theme="dark"] .shadow-sm {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.3) !important;
    }

    [data-theme="dark"] .rounded-3 {
        border-radius: 0.5rem !important;
    }

    /* Status badges dark theme */
    [data-theme="dark"] .badge.bg-success {
        background-color: rgba(28, 200, 138, 0.2) !important;
        color: #1cc88a !important;
    }

    [data-theme="dark"] .badge.bg-secondary {
        background-color: rgba(108, 117, 125, 0.2) !important;
        color: #adb5bd !important;
    }

    [data-theme="dark"] .badge.bg-info {
        background-color: rgba(23, 162, 184, 0.2) !important;
        color: #17a2b8 !important;
    }

    [data-theme="dark"] .badge.bg-warning {
        background-color: rgba(255, 193, 7, 0.2) !important;
        color: #ffc107 !important;
    }

    /* ==================== */
    /* ORIGINAL STYLES */
    /* ==================== */
    .card {
        border: 1px solid #e9ecef;
    }

    .icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .badge {
        font-weight: 500;
    }

    .list-group-item {
        transition: background-color 0.2s;
    }

    .list-group-item:hover {
        background-color: #f8f9fa;
    }

    [data-theme="dark"] .list-group-item:hover {
        background-color: rgba(255, 255, 255, 0.05);
    }

    /* Container background for dark theme */
    [data-theme="dark"] .container-fluid {
        background-color: #12141a;
        min-height: 100vh;
    }

    /* Small text adjustments */
    [data-theme="dark"] small.text-muted {
        color: #888 !important;
    }

    /* Form label adjustments */
    [data-theme="dark"] .form-label {
        color: #b0b0b0;
    }
</style>

<div class="container-fluid px-4 py-4">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-2"></i>Back
                </a>
                <div>
                    <h2 class="fw-bold mb-0">{{ $user->full_name }}</h2>
                    <p class="text-muted mb-0">{{ $user->email }}</p>
                </div>
            </div>
        </div>

    </div>

    {{-- Status Indicators --}}
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="d-flex flex-wrap gap-3">
                <div class="badge bg-{{ $user->status === 'active' ? 'success' : 'secondary' }} px-3 py-2 rounded-pill">
                    <i class="fas fa-circle me-1" style="font-size: 0.6rem"></i>
                    {{ ucfirst($user->status) }}
                </div>
                <div class="badge bg-{{ $user->is_verified ? 'info' : 'warning' }} px-3 py-2 rounded-pill">
                    <i class="fas fa-{{ $user->is_verified ? 'check-circle' : 'clock' }} me-1"></i>
                    {{ $user->is_verified ? 'Verified' : 'Pending' }}
                </div>
                <div class="badge bg-light text-dark px-3 py-2 rounded-pill">
                    <i class="fas fa-calendar me-1"></i>
                    Joined {{ $user->created_at->format('M d, Y') }}
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Left Column --}}
        <div class="col-lg-4">
            {{-- Profile Card --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div class="mb-3">
                            @if($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" class="rounded-circle" width="100" height="100" alt="Avatar">
                            @else
                                <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                    <i class="fas fa-user fa-3x text-secondary"></i>
                                </div>
                            @endif
                        </div>
                        <h5 class="fw-bold mb-1">{{ $user->full_name }}</h5>
                        <p class="text-muted mb-3">{{ $user->email }}</p>
                        <small class="text-muted">User ID: {{ $user->id }}</small>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-semibold text-muted mb-3">Contact Information</h6>
                        <div class="list-group list-group-flush">
                            <div class="list-group-item px-0 py-2 border-0">
                                <div class="d-flex align-items-center">
                                    <div class="icon bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                        <i class="fas fa-phone text-primary"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted">Phone</small>
                                        <p class="mb-0 fw-medium">{{ $user->phone ?? 'Not provided' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="list-group-item px-0 py-2 border-0">
                                <div class="d-flex align-items-center">
                                    <div class="icon bg-info bg-opacity-10 rounded-circle p-2 me-3">
                                        <i class="fas fa-id-card text-info"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted">National ID</small>
                                        <p class="mb-0 fw-medium">{{ $user->national_id ?? 'Not provided' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column --}}
        <div class="col-lg-8">
            {{-- User Details --}}
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">User Details</h5>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="text-muted small d-block mb-2">Personal Information</label>
                                <div class="bg-light p-3 rounded-2">
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">Full Name</small>
                                        <p class="fw-medium mb-0">{{ $user->full_name }}</p>
                                    </div>
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">Email Address</small>
                                        <p class="fw-medium mb-0">{{ $user->email }}</p>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block mb-1">Phone Number</small>
                                        <p class="fw-medium mb-0">{{ $user->phone ?? 'Not provided' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="text-muted small d-block mb-2">Account Status</label>
                                <div class="bg-light p-3 rounded-2">
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">Status</small>
                                        <span class="badge bg-{{ $user->status === 'active' ? 'success' : 'secondary' }} px-3 py-2">
                                            {{ ucfirst($user->status) }}
                                        </span>
                                    </div>
                                    <div class="mb-3">
                                        <small class="text-muted d-block mb-1">Verification</small>
                                        <span class="badge bg-{{ $user->is_verified ? 'info' : 'warning' }} px-3 py-2">
                                            {{ $user->is_verified ? 'Verified' : 'Pending' }}
                                        </span>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block mb-1">National ID</small>
                                        <p class="fw-medium mb-0">{{ $user->national_id ?? 'Not provided' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="bg-light p-3 rounded-2">
                                <label class="text-muted small d-block mb-2">Account Timeline</label>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-2">
                                            <small class="text-muted d-block mb-1">Created At</small>
                                            <p class="fw-medium mb-0">{{ $user->created_at->format('F d, Y') }}</p>
                                            <small class="text-muted">{{ $user->created_at->format('h:i A') }}</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-2">
                                            <small class="text-muted d-block mb-1">Last Updated</small>
                                            <p class="fw-medium mb-0">{{ $user->updated_at->format('F d, Y') }}</p>
                                            <small class="text-muted">{{ $user->updated_at->format('h:i A') }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" value="{{ $user->full_name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">National ID</label>
                            <input type="text" name="national_id" class="form-control" value="{{ $user->national_id }}">
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="active" {{ $user->status === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $user->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="suspended" {{ $user->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Verification</label>
                            <select name="is_verified" class="form-select">
                                <option value="1" {{ $user->is_verified ? 'selected' : '' }}>Verified</option>
                                <option value="0" {{ !$user->is_verified ? 'selected' : '' }}>Not Verified</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirm Deletion
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong>{{ $user->full_name }}</strong>? This action cannot be undone.</p>
                <div class="alert alert-warning bg-opacity-10 border-warning small">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    All user data will be permanently removed.
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete User</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// ========================
// THEME MANAGEMENT SYSTEM
// ========================
(function() {
    // Check saved theme or system preference
    const savedTheme = localStorage.getItem('theme');
    const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

    // Determine initial theme
    let initialTheme = 'light';
    if (savedTheme) {
        initialTheme = savedTheme;
    } else if (systemPrefersDark) {
        initialTheme = 'dark';
    }

    // Apply theme
    document.documentElement.setAttribute('data-theme', initialTheme);

    // Theme toggle function
    window.toggleTheme = function() {
        const currentTheme = document.documentElement.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
    };
})();
</script>
@endsection
