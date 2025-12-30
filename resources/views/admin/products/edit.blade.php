@extends('layouts.admin')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')

@section('content')
<div class="container-fluid px-4">

    {{-- Page Header --}}
    <div class="row justify-content-center mb-5">
        <div class="col-md-8 text-center">
            <h2 class="edit-product-header mb-2">Edit Product Details</h2>
            <p class="text-muted">Update product information and images here.</p>
        </div>
    </div>

    {{-- Back Button --}}
    <div class="row mb-4">
        <div class="col text-center">
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-primary btn-lg shadow-sm">
                <i class="fas fa-arrow-left me-2"></i>Back to Products
            </a>
        </div>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Card Form --}}
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg rounded-4 border-0 overflow-hidden">
                <div class="card-header text-center bg-gradient-primary text-white py-3">
                    <h4 class="mb-0">Edit Product</h4>
                    <span class="px-3 py-1 rounded-xl font-semibold {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                        {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                    </span>
                </div>
                <div class="card-body p-5">
                    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Product Name --}}
                        <div class="mb-4">
                            <label for="name" class="form-label fw-bold">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control form-control-lg @error('name') is-invalid @enderror"
                                value="{{ old('name', $product->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Description --}}
                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">Description</label>
                            <textarea name="description" id="description" rows="4" class="form-control form-control-lg @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Price & Stock --}}
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="price" class="form-label fw-bold">Price ($)</label>
                                <input type="number" name="price" step="0.01" min="0" id="price"
                                    class="form-control form-control-lg @error('price') is-invalid @enderror"
                                    value="{{ old('price', $product->price) }}" required>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="stock" class="form-label fw-bold">Stock Quantity</label>
                                <input type="number" name="stock" min="0" id="stock"
                                    class="form-control form-control-lg @error('stock') is-invalid @enderror"
                                    value="{{ old('stock', $product->stock) }}" required>
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Category --}}
                        <div class="mb-4">
                            <label for="category_id" class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id"
                                class="form-select form-select-lg @error('category_id') is-invalid @enderror" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->category_id }}"
                                        {{ old('category_id', $product->category_id) == $category->category_id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Product Type --}}
                        <div class="mb-4">
                            <label for="product_type" class="form-label fw-bold">Product Type <span class="text-danger">*</span></label>
                            <select name="product_type" id="product_type"
                                class="form-select form-select-lg @error('product_type') is-invalid @enderror" required>
                                <option value="ontime" {{ old('product_type', $product->product_type) == 'ontime' ? 'selected' : '' }}>One-time Purchase</option>
                                <option value="restock" {{ old('product_type', $product->product_type) == 'restock' ? 'selected' : '' }}>Restockable Product</option>
                            </select>
                            @error('product_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Image --}}
                        <div class="mb-4 text-center">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded mb-3 border shadow-sm" style="max-height:200px;">
                                <div class="form-check mb-2">
                                    <input type="checkbox" class="form-check-input" name="remove_image" id="remove_image" value="1">
                                    <label for="remove_image" class="form-check-label text-danger">Remove current image</label>
                                </div>
                            @else
                                <div class="p-4 bg-light border rounded mb-3">
                                    <i class="fas fa-image fa-2x text-muted mb-2"></i>
                                    <p class="text-muted mb-0">No image uploaded</p>
                                </div>
                            @endif
                            <input type="file" name="image" accept="image/*" class="form-control form-control-lg">
                            <small class="text-muted">Max: 2MB. Leave empty to keep current.</small>
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex justify-content-center gap-3 mt-4">
                            <button type="reset" class="btn btn-outline-secondary btn-lg shadow-sm">
                                <i class="fas fa-redo me-1"></i>Reset
                            </button>
                            <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                <i class="fas fa-save me-1"></i>Update Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Styles --}}
<style>
    .edit-product-header { color: #0d6efd; font-weight: 800; font-size: 2rem; text-align:center; }
    .bg-gradient-primary { background: linear-gradient(135deg,#0d6efd,#6610f2); }
    .form-control:focus, .form-select:focus { border-color:#0d6efd; box-shadow:0 0 0 0.25rem rgba(13,110,253,.25); }
</style>

{{-- JS for Image Validation --}}
<script>
document.addEventListener('DOMContentLoaded', function(){
    const imageInput = document.querySelector('input[name="image"]');
    const removeCheckbox = document.getElementById('remove_image');
    if(imageInput){
        imageInput.addEventListener('change', function(e){
            const file = e.target.files[0];
            if(file && file.size > 2*1024*1024){
                alert('Image must be less than 2MB');
                this.value = '';
            }
        });
    }
    if(removeCheckbox && imageInput){
        removeCheckbox.addEventListener('change', function(){
            imageInput.disabled = this.checked;
        });
    }
});
</script>
@endsection
