@extends('layouts.admin')

@section('title', 'Edit Shipment')
@section('page-title', 'Edit Shipment')

@section('content')
<div style="
    max-width: 100%;
    border-radius: 12px;
    padding: 1.5rem 1.75rem;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    min-height: 100vh;
    overflow-y: auto;
">

    {{-- Breadcrumb Navigation --}}
    <div style="margin-bottom: 1.5rem;">
        <div style="display: flex; align-items: center; gap: 0.375rem; font-size: 0.75rem; color: #64748b;">
            <a href="{{ route('admin.dashboard') }}" style="color: #3b82f6; text-decoration: none; display: flex; align-items: center; gap: 0.25rem;">
                <i class="fas fa-home" style="font-size: 0.625rem;"></i>
                Dashboard
            </a>
            <span style="color: #cbd5e1;">/</span>
            <a href="{{ route('admin.shipments.index') }}" style="color: #3b82f6; text-decoration: none;">
                Shipments
            </a>
            <span style="color: #cbd5e1;">/</span>
            <span style="color: #475569; font-weight: 500;">Edit Shipment</span>
        </div>
    </div>

    {{-- Main Card Container --}}
    <div style="
        max-width: 100%;
        margin: 0 auto;
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
    ">
        {{-- Header with Gradient --}}
        <div style="
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1.5rem 1.75rem;
            color: white;
            position: relative;
            overflow: hidden;
        ">
            <div style="position: absolute; top: -40px; right: -40px; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.1); border-radius: 50%;"></div>
            <div style="position: absolute; bottom: -20px; left: -20px; width: 120px; height: 120px; background: rgba(255, 255, 255, 0.05); border-radius: 50%;"></div>

            <div style="display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 2;">
                <div>
                    <h1 style="font-size: 1.5rem; font-weight: 700; margin: 0 0 0.5rem 0; letter-spacing: -0.01em;">
                        Edit Shipment
                    </h1>
                    <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <div style="
                                background: rgba(255, 255, 255, 0.2);
                                padding: 0.2rem 0.625rem;
                                border-radius: 16px;
                                font-size: 0.6875rem;
                                font-weight: 500;
                                backdrop-filter: blur(10px);
                            ">
                                <i class="fas fa-hashtag" style="margin-right: 0.25rem; font-size: 0.625rem;"></i>
                                {{ $shipment->order_number }}
                            </div>
                            <div style="
                                background: rgba(255, 255, 255, 0.2);
                                padding: 0.2rem 0.625rem;
                                border-radius: 16px;
                                font-size: 0.6875rem;
                                font-weight: 500;
                                backdrop-filter: blur(10px);
                            ">
                                <i class="fas fa-calendar" style="margin-right: 0.25rem; font-size: 0.625rem;"></i>
                                {{ $shipment->created_at->format('M d, Y') }}
                            </div>
                        </div>
                    </div>
                </div>
                <a href="{{ route('admin.shipments.index') }}" style="
                    background: rgba(255, 255, 255, 0.2);
                    color: white;
                    padding: 0.5rem 1rem;
                    border-radius: 8px;
                    font-size: 0.8125rem;
                    font-weight: 500;
                    text-decoration: none;
                    display: flex;
                    align-items: center;
                    gap: 0.375rem;
                    transition: all 0.2s ease;
                    backdrop-filter: blur(10px);
                    border: 1px solid rgba(255, 255, 255, 0.1);
                "
                onmouseover="this.style.background='rgba(255, 255, 255, 0.3)'; this.style.transform='translateY(-1px)'"
                onmouseout="this.style.background='rgba(255, 255, 255, 0.2)'; this.style.transform='translateY(0)'">
                    <i class="fas fa-arrow-left" style="font-size: 0.6875rem;"></i>
                    Back to List
                </a>
            </div>
        </div>

        {{-- Form Container --}}
        <form action="{{ route('admin.shipments.update', $shipment) }}" method="POST" enctype="multipart/form-data" style="padding: 1.5rem;">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; margin-bottom: 1.5rem;">

                {{-- Customer Section --}}
                <div style="grid-column: span 2;">
                    <div style="
                        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
                        border-radius: 10px;
                        padding: 1rem;
                        border: 1px solid #e2e8f0;
                    ">
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
                            <div style="
                                width: 2rem;
                                height: 2rem;
                                background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
                                border-radius: 8px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                color: white;
                                font-size: 0.875rem;
                            ">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <h3 style="font-size: 0.875rem; font-weight: 600; color: #1e293b; margin: 0;">Customer Information</h3>
                                <p style="font-size: 0.6875rem; color: #64748b; margin: 0.25rem 0 0 0;">Select the customer for this shipment</p>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.75rem;">
                            <div>
                                <label for="user_id" style="display: block; font-size: 0.75rem; font-weight: 500; color: #475569; margin-bottom: 0.375rem;">
                                    Customer *
                                </label>
                                <select name="user_id" id="user_id" required
                                    style="
                                        width: 100%;
                                        padding: 0.625rem 0.875rem;
                                        border: 1px solid #e2e8f0;
                                        border-radius: 8px;
                                        font-size: 0.8125rem;
                                        background: white;
                                        color: #334155;
                                        cursor: pointer;
                                        transition: all 0.2s ease;
                                        appearance: none;
                                        background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="%2394a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>');
                                        background-repeat: no-repeat;
                                        background-position: right 0.75rem center;
                                        background-size: 0.875rem;
                                    "
                                    onfocus="this.style.borderColor='#8b5cf6'; this.style.boxShadow='0 0 0 2px rgba(139, 92, 246, 0.1)'; this.style.background='white'"
                                    onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                                    <option value="">Select Customer</option>
                                    @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id', $shipment->user_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} • {{ $user->email }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                <div style="display: flex; align-items: center; gap: 0.375rem; margin-top: 0.375rem; font-size: 0.6875rem; color: #dc2626;">
                                    <i class="fas fa-exclamation-circle" style="font-size: 0.6875rem;"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div>
                                <label for="payment_id" style="display: block; font-size: 0.75rem; font-weight: 500; color: #475569; margin-bottom: 0.375rem;">
                                    Payment Reference
                                </label>
                                <select name="payment_id" id="payment_id"
                                    style="
                                        width: 100%;
                                        padding: 0.625rem 0.875rem;
                                        border: 1px solid #e2e8f0;
                                        border-radius: 8px;
                                        font-size: 0.8125rem;
                                        background: white;
                                        color: #334155;
                                        cursor: pointer;
                                        transition: all 0.2s ease;
                                        appearance: none;
                                        background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="%2394a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>');
                                        background-repeat: no-repeat;
                                        background-position: right 0.75rem center;
                                        background-size: 0.875rem;
                                    "
                                    onfocus="this.style.borderColor='#8b5cf6'; this.style.boxShadow='0 0 0 2px rgba(139, 92, 246, 0.1)'; this.style.background='white'"
                                    onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                                    <option value="">Select Payment (Optional)</option>
                                    @foreach($payments as $payment)
                                    <option value="{{ $payment->id }}" {{ old('payment_id', $shipment->payment_id) == $payment->id ? 'selected' : '' }}>
                                        {{ $payment->transaction_id }} • {{ ucfirst($payment->status) }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('payment_id')
                                <div style="display: flex; align-items: center; gap: 0.375rem; margin-top: 0.375rem; font-size: 0.6875rem; color: #dc2626;">
                                    <i class="fas fa-exclamation-circle" style="font-size: 0.6875rem;"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Shipment Details --}}
                <div style="grid-column: span 2;">
                    <div style="
                        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
                        border-radius: 10px;
                        padding: 1rem;
                        border: 1px solid #e2e8f0;
                    ">
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
                            <div style="
                                width: 2rem;
                                height: 2rem;
                                background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
                                border-radius: 8px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                color: white;
                                font-size: 0.875rem;
                            ">
                                <i class="fas fa-box"></i>
                            </div>
                            <div>
                                <h3 style="font-size: 0.875rem; font-weight: 600; color: #1e293b; margin: 0;">Shipment Details</h3>
                                <p style="font-size: 0.6875rem; color: #64748b; margin: 0.25rem 0 0 0;">Basic shipment information</p>
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.75rem; margin-bottom: 0.75rem;">
                            <div>
                                <label for="name" style="display: block; font-size: 0.75rem; font-weight: 500; color: #475569; margin-bottom: 0.375rem;">
                                    Shipment Name *
                                </label>
                                <input type="text" name="name" id="name" required
                                    value="{{ old('name', $shipment->name) }}"
                                    style="
                                        width: 100%;
                                        padding: 0.625rem 0.875rem;
                                        border: 1px solid #e2e8f0;
                                        border-radius: 8px;
                                        font-size: 0.8125rem;
                                        background: white;
                                        color: #334155;
                                        transition: all 0.2s ease;
                                    "
                                    onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 2px rgba(59, 130, 246, 0.1)'; this.style.background='white'"
                                    onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                                @error('name')
                                <div style="display: flex; align-items: center; gap: 0.375rem; margin-top: 0.375rem; font-size: 0.6875rem; color: #dc2626;">
                                    <i class="fas fa-exclamation-circle" style="font-size: 0.6875rem;"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div>
                                <label for="amount" style="display: block; font-size: 0.75rem; font-weight: 500; color: #475569; margin-bottom: 0.375rem;">
                                    Amount ($) *
                                </label>
                                <div style="position: relative;">
                                    <span style="position: absolute; left: 0.75rem; top: 50%; transform: translateY(-50%); color: #64748b; font-weight: 600; font-size: 0.8125rem;">$</span>
                                    <input type="number" name="amount" id="amount" step="0.01" min="0" required
                                        value="{{ old('amount', $shipment->amount) }}"
                                        style="
                                            width: 100%;
                                            padding: 0.625rem 0.875rem 0.625rem 2rem;
                                            border: 1px solid #e2e8f0;
                                            border-radius: 8px;
                                            font-size: 0.8125rem;
                                            background: white;
                                            color: #334155;
                                            transition: all 0.2s ease;
                                        "
                                        onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 2px rgba(59, 130, 246, 0.1)'; this.style.background='white'"
                                        onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                                </div>
                                @error('amount')
                                <div style="display: flex; align-items: center; gap: 0.375rem; margin-top: 0.375rem; font-size: 0.6875rem; color: #dc2626;">
                                    <i class="fas fa-exclamation-circle" style="font-size: 0.6875rem;"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div style="margin-bottom: 0.75rem;">
                            <label for="shipment_address" style="display: block; font-size: 0.75rem; font-weight: 500; color: #475569; margin-bottom: 0.375rem;">
                                Shipment Address *
                            </label>
                            <textarea name="shipment_address" id="shipment_address" rows="2" required
                                style="
                                    width: 100%;
                                    padding: 0.625rem 0.875rem;
                                    border: 1px solid #e2e8f0;
                                    border-radius: 8px;
                                    font-size: 0.8125rem;
                                    background: white;
                                    color: #334155;
                                    resize: vertical;
                                    min-height: 80px;
                                    transition: all 0.2s ease;
                                "
                                onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 2px rgba(59, 130, 246, 0.1)'; this.style.background='white'"
                                onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">{{ old('shipment_address', $shipment->shipment_address) }}</textarea>
                            @error('shipment_address')
                            <div style="display: flex; align-items: center; gap: 0.375rem; margin-top: 0.375rem; font-size: 0.6875rem; color: #dc2626;">
                                <i class="fas fa-exclamation-circle" style="font-size: 0.6875rem;"></i>
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Order & Status --}}
                <div>
                    <div style="
                        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
                        border-radius: 10px;
                        padding: 1rem;
                        border: 1px solid #e2e8f0;
                        height: 100%;
                    ">
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
                            <div style="
                                width: 2rem;
                                height: 2rem;
                                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                                border-radius: 8px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                color: white;
                                font-size: 0.875rem;
                            ">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <div>
                                <h3 style="font-size: 0.875rem; font-weight: 600; color: #1e293b; margin: 0;">Order Details</h3>
                                <p style="font-size: 0.6875rem; color: #64748b; margin: 0.25rem 0 0 0;">Tracking and status information</p>
                            </div>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                            <div>
                                <label for="order_number" style="display: block; font-size: 0.75rem; font-weight: 500; color: #475569; margin-bottom: 0.375rem;">
                                    Order Number *
                                </label>
                                <input type="text" name="order_number" id="order_number" required
                                    value="{{ old('order_number', $shipment->order_number) }}"
                                    style="
                                        width: 100%;
                                        padding: 0.625rem 0.875rem;
                                        border: 1px solid #e2e8f0;
                                        border-radius: 8px;
                                        font-size: 0.8125rem;
                                        background: white;
                                        color: #334155;
                                        transition: all 0.2s ease;
                                    "
                                    onfocus="this.style.borderColor='#10b981'; this.style.boxShadow='0 0 0 2px rgba(16, 185, 129, 0.1)'; this.style.background='white'"
                                    onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                                @error('order_number')
                                <div style="display: flex; align-items: center; gap: 0.375rem; margin-top: 0.375rem; font-size: 0.6875rem; color: #dc2626;">
                                    <i class="fas fa-exclamation-circle" style="font-size: 0.6875rem;"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            <div>
                                <label for="status" style="display: block; font-size: 0.75rem; font-weight: 500; color: #475569; margin-bottom: 0.375rem;">
                                    Status *
                                </label>
                                <select name="status" id="status" required
                                    style="
                                        width: 100%;
                                        padding: 0.625rem 0.875rem;
                                        border: 1px solid #e2e8f0;
                                        border-radius: 8px;
                                        font-size: 0.8125rem;
                                        background: white;
                                        color: #334155;
                                        cursor: pointer;
                                        transition: all 0.2s ease;
                                        appearance: none;
                                        background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="%2394a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>');
                                        background-repeat: no-repeat;
                                        background-position: right 0.75rem center;
                                        background-size: 0.875rem;
                                    "
                                    onfocus="this.style.borderColor='#10b981'; this.style.boxShadow='0 0 0 2px rgba(16, 185, 129, 0.1)'; this.style.background='white'"
                                    onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
                                    <option value="pending" {{ old('status', $shipment->status) == 'pending' ? 'selected' : '' }}>📝 Pending</option>
                                    <option value="processing" {{ old('status', $shipment->status) == 'processing' ? 'selected' : '' }}>⚙️ Processing</option>
                                    <option value="shipped" {{ old('status', $shipment->status) == 'shipped' ? 'selected' : '' }}>🚚 Shipped</option>
                                    <option value="delivered" {{ old('status', $shipment->status) == 'delivered' ? 'selected' : '' }}>✅ Delivered</option>
                                    <option value="cancelled" {{ old('status', $shipment->status) == 'cancelled' ? 'selected' : '' }}>❌ Cancelled</option>
                                </select>
                                @error('status')
                                <div style="display: flex; align-items: center; gap: 0.375rem; margin-top: 0.375rem; font-size: 0.6875rem; color: #dc2626;">
                                    <i class="fas fa-exclamation-circle" style="font-size: 0.6875rem;"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>

                            {{-- Cancellation Reason (Dynamic) --}}
                            <div id="cancellation_reason_group" style="{{ old('status', $shipment->status) == 'cancelled' ? '' : 'display:none;' }}; margin-top: 0.5rem;">
                                <label for="cancellation_reason" style="display: block; font-size: 0.75rem; font-weight: 500; color: #475569; margin-bottom: 0.375rem;">
                                    Cancellation Reason *
                                </label>
                                <textarea name="cancellation_reason" id="cancellation_reason" rows="2"
                                    style="
                                        width: 100%;
                                        padding: 0.625rem 0.875rem;
                                        border: 1px solid #fecaca;
                                        border-radius: 8px;
                                        font-size: 0.8125rem;
                                        background: #fef2f2;
                                        color: #7f1d1d;
                                        resize: vertical;
                                        min-height: 70px;
                                        transition: all 0.2s ease;
                                    "
                                    onfocus="this.style.borderColor='#dc2626'; this.style.boxShadow='0 0 0 2px rgba(220, 38, 38, 0.1)'; this.style.background='white'"
                                    onblur="this.style.borderColor='#fecaca'; this.style.boxShadow='none'">{{ old('cancellation_reason', $shipment->cancellation_reason) }}</textarea>
                                @error('cancellation_reason')
                                <div style="display: flex; align-items: center; gap: 0.375rem; margin-top: 0.375rem; font-size: 0.6875rem; color: #dc2626;">
                                    <i class="fas fa-exclamation-circle" style="font-size: 0.6875rem;"></i>
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Payment Proof --}}
                <div>
                    <div style="
                        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
                        border-radius: 10px;
                        padding: 1rem;
                        border: 1px solid #e2e8f0;
                        height: 100%;
                    ">
                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
                            <div style="
                                width: 2rem;
                                height: 2rem;
                                background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
                                border-radius: 8px;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                color: white;
                                font-size: 0.875rem;
                            ">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <div>
                                <h3 style="font-size: 0.875rem; font-weight: 600; color: #1e293b; margin: 0;">Payment Proof</h3>
                                <p style="font-size: 0.6875rem; color: #64748b; margin: 0.25rem 0 0 0;">Upload or manage payment image</p>
                            </div>
                        </div>

                        <div>
                            @if($shipment->payment_image)
                            <div style="
                                background: white;
                                border: 2px dashed #e2e8f0;
                                border-radius: 8px;
                                padding: 0.75rem;
                                margin-bottom: 0.75rem;
                                text-align: center;
                            ">
                                <img src="{{ asset('storage/' . $shipment->payment_image) }}" alt="Payment Image"
                                    style="max-width: 100%; max-height: 160px; border-radius: 6px; margin-bottom: 0.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                                <div style="display: flex; align-items: center; gap: 0.5rem; justify-content: center; margin-top: 0.375rem;">
                                    <input type="checkbox" name="remove_payment_image" id="remove_payment_image" value="1"
                                           style="width: 0.875rem; height: 0.875rem; cursor: pointer;">
                                    <label for="remove_payment_image" style="font-size: 0.75rem; color: #dc2626; cursor: pointer; font-weight: 500;">
                                        Remove current image
                                    </label>
                                </div>
                            </div>
                            @endif

                            <div style="
                                border: 2px dashed #cbd5e1;
                                border-radius: 8px;
                                padding: 1.5rem 0.75rem;
                                text-align: center;
                                background: rgba(255, 255, 255, 0.5);
                                transition: all 0.2s ease;
                                cursor: pointer;
                                position: relative;
                            "
                            onmouseover="this.style.borderColor='#8b5cf6'; this.style.background='rgba(139, 92, 246, 0.05)'"
                            onmouseout="this.style.borderColor='#cbd5e1'; this.style.background='rgba(255, 255, 255, 0.5)'">
                                <input type="file" name="payment_image" id="payment_image"
                                    accept="image/*"
                                    style="
                                        position: absolute;
                                        inset: 0;
                                        width: 100%;
                                        height: 100%;
                                        opacity: 0;
                                        cursor: pointer;
                                        z-index: 1;
                                    "
                                    onchange="document.getElementById('file-name').textContent = this.files[0]?.name || 'No file chosen'">

                                <div style="pointer-events: none; z-index: 0;">
                                    <div style="
                                        width: 2.5rem;
                                        height: 2.5rem;
                                        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
                                        border-radius: 50%;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        margin: 0 auto 0.75rem;
                                        border: 2px solid #bae6fd;
                                    ">
                                        <i class="fas fa-cloud-upload-alt" style="font-size: 1rem; color: #0ea5e9;"></i>
                                    </div>
                                    <div style="font-size: 0.8125rem; color: #475569; margin-bottom: 0.25rem;">
                                        <span id="file-name">Click to upload payment proof</span>
                                    </div>
                                    <div style="font-size: 0.6875rem; color: #94a3b8;">
                                        PNG, JPG, GIF up to 2MB
                                    </div>
                                </div>
                            </div>
                            @error('payment_image')
                            <div style="display: flex; align-items: center; gap: 0.375rem; margin-top: 0.75rem; font-size: 0.6875rem; color: #dc2626;">
                                <i class="fas fa-exclamation-circle" style="font-size: 0.6875rem;"></i>
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div style="
                display: flex;
                justify-content: flex-end;
                align-items: center;
                gap: 0.75rem;
                padding-top: 1.25rem;
                border-top: 1px solid #e2e8f0;
            ">
                <a href="{{ route('admin.shipments.index') }}" style="
                    background: white;
                    color: #64748b;
                    padding: 0.75rem 1.5rem;
                    border-radius: 8px;
                    font-size: 0.8125rem;
                    font-weight: 500;
                    text-decoration: none;
                    display: flex;
                    align-items: center;
                    gap: 0.375rem;
                    transition: all 0.2s ease;
                    border: 1px solid #e2e8f0;
                "
                onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#cbd5e1'; this.style.transform='translateY(-1px)'"
                onmouseout="this.style.background='white'; this.style.borderColor='#e2e8f0'; this.style.transform='translateY(0)'">
                    <i class="fas fa-times" style="font-size: 0.6875rem;"></i>
                    Cancel
                </a>

                <button type="submit" style="
                    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
                    color: white;
                    padding: 0.75rem 1.75rem;
                    border-radius: 8px;
                    font-size: 0.8125rem;
                    font-weight: 600;
                    border: none;
                    cursor: pointer;
                    display: flex;
                    align-items: center;
                    gap: 0.5rem;
                    transition: all 0.2s ease;
                    box-shadow: 0 4px 12px rgba(139, 92, 246, 0.2);
                "
                onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 16px rgba(139, 92, 246, 0.3)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(139, 92, 246, 0.2)'">
                    <i class="fas fa-save" style="font-size: 0.8125rem;"></i>
                    Update Shipment
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Show/hide cancellation reason
    document.getElementById('status').addEventListener('change', function() {
        const group = document.getElementById('cancellation_reason_group');
        const reason = document.getElementById('cancellation_reason');

        if (this.value === 'cancelled') {
            group.style.display = 'block';
            reason.required = true;
            group.style.animation = 'fadeIn 0.3s ease';
        } else {
            group.style.display = 'none';
            reason.required = false;
        }
    });

    // Update file name display
    document.getElementById('payment_image').addEventListener('change', function(e) {
        const fileName = e.target.files[0]?.name || 'No file chosen';
        document.getElementById('file-name').textContent = fileName;
    });

    // Form validation enhancement
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const status = document.getElementById('status').value;
        const cancellationReason = document.getElementById('cancellation_reason').value;

        if (status === 'cancelled' && !cancellationReason.trim()) {
            e.preventDefault();
            alert('Please provide a cancellation reason.');
            document.getElementById('cancellation_reason').focus();
        }
    });
</script>

<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-5px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    ::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 3px;
    }

    ::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Smooth transitions */
    * {
        transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
    }

    /* Focus styles */
    input:focus, select:focus, textarea:focus {
        outline: none;
    }

    /* Checkbox styling */
    input[type="checkbox"] {
        accent-color: #8b5cf6;
    }
</style>
@endsection
