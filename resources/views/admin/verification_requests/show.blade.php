@extends('layouts.admin')

@section('title', 'Verification Request Details')
@section('page-title', 'Verification Details')

@section('content')
<style>
    /* ==================== */
    /* DARK THEME OVERRIDES */
    /* ==================== */
    [data-theme="dark"] .glass-effect {
        background: rgba(26, 29, 35, 0.85) !important;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    [data-theme="dark"] .card {
        background-color: #1a1d23;
        border-color: #2a2d33;
    }

    [data-theme="dark"] .card-header.bg-gradient-danger {
        background: linear-gradient(135deg, #e74a3b 0%, #c82333 100%) !important;
    }

    [data-theme="dark"] .text-muted {
        color: #b0b0b0 !important;
    }

    [data-theme="dark"] .bg-light {
        background-color: #2a2d33 !important;
        color: #f0f0f0;
    }

    [data-theme="dark"] .glass-input {
        background: rgba(42, 45, 51, 0.7);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #f0f0f0;
    }

    [data-theme="dark"] .glass-input:focus {
        background: rgba(42, 45, 51, 0.9);
        border-color: #8ba1f5;
        color: #f0f0f0;
        box-shadow: 0 0 0 3px rgba(139, 161, 245, 0.1);
    }

    [data-theme="dark"] .form-control,
    [data-theme="dark"] .form-select,
    [data-theme="dark"] textarea {
        background-color: #1a1d23;
        border-color: #444;
        color: #f0f0f0;
    }

    [data-theme="dark"] .form-control:focus,
    [data-theme="dark"] .form-select:focus,
    [data-theme="dark"] textarea:focus {
        background-color: #1a1d23;
        border-color: #8ba1f5;
        color: #f0f0f0;
        box-shadow: 0 0 0 0.25rem rgba(139, 161, 245, 0.25);
    }

    /* Badges Dark Theme */
    [data-theme="dark"] .badge.bg-success.bg-opacity-15 {
        background-color: rgba(28, 200, 138, 0.2) !important;
        color: #1cc88a !important;
    }

    [data-theme="dark"] .badge.bg-danger.bg-opacity-15 {
        background-color: rgba(231, 74, 59, 0.2) !important;
        color: #f47a6a !important;
    }

    [data-theme="dark"] .badge.bg-warning.bg-opacity-15 {
        background-color: rgba(255, 193, 7, 0.2) !important;
        color: #ffc107 !important;
    }

    [data-theme="dark"] .badge.bg-info.bg-opacity-10 {
        background-color: rgba(23, 162, 184, 0.15) !important;
        color: #17a2b8 !important;
    }

    [data-theme="dark"] .badge.bg-secondary.bg-opacity-10 {
        background-color: rgba(108, 117, 125, 0.15) !important;
        color: #adb5bd !important;
    }

    [data-theme="dark"] .badge.bg-success {
        background-color: rgba(28, 200, 138, 0.2) !important;
        color: #1cc88a !important;
    }

    [data-theme="dark"] .badge.bg-warning {
        background-color: rgba(255, 193, 7, 0.2) !important;
        color: #ffc107 !important;
    }

    /* Alerts Dark Theme */
    [data-theme="dark"] .alert-success {
        background-color: rgba(28, 200, 138, 0.1);
        border-color: rgba(28, 200, 138, 0.2);
        color: #1cc88a;
    }

    [data-theme="dark"] .alert-danger {
        background-color: rgba(231, 74, 59, 0.1);
        border-color: rgba(231, 74, 59, 0.2);
        color: #f47a6a;
    }

    [data-theme="dark"] .alert-warning {
        background-color: rgba(255, 193, 7, 0.1);
        border-color: rgba(255, 193, 7, 0.2);
        color: #ffc107;
    }

    /* Timeline Dark Theme */
    [data-theme="dark"] .verification-timeline::before {
        background: linear-gradient(to bottom, #8ba1f5, #1cc88a, #f47a6a);
    }

    [data-theme="dark"] .timeline-icon {
        background: #2a2d33;
        border-color: #444;
        color: #b0b0b0;
    }

    [data-theme="dark"] .timeline-item.completed .timeline-icon {
        background: #1cc88a;
        border-color: #1cc88a;
        color: white;
    }

    [data-theme="dark"] .timeline-item.active .timeline-icon {
        background: #8ba1f5;
        border-color: #8ba1f5;
        color: white;
        animation: pulse 2s infinite;
    }

    /* Buttons Dark Theme */
    [data-theme="dark"] .btn-outline-secondary {
        border-color: #555;
        color: #b0b0b0;
    }

    [data-theme="dark"] .btn-outline-secondary:hover {
        background-color: #2a2d33;
        border-color: #666;
        color: #f0f0f0;
    }

    [data-theme="dark"] .btn-danger {
        background-color: #e74a3b;
        border-color: #e74a3b;
    }

    [data-theme="dark"] .btn-danger:hover {
        background-color: #c82333;
        border-color: #c82333;
    }

    [data-theme="dark"] .btn-success {
        background-color: #1cc88a;
        border-color: #1cc88a;
    }

    [data-theme="dark"] .btn-success:hover {
        background-color: #17a371;
        border-color: #17a371;
    }

    [data-theme="dark"] .btn-primary {
        background-color: #8ba1f5;
        border-color: #8ba1f5;
    }

    [data-theme="dark"] .btn-primary:hover {
        background-color: #6b8af5;
        border-color: #6b8af5;
    }

    /* Modal Dark Theme */
    [data-theme="dark"] .modal-premium .modal-content {
        background: rgba(26, 29, 35, 0.95);
        border-color: rgba(255, 255, 255, 0.1);
    }

    [data-theme="dark"] .modal-premium .modal-header {
        background: linear-gradient(135deg, #e74a3b 0%, #c82333 100%);
    }

    [data-theme="dark"] .btn-close-white {
        filter: invert(1) grayscale(100%) brightness(200%);
    }

    /* Form Check Dark Theme */
    [data-theme="dark"] .form-check-input {
        background-color: #2a2d33;
        border-color: #666;
    }

    [data-theme="dark"] .form-check-input:checked {
        background-color: #8ba1f5;
        border-color: #8ba1f5;
    }

    [data-theme="dark"] .form-check-label {
        color: #f0f0f0;
    }

    /* Avatar & Icon Colors */
    [data-theme="dark"] .avatar {
        background-color: #2a2d33;
        color: #8ba1f5;
    }

    [data-theme="dark"] .avatar.bg-gradient-primary {
        background: linear-gradient(135deg, #8ba1f5 0%, #667eea 100%) !important;
    }

    [data-theme="dark"] .icon-shape.bg-gradient-primary {
        background: linear-gradient(135deg, #8ba1f5 0%, #667eea 100%) !important;
    }

    [data-theme="dark"] .text-primary {
        color: #8ba1f5 !important;
    }

    [data-theme="dark"] .fa-fingerprint,
    [data-theme="dark"] .fa-user-tie,
    [data-theme="dark"] .fa-history {
        color: #8ba1f5;
    }

    /* Document Preview Dark Theme */
    [data-theme="dark"] .document-preview-container {
        background: #2a2d33;
    }

    /* Form Text */
    [data-theme="dark"] .form-text {
        color: #888;
    }

    /* Placeholder Color */
    [data-theme="dark"] ::placeholder {
        color: #888;
    }

    [data-theme="dark"] ::-ms-input-placeholder {
        color: #888;
    }

    [data-theme="dark"] ::-webkit-input-placeholder {
        color: #888;
    }

    /* Container Background */
    [data-theme="dark"] .container-fluid {
        background-color: #12141a;
        min-height: 100vh;
    }

    /* Headings */
    [data-theme="dark"] h1.fw-bold,
    [data-theme="dark"] h4.fw-bold,
    [data-theme="dark"] h5.fw-bold,
    [data-theme="dark"] h6.fw-bold,
    [data-theme="dark"] .modal-title,
    [data-theme="dark"] .card-header h5 {
        color: #f0f0f0;
    }

    /* Shadows */
    [data-theme="dark"] .shadow-soft {
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2), 0 1px 2px rgba(0, 0, 0, 0.1);
    }

    [data-theme="dark"] .shadow-lg {
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3) !important;
    }

    /* Hover Effects */
    [data-theme="dark"] .hover-lift:hover {
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25) !important;
    }

    /* P Tag */
    [data-theme="dark"] p {
        color: #b0b0b0;
    }

    /* Strong Text */
    [data-theme="dark"] strong {
        color: #f0f0f0;
    }

    /* ==================== */
    /* ORIGINAL STYLES */
    /* ==================== */
    /* Smaller text size */
    .small {
        font-size: 0.8125rem !important;
    }

    h1, .h1 { font-size: 1.5rem !important; }
    h2, .h2 { font-size: 1.25rem !important; }
    h3, .h3 { font-size: 1.125rem !important; }
    h4, .h4 { font-size: 1rem !important; }
    h5, .h5 { font-size: 0.875rem !important; }
    h6, .h6 { font-size: 0.8125rem !important; }

    /* Premium Glass Effect */
    .glass-effect {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .glass-input {
        background: rgba(255, 255, 255, 0.7);
        border: 1px solid rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        font-size: 0.8125rem;
    }

    .glass-input:focus {
        background: rgba(255, 255, 255, 0.9);
        border-color: #4dabf7;
        box-shadow: 0 0 0 3px rgba(77, 171, 247, 0.1);
    }

    /* Soft Shadows */
    .shadow-soft {
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04), 0 1px 2px rgba(0, 0, 0, 0.04);
    }

    /* Avatar Styles */
    .avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        font-size: 0.875rem;
    }

    .avatar-lg {
        width: 60px;
        height: 60px;
        font-size: 1rem;
    }

    .icon-shape {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    /* Hover Effects */
    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .hover-lift:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08) !important;
    }

    /* Timeline */
    .verification-timeline {
        position: relative;
        padding-left: 25px;
    }

    .verification-timeline::before {
        content: '';
        position: absolute;
        left: 12px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, #3b82f6, #10b981, #ef4444);
    }

    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }

    .timeline-icon {
        position: absolute;
        left: -25px;
        top: 0;
        width: 25px;
        height: 25px;
        border-radius: 50%;
        background: white;
        border: 2px solid #dee2e6;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1;
        font-size: 0.75rem;
    }

    .timeline-item.completed .timeline-icon {
        background: #10b981;
        border-color: #10b981;
        color: white;
    }

    .timeline-item.active .timeline-icon {
        background: #3b82f6;
        border-color: #3b82f6;
        color: white;
        animation: pulse 2s infinite;
    }

    .timeline-content {
        padding-left: 10px;
    }

    /* Blinking Animation */
    .blinking {
        animation: blink 1.5s infinite;
    }

    @keyframes blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.4); }
        70% { box-shadow: 0 0 0 6px rgba(59, 130, 246, 0); }
        100% { box-shadow: 0 0 0 0 rgba(59, 130, 246, 0); }
    }

    [data-theme="dark"] @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(139, 161, 245, 0.4); }
        70% { box-shadow: 0 0 0 6px rgba(139, 161, 245, 0); }
        100% { box-shadow: 0 0 0 0 rgba(139, 161, 245, 0); }
    }

    /* Premium Modal */
    .modal-premium .modal-content {
        border: 1px solid rgba(255, 255, 255, 0.3);
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
    }

    .modal-premium .modal-header {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    }

    /* Document Preview */
    .document-preview-container {
        transition: transform 0.3s ease;
        background: #f8f9fa;
    }

    .document-preview-container:hover {
        transform: scale(1.01);
    }

    /* Custom Rounded Corners */
    .rounded-4 {
        border-radius: 0.75rem !important;
    }

    /* Button adjustments */
    .btn-sm {
        padding: 0.25rem 0.75rem;
        font-size: 0.8125rem;
    }

    /* Padding adjustments */
    .p-3 {
        padding: 0.75rem !important;
    }

    .p-4 {
        padding: 1rem !important;
    }

    /* Margin adjustments */
    .mb-3 {
        margin-bottom: 0.75rem !important;
    }

    .mb-4 {
        margin-bottom: 1rem !important;
    }

    /* Gap adjustments */
    .gap-1 {
        gap: 0.25rem !important;
    }

    .gap-2 {
        gap: 0.5rem !important;
    }

    /* Badge adjustments */
    .badge {
        font-size: 0.75rem;
        padding: 0.25em 0.65em;
    }

    /* Icon size adjustments */
    .fa-lg {
        font-size: 1.125rem;
    }

    .fa-2x {
        font-size: 1.5rem;
    }

    /* Form check adjustments */
    .form-check-input {
        width: 1em;
        height: 1em;
        margin-top: 0.25em;
    }

    /* Alert icon adjustments */
    .alert .icon-shape {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
    }

    /* Text colors for better contrast */
    [data-theme="dark"] .text-white-80 {
        color: rgba(255, 255, 255, 0.8) !important;
    }

    [data-theme="dark"] .opacity-85 {
        opacity: 0.85;
    }

    /* Background opacities */
    .bg-opacity-10 {
        --bs-bg-opacity: 0.1;
    }

    .bg-opacity-15 {
        --bs-bg-opacity: 0.15;
    }

    /* Border opacities */
    .border-opacity-25 {
        --bs-border-opacity: 0.25;
    }
</style>

<div class="container-fluid px-4 py-4">

    {{-- Premium Header with Glass Effect --}}
    <div class="card glass-effect border-0 rounded-4 shadow-soft mb-4 overflow-hidden">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center mb-2">
                        <div class="icon-shape bg-gradient-primary text-white rounded-3 p-2 me-3">
                            <i class="fas fa-fingerprint fa-lg"></i>
                        </div>
                        <div>
                            <h1 class="fw-bold mb-0" style="font-size: 1.5rem;">
                                Verification #VR{{ str_pad($verificationRequest->id, 6, '0', STR_PAD_LEFT) }}
                            </h1>
                            <p class="text-muted mb-0 small">
                                <i class="fas fa-user-circle me-1"></i>Identity verification audit trail
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-end">
                        <div class="d-flex align-items-center justify-content-end gap-2">
                            @if($verificationRequest->status === 'approved')
                            <div class="badge bg-success bg-opacity-15 text-success border-0 px-3 py-2 rounded-pill fw-medium small shadow-sm">
                                <i class="fas fa-check-circle me-1"></i>VERIFIED
                            </div>
                            @elseif($verificationRequest->status === 'rejected')
                            <div class="badge bg-danger bg-opacity-15 text-danger border-0 px-3 py-2 rounded-pill fw-medium small shadow-sm">
                                <i class="fas fa-times-circle me-1"></i>DECLINED
                            </div>
                            @else
                            <div class="badge bg-warning bg-opacity-15 text-warning border-0 px-3 py-2 rounded-pill fw-medium small blinking">
                                <i class="fas fa-clock me-1"></i>UNDER REVIEW
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Premium Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center glass-effect border-0 rounded-3 shadow-soft mb-4 small" role="alert">
            <div class="icon-shape bg-success bg-opacity-10 text-success rounded-circle p-1 me-2">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="flex-grow-1">
                <h6 class="fw-bold mb-0 small">Success!</h6>
                <p class="mb-0 small">{{ session('success') }}</p>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center glass-effect border-0 rounded-3 shadow-soft mb-4 small" role="alert">
            <div class="icon-shape bg-danger bg-opacity-10 text-danger rounded-circle p-1 me-2">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <div class="flex-grow-1">
                <h6 class="fw-bold mb-0 small">Error!</h6>
                <p class="mb-0 small">{{ session('error') }}</p>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Main Content Grid --}}
    <div class="row mb-4">
        {{-- Left Column: User Info & Status --}}
        <div class="col-xl-8 mb-3">
            <div class="row">
                {{-- User Information Card --}}
                <div class="col-md-6 mb-3">
                    <div class="card glass-effect border-0 rounded-4 shadow-soft hover-lift h-100">
                        <div class="card-header bg-transparent border-0 p-3">
                            <h5 class="fw-bold mb-0 small">
                                <i class="fas fa-user-tie me-2 text-primary"></i>
                                User Profile
                            </h5>
                        </div>
                        <div class="card-body p-3">
                            <div class="d-flex align-items-start mb-3">
                                <div class="avatar avatar-lg bg-gradient-primary text-white rounded-3 me-3">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-1 small">{{ $verificationRequest->user->name }}</h4>
                                    <p class="text-muted mb-2 small">
                                        <i class="fas fa-envelope me-1"></i>
                                        {{ $verificationRequest->user->email }}
                                    </p>
                                    <div class="d-flex gap-1">
                                        <span class="badge bg-info bg-opacity-10 text-info border-0 px-2 py-1 rounded-pill small">
                                            <i class="fas fa-id-card me-1"></i>
                                            {{ $verificationRequest->national_id }}
                                        </span>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border-0 px-2 py-1 rounded-pill small">
                                            <i class="fas fa-calendar me-1"></i>
                                            ID Submitted
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="text-center p-2 rounded-3 bg-light">
                                        <div class="text-muted small mb-1">Account Status</div>
                                        @if($verificationRequest->user->is_verified)
                                            <span class="badge bg-success px-2 py-1 rounded-pill small">
                                                <i class="fas fa-check me-1"></i>Verified
                                            </span>
                                        @else
                                            <span class="badge bg-warning px-2 py-1 rounded-pill small">
                                                <i class="fas fa-clock me-1"></i>Unverified
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center p-2 rounded-3 bg-light">
                                        <div class="text-muted small mb-1">Member Since</div>
                                        <div class="fw-bold small">{{ $verificationRequest->user->created_at->format('M Y') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Verification Timeline Card --}}
                <div class="col-md-6 mb-3">
                    <div class="card glass-effect border-0 rounded-4 shadow-soft hover-lift h-100">
                        <div class="card-header bg-transparent border-0 p-3">
                            <h5 class="fw-bold mb-0 small">
                                <i class="fas fa-history me-2 text-primary"></i>
                                Verification Timeline
                            </h5>
                        </div>
                        <div class="card-body p-3">
                            <div class="verification-timeline small">
                                {{-- Step 1: Submission --}}
                                <div class="timeline-item completed">
                                    <div class="timeline-icon">
                                        <i class="fas fa-paper-plane"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6 class="fw-bold mb-1 small">Request Submitted</h6>
                                        <p class="text-muted mb-0 small">{{ $verificationRequest->created_at->format('M d, Y h:i A') }}</p>
                                    </div>
                                </div>

                                {{-- Step 2: Under Review / Approved / Rejected --}}
                                <div class="timeline-item {{ $verificationRequest->status !== 'pending' ? 'completed' : 'active' }}">
                                    <div class="timeline-icon">
                                        @if($verificationRequest->status === 'approved')
                                            <i class="fas fa-check-circle text-success"></i>
                                        @elseif($verificationRequest->status === 'rejected')
                                            <i class="fas fa-times-circle text-danger"></i>
                                        @else
                                            <i class="fas fa-search"></i>
                                        @endif
                                    </div>
                                    <div class="timeline-content">
                                        <h6 class="fw-bold mb-1 small">
                                            @if($verificationRequest->status === 'approved')
                                                Verification Approved
                                            @elseif($verificationRequest->status === 'rejected')
                                                Verification Declined
                                            @else
                                                Under Review
                                            @endif
                                        </h6>
                                        @if($verificationRequest->reviewed_at)
                                            <p class="text-muted mb-0 small">{{ $verificationRequest->reviewed_at->format('M d, Y h:i A') }}</p>
                                        @else
                                            <p class="text-muted mb-0 small">Awaiting administrator action</p>
                                        @endif
                                    </div>
                                </div>

                                {{-- Step 3: Completion --}}
                                <div class="timeline-item {{ $verificationRequest->status !== 'pending' ? 'completed' : '' }}">
                                    <div class="timeline-icon">
                                        <i class="fas fa-flag-checkered"></i>
                                    </div>
                                    <div class="timeline-content">
                                        <h6 class="fw-bold mb-1 small">Process Completed</h6>
                                        @if($verificationRequest->status !== 'pending')
                                            <p class="text-muted mb-0 small">Verification process finalized</p>
                                        @else
                                            <p class="text-muted mb-0 small">Pending completion</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Status Summary --}}
                            @if($verificationRequest->status === 'rejected' && $verificationRequest->rejection_reason)
                            <div class="alert alert-danger bg-danger bg-opacity-10 border-danger border-opacity-25 rounded-3 mt-3 p-2 small">
                                <div class="d-flex">
                                    <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1 small">Rejection Details</h6>
                                        <p class="mb-0 small">{{ $verificationRequest->rejection_reason }}</p>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Premium Reject Modal --}}
@if($verificationRequest->status === 'pending')
<div class="modal fade modal-premium" id="rejectModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header bg-gradient-danger text-white border-0 rounded-top-4 p-3">
                <h5 class="modal-title fw-bold small">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Reject Verification Request
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.verification-requests.reject', $verificationRequest) }}">
                @csrf
                <div class="modal-body p-3 small">
                    <div class="alert alert-warning bg-warning bg-opacity-10 border-warning border-opacity-25 rounded-3 mb-3 p-2 small">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle text-warning me-2"></i>
                            <div>
                                <h6 class="fw-bold mb-1 small">Important Notice</h6>
                                <p class="mb-0 small">You are about to reject the verification request for <strong>{{ $verificationRequest->user->name }}</strong>.</p>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium mb-2 small">
                            <i class="fas fa-comment-dots me-2"></i>
                            Rejection Reason
                            <span class="text-danger">*</span>
                        </label>
                        <textarea name="rejection_reason"
                                class="form-control form-control-sm border-0 glass-input rounded-3 small"
                                rows="3"
                                placeholder="Please provide a detailed reason for rejection (this will be visible to the user)..."
                                required></textarea>
                        <div class="form-text text-muted mt-1 small">
                            <i class="fas fa-lightbulb me-1"></i>
                            Be specific and constructive. The user will see this message.
                        </div>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="confirmReject" required>
                        <label class="form-check-label small" for="confirmReject">
                            I understand that this will unverify the user and they'll need to submit a new request.
                        </label>
                    </div>
                </div>
                <div class="modal-footer border-0 rounded-bottom-4 p-3">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 small" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3 small">
                        <i class="fas fa-times me-2"></i> Reject Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<script>
// Theme Management
(function() {
    const savedTheme = localStorage.getItem('theme');
    const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

    let initialTheme = 'light';
    if (savedTheme) {
        initialTheme = savedTheme;
    } else if (systemPrefersDark) {
        initialTheme = 'dark';
    }

    document.documentElement.setAttribute('data-theme', initialTheme);
})();

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

@endsection
