@extends('layouts.admin')

@section('title', isset($shipment) ? 'Edit Shipment' : 'Create Shipment')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        {{ isset($shipment) ? 'Edit Shipment: ' . $shipment->order_number : 'Create New Shipment' }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.shipments.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ isset($shipment) ? route('admin.shipments.update', $shipment) : route('admin.shipments.store') }}" 
                          method="POST" 
                          enctype="multipart/form-data"
                          id="shipmentForm">
                        @csrf
                        @if(isset($shipment))
                            @method('PUT')
                        @endif

                        <!-- Basic Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="mb-3 border-bottom pb-2">
                                    <i class="fas fa-info-circle mr-2"></i>Basic Information
                                </h5>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="order_number">Order Number *</label>
                                    <div class="input-group">
                                        <input type="text" 
                                               name="order_number" 
                                               id="order_number"
                                               class="form-control @error('order_number') is-invalid @enderror" 
                                               value="{{ old('order_number', $shipment->order_number ?? '') }}" 
                                               required>
                                        <div class="input-group-append">
                                            <button type="button" 
                                                    class="btn btn-outline-secondary" 
                                                    id="generateOrderNumber"
                                                    title="Generate Order Number">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <small class="form-text text-muted">
                                        Leave empty or click generate button to auto-generate
                                    </small>
                                    @error('order_number')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Shipment Name *</label>
                                    <input type="text" 
                                           name="name" 
                                           id="name" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           value="{{ old('name', $shipment->name ?? '') }}" 
                                           required
                                           placeholder="Enter shipment name">
                                    @error('name')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Customer & Payment Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="mb-3 border-bottom pb-2">
                                    <i class="fas fa-user mr-2"></i>Customer & Payment
                                </h5>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="user_id">Customer *</label>
                                    <select name="user_id" 
                                            id="user_id" 
                                            class="form-control select2 @error('user_id') is-invalid @enderror" 
                                            required>
                                        <option value="">Select Customer</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" 
                                                {{ old('user_id', $shipment->user_id ?? '') == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }} ({{ $user->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="payment_id">Payment (Optional)</label>
                                    <select name="payment_id" 
                                            id="payment_id" 
                                            class="form-control select2 @error('payment_id') is-invalid @enderror">
                                        <option value="">Select Payment</option>
                                        @foreach($payments as $payment)
                                            <option value="{{ $payment->id }}" 
                                                {{ old('payment_id', $shipment->payment_id ?? '') == $payment->id ? 'selected' : '' }}>
                                                {{ $payment->transaction_id }} - ${{ number_format($payment->amount, 2) }} ({{ ucfirst($payment->status) }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('payment_id')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Amount & Status -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="mb-3 border-bottom pb-2">
                                    <i class="fas fa-dollar-sign mr-2"></i>Financial Details
                                </h5>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="amount">Amount ($) *</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">$</span>
                                        </div>
                                        <input type="number" 
                                               name="amount" 
                                               id="amount" 
                                               step="0.01" 
                                               min="0"
                                               class="form-control @error('amount') is-invalid @enderror" 
                                               value="{{ old('amount', $shipment->amount ?? '0.00') }}" 
                                               required>
                                    </div>
                                    @error('amount')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status *</label>
                                    <select name="status" 
                                            id="status" 
                                            class="form-control @error('status') is-invalid @enderror" 
                                            required>
                                        <option value="pending" 
                                            {{ old('status', $shipment->status ?? 'pending') == 'pending' ? 'selected' : '' }}>
                                            Pending
                                        </option>
                                        <option value="processing" 
                                            {{ old('status', $shipment->status ?? '') == 'processing' ? 'selected' : '' }}>
                                            Processing
                                        </option>
                                        <option value="shipped" 
                                            {{ old('status', $shipment->status ?? '') == 'shipped' ? 'selected' : '' }}>
                                            Shipped
                                        </option>
                                        <option value="delivered" 
                                            {{ old('status', $shipment->status ?? '') == 'delivered' ? 'selected' : '' }}>
                                            Delivered
                                        </option>
                                        <option value="cancelled" 
                                            {{ old('status', $shipment->status ?? '') == 'cancelled' ? 'selected' : '' }}>
                                            Cancelled
                                        </option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Shipment Address -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="mb-3 border-bottom pb-2">
                                    <i class="fas fa-map-marker-alt mr-2"></i>Shipment Address
                                </h5>
                            </div>

                            <div class="col-12">
                                <div class="form-group">
                                    <label for="shipment_address">Delivery Address *</label>
                                    <textarea name="shipment_address" 
                                              id="shipment_address" 
                                              rows="4"
                                              class="form-control @error('shipment_address') is-invalid @enderror" 
                                              required
                                              placeholder="Enter complete delivery address">{{ old('shipment_address', $shipment->shipment_address ?? '') }}</textarea>
                                    @error('shipment_address')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Cancellation Reason (Conditional) -->
                        <div class="row mb-4" id="cancellation_reason_group" 
                             style="display: {{ (old('status', $shipment->status ?? '') == 'cancelled') ? 'block' : 'none' }};">
                            <div class="col-12">
                                <h5 class="mb-3 border-bottom pb-2">
                                    <i class="fas fa-times-circle mr-2"></i>Cancellation Details
                                </h5>
                            </div>

                            <div class="col-12">
                                <div class="form-group">
                                    <label for="cancellation_reason">Cancellation Reason 
                                        <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="cancellation_reason" 
                                              id="cancellation_reason" 
                                              rows="3"
                                              class="form-control @error('cancellation_reason') is-invalid @enderror"
                                              {{ (old('status', $shipment->status ?? '') == 'cancelled') ? 'required' : '' }}
                                              placeholder="Please provide reason for cancellation">{{ old('cancellation_reason', $shipment->cancellation_reason ?? '') }}</textarea>
                                    <small class="form-text text-muted">
                                        Required when status is set to "Cancelled"
                                    </small>
                                    @error('cancellation_reason')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Payment Image -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="mb-3 border-bottom pb-2">
                                    <i class="fas fa-file-image mr-2"></i>Payment Proof
                                </h5>
                            </div>

                            <div class="col-12">
                                <!-- Current Image Preview -->
                                @if(isset($shipment) && $shipment->payment_image)
                                    <div class="mb-3">
                                        <label>Current Payment Proof:</label>
                                        <div class="d-flex align-items-start">
                                            <div class="mr-3">
                                                <img src="{{ asset('storage/' . $shipment->payment_image) }}" 
                                                     alt="Payment Proof" 
                                                     class="img-thumbnail"
                                                     style="max-width: 200px; max-height: 200px;">
                                            </div>
                                            <div>
                                                <div class="form-check">
                                                    <input type="checkbox" 
                                                           name="remove_payment_image" 
                                                           id="remove_payment_image" 
                                                           class="form-check-input" 
                                                           value="1">
                                                    <label class="form-check-label text-danger" for="remove_payment_image">
                                                        <i class="fas fa-trash mr-1"></i>Remove current image
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- File Upload -->
                                <div class="form-group">
                                    <label for="payment_image">
                                        {{ isset($shipment) && $shipment->payment_image ? 'Change Payment Proof' : 'Upload Payment Proof' }}
                                    </label>
                                    <div class="custom-file">
                                        <input type="file" 
                                               name="payment_image" 
                                               id="payment_image"
                                               class="custom-file-input @error('payment_image') is-invalid @enderror"
                                               accept="image/jpeg,image/png,image/jpg,image/gif">
                                        <label class="custom-file-label" for="payment_image" id="payment_image_label">
                                            Choose file (JPG, PNG, GIF, max 2MB)
                                        </label>
                                        @error('payment_image')
                                            <span class="invalid-feedback d-block">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <small class="form-text text-muted">
                                        Upload payment proof/screenshot (Optional)
                                    </small>
                                    
                                    <!-- Image Preview -->
                                    <div class="mt-2" id="imagePreview" style="display: none;">
                                        <img id="previewImage" 
                                             src="" 
                                             alt="Image Preview" 
                                             class="img-thumbnail mt-2"
                                             style="max-width: 200px; max-height: 200px;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save mr-1"></i>
                                                {{ isset($shipment) ? 'Update Shipment' : 'Create Shipment' }}
                                            </button>
                                            <button type="reset" class="btn btn-secondary" id="resetForm">
                                                <i class="fas fa-redo mr-1"></i>Reset
                                            </button>
                                        </div>
                                        <div>
                                            @if(isset($shipment))
                                                <a href="{{ route('admin.shipments.show', $shipment) }}" 
                                                   class="btn btn-info">
                                                    <i class="fas fa-eye mr-1"></i>View
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@x.x.x/dist/select2-bootstrap4.min.css">
<style>
.select2-container--bootstrap4 .select2-selection--single {
    height: calc(2.25rem + 2px);
    padding: .375rem .75rem;
}
.select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
    padding: 0;
    line-height: 1.5;
}
.form-group.required label:after {
    content: " *";
    color: #dc3545;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap4',
        placeholder: 'Select an option',
        allowClear: true
    });

    // Generate order number
    $('#generateOrderNumber').click(function() {
        $.ajax({
            url: '{{ route("admin.shipments.generateOrderNumber") }}',
            method: 'GET',
            success: function(response) {
                $('#order_number').val(response.order_number);
                $('#order_number').removeClass('is-invalid');
                $('.order-number-error').remove();
            },
            error: function(xhr) {
                console.error('Error generating order number');
            }
        });
    });

    // Show/hide cancellation reason based on status
    $('#status').change(function() {
        if ($(this).val() === 'cancelled') {
            $('#cancellation_reason_group').slideDown();
            $('#cancellation_reason').prop('required', true);
            $('#cancellation_reason').focus();
        } else {
            $('#cancellation_reason_group').slideUp();
            $('#cancellation_reason').prop('required', false);
            $('#cancellation_reason').val('');
        }
    });

    // File input preview
    $('#payment_image').on('change', function() {
        const file = this.files[0];
        const preview = $('#previewImage');
        const previewContainer = $('#imagePreview');
        
        if (file) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.attr('src', e.target.result);
                previewContainer.show();
            }
            
            reader.readAsDataURL(file);
            
            // Update file label
            $('#payment_image_label').html(file.name);
        } else {
            previewContainer.hide();
            preview.attr('src', '');
            $('#payment_image_label').html('Choose file (JPG, PNG, GIF, max 2MB)');
        }
    });

    // Remove image checkbox handler
    $('#remove_payment_image').change(function() {
        if ($(this).is(':checked')) {
            $('#payment_image_label').html('Choose file (JPG, PNG, GIF, max 2MB)');
            $('#imagePreview').hide();
            $('#payment_image').val('');
        }
    });

    // Reset form button
    $('#resetForm').click(function(e) {
        e.preventDefault();
        
        // Reset all form fields
        $('#shipmentForm')[0].reset();
        
        // Reset Select2
        $('.select2').val('').trigger('change');
        
        // Hide cancellation reason
        $('#cancellation_reason_group').hide();
        $('#cancellation_reason').prop('required', false);
        
        // Reset file input
        $('#payment_image_label').html('Choose file (JPG, PNG, GIF, max 2MB)');
        $('#imagePreview').hide();
        $('#previewImage').attr('src', '');
        
        // Uncheck remove image checkbox
        $('#remove_payment_image').prop('checked', false);
        
        // Reset validation classes
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        
        // Set default status
        $('#status').val('pending');
    });

    // Form submission validation
    $('#shipmentForm').submit(function(e) {
        // Remove any existing validation messages
        $('.invalid-feedback').remove();
        $('.is-invalid').removeClass('is-invalid');

        let isValid = true;

        // Check required fields
        $('input[required], select[required], textarea[required]').each(function() {
            const $field = $(this);
            const value = $.trim($field.val());
            
            if (value === '' || value === null) {
                isValid = false;
                $field.addClass('is-invalid');
                
                // Get field label
                const fieldName = $field.attr('name');
                const label = $('label[for="' + fieldName + '"]').text().replace(' *', '');
                
                // Add error message
                $field.after('<span class="invalid-feedback d-block">The ' + label + ' field is required.</span>');
            }
        });

        // Special validation for cancellation reason
        if ($('#status').val() === 'cancelled') {
            const reason = $.trim($('#cancellation_reason').val());
            if (reason === '') {
                isValid = false;
                $('#cancellation_reason').addClass('is-invalid');
                $('#cancellation_reason').after('<span class="invalid-feedback d-block">The cancellation reason field is required when status is cancelled.</span>');
            }
        }

        if (!isValid) {
            e.preventDefault();
            // Scroll to first error
            $('html, body').animate({
                scrollTop: $('.is-invalid').first().offset().top - 100
            }, 500);
        }
    });

    // Auto-generate order number if field is empty on focus out
    $('#order_number').blur(function() {
        if ($(this).val() === '') {
            $('#generateOrderNumber').click();
        }
    });
});
</script>
@endpush