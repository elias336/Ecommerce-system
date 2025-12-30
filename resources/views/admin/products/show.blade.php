@extends('layouts.admin')

@section('title', 'View Product')
@section('page-title', 'Product Details: ' . $product->name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.products.index') }}">Products</a></li>
    <li class="breadcrumb-item active">View</li>
@endsection

@section('content')
<div class="row">
    <!-- Product Details -->
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Product Information</h6>
                <div>
                    <span class="badge badge-{{ $product->stock > 0 ? 'success' : 'secondary' }}">
                        {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                    </span>
                    <span class="badge badge-{{ $product->product_type == 'ontime' ? 'info' : 'warning' }} ml-2">
                        {{ $product->product_type == 'ontime' ? 'One-time' : 'Restockable' }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Product Image -->
                    <div class="col-md-5">
                        <div class="product-image-container text-center mb-4">
                            @if($product->image)
                                <img src="{{ Storage::url($product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="img-fluid rounded border shadow-sm product-image"
                                     style="max-height: 300px; width: auto; cursor: pointer;"
                                     data-bs-toggle="modal"
                                     data-bs-target="#imageModal">
                            @else
                                <div class="no-image-placeholder bg-light rounded border p-5">
                                    <i class="fas fa-box fa-5x text-muted"></i>
                                    <p class="mt-3 text-muted">No image available</p>
                                </div>
                            @endif
                        </div>

                        <div class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Edit Product
                                </a>
                                <a href="{{ route('admin.products.index') }}"
                                   class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Back to List
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Product Details -->
                    <div class="col-md-7">
                        <h3 class="font-weight-bold text-primary mb-3">{{ $product->name }}</h3>

                        <div class="mb-4">
                            <h5 class="font-weight-bold text-dark mb-2">Description</h5>
                            <div class="description-content p-3 bg-light rounded">
                                @if($product->description)
                                    {{ $product->description }}
                                @else
                                    <span class="text-muted">No description provided</span>
                                @endif
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="detail-item mb-3">
                                    <h6 class="font-weight-bold text-secondary mb-1">Price</h6>
                                    <div class="h4 font-weight-bold text-primary">
                                        ${{ number_format($product->price, 2) }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="detail-item mb-3">
                                    <h6 class="font-weight-bold text-secondary mb-1">Stock Quantity</h6>
                                    <div class="h4 font-weight-bold {{ $product->stock > 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $product->stock }} units
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="detail-item mb-3">
                                    <h6 class="font-weight-bold text-secondary mb-1">Category</h6>
                                    <div class="h5">
                                        @if($product->category)
                                            <span class="badge badge-secondary p-2">
                                                <i class="fas fa-tag"></i> {{ $product->category->name }}
                                            </span>
                                        @else
                                            <span class="text-muted">Uncategorized</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="detail-item mb-3">
                                    <h6 class="font-weight-bold text-secondary mb-1">Product Type</h6>
                                    <div class="h5">
                                        @if($product->product_type == 'ontime')
                                            <span class="badge badge-info p-2">
                                                <i class="fas fa-clock"></i> One-time Purchase
                                            </span>
                                        @else
                                            <span class="badge badge-warning p-2">
                                                <i class="fas fa-redo"></i> Restockable Product
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Stock Status -->
                        <div class="detail-item mb-4">
                            <h6 class="font-weight-bold text-secondary mb-1">Stock Status</h6>
                            <div class="h5">
                                @if($product->stock > 10)
                                    <span class="badge badge-success p-2">
                                        <i class="fas fa-check-circle"></i> Good Stock Level
                                    </span>
                                @elseif($product->stock > 0)
                                    <span class="badge badge-warning p-2">
                                        <i class="fas fa-exclamation-triangle"></i> Low Stock ({{ $product->stock }} left)
                                    </span>
                                @else
                                    <span class="badge badge-danger p-2">
                                        <i class="fas fa-times-circle"></i> Out of Stock
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Information -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card bg-light">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold text-dark">
                                    <i class="fas fa-info-circle"></i> Additional Information
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="info-item text-center p-3">
                                            <div class="info-icon mb-2">
                                                <i class="fas fa-hashtag fa-2x text-primary"></i>
                                            </div>
                                            <div class="info-label font-weight-bold">Product ID</div>
                                            <div class="info-value">#{{ $product->id }}</div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="info-item text-center p-3">
                                            <div class="info-icon mb-2">
                                                <i class="fas fa-calendar-plus fa-2x text-success"></i>
                                            </div>
                                            <div class="info-label font-weight-bold">Created Date</div>
                                            <div class="info-value">{{ $product->created_at->format('M d, Y') }}</div>
                                            <small class="text-muted">{{ $product->created_at->format('h:i A') }}</small>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="info-item text-center p-3">
                                            <div class="info-icon mb-2">
                                                <i class="fas fa-calendar-check fa-2x text-warning"></i>
                                            </div>
                                            <div class="info-label font-weight-bold">Last Updated</div>
                                            <div class="info-value">{{ $product->updated_at->format('M d, Y') }}</div>
                                            <small class="text-muted">{{ $product->updated_at->format('h:i A') }}</small>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="info-item text-center p-3">
                                            <div class="info-icon mb-2">
                                                <i class="fas fa-history fa-2x text-info"></i>
                                            </div>
                                            <div class="info-label font-weight-bold">Product Age</div>
                                            <div class="info-value">
                                                {{ $product->created_at->diffForHumans() }}
                                            </div>
                                            <small class="text-muted">
                                                {{ $product->created_at->diffInDays() }} days ago
                                            </small>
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

    <!-- Quick Actions & Statistics -->
    <div class="col-lg-4">
        <!-- Quick Actions -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.products.edit', $product) }}"
                       class="btn btn-warning btn-block">
                        <i class="fas fa-edit"></i> Edit Product
                    </a>

                    <button type="button"
                            class="btn btn-danger btn-block"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteModal">
                        <i class="fas fa-trash"></i> Delete Product
                    </button>

                    <a href="{{ route('admin.products.index') }}"
                       class="btn btn-secondary btn-block">
                        <i class="fas fa-list"></i> View All Products
                    </a>

                    <a href="{{ route('admin.products.create') }}"
                       class="btn btn-success btn-block">
                        <i class="fas fa-plus"></i> Create New Product
                    </a>
                </div>

                <hr>

                <!-- Stock Management -->
                <div class="stock-management">
                    <h6 class="font-weight-bold mb-3">Quick Stock Update</h6>
                    <form action="{{ route('admin.products.update', $product) }}" method="POST" class="mb-3" id="quickStockForm">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="name" value="{{ $product->name }}">
                        <input type="hidden" name="price" value="{{ $product->price }}">
                        <input type="hidden" name="description" value="{{ $product->description }}">
                        <input type="hidden" name="category_id" value="{{ $product->category_id }}">
                        <input type="hidden" name="product_type" value="{{ $product->product_type }}">

                        <div class="input-group mb-3">
                            <input type="number"
                                   name="stock"
                                   class="form-control"
                                   value="{{ $product->stock }}"
                                   min="0"
                                   id="stockInput"
                                   required>
                            <button type="submit" class="btn btn-primary" id="updateStockBtn">
                                <i class="fas fa-sync-alt"></i> Update
                            </button>
                        </div>
                        <small class="text-muted">Enter new stock quantity and click update</small>
                    </form>
                </div>
            </div>
        </div>

        <!-- Product Statistics -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Product Statistics</h6>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-dollar-sign text-success"></i>
                            <span class="ml-2">Current Price</span>
                        </div>
                        <span class="font-weight-bold text-primary">
                            ${{ number_format($product->price, 2) }}
                        </span>
                    </div>

                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-boxes text-info"></i>
                            <span class="ml-2">Stock Level</span>
                        </div>
                        <span class="font-weight-bold {{ $product->stock > 0 ? 'text-success' : 'text-danger' }}">
                            {{ $product->stock }} units
                        </span>
                    </div>

                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-chart-line text-warning"></i>
                            <span class="ml-2">Value in Stock</span>
                        </div>
                        <span class="font-weight-bold text-success">
                            ${{ number_format($product->price * $product->stock, 2) }}
                        </span>
                    </div>

                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-tag text-secondary"></i>
                            <span class="ml-2">Category</span>
                        </div>
                        <span>
                            {{ $product->category->name ?? 'N/A' }}
                        </span>
                    </div>

                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-clock text-primary"></i>
                            <span class="ml-2">Active Since</span>
                        </div>
                        <span class="text-muted">
                            {{ $product->created_at->diffForHumans() }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Category Info -->
        @if($product->category)
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Category Information</h6>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <div class="category-icon mb-3">
                        <i class="fas fa-tag fa-3x text-secondary"></i>
                    </div>
                    <h5 class="font-weight-bold">{{ $product->category->name }}</h5>
                    @if($product->category->description)
                        <p class="text-muted mt-2">{{ $product->category->description }}</p>
                    @endif

                    @php
                        $categoryProductCount = \App\Models\Product::where('category_id', $product->category_id)->count();
                    @endphp

                    <div class="mt-3">
                        <span class="badge badge-info p-2">
                            <i class="fas fa-box"></i> {{ $categoryProductCount }}
                            {{ $categoryProductCount == 1 ? 'Product' : 'Products' }} in this category
                        </span>
                    </div>

                    <div class="mt-3">
                        <a href="#" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-eye"></i> View Category
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Image Preview Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">{{ $product->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                @if($product->image)
                    <img src="{{ Storage::url($product->image) }}"
                         alt="{{ $product->name }}"
                         class="img-fluid rounded">
                @else
                    <div class="no-image-placeholder bg-light rounded p-5">
                        <i class="fas fa-box fa-5x text-muted"></i>
                        <p class="mt-3 text-muted">No image available</p>
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                @if($product->image)
                    <a href="{{ Storage::url($product->image) }}"
                       class="btn btn-primary"
                       target="_blank"
                       download="{{ Str::slug($product->name) }}-image.jpg">
                        <i class="fas fa-download"></i> Download
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle"></i> Delete Product
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger">
                    <strong>Warning!</strong> You are about to delete this product permanently.
                </div>

                <div class="product-delete-info p-3 bg-light rounded mb-3">
                    <h6 class="font-weight-bold">Product Details:</h6>
                    <ul class="list-unstyled mb-0">
                        <li><strong>Name:</strong> {{ $product->name }}</li>
                        <li><strong>ID:</strong> #{{ $product->id }}</li>
                        <li><strong>Price:</strong> ${{ number_format($product->price, 2) }}</li>
                        <li><strong>Stock:</strong> {{ $product->stock }} units</li>
                        <li><strong>Type:</strong> {{ $product->product_type == 'ontime' ? 'One-time' : 'Restockable' }}</li>
                    </ul>
                </div>

                <p class="text-muted">
                    <small>
                        <i class="fas fa-info-circle"></i> This action will permanently delete the product
                        and its associated image. This cannot be undone.
                    </small>
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" id="deleteForm">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Yes, Delete Permanently
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal for Stock Update -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="successModalLabel">
                    <i class="fas fa-check-circle"></i> Success!
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="py-4">
                    <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                    <h4 class="text-success mb-3">Stock Updated Successfully!</h4>
                    <p class="mb-0">The product stock has been updated to <span id="updatedStockValue" class="fw-bold"></span> units.</p>
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-success" data-bs-dismiss="modal">Continue</button>
            </div>
        </div>
    </div>
</div>

<!-- Error Modal for Stock Update -->
<div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="errorModalLabel">
                    <i class="fas fa-exclamation-circle"></i> Error
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="py-4">
                    <i class="fas fa-exclamation-circle fa-4x text-danger mb-3"></i>
                    <h4 class="text-danger mb-3">Update Failed</h4>
                    <p id="errorMessage" class="mb-0"></p>
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Try Again</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .product-image-container img {
        transition: transform 0.3s ease;
    }

    .product-image-container img:hover {
        transform: scale(1.05);
    }

    .no-image-placeholder {
        min-height: 300px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .detail-item {
        padding: 15px;
        border-radius: 8px;
        background-color: #f8f9fa;
        border-left: 4px solid #4e73df;
    }

    .description-content {
        min-height: 100px;
        line-height: 1.6;
        white-space: pre-line;
    }

    .info-item {
        border-radius: 8px;
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }

    .info-item:hover {
        background-color: #f8f9fa;
        border-color: #dee2e6;
    }

    .info-label {
        font-size: 0.9rem;
        color: #6c757d;
    }

    .info-value {
        font-size: 1.1rem;
        font-weight: 600;
        color: #495057;
    }

    .list-group-item {
        border: none;
        padding: 15px 0;
    }

    .stock-management form {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #dee2e6;
    }

    .btn-group .btn {
        margin: 0 5px;
    }

    /* Modal Styles */
    .modal-backdrop {
        backdrop-filter: blur(5px);
    }

    .modal-content {
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    .modal-header {
        border-bottom: 1px solid #dee2e6;
    }

    .modal-footer {
        border-top: 1px solid #dee2e6;
    }

    @media (max-width: 768px) {
        .btn-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .btn-group .btn {
            margin: 0;
        }

        .modal-dialog {
            margin: 1rem;
        }
    }
</style>
@endpush

@push('scripts')
<!-- Bootstrap Bundle with Popper (if not already included in layout) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap tooltips if any
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Stock input validation and color coding
    const stockInput = document.getElementById('stockInput');
    const quickStockForm = document.getElementById('quickStockForm');
    const updateStockBtn = document.getElementById('updateStockBtn');

    if (stockInput) {
        // Function to update input border color based on stock value
        function updateStockColor() {
            const value = parseInt(stockInput.value) || 0;
            if (value > 10) {
                stockInput.style.borderColor = '#28a745';
                stockInput.style.boxShadow = '0 0 0 0.2rem rgba(40, 167, 69, 0.25)';
            } else if (value > 0) {
                stockInput.style.borderColor = '#ffc107';
                stockInput.style.boxShadow = '0 0 0 0.2rem rgba(255, 193, 7, 0.25)';
            } else {
                stockInput.style.borderColor = '#dc3545';
                stockInput.style.boxShadow = '0 0 0 0.2rem rgba(220, 53, 69, 0.25)';
            }
        }

        // Update color on input
        stockInput.addEventListener('input', updateStockColor);

        // Initial color update
        updateStockColor();

        // Form submission handling
        if (quickStockForm) {
            quickStockForm.addEventListener('submit', async function(e) {
                e.preventDefault();

                const formData = new FormData(this);
                const stockValue = parseInt(stockInput.value);

                // Validation
                if (isNaN(stockValue) || stockValue < 0) {
                    showErrorModal('Please enter a valid stock quantity (0 or greater)');
                    return;
                }

                // Show loading state
                const originalText = updateStockBtn.innerHTML;
                updateStockBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
                updateStockBtn.disabled = true;

                try {
                    const response = await fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: formData
                    });

                    const data = await response.json();

                    if (response.ok) {
                        // Show success modal
                        document.getElementById('updatedStockValue').textContent = stockValue;
                        const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                        successModal.show();

                        // Update stock display on page
                        const stockDisplays = document.querySelectorAll('.stock-display');
                        stockDisplays.forEach(display => {
                            display.textContent = `${stockValue} units`;
                            display.className = `font-weight-bold ${stockValue > 0 ? 'text-success' : 'text-danger'}`;
                        });

                        // Update stock status badges
                        updateStockBadges(stockValue);

                        // Reset form
                        setTimeout(() => {
                            location.reload(); // Reload to show updated values
                        }, 2000);
                    } else {
                        showErrorModal(data.message || 'An error occurred while updating stock.');
                    }
                } catch (error) {
                    showErrorModal('Network error. Please try again.');
                } finally {
                    // Reset button state
                    updateStockBtn.innerHTML = originalText;
                    updateStockBtn.disabled = false;
                }
            });
        }
    }

    // Delete form confirmation
    const deleteForm = document.getElementById('deleteForm');
    if (deleteForm) {
        deleteForm.addEventListener('submit', function(e) {
            const deleteBtn = this.querySelector('button[type="submit"]');
            const originalText = deleteBtn.innerHTML;
            deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deleting...';
            deleteBtn.disabled = true;

            // Allow form submission
            return true;
        });
    }

    // Function to update stock badges based on new stock value
    function updateStockBadges(stockValue) {
        const stockBadge = document.querySelector('.stock-management .badge');
        if (stockBadge) {
            if (stockValue > 0) {
                stockBadge.className = 'badge badge-success';
                stockBadge.textContent = 'In Stock';
            } else {
                stockBadge.className = 'badge badge-secondary';
                stockBadge.textContent = 'Out of Stock';
            }
        }
    }

    // Function to show error modal
    function showErrorModal(message) {
        document.getElementById('errorMessage').textContent = message;
        const errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
        errorModal.show();
    }

    // Product image click handler (if not using data-bs-toggle)
    const productImages = document.querySelectorAll('.product-image');
    productImages.forEach(img => {
        img.addEventListener('click', function() {
            const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
            imageModal.show();
        });
    });

    // Handle modal hidden events
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        modal.addEventListener('hidden.bs.modal', function() {
            // Reset form states if needed
            if (updateStockBtn) {
                updateStockBtn.disabled = false;
            }
        });
    });
});
</script>
@endpush
