@extends('layouts.admin')

@section('title', 'Shipment Details')

@section('content')
<div style="max-width: 100%; border-radius:8px; margin:0 auto; padding:20px; background:#f8fafc; min-height:100vh;">

    {{-- Header --}}
    <div style="display:flex;border-radius:8px; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <div>
            <h1 style="font-size:20px; font-weight:700; color:#1e293b; margin:0 0 4px 0; letter-spacing:-0.025em;">
                Shipment Details
            </h1>
            <p style="color:#64748b; font-size:12px; margin:0; font-weight:400;">
                Complete information about shipment #{{ $shipment->id }}
            </p>
        </div>
        <a href="{{ route('admin.shipments.index') }}"
           style="background:#0096FF; color:white; padding:8px 16px; border-radius:8px;
                  text-decoration:none; font-size:12px; font-weight:500; border:1px solid #e2e8f0;
                  box-shadow:0 1px 3px rgba(0,0,0,0.05); transition:all 0.2s ease;"
           onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.08)'; this.style.borderColor='#cbd5e1'"
           onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.05)'; this.style.borderColor='#e2e8f0'">
            <i class="fas fa-arrow-left" style="margin-right:6px; font-size:10px;"></i>
            Back to Shipments
        </a>
    </div>

    <div style="display:grid; grid-template-columns:2fr 1fr; gap:20px;">

        {{-- Left Column --}}
        <div style="display:flex; flex-direction:column; gap:20px;">

            {{-- Main Info Card --}}
            <div style="background:white; border-radius:12px; padding:24px; border:1px solid #e2e8f0;
                        box-shadow:0 4px 16px rgba(0,0,0,0.04); position:relative; overflow:hidden;">
                {{-- Decorative Element --}}
                <div style="position:absolute; top:0; left:0; width:100%; height:3px; background:linear-gradient(90deg, #3b82f6, #8b5cf6);"></div>

                <div style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
                    <div style="width:40px; height:40px; background:linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
                                border-radius:10px; display:flex; align-items:center; justify-content:center;
                                box-shadow:0 4px 12px rgba(59, 130, 246, 0.2);">
                        <i class="fas fa-box" style="color:white; font-size:16px;"></i>
                    </div>
                    <div>
                        <h2 style="font-size:16px; font-weight:700; color:#1e293b; margin:0 0 2px 0;">
                            Shipment Overview
                        </h2>
                        <p style="color:#64748b; font-size:11px; margin:0; font-weight:400;">
                            Key details and shipping information
                        </p>
                    </div>
                </div>

                <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:16px; margin-bottom:20px;">
                    <div style="background:#f8fafc; padding:16px; border-radius:10px; border:1px solid #e2e8f0;">
                        <div style="display:flex; align-items:center; gap:8px; margin-bottom:8px;">
                            <div style="width:24px; height:24px; background:#f0f9ff; border-radius:6px;
                                        display:flex; align-items:center; justify-content:center;">
                                <i class="fas fa-flag" style="color:#3b82f6; font-size:10px;"></i>
                            </div>
                            <p style="color:#64748b; font-size:10px; margin:0; font-weight:500;">
                                STATUS
                            </p>
                        </div>
                        <span style="background:linear-gradient(135deg, #10b981 0%, #059669 100%); color:white;
                                     padding:6px 12px; border-radius:8px; font-size:11px; font-weight:600;
                                     display:inline-flex; align-items:center; gap:4px;">
                            <i class="fas fa-circle" style="font-size:6px;"></i>
                            {{ ucfirst($shipment->status) }}
                        </span>
                    </div>

                    <div style="background:#f8fafc; padding:16px; border-radius:10px; border:1px solid #e2e8f0;">
                        <div style="display:flex; align-items:center; gap:8px; margin-bottom:8px;">
                            <div style="width:24px; height:24px; background:#f0fdf4; border-radius:6px;
                                        display:flex; align-items:center; justify-content:center;">
                                <i class="fas fa-dollar-sign" style="color:#10b981; font-size:10px;"></i>
                            </div>
                            <p style="color:#64748b; font-size:10px; margin:0; font-weight:500;">
                                TOTAL AMOUNT
                            </p>
                        </div>
                        <p style="font-size:18px; font-weight:700; color:#059669; margin:0;">
                            ${{ number_format($shipment->amount, 2) }}
                        </p>
                    </div>
                </div>

                <div style="background:#f8fafc; padding:20px; border-radius:10px; border:1px solid #e2e8f0;">
                    <div style="display:flex; align-items:center; gap:10px; margin-bottom:12px;">
                        <div style="width:32px; height:32px; background:#fef3c7; border-radius:8px;
                                    display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-map-marker-alt" style="color:#d97706; font-size:12px;"></i>
                        </div>
                        <div>
                            <h3 style="font-size:14px; font-weight:600; color:#1e293b; margin:0 0 2px 0;">
                                Shipping Address
                            </h3>
                            <p style="color:#64748b; font-size:11px; margin:0;">
                                Delivery destination
                            </p>
                        </div>
                    </div>
                    <div style="background:white; padding:12px; border-radius:6px; font-size:12px;
                                color:#475569; line-height:1.5; border:1px solid #e2e8f0;">
                        {{ $shipment->shipment_address ?? 'Not specified' }}
                    </div>
                </div>
            </div>

            {{-- Product Card --}}
            <div style="background:white; border-radius:12px; padding:24px; border:1px solid #e2e8f0;
                        box-shadow:0 4px 16px rgba(0,0,0,0.04); position:relative; overflow:hidden;">
                {{-- Decorative Element --}}
                <div style="position:absolute; top:0; left:0; width:100%; height:3px; background:linear-gradient(90deg, #8b5cf6, #7c3aed);"></div>

                <div style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
                    <div style="width:40px; height:40px; background:linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
                                border-radius:10px; display:flex; align-items:center; justify-content:center;
                                box-shadow:0 4px 12px rgba(139, 92, 246, 0.2);">
                        <i class="fas fa-cube" style="color:white; font-size:16px;"></i>
                    </div>
                    <div>
                        <h2 style="font-size:16px; font-weight:700; color:#1e293b; margin:0 0 2px 0;">
                            Product Information
                        </h2>
                        <p style="color:#64748b; font-size:11px; margin:0; font-weight:400;">
                            Details about the shipped product
                        </p>
                    </div>
                </div>

                <div style="background:#f8fafc; padding:20px; border-radius:10px; border:1px solid #e2e8f0; margin-bottom:20px;">
                    <div style="display:flex; align-items:center; gap:12px;">
                        <div style="width:48px; height:48px; background:linear-gradient(135deg, #10b981 0%, #059669 100%);
                                    border-radius:10px; display:flex; align-items:center; justify-content:center;
                                    box-shadow:0 4px 12px rgba(16, 185, 129, 0.2);">
                            <i class="fas fa-box-open" style="color:white; font-size:18px;"></i>
                        </div>
                        <div style="flex:1;">
                            <h3 style="font-size:14px; font-weight:600; color:#1e293b; margin:0 0 4px 0;">
                                {{ $shipment->product_name ?? 'Product Name' }}
                            </h3>

                        </div>
                    </div>
                </div>

                <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:16px;">
                    <div style="background:#f0f9ff; padding:16px; border-radius:10px; border:1px solid #dbeafe;">
                        <div style="display:flex; align-items:center; gap:8px; margin-bottom:8px;">
                            <div style="width:28px; height:28px; background:white; border-radius:6px;
                                        display:flex; align-items:center; justify-content:center; border:1px solid #dbeafe;">
                                <i class="fas fa-layer-group" style="color:#0ea5e9; font-size:12px;"></i>
                            </div>
                            <div>
                                <p style="color:#0ea5e9; font-size:10px; margin:0 0 2px 0; font-weight:500;">
                                    QUANTITY
                                </p>
                                <p style="font-size:16px; font-weight:700; color:#1e293b; margin:0;">
                                    {{ $shipment->quantity ?? 1 }} pcs
                                </p>
                            </div>
                        </div>
                    </div>

                    <div style="background:#fef3c7; padding:16px; border-radius:10px; border:1px solid #fcd34d;">
                        <div style="display:flex; align-items:center; gap:8px; margin-bottom:8px;">
                            <div style="width:28px; height:28px; background:white; border-radius:6px;
                                        display:flex; align-items:center; justify-content:center; border:1px solid #fcd34d;">
                                <i class="fas fa-tag" style="color:#d97706; font-size:12px;"></i>
                            </div>
                            <div>
                                <p style="color:#d97706; font-size:10px; margin:0 0 2px 0; font-weight:500;">
                                    UNIT PRICE
                                </p>
                                <p style="font-size:16px; font-weight:700; color:#92400e; margin:0;">
                                    ${{ $shipment->price ? number_format($shipment->price, 2) : '0.00' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column --}}
        <div style="display:flex; flex-direction:column; gap:20px;">

            {{-- Customer Card --}}
            <div style="background:white; border-radius:12px; padding:24px; border:1px solid #e2e8f0;
                        box-shadow:0 4px 16px rgba(0,0,0,0.04); position:relative; overflow:hidden;">
                {{-- Decorative Element --}}
                <div style="position:absolute; top:0; left:0; width:100%; height:3px; background:linear-gradient(90deg, #ec4899, #8b5cf6);"></div>

                <div style="text-align:center; margin-bottom:20px;">
                    <div style="width:60px; height:60px; background:linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
                                border-radius:14px; display:inline-flex; align-items:center; justify-content:center;
                                margin-bottom:16px; color:white; font-size:18px; font-weight:700;">
                        {{ substr($shipment->user->name ?? 'GU', 0, 2) }}
                    </div>
                    <h2 style="font-size:16px; font-weight:700; color:#1e293b; margin:0 0 4px 0;">
                        {{ $shipment->user->full_name ?? 'Guest User' }}
                    </h2>
                    <p style="color:#64748b; font-size:11px; margin:0;">
                        {{ $shipment->user->email ?? 'No email provided' }}
                    </p>
                </div>

                <div style="background:#f8fafc; padding:16px; border-radius:10px; border:1px solid #e2e8f0; margin-bottom:20px;">
                    <div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
                        <div style="width:28px; height:28px; background:white; border-radius:6px;
                                    display:flex; align-items:center; justify-content:center; border:1px solid #e2e8f0;">
                            <i class="fas fa-id-card" style="color:#64748b; font-size:12px;"></i>
                        </div>
                      User Information
                    </div>
                </div>

                <button onclick="window.location.href='mailto:{{ $shipment->user->email }}'"
                        style="width:100%; background:linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
                               color:white; padding:10px; border-radius:10px; border:none; font-size:12px;
                               font-weight:600; cursor:pointer; transition:all 0.3s ease; display:flex;
                               align-items:center; justify-content:center; gap:8px;"
                        onmouseover="this.style.transform='translateY(-2px)'"
                        onmouseout="this.style.transform='translateY(0)'"
                        {{ !$shipment->user->email ? 'disabled' : '' }}>
                    <i class="fas fa-envelope" style="font-size:12px;"></i>
                    Send Email
                </button>
            </div>

            {{-- Timeline Card --}}
            <div style="background:white; border-radius:12px; padding:24px; border:1px solid #e2e8f0;
                        box-shadow:0 4px 16px rgba(0,0,0,0.04); position:relative; overflow:hidden;">
                {{-- Decorative Element --}}
                <div style="position:absolute; top:0; left:0; width:100%; height:3px; background:linear-gradient(90deg, #f59e0b, #f97316);"></div>

                <div style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
                    <div style="width:40px; height:40px; background:linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
                                border-radius:10px; display:flex; align-items:center; justify-content:center;
                                box-shadow:0 4px 12px rgba(245, 158, 11, 0.2);">
                        <i class="fas fa-history" style="color:white; font-size:16px;"></i>
                    </div>
                    <div>
                        <h2 style="font-size:16px; font-weight:700; color:#1e293b; margin:0 0 2px 0;">
                            Order Timeline
                        </h2>
                        <p style="color:#64748b; font-size:11px; margin:0; font-weight:400;">
                            Shipment activity history
                        </p>
                    </div>
                </div>

                <div style="position:relative; padding-left:20px;">
                    <div style="position:absolute; left:10px; top:0; bottom:0; width:2px;
                                background:linear-gradient(to bottom, #3b82f6, #8b5cf6);"></div>

                    <div style="position:relative; margin-bottom:20px;">
                        <div style="position:absolute; left:-20px; top:4px; width:8px; height:8px;
                                    background:#3b82f6; border-radius:50%; border:2px solid white;
                                    box-shadow:0 0 0 2px #3b82f6;"></div>
                        <div style="background:#f0f9ff; padding:12px; border-radius:8px; border:1px solid #dbeafe;">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                                <h3 style="font-size:12px; font-weight:600; color:#1e293b; margin:0;">
                                    Shipment Created
                                </h3>
                                <span style="background:#3b82f6; color:white; padding:3px 8px; border-radius:4px;
                                           font-size:9px; font-weight:500;">
                                    INITIAL
                                </span>
                            </div>
                            <p style="color:#64748b; font-size:11px; margin:0 0 4px 0;">
                                Order was placed and shipment initiated
                            </p>
                            <p style="color:#94a3b8; font-size:10px; margin:0; font-weight:500;">
                                <i class="far fa-clock" style="margin-right:3px; font-size:9px;"></i>
                                {{ $shipment->created_at->format('M d, Y · h:i A') }}
                            </p>
                        </div>
                    </div>

                    <div style="position:relative;">
                        <div style="position:absolute; left:-20px; top:4px; width:8px; height:8px;
                                    background:#10b981; border-radius:50%; border:2px solid white;
                                    box-shadow:0 0 0 2px #10b981;"></div>
                        <div style="background:#f0fdf4; padding:12px; border-radius:8px; border:1px solid #bbf7d0;">
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                                <h3 style="font-size:12px; font-weight:600; color:#1e293b; margin:0;">
                                    Last Updated
                                </h3>
                                <span style="background:#10b981; color:white; padding:3px 8px; border-radius:4px;
                                           font-size:9px; font-weight:500;">
                                    LATEST
                                </span>
                            </div>
                            <p style="color:#64748b; font-size:11px; margin:0 0 4px 0;">
                                Status updated to <strong>{{ ucfirst($shipment->status) }}</strong>
                            </p>
                            <p style="color:#94a3b8; font-size:10px; margin:0; font-weight:500;">
                                <i class="far fa-clock" style="margin-right:3px; font-size:9px;"></i>
                                {{ $shipment->updated_at->format('M d, Y · h:i A') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    button, .no-print { display: none !important; }
}

/* Simple hover effects */
button:hover, a:hover {
    transition: all 0.2s ease;
}
</style>
@endsection
