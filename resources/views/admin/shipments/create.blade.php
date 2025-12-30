@extends('layouts.admin')

@section('title', 'Create Shipment')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Create New Shipment</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.shipments.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.shipments.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="user_id">Customer *</label>
                                    <select name="user_id" id="user_id" class="form-control select2 @error('user_id') is-invalid @enderror" required>
                                        <option value="">Select Customer</option>
                                        @foreach($users as $user)
                                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }} ({{ $user->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('user_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="payment_id">Payment</label>
                                    <select name="payment_id" id="payment_id" class="form-control select2 @error('payment_id') is-invalid @enderror">
                                        <option value="">Select Payment (Optional)</option>
                                        @foreach($payments as $payment)
                                            <option value="{{ $payment->id }}" {{ old('payment_id') == $payment->id ? 'selected' : '' }}>
                                                {{ $payment->transaction_id }} ({{ ucfirst($payment->status) }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('payment_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Shipment Name *</label>
                                    <input type="text" name="name" id="name" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           value="{{ old('name') }}" required>
                                    @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="amount">Amount ($) *</label>
                                    <input type="number" name="amount" id="amount" step="0.01" min="0"
                                           class="form-control @error('amount') is-invalid @enderror" 
                                           value="{{ old('amount') }}" required>
                                    @error('amount')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="shipment_address">Shipment Address *</label>
                            <textarea name="shipment_address" id="shipment_address" rows="3"
                                      class="form-control @error('shipment_address') is-invalid @enderror" 
                                      required>{{ old('shipment_address') }}</textarea>
                            @error('shipment_address')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="order_number">Order Number *</label>
                                    <input type="text" name="order_number" id="order_number"
                                           class="form-control @error('order_number') is-invalid @enderror" 
                                           value="{{ old('order_number') }}" required>
                                    <small class="form-text text-muted">
                                        Leave empty to auto-generate a unique order number.
                                    </small>
                                    @error('order_number')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status *</label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="processing" {{ old('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                                        <option value="shipped" {{ old('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                        <option value="delivered" {{ old('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                        <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group" id="cancellation_reason_group" style="display: none;">
                            <label for="cancellation_reason">Cancellation Reason *</label>
                            <textarea name="cancellation_reason" id="cancellation_reason" rows="2"
                                      class="form-control @error('cancellation_reason') is-invalid @enderror">{{ old('cancellation_reason') }}</textarea>
                            @error('cancellation_reason')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="payment_image">Payment Image</label>
                            <div class="custom-file">
                                <input type="file" name="payment_image" id="payment_image"
                                       class="custom-file-input @error('payment_image') is-invalid @enderror">
                                <label class="custom-file-label" for="payment_image">Choose file</label>
                                @error('payment_image')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                            <small class="form-text text-muted">
                                Upload payment proof (JPG, PNG, GIF, max 2MB)
                            </small>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Create Shipment
                            </button>
                            <button type="reset" class="btn btn-secondary">
                                <i class="fas fa-redo"></i> Reset
                            </button>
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
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap4'
    });

    // Show/hide cancellation reason based on status
    $('#status').change(function() {
        if ($(this).val() === 'cancelled') {
            $('#cancellation_reason_group').show();
            $('#cancellation_reason').prop('required', true);
        } else {
            $('#cancellation_reason_group').hide();
            $('#cancellation_reason').prop('required', false);
        }
    });

    // Trigger change on page load
    $('#status').trigger('change');

    // Update custom file label
    $('#payment_image').on('change', function() {
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName || 'Choose file');
    });
});
</script>
@endpush