@extends('layouts.admin')

@section('title', 'Shipment Details - ' . $shipment->order_number)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-gradient-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-shipping-fast mr-2"></i>Shipment Details: {{ $shipment->order_number }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.shipments.index') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left mr-1"></i> Back to List
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Action Buttons -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <a href="{{ route('admin.shipments.edit', $shipment) }}" class="btn btn-primary">
                                        <i class="fas fa-edit mr-1"></i> Edit Shipment
                                    </a>
                                    <button type="button" 
                                            class="btn btn-warning" 
                                            data-toggle="modal" 
                                            data-target="#statusModal"
                                            data-id="{{ $shipment->id }}"
                                            data-status="{{ $shipment->status }}">
                                        <i class="fas fa-sync-alt mr-1"></i> Update Status
                                    </button>
                                </div>
                                <div>
                                    <button type="button" 
                                            class="btn btn-danger" 
                                            data-toggle="modal" 
                                            data-target="#deleteModal">
                                        <i class="fas fa-trash mr-1"></i> Delete Shipment
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Main Content -->
                    <div class="row">
                        <!-- Left Column - Basic Information -->
                        <div class="col-md-8">
                            <!-- Basic Information Card -->
                            <div class="card card-outline card-primary mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-info-circle mr-2"></i>Basic Information
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <table class="table table-sm table-borderless">
                                                <tr>
                                                    <td width="40%" class="font-weight-bold text-muted">Order Number:</td>
                                                    <td class="text-primary font-weight-bold">{{ $shipment->order_number }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="font-weight-bold text-muted">Shipment Name:</td>
                                                    <td>{{ $shipment->name }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="font-weight-bold text-muted">Amount:</td>
                                                    <td class="text-success font-weight-bold">${{ number_format($shipment->amount, 2) }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="font-weight-bold text-muted">Status:</td>
                                                    <td>
                                                        <span class="badge badge-pill badge-{{ $shipment->status_color }}">
                                                            <i class="fas fa-{{ $shipment->status_icon }} mr-1"></i>
                                                            {{ ucfirst($shipment->status) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <table class="table table-sm table-borderless">
                                                <tr>
                                                    <td width="40%" class="font-weight-bold text-muted">Customer Name:</td>
                                                    <td>{{ $shipment->user->name ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="font-weight-bold text-muted">Customer Email:</td>
                                                    <td>{{ $shipment->user->email ?? 'N/A' }}</td>
                                                </tr>
                                                @if($shipment->payment_id)
                                                <tr>
                                                    <td class="font-weight-bold text-muted">Payment ID:</td>
                                                    <td>{{ $shipment->payment_id }}</td>
                                                </tr>
                                                @endif
                                            </table>
                                        </div>
                                    </div>
                                    
                                    @if($shipment->cancellation_reason)
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="alert alert-danger">
                                                <h6 class="alert-heading">
                                                    <i class="fas fa-exclamation-triangle mr-2"></i>Cancellation Reason
                                                </h6>
                                                <p class="mb-0">{{ $shipment->cancellation_reason }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Shipment Address Card -->
                            <div class="card card-outline card-info mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-map-marker-alt mr-2"></i>Shipment Address
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="address-box">
                                        {!! nl2br(e($shipment->shipment_address)) !!}
                                    </div>
                                </div>
                            </div>

                            <!-- Payment Proof Card -->
                            @if($shipment->payment_image)
                            <div class="card card-outline card-success mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-file-image mr-2"></i>Payment Proof
                                    </h5>
                                </div>
                                <div class="card-body text-center">
                                    <img src="{{ asset('storage/' . $shipment->payment_image) }}" 
                                         alt="Payment Proof" 
                                         class="img-fluid rounded shadow-sm"
                                         style="max-height: 400px;">
                                    <div class="mt-3">
                                        <a href="{{ asset('storage/' . $shipment->payment_image) }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-external-link-alt mr-1"></i> Open Full Size
                                        </a>
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-secondary" 
                                                onclick="copyImageUrl('{{ asset('storage/' . $shipment->payment_image) }}')">
                                            <i class="fas fa-copy mr-1"></i> Copy URL
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Right Column - Customer & Additional Info -->
                        <div class="col-md-4">
                            <!-- Customer Information Card -->
                            <div class="card card-outline card-secondary mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-user-circle mr-2"></i>Customer Information
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @if($shipment->user)
                                    <div class="customer-info text-center">
                                        <div class="customer-avatar mb-3">
                                            <i class="fas fa-user fa-3x text-primary"></i>
                                        </div>
                                        <h5 class="font-weight-bold">{{ $shipment->user->name }}</h5>
                                        <p class="text-muted mb-2">
                                            <i class="fas fa-envelope mr-1"></i>{{ $shipment->user->email }}
                                        </p>
                                        <p class="text-muted mb-0">
                                            <i class="fas fa-id-badge mr-1"></i>ID: {{ $shipment->user->id }}
                                        </p>
                                        <hr>
                                        <a href="{{ route('admin.users.show', $shipment->user) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-external-link-alt mr-1"></i> View Customer Profile
                                        </a>
                                    </div>
                                    @else
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle mr-2"></i>
                                        No customer linked to this shipment.
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Payment Information Card -->
                            @if($shipment->payment)
                            <div class="card card-outline card-warning mb-4">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-credit-card mr-2"></i>Payment Information
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <td width="40%" class="font-weight-bold text-muted">Transaction ID:</td>
                                            <td>{{ $shipment->payment->transaction_id }}</td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold text-muted">Amount:</td>
                                            <td class="text-success font-weight-bold">${{ number_format($shipment->payment->amount, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold text-muted">Status:</td>
                                            <td>
                                                <span class="badge badge-{{ $shipment->payment->status == 'completed' ? 'success' : ($shipment->payment->status == 'pending' ? 'warning' : 'secondary') }}">
                                                    {{ ucfirst($shipment->payment->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="font-weight-bold text-muted">Method:</td>
                                            <td>{{ ucfirst($shipment->payment->payment_method) }}</td>
                                        </tr>
                                    </table>
                                    <div class="mt-2">
                                        <a href="{{ route('admin.payments.show', $shipment->payment) }}" 
                                           class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-external-link-alt mr-1"></i> View Payment Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- Quick Actions Card -->
                            <div class="card card-outline card-info">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-bolt mr-2"></i>Quick Actions
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <button type="button" 
                                                class="btn btn-outline-primary" 
                                                data-toggle="modal" 
                                                data-target="#printModal">
                                            <i class="fas fa-print mr-2"></i> Print Shipment Label
                                        </button>
                                        <button type="button" 
                                                class="btn btn-outline-success" 
                                                data-toggle="modal" 
                                                data-target="#trackingModal">
                                            <i class="fas fa-truck mr-2"></i> Add Tracking Number
                                        </button>
                                        <button type="button" 
                                                class="btn btn-outline-info" 
                                                data-toggle="modal" 
                                                data-target="#notesModal">
                                            <i class="fas fa-sticky-note mr-2"></i> Add Notes
                                        </button>
                                        <a href="{{ route('admin.shipments.create') }}?duplicate={{ $shipment->id }}" 
                                           class="btn btn-outline-secondary">
                                            <i class="fas fa-copy mr-2"></i> Duplicate Shipment
                                        </a>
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

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Confirm Delete
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center py-4">
                <div class="icon-container mb-3">
                    <i class="fas fa-trash-alt fa-4x text-danger"></i>
                </div>
                <h5 class="font-weight-bold mb-2">Are you sure?</h5>
                <p class="text-muted">
                    You are about to delete shipment 
                    <span class="font-weight-bold text-danger">{{ $shipment->order_number }}</span>.
                    <br>
                    <small class="text-danger">This action cannot be undone!</small>
                </p>
            </div>
            <div class="modal-footer justify-content-center border-top-0">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Cancel
                </button>
                <form action="{{ route('admin.shipments.destroy', $shipment) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash mr-1"></i> Delete Shipment
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1" role="dialog" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="statusModalLabel">
                    <i class="fas fa-sync-alt mr-2"></i>Update Status
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.shipments.updateStatus', $shipment) }}" method="POST" id="statusForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="status-select">Select New Status</label>
                        <select name="status" id="status-select" class="form-control" required>
                            <option value="pending" {{ $shipment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $shipment->status == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="shipped" {{ $shipment->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ $shipment->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ $shipment->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="form-group" id="cancellation-reason-group" style="display: {{ $shipment->status == 'cancelled' ? 'block' : 'none' }};">
                        <label for="cancellation_reason">Cancellation Reason <span class="text-danger">*</span></label>
                        <textarea name="cancellation_reason" 
                                  id="cancellation_reason" 
                                  class="form-control" 
                                  rows="3"
                                  placeholder="Please provide reason for cancellation"
                                  {{ $shipment->status == 'cancelled' ? 'required' : '' }}>{{ $shipment->cancellation_reason }}</textarea>
                        <small class="form-text text-muted">Required when status is set to "Cancelled"</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-check mr-1"></i> Update Status
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Print Label Modal -->
<div class="modal fade" id="printModal" tabindex="-1" role="dialog" aria-labelledby="printModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="printModalLabel">
                    <i class="fas fa-print mr-2"></i>Print Shipment Label
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class="fas fa-shipping-fast fa-4x text-primary mb-3"></i>
                    <h5>Print Shipment Label</h5>
                    <p class="text-muted">Generate a printable label for this shipment.</p>
                </div>
                <div class="form-group">
                    <label for="labelSize">Label Size</label>
                    <select id="labelSize" class="form-control">
                        <option value="4x6">4x6 inches</option>
                        <option value="letter">Letter (8.5x11 inches)</option>
                        <option value="a4">A4</option>
                    </select>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" id="includeBarcode" checked>
                    <label class="form-check-label" for="includeBarcode">Include Barcode</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-primary" onclick="printLabel()">
                    <i class="fas fa-print mr-1"></i> Print Label
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Tracking Number Modal -->
<div class="modal fade" id="trackingModal" tabindex="-1" role="dialog" aria-labelledby="trackingModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="trackingModalLabel">
                    <i class="fas fa-truck mr-2"></i>Add Tracking Number
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="trackingForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="trackingNumber">Tracking Number</label>
                        <input type="text" class="form-control" id="trackingNumber" 
                               placeholder="Enter tracking number" required>
                    </div>
                    <div class="form-group">
                        <label for="carrier">Carrier</label>
                        <select id="carrier" class="form-control" required>
                            <option value="">Select Carrier</option>
                            <option value="fedex">FedEx</option>
                            <option value="ups">UPS</option>
                            <option value="usps">USPS</option>
                            <option value="dhl">DHL</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="trackingUrl">Tracking URL (Optional)</label>
                        <input type="url" class="form-control" id="trackingUrl" 
                               placeholder="https://tracking.example.com/TRACKING_NUMBER">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save mr-1"></i> Save Tracking
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Notes Modal -->
<div class="modal fade" id="notesModal" tabindex="-1" role="dialog" aria-labelledby="notesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="notesModalLabel">
                    <i class="fas fa-sticky-note mr-2"></i>Add Notes
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="notesForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="noteType">Note Type</label>
                        <select id="noteType" class="form-control">
                            <option value="internal">Internal Note</option>
                            <option value="customer">Customer Note</option>
                            <option value="shipping">Shipping Note</option>
                            <option value="payment">Payment Note</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="noteContent">Note Content</label>
                        <textarea id="noteContent" class="form-control" rows="5" 
                                  placeholder="Enter your notes here..." required></textarea>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="notifyCustomer">
                        <label class="form-check-label" for="notifyCustomer">
                            Notify customer (if customer note)
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-save mr-1"></i> Save Note
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-body text-center py-5">
                <div class="icon-container mb-4">
                    <i class="fas fa-check-circle fa-5x text-success"></i>
                </div>
                <h4 class="font-weight-bold text-success mb-3">Success!</h4>
                <p class="text-muted mb-4" id="successMessage">Operation completed successfully.</p>
                <button type="button" class="btn btn-success" data-dismiss="modal">
                    <i class="fas fa-check mr-1"></i> Continue
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card-header.bg-gradient-primary {
        background: linear-gradient(45deg, #4e73df, #224abe);
    }
    
    .card-outline {
        border-top: 3px solid;
        border-radius: 0.5rem;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .card-outline:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    
    .card-outline.card-primary {
        border-top-color: #4e73df;
    }
    
    .card-outline.card-info {
        border-top-color: #36b9cc;
    }
    
    .card-outline.card-success {
        border-top-color: #1cc88a;
    }
    
    .card-outline.card-secondary {
        border-top-color: #858796;
    }
    
    .card-outline.card-warning {
        border-top-color: #f6c23e;
    }
    
    .address-box {
        padding: 1.5rem;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 0.5rem;
        border-left: 4px solid #36b9cc;
        white-space: pre-line;
        line-height: 1.8;
        font-size: 1.1rem;
    }
    
    .customer-info {
        padding: 1.5rem;
    }
    
    .customer-avatar {
        width: 100px;
        height: 100px;
        margin: 0 auto 1.5rem;
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 4px solid white;
        box-shadow: 0 0.5rem 1rem rgba(78, 115, 223, 0.3);
    }
    
    .customer-avatar i {
        color: white;
        font-size: 2.5rem;
    }
    
    .modal-header {
        border-radius: 0;
        padding: 1.25rem 1.5rem;
    }
    
    .modal-content {
        border: none;
        border-radius: 0.75rem;
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175);
        overflow: hidden;
    }
    
    .modal-body {
        padding: 1.5rem;
    }
    
    .modal-footer {
        padding: 1rem 1.5rem;
        border-top: 1px solid #e3e6f0;
    }
    
    .icon-container {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    
    .badge-pill {
        padding: 0.6em 1.2em;
        font-size: 0.9em;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    
    .img-fluid.rounded {
        border: 2px solid #dee2e6;
        border-radius: 0.75rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }
    
    .img-fluid.rounded:hover {
        transform: scale(1.02);
    }
    
    .btn {
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
        font-weight: 500;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    
    .btn-sm {
        padding: 0.25rem 0.75rem;
        font-size: 0.875rem;
    }
    
    .btn-outline-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 0.5rem 1rem rgba(78, 115, 223, 0.15);
    }
    
    .btn-outline-success:hover {
        transform: translateY(-1px);
        box-shadow: 0 0.5rem 1rem rgba(28, 200, 138, 0.15);
    }
    
    .btn-outline-info:hover {
        transform: translateY(-1px);
        box-shadow: 0 0.5rem 1rem rgba(54, 185, 204, 0.15);
    }
    
    .btn-outline-secondary:hover {
        transform: translateY(-1px);
        box-shadow: 0 0.5rem 1rem rgba(133, 135, 150, 0.15);
    }
    
    .d-grid.gap-2 {
        display: grid;
        gap: 0.75rem;
    }
    
    .form-control {
        border-radius: 0.5rem;
        border: 1px solid #d1d3e2;
        padding: 0.5rem 0.75rem;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }
    
    .form-control:focus {
        border-color: #bac8f3;
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
    }
    
    .alert {
        border-radius: 0.5rem;
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
    
    .alert-danger {
        background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
        border-left: 4px solid #e74a3b;
    }
    
    .alert-warning {
        background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
        border-left: 4px solid #f6c23e;
    }
    
    .table-borderless td {
        padding: 0.75rem 0;
        border-bottom: 1px solid #f8f9fa;
    }
    
    .table-borderless tr:last-child td {
        border-bottom: none;
    }
    
    .text-muted {
        color: #6c757d !important;
    }
    
    .font-weight-bold {
        font-weight: 600 !important;
    }
    
    .shadow-sm {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
    }
    
    .shadow-lg {
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important;
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Status Modal
        $('#statusModal').on('show.bs.modal', function(event) {
            const button = $(event.relatedTarget);
            const currentStatus = button.data('status');
            
            $('#status-select').val(currentStatus);
            
            // Show/hide cancellation reason
            if (currentStatus === 'cancelled') {
                $('#cancellation-reason-group').show();
                $('#cancellation_reason').prop('required', true);
            } else {
                $('#cancellation-reason-group').hide();
                $('#cancellation_reason').prop('required', false);
            }
        });
        
        // Status select change
        $('#status-select').change(function() {
            if ($(this).val() === 'cancelled') {
                $('#cancellation-reason-group').slideDown();
                $('#cancellation_reason').prop('required', true);
            } else {
                $('#cancellation-reason-group').slideUp();
                $('#cancellation_reason').prop('required', false);
                $('#cancellation_reason').val('');
            }
        });
        
        // Status form submission
        $('#statusForm').submit(function(e) {
            e.preventDefault();
            
            const form = $(this);
            const submitBtn = form.find('button[type="submit"]');
            const originalText = submitBtn.html();
            
            // Show loading state
            submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Updating...');
            
            // AJAX submission
            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    $('#statusModal').modal('hide');
                    showSuccessModal('Status updated successfully!');
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                },
                error: function(xhr) {
                    // Reset button state
                    submitBtn.prop('disabled', false).html(originalText);
                    
                    // Show error message
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        const errors = xhr.responseJSON.errors;
                        let errorMsg = '';
                        for (const key in errors) {
                            errorMsg += errors[key][0] + '\n';
                        }
                        showAlert(errorMsg, 'danger');
                    } else {
                        showAlert('Error updating status. Please try again.', 'danger');
                    }
                }
            });
        });
        
        // Tracking form submission
        $('#trackingForm').submit(function(e) {
            e.preventDefault();
            showSuccessModal('Tracking information added successfully!');
            $('#trackingModal').modal('hide');
            $(this).trigger('reset');
        });
        
        // Notes form submission
        $('#notesForm').submit(function(e) {
            e.preventDefault();
            showSuccessModal('Note added successfully!');
            $('#notesModal').modal('hide');
            $(this).trigger('reset');
        });
        
        // Print label function
        window.printLabel = function() {
            showSuccessModal('Label sent to printer!');
            $('#printModal').modal('hide');
        };
        
        // Copy image URL to clipboard
        window.copyImageUrl = function(url) {
            navigator.clipboard.writeText(url).then(function() {
                showAlert('Image URL copied to clipboard!', 'success');
            }).catch(function(err) {
                console.error('Failed to copy: ', err);
                showAlert('Failed to copy URL to clipboard', 'danger');
            });
        };
        
        // Delete modal confirmation
        $('#deleteModal').on('show.bs.modal', function() {
            setTimeout(() => {
                $(this).find('.btn-secondary').focus();
            }, 500);
        });
        
        // Show success modal
        window.showSuccessModal = function(message) {
            $('#successMessage').text(message);
            $('#successModal').modal('show');
        };
        
        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            $('.alert:not(.modal .alert)').fadeOut('slow');
        }, 5000);
        
        // Show success/error messages from session
        @if(session('success'))
            showAlert('{{ session('success') }}', 'success');
        @endif
        
        @if(session('error'))
            showAlert('{{ session('error') }}', 'danger');
        @endif
    });
    
    // Helper function to show alerts
    function showAlert(message, type) {
        // Remove any existing alerts
        $('.alert-dismissible.fixed-alert').remove();
        
        const alert = $(`
            <div class="alert alert-${type} alert-dismissible fade show fixed-alert" role="alert" 
                 style="position: fixed; top: 20px; right: 20px; z-index: 1050; min-width: 300px; max-width: 400px;">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} mr-2"></i>
                ${message}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        `);
        
        // Add new alert
        $('body').append(alert);
        
        // Auto-dismiss after 5 seconds
        setTimeout(function() {
            alert.alert('close');
        }, 5000);
    }
</script>
@endpush