@extends('layouts.admin')

@section('title', 'Verification Requests')
@section('page-title', 'Verification Requests')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Verification Requests</h4>
            <p class="text-muted mb-0">Manage user identity verification submissions</p>
        </div>
        <div class="badge bg-light text-dark px-3 py-2 rounded-pill">
            <i class="fas fa-users me-2"></i>
            {{ $verificationRequests->total() }} Total Requests
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filters Card --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
                        <option value="approved" {{ request('status')=='approved'?'selected':'' }}>Approved</option>
                        <option value="rejected" {{ request('status')=='rejected'?'selected':'' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label small text-muted mb-1">Search</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0"
                               placeholder="Search by user, email, or national ID..."
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1 invisible">Filter</label>
                    <button class="btn btn-primary btn-sm w-100">
                        <i class="fas fa-filter me-1"></i> Apply
                    </button>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1 invisible">Reset</label>
                    <a href="{{ route('admin.verification-requests.index') }}" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="fas fa-redo me-1"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-start border-warning border-3 border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                                <i class="fas fa-clock text-warning fa-lg"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Pending</h6>
                            <h4 class="mb-0">{{ $stats['pending'] ?? 0 }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-start border-success border-3 border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                                <i class="fas fa-check-circle text-success fa-lg"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Approved</h6>
                            <h4 class="mb-0">{{ $stats['approved'] ?? 0 }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-start border-danger border-3 border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-danger bg-opacity-10 p-3 rounded-circle">
                                <i class="fas fa-times-circle text-danger fa-lg"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Rejected</h6>
                            <h4 class="mb-0">{{ $stats['rejected'] ?? 0 }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Table Card --}}
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 border-0">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">Verification Requests</h5>
                <span class="badge bg-light text-dark">
                    Showing {{ $verificationRequests->firstItem() ?? 0 }}-{{ $verificationRequests->lastItem() ?? 0 }} of {{ $verificationRequests->total() }}
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3 border-0">User</th>
                            <th class="px-4 py-3 border-0">National ID</th>
                            <th class="px-4 py-3 border-0">Document</th>
                            <th class="px-4 py-3 border-0">Status</th>
                            <th class="px-4 py-3 border-0">Submitted</th>
                            <th class="px-4 py-3 border-0 text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($verificationRequests as $verificationRequest)
                        <tr class="border-bottom">
                            {{-- User Column --}}
                            <td class="px-4 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0">
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="fas fa-user text-muted"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-0 fw-semibold">{{ $verificationRequest->user->name }}</h6>
                                        <small class="text-muted">{{ $verificationRequest->user->email }}</small>
                                    </div>
                                </div>
                            </td>

                            {{-- National ID --}}
                            <td class="px-4 py-3">
                                <div class="font-monospace text-dark">{{ $verificationRequest->national_id }}</div>
                            </td>

                            {{-- Document Image --}}
                            <td class="px-4 py-3">
                                @if($verificationRequest->national_id_image)
                                    <a href="{{ asset('storage/'.$verificationRequest->national_id_image) }}"
                                       target="_blank"
                                       class="document-preview"
                                       data-bs-toggle="tooltip"
                                       title="Click to view full image">
                                        <div class="position-relative" style="width: 70px; height: 45px;">
                                            <img src="{{ asset('storage/'.$verificationRequest->national_id_image) }}"
                                                 class="rounded border"
                                                 style="width: 100%; height: 100%; object-fit: cover;">
                                            <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-0 hover-bg-opacity-10 rounded transition-all d-flex align-items-center justify-content-center">
                                                <i class="fas fa-expand text-white opacity-0 hover-opacity-100 transition-all"></i>
                                            </div>
                                        </div>
                                    </a>
                                @else
                                    <span class="badge bg-light text-muted">No image</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="px-4 py-3">
                                @if($verificationRequest->status === 'approved')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill">
                                        <i class="fas fa-check-circle me-1"></i> Approved
                                    </span>
                                @elseif($verificationRequest->status === 'rejected')
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-3 py-2 rounded-pill">
                                        <i class="fas fa-times-circle me-1"></i> Rejected
                                    </span>
                                    @if($verificationRequest->rejection_reason)
                                        <div class="small text-muted mt-1" data-bs-toggle="tooltip" title="{{ $verificationRequest->rejection_reason }}">
                                            <i class="fas fa-comment me-1"></i> Reason provided
                                        </div>
                                    @endif
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3 py-2 rounded-pill">
                                        <i class="fas fa-clock me-1"></i> Pending
                                    </span>
                                @endif
                            </td>

                            {{-- Date --}}
                            <td class="px-4 py-3">
                                <div class="text-dark">{{ $verificationRequest->created_at->format('d M Y') }}</div>
                                <div class="small text-muted">{{ $verificationRequest->created_at->format('h:i A') }}</div>
                            </td>

                            {{-- Actions --}}
                            <td class="px-4 py-3 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    @if($verificationRequest->status === 'pending')
                                        {{-- Approve Button --}}
                                        <form method="POST"
                                              action="{{ route('admin.verification-requests.approve', $verificationRequest) }}"
                                              class="d-inline">
                                            @csrf
                                            <button type="submit"
                                                    class="btn btn-success btn-sm px-3 rounded-pill"
                                                    data-bs-toggle="tooltip"
                                                    title="Approve Verification">
                                                <i class="fas fa-check me-1"></i> Approve
                                            </button>
                                        </form>

                                        {{-- Reject Button --}}
                                        <button class="btn btn-outline-danger btn-sm px-3 rounded-pill"
                                                data-bs-toggle="modal"
                                                data-bs-target="#rejectModal{{ $verificationRequest->id }}"
                                                data-bs-toggle="tooltip"
                                                title="Reject Verification">
                                            <i class="fas fa-times me-1"></i> Reject
                                        </button>
                                    @else
                                        {{-- View Details --}}
                                        <button class="btn btn-outline-secondary btn-sm px-3 rounded-pill"
                                                data-bs-toggle="modal"
                                                data-bs-target="#detailsModal{{ $verificationRequest->id }}"
                                                data-bs-toggle="tooltip"
                                                title="View Details">
                                            <i class="fas fa-eye me-1"></i> Details
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        {{-- Details Modal --}}
                        <div class="modal fade" id="detailsModal{{ $verificationRequest->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Verification Details</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h6 class="text-muted mb-2">User Information</h6>
                                                <div class="mb-3">
                                                    <label class="small text-muted">Name</label>
                                                    <p class="fw-semibold">{{ $verificationRequest->user->name }}</p>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="small text-muted">Email</label>
                                                    <p>{{ $verificationRequest->user->email }}</p>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="small text-muted">National ID</label>
                                                    <p class="font-monospace">{{ $verificationRequest->national_id }}</p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <h6 class="text-muted mb-2">Verification Status</h6>
                                                <div class="mb-3">
                                                    <label class="small text-muted">Status</label>
                                                    <div>
                                                        @if($verificationRequest->status === 'approved')
                                                            <span class="badge bg-success">Approved</span>
                                                        @elseif($verificationRequest->status === 'rejected')
                                                            <span class="badge bg-danger">Rejected</span>
                                                        @else
                                                            <span class="badge bg-warning">Pending</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="small text-muted">Submitted On</label>
                                                    <p>{{ $verificationRequest->created_at->format('F d, Y h:i A') }}</p>
                                                </div>
                                                @if($verificationRequest->status === 'rejected' && $verificationRequest->rejection_reason)
                                                    <div class="mb-3">
                                                        <label class="small text-muted">Rejection Reason</label>
                                                        <p class="text-danger">{{ $verificationRequest->rejection_reason }}</p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <h6 class="text-muted mb-2">Document Image</h6>
                                            @if($verificationRequest->national_id_image)
                                                <a href="{{ asset('storage/'.$verificationRequest->national_id_image) }}" target="_blank">
                                                    <img src="{{ asset('storage/'.$verificationRequest->national_id_image) }}"
                                                         class="img-fluid rounded border"
                                                         alt="National ID">
                                                </a>
                                            @else
                                                <p class="text-muted">No document image available</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Reject Modal --}}
                        <div class="modal fade" id="rejectModal{{ $verificationRequest->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title text-danger">
                                            <i class="fas fa-exclamation-triangle me-2"></i> Reject Verification
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST" action="{{ route('admin.verification-requests.reject', $verificationRequest) }}">
                                        @csrf
                                        <div class="modal-body">
                                            <div class="alert alert-warning bg-warning bg-opacity-10 border-warning border-opacity-25">
                                                <i class="fas fa-info-circle me-2"></i>
                                                This action will reject the verification request for <strong>{{ $verificationRequest->user->name }}</strong>.
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small text-muted">
                                                    <strong>Rejection Reason</strong> <span class="text-danger">*</span>
                                                    <span class="text-muted">(This will be visible to the user)</span>
                                                </label>
                                                <textarea name="rejection_reason"
                                                          class="form-control"
                                                          rows="4"
                                                          placeholder="Please provide a clear reason for rejection..."
                                                          required></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-danger px-4">
                                                <i class="fas fa-times me-1"></i> Reject Request
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-5">
                                <div class="text-center py-5">
                                    <div class="mb-3">
                                        <i class="fas fa-id-card fa-3x text-muted opacity-25"></i>
                                    </div>
                                    <h5 class="text-muted">No verification requests found</h5>
                                    <p class="text-muted mb-0">When users submit verification requests, they will appear here.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Card Footer with Pagination --}}
        @if($verificationRequests->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted small">
                        Showing {{ $verificationRequests->firstItem() }} to {{ $verificationRequest->lastItem() }} of {{ $verificationRequests->total() }} entries
                    </div>
                    <div>
                        {{ $verificationRequests->links() }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

@push('styles')
<style>
    .card {
        transition: transform 0.2s ease;
    }

    .card:hover {
        transform: translateY(-2px);
    }

    .table td {
        vertical-align: middle;
    }

    .document-preview:hover .hover-bg-opacity-10 {
        background-color: rgba(0, 0, 0, 0.1) !important;
    }

    .document-preview:hover .hover-opacity-100 {
        opacity: 1 !important;
    }

    .transition-all {
        transition: all 0.2s ease;
    }

    .badge {
        padding: 0.35em 0.65em;
    }

    .modal-header {
        background-color: #f8f9fa;
    }
</style>
@endpush

@push('scripts')
<script>
    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush
@endsection
