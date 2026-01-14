Elias Derso, [1/13/2026 11:05 AM]
@extends('layouts.admin')

@section('title', 'Tags')
@section('page-title', 'Tags')

@section('content')
<div class="container-fluid py-4">
    <!-- Header with Add Button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <div class="icon-wrapper bg-gradient-primary rounded-circle p-3 me-3 shadow-sm">
                <i class="fas fa-tags text-white fs-4"></i>
            </div>
            <div>
                <h1 class="h3 fw-bold text-dark mb-0">Tags Management</h1>
                <p class="text-muted mb-0">Manage and organize your content tags</p>
            </div>
        </div>
        <a href="{{ route('admin.tags.create') }}" class="btn btn-primary btn-lg shadow-sm hover-lift">
            <i class="fas fa-plus-circle me-2"></i> Add New Tag
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-left-primary shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                                Total Tags</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $tags->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tags fa-2x text-primary opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-left-success shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                Active Tags</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">{{ $tags->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-success opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-left-info shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-info text-uppercase mb-1">
                                Popular Tag</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">General</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-star fa-2x text-info opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-left-warning shadow-sm h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                                Recent Additions</div>
                            <div class="h5 mb-0 fw-bold text-gray-800">5</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-warning opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>

Elias Derso, [1/13/2026 11:05 AM]
</div>
    </div>

    <!-- Tags Card -->
    <div class="card shadow-lg border-0">
        <div class="card-header bg-white py-3 border-bottom-0">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 text-primary">
                    <i class="fas fa-list-alt me-2"></i> All Tags
                </h5>
                <div class="d-flex">
                    <div class="input-group input-group-sm me-2" style="width: 250px;">
                        <span class="input-group-text bg-transparent border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0" placeholder="Search tags..." id="tagSearch">
                    </div>
                    <button class="btn btn-outline-primary btn-sm" id="refreshBtn">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="tagsTable">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAll">
                                </div>
                            </th>
                            <th class="text-primary">Name</th>
                            <th class="text-primary">Slug</th>
                            <th class="text-primary">Description</th>
                            <th class="text-primary">Created</th>
                            <th class="text-primary text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tags as $tag)
                            <tr class="tag-row" data-name="{{ strtolower($tag->name) }}">
                                <td class="ps-4">
                                    <div class="form-check">
                                        <input class="form-check-input tag-checkbox" type="checkbox" value="{{ $tag->id }}">
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="tag-badge rounded-pill bg-primary bg-opacity-10 text-primary px-3 py-1 me-3">
                                            <i class="fas fa-tag me-1"></i>
                                            <span class="fw-medium">{{ $tag->name }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <code class="text-muted">{{ $tag->slug }}</code>
                                </td>
                                <td>
                                    <span class="text-muted">{{ $tag->description ?? 'No description' }}</span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $tag->created_at->format('M d, Y') }}</small>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('admin.tags.edit', $tag) }}"
                                           class="btn btn-outline-primary btn-action"
                                           data-bs-toggle="tooltip"
                                           title="Edit Tag">
                                            <i class="fas fa-edit"></i>
                                        </a>

Elias Derso, [1/13/2026 11:05 AM]
<button type="button"
                                                class="btn btn-outline-info btn-action"
                                                data-bs-toggle="tooltip"
                                                title="View Details"
                                                onclick="showTagDetails({{ $tag->id }})">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <form action="{{ route('admin.tags.destroy', $tag) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirmDelete(event)">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-outline-danger btn-action"
                                                    data-bs-toggle="tooltip"
                                                    title="Delete Tag">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No tags found</h5>
                                        <p class="text-muted mb-4">Get started by creating your first tag</p>
                                        <a href="{{ route('admin.tags.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus me-2"></i> Create Tag
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-top-0 py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Showing <span class="fw-bold">{{ $tags->count() }}</span> tags
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Actions -->
    <div class="bulk-actions-container fixed-bottom bg-white shadow-lg border-top py-3 px-4" style="display: none;">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="fw-medium me-3" id="selectedCount">0 tags selected</span>
                </div>
                <div class="btn-group">
                    <button type="button" class="btn btn-outline-primary btn-sm" id="bulkEditBtn" disabled>
                        <i class="fas fa-edit me-1"></i> Edit
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm" id="bulkDeleteBtn" disabled>
                        <i class="fas fa-trash me-1"></i> Delete
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="clearSelectionBtn">
                        <i class="fas fa-times me-1"></i> Clear
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

Elias Derso, [1/13/2026 11:05 AM]
<!-- Custom Styles -->
<style>
    :root {
        --primary-color: #4e73df;
        --primary-light: rgba(78, 115, 223, 0.1);
        --success-color: #1cc88a;
        --danger-color: #e74a3b;
        --warning-color: #f6c23e;
        --info-color: #36b9cc;
        --dark-color: #5a5c69;
        --light-color: #f8f9fc;
        --border-radius: 10px;
        --transition-speed: 0.3s;
        --shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    }

    /* Header Styling */
    .icon-wrapper {
        transition: transform var(--transition-speed);
    }

    .icon-wrapper:hover {
        transform: scale(1.1) rotate(5deg);
    }

    /* Hover Lift Effect */
    .hover-lift {
        transition: all var(--transition-speed);
    }

    .hover-lift:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow);
    }

    /* Stat Cards */
    .stat-card {
        border-left: 0.25rem solid !important;
        transition: all var(--transition-speed);
        cursor: pointer;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow);
    }

    .border-left-primary { border-left-color: var(--primary-color) !important; }
    .border-left-success { border-left-color: var(--success-color) !important; }
    .border-left-info { border-left-color: var(--info-color) !important; }
    .border-left-warning { border-left-color: var(--warning-color) !important; }

    /* Table Styling */
    .table {
        margin-bottom: 0;
    }

    .table thead th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        padding: 1rem 1.5rem;
        border-bottom: 2px solid #e3e6f0;
    }

    .table tbody td {
        padding: 1rem 1.5rem;
        vertical-align: middle;
        border-bottom: 1px solid #e3e6f0;
    }

    .tag-row {
        transition: all var(--transition-speed);
    }

    .tag-row:hover {
        background-color: var(--primary-light) !important;
        transform: scale(1.002);
    }

    /* Tag Badge */
    .tag-badge {
        transition: all var(--transition-speed);
        border: 1px solid transparent;
    }

    .tag-badge:hover {
        background-color: var(--primary-color) !important;
        color: white !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(78, 115, 223, 0.3);
    }

    /* Action Buttons */
    .btn-action {
        border-radius: 6px;
        padding: 0.375rem 0.75rem;
        transition: all var(--transition-speed);
        margin: 0 2px;
    }

    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .btn-outline-primary.btn-action:hover {
        background-color: var(--primary-color);
        color: white;
    }

    .btn-outline-info.btn-action:hover {
        background-color: var(--info-color);
        color: white;
    }

    .btn-outline-danger.btn-action:hover {
        background-color: var(--danger-color);
        color: white;
    }

    /* Empty State */
    .empty-state {
        padding: 3rem 1rem;
    }

    .empty-state i {
        opacity: 0.5;
    }

    /* Bulk Actions */
    .bulk-actions-container {
        animation: slideUp 0.3s ease-out;
        z-index: 1000;
    }

    @keyframes slideUp {
        from {
            transform: translateY(100%);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    /* Search Input */
    .input-group:focus-within {
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        border-radius: var(--border-radius);
    }

    .input-group .form-control:focus {
        box-shadow: none;
    }

    /* Checkbox Styling */
    .form-check-input:checked {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }

    .form-check-input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
    }

Elias Derso, [1/13/2026 11:05 AM]
/* Card Styling */
    .card {
        border-radius: var(--border-radius);
        border: 1px solid #e3e6f0;
    }

    .card-header {
        border-radius: var(--border-radius) var(--border-radius) 0 0 !important;
        padding: 1rem 1.5rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .card-header .d-flex {
            flex-direction: column;
            gap: 1rem;
        }

        .input-group {
            width: 100% !important;
        }

        .btn-group {
            flex-wrap: wrap;
            justify-content: center;
        }

        .table-responsive {
            border: none;
        }
    }

    /* Loading Animation */
    .refresh-spin {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Search functionality
        const searchInput = document.getElementById('tagSearch');
        const tagRows = document.querySelectorAll('.tag-row');

        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();

            tagRows.forEach(row => {
                const tagName = row.getAttribute('data-name');
                if (tagName.includes(searchTerm)) {
                    row.style.display = '';
                    row.classList.add('animate__animated', 'animate__fadeIn');
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Refresh button
        const refreshBtn = document.getElementById('refreshBtn');
        refreshBtn.addEventListener('click', function() {
            this.classList.add('refresh-spin');
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        });

        // Bulk selection
        const selectAll = document.getElementById('selectAll');
        const tagCheckboxes = document.querySelectorAll('.tag-checkbox');
        const bulkActionsContainer = document.querySelector('.bulk-actions-container');
        const selectedCount = document.getElementById('selectedCount');
        const bulkEditBtn = document.getElementById('bulkEditBtn');
        const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
        const clearSelectionBtn = document.getElementById('clearSelectionBtn');

        // Select all functionality
        selectAll.addEventListener('change', function() {
            const isChecked = this.checked;
            tagCheckboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
            });
            updateBulkActions();
        });

        // Individual checkbox change
        tagCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateBulkActions);
        });

Elias Derso, [1/13/2026 11:05 AM]
function updateBulkActions() {
            const checkedBoxes = document.querySelectorAll('.tag-checkbox:checked');
            const count = checkedBoxes.length;

            selectedCount.textContent = ${count} tag${count !== 1 ? 's' : ''} selected;

            if (count > 0) {
                bulkActionsContainer.style.display = 'block';
                bulkEditBtn.disabled = false;
                bulkDeleteBtn.disabled = false;

                // Update select all checkbox state
                selectAll.checked = count === tagCheckboxes.length;
                selectAll.indeterminate = count > 0 && count < tagCheckboxes.length;
            } else {
                bulkActionsContainer.style.display = 'none';
                bulkEditBtn.disabled = true;
                bulkDeleteBtn.disabled = true;
                selectAll.checked = false;
                selectAll.indeterminate = false;
            }
        }

        // Clear selection
        clearSelectionBtn.addEventListener('click', function() {
            tagCheckboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
            updateBulkActions();
        });

        // Bulk edit
        bulkEditBtn.addEventListener('click', function() {
            const checkedIds = Array.from(document.querySelectorAll('.tag-checkbox:checked'))
                .map(checkbox => checkbox.value);

            if (checkedIds.length === 1) {
                // Edit single tag
                window.location.href = /admin/tags/${checkedIds[0]}/edit;
            } else {
                alert('Please select only one tag to edit.');
            }
        });

        // Bulk delete
        bulkDeleteBtn.addEventListener('click', function() {
            const checkedIds = Array.from(document.querySelectorAll('.tag-checkbox:checked'))
                .map(checkbox => checkbox.value);

            if (checkedIds.length > 0) {
                if (confirm(Are you sure you want to delete ${checkedIds.length} tag(s)?)) {
                    // In a real application, you would send an AJAX request here
                    alert(Would delete tags with IDs: ${checkedIds.join(', ')});
                }
            }
        });

        // Confirm delete function
        window.confirmDelete = function(event) {
            event.preventDefault();
            const form = event.target;

            if (confirm('Are you sure you want to delete this tag?')) {
                form.submit();
            }
        };

        // Tag details function (placeholder)
        window.showTagDetails = function(tagId) {
            alert(Tag details for ID: ${tagId}\n\nThis feature would show detailed information about the tag.);
        };
    });
</script>

<!-- Add Animate.css for animations -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
@endsection
