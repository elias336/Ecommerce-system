@php
    // Determine if we're in edit mode or create mode
    $isEdit = isset($product);
    $action = $isEdit ? route('products.update', $product) : route('products.store');
    $method = $isEdit ? 'PUT' : 'POST';
    $title = $isEdit ? 'Edit Product' : 'Create New Product';
    $buttonText = $isEdit ? 'Update Product' : 'Create Product';
@endphp

<div class="card">
    <div class="card-header">
        <h4>{{ $title }}</h4>
    </div>
    <div class="card-body">
        <form action="{{ $action }}" method="POST" enctype="multipart/form-data" id="productForm">
            @csrf
            @if($isEdit) @method($method) @endif

            <!-- Product ID (Display only in edit mode) -->
            @if($isEdit)
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Product ID</label>
                <div class="col-sm-9">
                    <input type="text" class="form-control-plaintext" value="#{{ $product->id }}" readonly>
                    <input type="hidden" name="id" value="{{ $product->id }}">
                </div>
            </div>
            @endif

            <!-- User ID (Hidden field, automatically set by controller) -->
            <input type="hidden" name="user_id" value="{{ $isEdit ? ($product->user_id ?? '') : (auth()->id() ?? '') }}">

            <!-- Category Selection -->
            <div class="form-group row">
                <label for="category_id" class="col-sm-3 col-form-label">Category *</label>
                <div class="col-sm-9">
                    <select class="form-control @error('category_id') is-invalid @enderror" 
                            id="category_id" name="category_id" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" 
                                    {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Product Name -->
            <div class="form-group row">
                <label for="name" class="col-sm-3 col-form-label">Product Name *</label>
                <div class="col-sm-9">
                    <input type="text" 
                           class="form-control @error('name') is-invalid @enderror" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', $product->name ?? '') }}" 
                           required 
                           placeholder="Enter product name">
                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Price -->
            <div class="form-group row">
                <label for="price" class="col-sm-3 col-form-label">Price *</label>
                <div class="col-sm-9">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">$</span>
                        </div>
                        <input type="number" 
                               step="0.01" 
                               min="0" 
                               class="form-control @error('price') is-invalid @enderror" 
                               id="price" 
                               name="price" 
                               value="{{ old('price', $isEdit ? number_format($product->price, 2) : '') }}" 
                               required 
                               placeholder="0.00">
                        @error('price')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Stock Quantity -->
            <div class="form-group row">
                <label for="stock" class="col-sm-3 col-form-label">Stock *</label>
                <div class="col-sm-9">
                    <input type="number" 
                           min="0" 
                           class="form-control @error('stock') is-invalid @enderror" 
                           id="stock" 
                           name="stock" 
                           value="{{ old('stock', $product->stock ?? '0') }}" 
                           required 
                           placeholder="Enter stock quantity">
                    @error('stock')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                    <small class="form-text text-muted" id="stockStatus">
                        @if($isEdit)
                            Current: {{ $product->stock }} units
                            <span class="badge ml-2 {{ $product->stock > 0 ? 'badge-success' : 'badge-danger' }}">
                                {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                            </span>
                        @endif
                    </small>
                </div>
            </div>

            <!-- Product Type -->
            <div class="form-group row">
                <label for="product_type" class="col-sm-3 col-form-label">Product Type *</label>
                <div class="col-sm-9">
                    <select class="form-control @error('product_type') is-invalid @enderror" 
                            id="product_type" 
                            name="product_type" 
                            required>
                        <option value="ontime" {{ old('product_type', $product->product_type ?? '') == 'ontime' ? 'selected' : '' }}>
                            One-time Purchase
                        </option>
                        <option value="restock" {{ old('product_type', $product->product_type ?? '') == 'restock' ? 'selected' : '' }}>
                            Restockable Product
                        </option>
                    </select>
                    @error('product_type')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                    <small class="form-text text-muted">
                        <strong>One-time:</strong> Product is available until sold out.<br>
                        <strong>Restockable:</strong> Product can be restocked when inventory runs low.
                    </small>
                </div>
            </div>

            <!-- Product Image -->
            <div class="form-group row">
                <label for="image" class="col-sm-3 col-form-label">Product Image</label>
                <div class="col-sm-9">
                    @if($isEdit && $product->image)
                        <div class="mb-3">
                            <div class="current-image-container">
                                <img src="{{ Storage::url($product->image) }}" 
                                     alt="{{ $product->name }}" 
                                     class="img-thumbnail mb-2" 
                                     style="max-height: 150px;">
                            </div>
                            <div class="form-check">
                                <input type="checkbox" 
                                       class="form-check-input" 
                                       id="remove_image" 
                                       name="remove_image" 
                                       value="1">
                                <label class="form-check-label text-danger" for="remove_image">
                                    Remove current image
                                </label>
                            </div>
                        </div>
                    @endif
                    
                    <div class="custom-file">
                        <input type="file" 
                               class="custom-file-input @error('image') is-invalid @enderror" 
                               id="image" 
                               name="image" 
                               accept="image/*">
                        <label class="custom-file-label" for="image">
                            {{ $isEdit ? 'Choose new image' : 'Choose image' }}
                        </label>
                        @error('image')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <small class="form-text text-muted">
                        Max file size: 2MB. Supported formats: JPG, PNG, JPEG, GIF.
                    </small>
                    
                    <!-- Image Preview -->
                    <div class="image-preview mt-2" id="imagePreview">
                        @if(!$isEdit || !$product->image)
                            <div class="text-center text-muted">
                                <i class="fas fa-image fa-3x mb-2"></i>
                                <p>No image selected</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="form-group row">
                <label for="description" class="col-sm-3 col-form-label">Description</label>
                <div class="col-sm-9">
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" 
                              name="description" 
                              rows="4" 
                              placeholder="Enter product description">{{ old('description', $product->description ?? '') }}</textarea>
                    @error('description')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Product Metadata (Edit Mode Only) -->
            @if($isEdit)
            <div class="form-group row">
                <label class="col-sm-3 col-form-label">Product Details</label>
                <div class="col-sm-9">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body p-3">
                                    <h6 class="card-title">Created Info</h6>
                                    <p class="mb-1"><small>Date: {{ $product->created_at->format('M d, Y') }}</small></p>
                                    <p class="mb-1"><small>Time: {{ $product->created_at->format('h:i A') }}</small></p>
                                    <p class="mb-0"><small>By: {{ $product->user->name ?? 'System' }}</small></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body p-3">
                                    <h6 class="card-title">Last Updated</h6>
                                    <p class="mb-1"><small>Date: {{ $product->updated_at->format('M d, Y') }}</small></p>
                                    <p class="mb-1"><small>Time: {{ $product->updated_at->format('h:i A') }}</small></p>
                                    <p class="mb-0"><small>Status: Active</small></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Form Actions -->
            <div class="form-group row">
                <div class="col-sm-9 offset-sm-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> {{ $buttonText }}
                    </button>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                    
                    @if($isEdit)
                    <a href="{{ route('products.show', $product) }}" class="btn btn-info">
                        <i class="fas fa-eye"></i> View Product
                    </a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

@push('styles')
<style>
    .form-group.row {
        margin-bottom: 1.5rem;
        align-items: center;
    }
    
    .col-form-label {
        font-weight: 600;
        color: #495057;
    }
    
    .custom-file-label::after {
        content: "Browse";
    }
    
    .image-preview {
        min-height: 100px;
        border: 2px dashed #dee2e6;
        border-radius: 4px;
        padding: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .image-preview img {
        max-width: 100%;
        max-height: 200px;
        object-fit: contain;
    }
    
    .current-image-container img {
        transition: opacity 0.3s;
    }
    
    #stockStatus .badge {
        font-size: 0.8rem;
        padding: 0.25rem 0.5rem;
    }
    
    .input-group-text {
        background-color: #f8f9fa;
        border-right: 0;
    }
    
    .card.bg-light {
        border: 1px solid #e3e6f0;
    }
    
    .card.bg-light .card-title {
        font-size: 0.9rem;
        color: #6c757d;
        margin-bottom: 0.5rem;
    }
</style>
@endpush

@push('scripts')
<script>
    // File input label update
    document.getElementById('image').addEventListener('change', function(e) {
        const fileName = e.target.files[0]?.name || 'Choose image';
        document.querySelector('.custom-file-label').textContent = fileName;
        
        // Image preview
        const file = e.target.files[0];
        const previewContainer = document.getElementById('imagePreview');
        
        if (file) {
            // Uncheck remove image if checked
            const removeCheckbox = document.getElementById('remove_image');
            if (removeCheckbox?.checked) {
                removeCheckbox.checked = false;
                removeCheckbox.dispatchEvent(new Event('change'));
            }
            
            // Create preview
            const reader = new FileReader();
            reader.onload = function(e) {
                previewContainer.innerHTML = `
                    <img src="${e.target.result}" 
                         class="img-fluid rounded" 
                         alt="Image preview"
                         style="max-height: 200px;">
                `;
            };
            reader.readAsDataURL(file);
        } else {
            // Reset preview
            previewContainer.innerHTML = `
                <div class="text-center text-muted">
                    <i class="fas fa-image fa-3x mb-2"></i>
                    <p>No image selected</p>
                </div>
            `;
        }
    });
    
    // Handle remove image checkbox
    const removeCheckbox = document.getElementById('remove_image');
    if (removeCheckbox) {
        removeCheckbox.addEventListener('change', function(e) {
            const imageInput = document.getElementById('image');
            const currentImage = document.querySelector('.current-image-container img');
            const previewContainer = document.getElementById('imagePreview');
            
            if (this.checked) {
                // Disable new image upload
                imageInput.disabled = true;
                imageInput.value = '';
                document.querySelector('.custom-file-label').textContent = 'Image will be removed';
                
                // Show removal preview
                if (currentImage) {
                    currentImage.style.opacity = '0.3';
                    currentImage.style.filter = 'grayscale(100%)';
                }
                
                // Update preview container
                previewContainer.innerHTML = `
                    <div class="text-center text-danger">
                        <i class="fas fa-trash-alt fa-3x mb-2"></i>
                        <p>Image will be removed</p>
                    </div>
                `;
            } else {
                // Enable image upload
                imageInput.disabled = false;
                document.querySelector('.custom-file-label').textContent = 'Choose new image';
                
                // Restore original image
                if (currentImage) {
                    currentImage.style.opacity = '1';
                    currentImage.style.filter = 'grayscale(0%)';
                }
                
                // Restore original preview
                previewContainer.innerHTML = `
                    <img src="${currentImage?.src || ''}" 
                         class="img-fluid rounded" 
                         alt="Current image"
                         style="max-height: 200px;">
                `;
            }
        });
    }
    
    // Update stock status in real-time
    document.getElementById('stock').addEventListener('input', function(e) {
        const stock = parseInt(e.target.value) || 0;
        const statusElement = document.getElementById('stockStatus');
        
        if (statusElement) {
            let statusText = `Current: ${stock} units `;
            let badgeClass = 'badge-secondary';
            let status = 'Out of Stock';
            
            if (stock > 0) {
                badgeClass = 'badge-success';
                status = 'In Stock';
            }
            
            statusElement.innerHTML = statusText + `<span class="badge ml-2 ${badgeClass}">${status}</span>`;
        }
    });
    
    // Auto-format price input
    document.getElementById('price').addEventListener('blur', function() {
        const value = parseFloat(this.value);
        if (!isNaN(value) && value >= 0) {
            this.value = value.toFixed(2);
        } else if (this.value === '') {
            this.value = '0.00';
        }
    });
    
    // Form validation
    document.getElementById('productForm').addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const price = document.getElementById('price').value;
        const stock = document.getElementById('stock').value;
        const category = document.getElementById('category_id').value;
        const productType = document.getElementById('product_type').value;
        
        // Validate required fields
        let isValid = true;
        let errorMessage = '';
        
        if (!name) {
            isValid = false;
            errorMessage = 'Product name is required';
            document.getElementById('name').focus();
        } else if (!price || parseFloat(price) <= 0) {
            isValid = false;
            errorMessage = 'Please enter a valid price greater than 0';
            document.getElementById('price').focus();
        } else if (stock === '' || parseInt(stock) < 0) {
            isValid = false;
            errorMessage = 'Please enter a valid stock quantity (0 or greater)';
            document.getElementById('stock').focus();
        } else if (!category) {
            isValid = false;
            errorMessage = 'Please select a category';
            document.getElementById('category_id').focus();
        } else if (!productType) {
            isValid = false;
            errorMessage = 'Please select a product type';
            document.getElementById('product_type').focus();
        }
        
        if (!isValid) {
            e.preventDefault();
            alert(errorMessage);
            return false;
        }
        
        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        submitBtn.disabled = true;
        
        return true;
    });
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Trigger stock status update on page load
        const stockInput = document.getElementById('stock');
        if (stockInput) {
            stockInput.dispatchEvent(new Event('input'));
        }
        
        // Initialize image preview for edit mode
        @if($isEdit && $product->image)
            const previewContainer = document.getElementById('imagePreview');
            if (previewContainer) {
                previewContainer.innerHTML = `
                    <img src="{{ Storage::url($product->image) }}" 
                         class="img-fluid rounded" 
                         alt="{{ $product->name }}"
                         style="max-height: 200px;">
                `;
            }
        @endif
    });
</script>
@endpush