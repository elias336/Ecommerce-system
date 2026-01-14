@extends('layouts.admin')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')

@section('content')
<style>
    /* ==================== */
    /* DARK THEME OVERRIDES */
    /* ==================== */
    [data-theme="dark"] .compact-header {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #a855f7 100%) !important;
    }

    [data-theme="dark"] .text-white-80 {
        color: rgba(255, 255, 255, 0.8) !important;
    }

    [data-theme="dark"] .back-navigation .nav-circle {
        background-color: #4f46e5 !important;
    }

    [data-theme="dark"] .card {
        background-color: #1a1d23;
        border-color: #2a2d33;
    }

    [data-theme="dark"] .card-header.bg-gradient-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%) !important;
    }

    [data-theme="dark"] .bg-light {
        background-color: #2a2d33 !important;
        color: #f0f0f0;
    }

    [data-theme="dark"] .form-control,
    [data-theme="dark"] .form-select,
    [data-theme="dark"] .input-group-text {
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

    [data-theme="dark"] .input-group-text {
        border-color: #444;
        color: #b0b0b0;
    }

    [data-theme="dark"] .text-muted {
        color: #b0b0b0 !important;
    }

    [data-theme="dark"] .form-label {
        color: #f0f0f0;
    }

    [data-theme="dark"] .alert-danger {
        background-color: rgba(231, 74, 59, 0.1);
        border-color: rgba(231, 74, 59, 0.3);
        color: #f47a6a;
    }

    [data-theme="dark"] .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }

    [data-theme="dark"] .invalid-feedback {
        color: #f47a6a;
    }

    /* Radio Buttons Dark Theme */
    [data-theme="dark"] .form-check-label {
        border-color: #444;
        background-color: #2a2d33;
        color: #f0f0f0;
    }

    [data-theme="dark"] .form-check-input:checked + .form-check-label {
        border-color: #8ba1f5;
        background-color: rgba(139, 161, 245, 0.1);
    }

    [data-theme="dark"] .form-check-input {
        background-color: #2a2d33;
        border-color: #666;
    }

    [data-theme="dark"] .form-check-input:checked {
        background-color: #8ba1f5;
        border-color: #8ba1f5;
    }

    /* Icon Circles */
    [data-theme="dark"] .icon-circle.bg-primary.bg-opacity-10 {
        background-color: rgba(139, 161, 245, 0.1) !important;
    }

    [data-theme="dark"] .icon-circle.bg-success.bg-opacity-10 {
        background-color: rgba(28, 200, 138, 0.1) !important;
    }

    [data-theme="dark"] .text-primary {
        color: #8ba1f5 !important;
    }

    [data-theme="dark"] .text-success {
        color: #1cc88a !important;
    }

    /* Upload Area Dark Theme */
    [data-theme="dark"] .upload-container {
        border-color: #444;
        background-color: rgba(42, 45, 51, 0.5);
    }

    [data-theme="dark"] .upload-container:hover {
        border-color: #8ba1f5;
        background-color: rgba(139, 161, 245, 0.05);
    }

    [data-theme="dark"] .upload-icon i {
        color: #8ba1f5;
    }

    /* Current Image Preview */
    [data-theme="dark"] .current-image-preview {
        border-color: #444;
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

    [data-theme="dark"] .btn-outline-primary {
        border-color: #8ba1f5;
        color: #8ba1f5;
    }

    [data-theme="dark"] .btn-outline-primary:hover {
        background-color: #8ba1f5;
        color: #fff;
    }

    [data-theme="dark"] .btn-outline-light {
        border-color: #666;
        color: #b0b0b0;
    }

    [data-theme="dark"] .btn-outline-light:hover {
        background-color: #2a2d33;
        color: #f0f0f0;
    }

    [data-theme="dark"] .btn-primary {
        background-color: #8ba1f5;
        border-color: #8ba1f5;
    }

    [data-theme="dark"] .btn-primary:hover {
        background-color: #6b8af5;
        border-color: #6b8af5;
    }

    [data-theme="dark"] .btn-outline-danger {
        border-color: #f47a6a;
        color: #f47a6a;
    }

    [data-theme="dark"] .btn-outline-danger:hover {
        background-color: #f47a6a;
        color: #fff;
    }

    /* Form Check Dark Theme */
    [data-theme="dark"] .form-check-input[type="checkbox"] {
        background-color: #2a2d33;
        border-color: #666;
    }

    [data-theme="dark"] .form-check-input[type="checkbox"]:checked {
        background-color: #f47a6a;
        border-color: #f47a6a;
    }

    /* Badges Dark Theme */
    [data-theme="dark"] .badge.bg-white {
        background-color: #2a2d33 !important;
        color: #8ba1f5 !important;
    }

    [data-theme="dark"] .status-badge.bg-white-20 {
        background-color: rgba(255, 255, 255, 0.1) !important;
        backdrop-filter: blur(8px);
    }

    /* Border Top */
    [data-theme="dark"] .border-top {
        border-top-color: #444 !important;
    }

    /* Backgrounds */
    [data-theme="dark"] .container-fluid {
        background-color: #12141a;
        min-height: 100vh;
    }

    /* Animation Background */
    [data-theme="dark"] .compact-header::before {
        background: radial-gradient(circle, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
    }

    /* ==================== */
    /* ORIGINAL STYLES */
    /* ==================== */
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    /* Compact Header */
    .compact-header {
        position: relative;
        overflow: hidden;
    }

    .compact-header::before {
        content: '';
        position: absolute;
        top: -20%;
        right: -20%;
        width: 120%;
        height: 120%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
        background-size: 20px 20px;
        animation: float 10s linear infinite;
    }

    .pulse-indicator {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
        70% { box-shadow: 0 0 0 4px rgba(34, 197, 94, 0); }
        100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
    }

    [data-theme="dark"] .pulse-indicator.bg-success {
        background-color: #1cc88a !important;
        box-shadow: 0 0 0 0 rgba(28, 200, 138, 0.7);
    }

    [data-theme="dark"] .pulse-indicator.bg-danger {
        background-color: #f47a6a !important;
        box-shadow: 0 0 0 0 rgba(244, 122, 106, 0.7);
    }

    @keyframes float {
        0% { transform: translate(0, 0) rotate(0deg); }
        100% { transform: translate(-20px, -20px) rotate(360deg); }
    }

    /* Card Design */
    .card {
        border: none;
        box-shadow: var(--shadow-sm);
    }

    .rounded-3 {
        border-radius: 8px !important;
    }

    /* Gradient Headers */
    .bg-gradient-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    }

    /* Form Elements */
    .form-label {
        margin-bottom: 0.5rem;
    }

    .form-control-sm, .form-select-sm {
        font-size: 0.75rem;
        padding: 0.375rem 0.75rem;
        height: 32px;
    }

    .input-group-sm .input-group-text {
        font-size: 0.75rem;
        padding: 0.375rem 0.75rem;
    }

    /* Radio Button Cards */
    .form-check {
        margin-bottom: 0;
    }

    .form-check-label {
        padding: 0.5rem;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        transition: all 0.2s ease;
        cursor: pointer;
        width: 100%;
    }

    .form-check-input:checked + .form-check-label {
        border-color: #4f46e5;
        background: rgba(79, 70, 229, 0.05);
    }

    .icon-circle {
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Upload Area */
    .upload-container {
        border: 2px dashed #d1d5db;
        background: rgba(249, 250, 251, 0.5);
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .upload-container:hover {
        border-color: #4f46e5;
        background: rgba(79, 70, 229, 0.05);
    }

    .border-dashed {
        border-style: dashed;
    }

    /* Font Sizes */
    .fs-6 { font-size: 0.875rem !important; }
    .fs-7 { font-size: 0.75rem !important; }
    .fs-8 { font-size: 0.625rem !important; }

    .fw-700 { font-weight: 700 !important; }
    .fw-semibold { font-weight: 600 !important; }

    /* Compact Spacing */
    .p-3 { padding: 0.75rem !important; }
    .p-4 { padding: 1rem !important; }
    .py-3 { padding-top: 0.75rem !important; padding-bottom: 0.75rem !important; }
    .mb-3 { margin-bottom: 0.75rem !important; }
    .mb-4 { margin-bottom: 1rem !important; }
    .gap-2 { gap: 0.5rem !important; }

    /* Buttons */
    .btn-sm {
        padding: 0.25rem 0.75rem;
        font-size: 0.75rem;
        border-radius: 4px;
    }

    /* Hover Effects */
    .hover-lift {
        transition: all 0.2s ease;
    }

    .hover-lift:hover {
        transform: translateY(-1px);
    }

    /* Status Badge */
    .status-badge {
        backdrop-filter: blur(4px);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .compact-header {
            padding: 0.75rem !important;
        }

        .card-body {
            padding: 0.75rem !important;
        }

        .fs-6 { font-size: 0.75rem !important; }
        .fs-7 { font-size: 0.625rem !important; }
        .fs-8 { font-size: 0.5rem !important; }
    }

    /* Container background */
    .container-fluid {
        padding: 1rem;
    }

    /* Shadow adjustments for dark theme */
    [data-theme="dark"] .shadow-sm {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2) !important;
    }

    [data-theme="dark"] .current-image-preview {
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    }

    /* Placeholder color */
    [data-theme="dark"] ::placeholder {
        color: #888;
    }

    [data-theme="dark"] ::-ms-input-placeholder {
        color: #888;
    }

    [data-theme="dark"] ::-webkit-input-placeholder {
        color: #888;
    }

    /* Invalid input styling */
    [data-theme="dark"] .form-control.is-invalid,
    [data-theme="dark"] .form-select.is-invalid {
        border-color: #f47a6a;
    }

    [data-theme="dark"] .form-control.is-invalid:focus,
    [data-theme="dark"] .form-select.is-invalid:focus {
        border-color: #f47a6a;
        box-shadow: 0 0 0 0.25rem rgba(244, 122, 106, 0.25);
    }
</style>

<div class="container-fluid px-3 py-3">

    {{-- Compact Header --}}
    <div class="compact-header bg-gradient-artistic rounded-3 shadow-sm p-3 mb-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="h5 fw-700 text-white mb-1">
                    <i class="fas fa-edit me-2 fs-6"></i>Edit Product
                </h1>
                <p class="small text-white-80 mb-0 fs-7">Update product information and images</p>
            </div>
            <div class="col-md-4 text-end">
                <div class="status-badge bg-white-20 backdrop-blur rounded-pill px-2 py-1 d-inline-block">
                    <div class="d-flex align-items-center">
                        <div class="pulse-indicator {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}"></div>
                        <span class="text-white fw-semibold ms-1 fs-7">
                            {{ $product->stock > 0 ? '🟢 In Stock' : '🔴 Out of Stock' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Back Navigation --}}
    <div class="row mb-3">
        <div class="col">
            <a href="{{ route('admin.products.index') }}" class="back-navigation text-decoration-none">
                <div class="d-flex align-items-center hover-lift">
                    <div class="nav-circle bg-primary shadow-sm rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                        <i class="fas fa-arrow-left text-white fs-7"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-semibold fs-7">Back to Products</h6>
                        <small class="text-muted fs-8">Return to product list</small>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- Main Content - Single Column --}}
    <div class="row">
        <div class="col-12">
            {{-- Validation Alerts --}}
            @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-3 p-3 rounded-3 fs-7">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <div class="flex-grow-1">
                        <strong class="fs-7">Validation Required</strong>
                        <ul class="mb-0 mt-1 ps-3 fs-8">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            {{-- Compact Form Card --}}
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                <div class="card-header bg-gradient-primary text-white py-3 px-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h3 class="h6 mb-1 fw-700">
                                <i class="fas fa-edit me-2 fs-7"></i>Product Information
                            </h3>
                            <p class="mb-0 opacity-85 fs-8">Update product details and settings</p>
                        </div>
                        <span class="badge bg-white text-primary px-2 py-1 rounded-pill fw-600 fs-8">
                            <i class="fas fa-star me-1 fs-7"></i> Edit
                        </span>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" id="productForm">
                        @csrf
                        @method('PUT')

                        {{-- Product Name & Price --}}
                        <div class="row mb-4">
                            <div class="col-md-8 mb-3 mb-md-0">
                                <label for="name" class="form-label fw-semibold fs-7">
                                    <i class="fas fa-tag me-1 fs-7"></i>Product Name
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-pen fs-7"></i>
                                    </span>
                                    <input type="text" name="name" id="name"
                                        class="form-control form-control-sm @error('name') is-invalid @enderror"
                                        value="{{ old('name', $product->name) }}"
                                        placeholder="Enter product name"
                                        required>
                                </div>
                                @error('name')
                                <div class="invalid-feedback d-block fs-8">
                                    <i class="fas fa-exclamation-circle me-1 fs-7"></i>{{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="price" class="form-label fw-semibold fs-7">
                                    <i class="fas fa-dollar-sign me-1 fs-7"></i>Price
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light border-end-0">$</span>
                                    <input type="number" name="price" step="0.01" min="0" id="price"
                                        class="form-control form-control-sm @error('price') is-invalid @enderror"
                                        value="{{ old('price', $product->price) }}"
                                        placeholder="0.00"
                                        required>
                                </div>
                                @error('price')
                                <div class="invalid-feedback d-block fs-8">
                                    <i class="fas fa-exclamation-circle me-1 fs-7"></i>{{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        {{-- Description --}}
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold fs-7">
                                <i class="fas fa-align-left me-1 fs-7"></i>Description
                            </label>
                            <textarea name="description" id="description" rows="3"
                                class="form-control form-control-sm @error('description') is-invalid @enderror"
                                placeholder="Describe your product features, benefits, and details...">{{ old('description', $product->description) }}</textarea>
                            <div class="d-flex justify-content-between mt-1">
                                <small class="text-muted fs-8">
                                    <i class="fas fa-info-circle me-1 fs-8"></i>Detailed information
                                </small>
                                <small class="text-muted fs-8 char-count">0/1000</small>
                            </div>
                        </div>

                        {{-- Category & Stock --}}
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="category_id" class="form-label fw-semibold fs-7">
                                    <i class="fas fa-folder me-1 fs-7"></i>Category
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="category_id" id="category_id"
                                    class="form-select form-select-sm @error('category_id') is-invalid @enderror" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->category_id }}"
                                        {{ old('category_id', $product->category_id) == $category->category_id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                <div class="invalid-feedback d-block fs-8">
                                    <i class="fas fa-exclamation-circle me-1 fs-7"></i>{{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="stock" class="form-label fw-semibold fs-7">
                                    <i class="fas fa-boxes me-1 fs-7"></i>Stock
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group input-group-sm">
                                    <input type="number" name="stock" min="0" id="stock"
                                        class="form-control form-control-sm @error('stock') is-invalid @enderror"
                                        value="{{ old('stock', $product->stock) }}"
                                        placeholder="0"
                                        required>
                                    <span class="input-group-text bg-light border-start-0">Units</span>
                                </div>
                                @error('stock')
                                <div class="invalid-feedback d-block fs-8">
                                    <i class="fas fa-exclamation-circle me-1 fs-7"></i>{{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        {{-- Product Type --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold fs-7">
                                <i class="fas fa-cube me-1 fs-7"></i>Product Type
                                <span class="text-danger">*</span>
                            </label>
                            <div class="d-flex gap-2">
                                <div class="form-check flex-grow-1">
                                    <input class="form-check-input" type="radio" name="product_type"
                                        id="ontime" value="ontime"
                                        {{ old('product_type', $product->product_type) == 'ontime' ? 'checked' : '' }} required>
                                    <label class="form-check-label d-flex align-items-center fs-8" for="ontime">
                                        <div class="icon-circle bg-primary bg-opacity-10 rounded-circle p-1 me-2">
                                            <i class="fas fa-shopping-bag text-primary fs-7"></i>
                                        </div>
                                        <div>
                                            <strong class="d-block fs-7">One-time</strong>
                                            <small class="text-muted fs-8">Single purchase</small>
                                        </div>
                                    </label>
                                </div>
                                <div class="form-check flex-grow-1">
                                    <input class="form-check-input" type="radio" name="product_type"
                                        id="restock" value="restock"
                                        {{ old('product_type', $product->product_type) == 'restock' ? 'checked' : '' }}>
                                    <label class="form-check-label d-flex align-items-center fs-8" for="restock">
                                        <div class="icon-circle bg-success bg-opacity-10 rounded-circle p-1 me-2">
                                            <i class="fas fa-redo text-success fs-7"></i>
                                        </div>
                                        <div>
                                            <strong class="d-block fs-7">Restockable</strong>
                                            <small class="text-muted fs-8">Can be restocked</small>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- Image Upload --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold fs-7">
                                <i class="fas fa-image me-1 fs-7"></i>Product Image
                            </label>

                            {{-- Current Image --}}
                            @if($product->image)
                            <div class="mb-3">
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <small class="text-muted fs-8">
                                        <i class="fas fa-photo-video me-1 fs-8"></i>Current Image
                                    </small>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="remove_image" id="remove_image" value="1">
                                        <label class="form-check-label text-danger fw-semibold fs-8" for="remove_image">
                                            <i class="fas fa-trash me-1 fs-8"></i> Remove
                                        </label>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                        class="img-fluid rounded-2 shadow-sm border current-image-preview"
                                        style="max-height: 120px;"
                                        alt="Current Product Image">
                                </div>
                            </div>
                            @endif

                            {{-- Upload New --}}
                            <div class="upload-area" id="uploadArea">
                                <div class="upload-container text-center p-3 rounded-3 border-dashed">
                                    <input type="file" name="image" accept="image/*" id="imageUpload" class="d-none">
                                    <div class="upload-icon mb-2">
                                        <i class="fas fa-cloud-upload-alt fa-2x text-primary"></i>
                                    </div>
                                    <h6 class="mb-1 fs-7">Upload New Image</h6>
                                    <p class="text-muted mb-2 fs-8">Drag & drop or click to browse</p>
                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('imageUpload').click()">
                                        <i class="fas fa-folder-open me-1 fs-7"></i> Choose File
                                    </button>
                                    <div class="mt-2">
                                        <small class="text-muted fs-8">
                                            <i class="fas fa-shield-alt me-1 fs-8"></i>
                                            JPG, PNG, WEBP • Max 5MB
                                        </small>
                                    </div>
                                </div>
                                <div class="upload-preview mt-3 d-none" id="uploadPreview">
                                    <div class="text-center">
                                        <img id="imagePreview" class="img-fluid rounded-2 shadow-sm" style="max-height: 100px;" alt="New Image Preview">
                                        <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="clearUpload()">
                                            <i class="fas fa-times me-1 fs-7"></i> Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Form Actions --}}
                        <div class="form-actions pt-3 mt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center">
                                <button type="reset" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-redo me-1 fs-7"></i> Reset
                                </button>
                                <div>
                                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-light btn-sm me-2">
                                        Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-save me-1 fs-7"></i> Update Product
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Compact JavaScript --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character Counter
    const descriptionInput = document.getElementById('description');
    const charCount = document.querySelector('.char-count');

    if (descriptionInput && charCount) {
        descriptionInput.addEventListener('input', function() {
            charCount.textContent = `${this.value.length}/1000`;
        });
        // Initialize
        descriptionInput.dispatchEvent(new Event('input'));
    }

    // Image Upload with Preview
    const imageUpload = document.getElementById('imageUpload');
    const removeCheckbox = document.getElementById('remove_image');

    if (imageUpload) {
        imageUpload.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validation
                if (file.size > 5 * 1024 * 1024) {
                    alert('Image must be less than 5MB');
                    this.value = '';
                    return;
                }

                const validTypes = ['image/jpeg', 'image/png', 'image/webp'];
                if (!validTypes.includes(file.type)) {
                    alert('Only JPG, PNG, and WEBP images are allowed');
                    this.value = '';
                    return;
                }

                // Preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('imagePreview');
                    const previewContainer = document.getElementById('uploadPreview');

                    if (preview) {
                        preview.src = e.target.result;
                        previewContainer.classList.remove('d-none');
                    }
                };
                reader.readAsDataURL(file);

                // Disable remove checkbox
                if (removeCheckbox) {
                    removeCheckbox.checked = false;
                    removeCheckbox.disabled = true;
                }
            }
        });
    }

    // Handle remove current image
    if (removeCheckbox) {
        removeCheckbox.addEventListener('change', function() {
            const currentImage = document.querySelector('.current-image-preview');
            if (currentImage) {
                if (this.checked) {
                    currentImage.style.opacity = '0.5';
                    currentImage.style.filter = 'grayscale(100%)';
                } else {
                    currentImage.style.opacity = '1';
                    currentImage.style.filter = 'grayscale(0)';
                }
            }

            // Disable/enable image upload
            if (imageUpload) {
                imageUpload.disabled = this.checked;
            }
        });
    }

    // Drag and drop for image upload
    const uploadArea = document.getElementById('uploadArea');
    if (uploadArea) {
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.borderColor = '#4f46e5';
            this.style.backgroundColor = 'rgba(79, 70, 229, 0.05)';
        });

        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.style.borderColor = '#d1d5db';
            this.style.backgroundColor = 'rgba(249, 250, 251, 0.5)';
        });

        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            this.style.borderColor = '#d1d5db';
            this.style.backgroundColor = 'rgba(249, 250, 251, 0.5)';

            const files = e.dataTransfer.files;
            if (files.length > 0 && imageUpload) {
                imageUpload.files = files;
                imageUpload.dispatchEvent(new Event('change'));
            }
        });
    }

    // Clear upload function
    window.clearUpload = function() {
        if (imageUpload) imageUpload.value = '';
        const previewContainer = document.getElementById('uploadPreview');
        if (previewContainer) previewContainer.classList.add('d-none');

        if (removeCheckbox) {
            removeCheckbox.disabled = false;
            if (removeCheckbox.checked) {
                removeCheckbox.checked = false;
                const currentImage = document.querySelector('.current-image-preview');
                if (currentImage) {
                    currentImage.style.opacity = '1';
                    currentImage.style.filter = 'grayscale(0)';
                }
            }
        }
    };

    // Form validation
    const form = document.getElementById('productForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const price = document.getElementById('price').value;
            const stock = document.getElementById('stock').value;

            if (!name || name.length < 3) {
                e.preventDefault();
                alert('Product name must be at least 3 characters long');
                document.getElementById('name').focus();
                return;
            }

            if (!price || parseFloat(price) <= 0) {
                e.preventDefault();
                alert('Price must be greater than 0');
                document.getElementById('price').focus();
                return;
            }

            if (!stock || parseInt(stock) < 0) {
                e.preventDefault();
                alert('Stock quantity cannot be negative');
                document.getElementById('stock').focus();
                return;
            }
        });
    }
});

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
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection
