@extends('layouts.admin')

@section('title', 'Shipment Management')
@section('page-title', 'Shipment Dashboard')

@section('content')
<div style="
    max-width: 100%;
    border-radius:10px;
    padding: 1rem 1.25rem;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    height: 100vh;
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
            <span style="color: #475569; font-weight: 500;">Shipment Management</span>
        </div>
    </div>

    {{-- Header Section --}}
    <div style="
        background: white;
        border-radius: 0.875rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        color: #1e293b;
        position: relative;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    ">
        <div style="position: absolute; top: -30px; right: -30px; width: 150px; height: 150px; background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-radius: 50%; opacity: 0.5;"></div>
        <div style="position: absolute; bottom: -60px; left: -60px; width: 200px; height: 200px; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-radius: 50%; opacity: 0.5;"></div>

        <div style="position: relative; z-index: 2;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.25rem;">
                <div>
                    <h1 style="font-size: 1.25rem; font-weight: 700; margin: 0 0 0.375rem 0; letter-spacing: -0.01em; color: #1e293b;">
                        Shipment Dashboard
                    </h1>
                    <p style="font-size: 0.75rem; color: #64748b; margin: 0; font-weight: 400; opacity: 0.9;">
                        Track, manage, and monitor all shipment activities in real-time
                    </p>
                </div>
                <div style="display: flex; gap: 0.625rem;">
                    <button style="
                        background: #f8fafc;
                        color: #475569;
                        width: 2rem;
                        height: 2rem;
                        border-radius: 0.625rem;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        cursor: pointer;
                        transition: all 0.2s ease;
                        border: 1px solid #e2e8f0;
                    "
                    onmouseover="this.style.transform='translateY(-1px)'; this.style.background='#f1f5f9'; this.style.borderColor='#cbd5e1'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.background='#f8fafc'; this.style.borderColor='#e2e8f0'"
                    title="Refresh Data">
                        <i class="fas fa-sync-alt" style="font-size: 0.75rem;"></i>
                    </button>
                    <button style="
                        background: #f8fafc;
                        color: #475569;
                        width: 2rem;
                        height: 2rem;
                        border-radius: 0.625rem;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        cursor: pointer;
                        transition: all 0.2s ease;
                        border: 1px solid #e2e8f0;
                    "
                    onmouseover="this.style.transform='translateY(-1px)'; this.style.background='#f1f5f9'; this.style.borderColor='#cbd5e1'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.background='#f8fafc'; this.style.borderColor='#e2e8f0'"
                    title="Export Report">
                        <i class="fas fa-file-export" style="font-size: 0.75rem;"></i>
                    </button>
                </div>
            </div>

            {{-- Stats Cards with Modern Colors --}}
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.875rem;">
                <div style="
                    background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
                    border-radius: 0.75rem;
                    padding: 1.125rem;
                    transition: all 0.3s ease;
                    box-shadow: 0 4px 15px rgba(99, 102, 241, 0.15);
                    position: relative;
                    overflow: hidden;
                "
                onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 25px rgba(99, 102, 241, 0.2)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(99, 102, 241, 0.15)'">
                    <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(255, 255, 255, 0.1); border-radius: 50%;"></div>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; position: relative; z-index: 2;">
                        <div>
                            <div style="font-size: 0.6875rem; color: rgba(255, 255, 255, 0.9); margin-bottom: 0.375rem; font-weight: 500;">Total Shipments</div>
                            <div style="font-size: 1.25rem; font-weight: 700; color: white;">{{ $shipments->total() }}</div>
                        </div>
                        <div style="
                            width: 2.25rem;
                            height: 2.25rem;
                            background: rgba(255, 255, 255, 0.2);
                            border-radius: 0.5rem;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            backdrop-filter: blur(10px);
                            border: 1px solid rgba(255, 255, 255, 0.1);
                        ">
                            <i class="fas fa-box" style="font-size: 0.875rem; color: white;"></i>
                        </div>
                    </div>
                </div>

                <div style="
                    background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
                    border-radius: 0.75rem;
                    padding: 1.125rem;
                    transition: all 0.3s ease;
                    box-shadow: 0 4px 15px rgba(249, 115, 22, 0.15);
                    position: relative;
                    overflow: hidden;
                "
                onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 25px rgba(249, 115, 22, 0.2)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(249, 115, 22, 0.15)'">
                    <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(255, 255, 255, 0.1); border-radius: 50%;"></div>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; position: relative; z-index: 2;">
                        <div>
                            <div style="font-size: 0.6875rem; color: rgba(255, 255, 255, 0.9); margin-bottom: 0.375rem; font-weight: 500;">In Transit</div>
                            <div style="font-size: 1.25rem; font-weight: 700; color: white;">{{ $shipments->where('status', 'in_transit')->count() }}</div>
                        </div>
                        <div style="
                            width: 2.25rem;
                            height: 2.25rem;
                            background: rgba(255, 255, 255, 0.2);
                            border-radius: 0.5rem;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            backdrop-filter: blur(10px);
                            border: 1px solid rgba(255, 255, 255, 0.1);
                        ">
                            <i class="fas fa-shipping-fast" style="font-size: 0.875rem; color: white;"></i>
                        </div>
                    </div>
                </div>

                <div style="
                    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                    border-radius: 0.75rem;
                    padding: 1.125rem;
                    transition: all 0.3s ease;
                    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.15);
                    position: relative;
                    overflow: hidden;
                "
                onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 25px rgba(16, 185, 129, 0.2)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(16, 185, 129, 0.15)'">
                    <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(255, 255, 255, 0.1); border-radius: 50%;"></div>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; position: relative; z-index: 2;">
                        <div>
                            <div style="font-size: 0.6875rem; color: rgba(255, 255, 255, 0.9); margin-bottom: 0.375rem; font-weight: 500;">Delivered</div>
                            <div style="font-size: 1.25rem; font-weight: 700; color: white;">{{ $shipments->where('status', 'delivered')->count() }}</div>
                        </div>
                        <div style="
                            width: 2.25rem;
                            height: 2.25rem;
                            background: rgba(255, 255, 255, 0.2);
                            border-radius: 0.5rem;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            backdrop-filter: blur(10px);
                            border: 1px solid rgba(255, 255, 255, 0.1);
                        ">
                            <i class="fas fa-check-circle" style="font-size: 0.875rem; color: white;"></i>
                        </div>
                    </div>
                </div>

                <div style="
                    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
                    border-radius: 0.75rem;
                    padding: 1.125rem;
                    transition: all 0.3s ease;
                    box-shadow: 0 4px 15px rgba(139, 92, 246, 0.15);
                    position: relative;
                    overflow: hidden;
                "
                onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 25px rgba(139, 92, 246, 0.2)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(139, 92, 246, 0.15)'">
                    <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(255, 255, 255, 0.1); border-radius: 50%;"></div>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; position: relative; z-index: 2;">
                        <div>
                            <div style="font-size: 0.6875rem; color: rgba(255, 255, 255, 0.9); margin-bottom: 0.375rem; font-weight: 500;">Pending</div>
                            <div style="font-size: 1.25rem; font-weight: 700; color: white;">{{ $shipments->where('status', 'pending')->count() }}</div>
                        </div>
                        <div style="
                            width: 2.25rem;
                            height: 2.25rem;
                            background: rgba(255, 255, 255, 0.2);
                            border-radius: 0.5rem;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            backdrop-filter: blur(10px);
                            border: 1px solid rgba(255, 255, 255, 0.1);
                        ">
                            <i class="fas fa-clock" style="font-size: 0.875rem; color: white;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters Card --}}
    <div style="
        background: white;
        border-radius: 0.875rem;
        padding: 1.25rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        border: 1px solid #e2e8f0;
    ">
        <div style="display: flex; flex-wrap: wrap; gap: 0.875rem; align-items: center;">
            <form method="GET" style="display: flex; flex-wrap: wrap; gap: 0.875rem; align-items: center; flex: 1;">
                <div style="display: flex; gap: 0.375rem; align-items: center;">
                    <span style="color: #64748b; font-size: 0.75rem; font-weight: 500;">Filters:</span>
                    <select name="status" onchange="this.form.submit()"
                            style="
                                border: 1px solid #e2e8f0;
                                border-radius: 0.625rem;
                                padding: 0.5rem 0.875rem;
                                font-size: 0.75rem;
                                background: #f8fafc;
                                color: #334155;
                                min-width: 8.5rem;
                                cursor: pointer;
                                transition: all 0.15s ease;
                            "
                            onmouseover="this.style.borderColor='#cbd5e1'; this.style.background='#f1f5f9'"
                            onmouseout="this.style.borderColor='#e2e8f0'; this.style.background='#f8fafc'">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="in_transit" {{ request('status') == 'in_transit' ? 'selected' : '' }}>In Transit</option>
                        <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div style="position: relative; flex: 1; max-width: 20rem;">
                    <div style="position: relative;">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Search shipments..."
                               style="
                                    width: 100%;
                                    border: 1px solid #e2e8f0;
                                    border-radius: 0.625rem;
                                    padding: 0.5rem 0.875rem 0.5rem 2.25rem;
                                    font-size: 0.75rem;
                                    background: #f8fafc;
                                    transition: all 0.15s ease;
                               "
                               onfocus="this.style.borderColor='#3b82f6'; this.style.background='white'; this.style.boxShadow='0 0 0 2px rgba(59, 130, 246, 0.1)'"
                               onblur="this.style.borderColor='#e2e8f0'; this.style.background='#f8fafc'; this.style.boxShadow='none'">
                        <div style="position: absolute; left: 0.75rem; top: 50%; transform: translateY(-50%); color: #94a3b8;">
                            <i class="fas fa-search" style="font-size: 0.75rem;"></i>
                        </div>
                    </div>
                </div>

                <button type="submit"
                        style="
                            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
                            color: white;
                            padding: 0.5rem 1.25rem;
                            border-radius: 0.625rem;
                            font-size: 0.75rem;
                            font-weight: 500;
                            border: none;
                            cursor: pointer;
                            transition: all 0.2s ease;
                        "
                        onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(99, 102, 241, 0.2)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                    <i class="fas fa-filter" style="margin-right: 0.375rem; font-size: 0.6875rem;"></i>
                    Apply Filters
                </button>
            </form>
        </div>
    </div>

    {{-- Main Table Container --}}
    <div style="
        background: white;
        border-radius: 0.875rem;
        overflow: visible;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        border: 1px solid #e2e8f0;
        margin-bottom: 1.5rem;
    ">
        {{-- Table Header --}}
        <div style="
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        ">
            <div>
                <h2 style="font-size: 0.9375rem; font-weight: 600; color: #1e293b; margin: 0; display: flex; align-items: center; gap: 0.625rem;">
                    <span>Shipment Records</span>
                    <span style="
                        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                        color: white;
                        padding: 0.1875rem 0.625rem;
                        border-radius: 0.75rem;
                        font-size: 0.6875rem;
                        font-weight: 600;
                    ">
                        {{ $shipments->total() }} shipments
                    </span>
                </h2>
                <p style="font-size: 0.75rem; color: #64748b; margin: 0.1875rem 0 0 0;">
                    Showing {{ $shipments->firstItem() ?? 0 }}-{{ $shipments->lastItem() ?? 0 }} of {{ $shipments->total() }} shipments
                </p>
            </div>
        </div>

        {{-- Table --}}
        <div >
            <table style="width: 100%; border-collapse: collapse; font-size: 0.75rem;">
                <thead>
                    <tr style="background: #f8fafc;">
                        <th style="
                            padding: 0.875rem 1.25rem;
                            text-align: left;
                            font-weight: 600;
                            color: #64748b;
                            border-bottom: 1px solid #e2e8f0;
                            white-space: nowrap;
                            font-size: 0.75rem;
                        ">user</th>
                        <th style="
                            padding: 0.875rem 1.25rem;
                            text-align: left;
                            font-weight: 600;
                            color: #64748b;
                            border-bottom: 1px solid #e2e8f0;
                            white-space: nowrap;
                            font-size: 0.75rem;
                        ">PRODUCT</th>
                        <th style="
                            padding: 0.875rem 1.25rem;
                            text-align: left;
                            font-weight: 600;
                            color: #64748b;
                            border-bottom: 1px solid #e2e8f0;
                            white-space: nowrap;
                            font-size: 0.75rem;
                        ">AMOUNT</th>
                        <th style="
                            padding: 0.875rem 1.25rem;
                            text-align: left;
                            font-weight: 600;
                            color: #64748b;
                            border-bottom: 1px solid #e2e8f0;
                            white-space: nowrap;
                            font-size: 0.75rem;
                        ">LOCATION</th>
                        <th style="
                            padding: 0.875rem 1.25rem;
                            text-align: left;
                            font-weight: 600;
                            color: #64748b;
                            border-bottom: 1px solid #e2e8f0;
                            white-space: nowrap;
                            font-size: 0.75rem;
                        ">EMAIL</th>
                        <th style="
                            padding: 0.875rem 1.25rem;
                            text-align: left;
                            font-weight: 600;
                            color: #64748b;
                            border-bottom: 1px solid #e2e8f0;
                            white-space: nowrap;
                            font-size: 0.75rem;
                        ">STATUS</th>
                        <th style="
                            padding: 0.875rem 1.25rem;
                            text-align: left;
                            font-weight: 600;
                            color: #64748b;
                            border-bottom: 1px solid #e2e8f0;
                            white-space: nowrap;
                            font-size: 0.75rem;
                        ">CREATED</th>
                        <th style="
                            padding: 0.875rem 1.25rem;
                            text-align: right;
                            font-weight: 600;
                            color: #64748b;
                            border-bottom: 1px solid #e2e8f0;
                            white-space: nowrap;
                            font-size: 0.75rem;
                        ">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shipments as $shipment)
                    <tr style="
                        border-bottom: 1px solid #f1f5f9;
                        transition: background 0.15s ease;
                    "
                    onmouseover="this.style.background='#f8fafc'"
                    onmouseout="this.style.background='white'">
                        {{-- Tracking ID Column --}}
                      <td style="padding: 0.875rem 1.25rem; min-width: 8rem;">
    <div style="
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 0.375rem;
        padding: 0.375rem 0.625rem;
        font-weight: 600;
        color: #1e293b;
        font-size: 0.6875rem;
        display: inline-block;
    ">
{{ $shipment->user->full_name ?? 'Guest User' }}
    </div>
</td>


                        {{-- Product Column (Without Quantity) --}}
                        <td style="padding: 0.875rem 1.25rem; min-width: 8.5rem;">
                            <div style="font-weight: 600; color: #1e293b; font-size: 0.75rem;">
                                {{ $shipment->product_name ?? 'N/A' }}
                            </div>
                        </td>

                        {{-- Amount Column --}}
                        <td style="padding: 0.875rem 1.25rem; min-width: 5rem;">
                            <div style="
                                background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
                                color: #1e40af;
                                padding: 0.25rem 0.625rem;
                                border-radius: 0.375rem;
                                font-weight: 600;
                                display: inline-block;
                                border: 1px solid #93c5fd;
                                font-size: 0.75rem;
                            ">
                                ${{ number_format($shipment->amount, 2) }}
                            </div>
                        </td>

                        {{-- Location Column --}}
                        <td style="padding: 0.875rem 1.25rem; min-width: 10rem;">
                            <div style="display: flex; align-items: flex-start; gap: 0.375rem;">
                                <i class="fas fa-map-marker-alt" style="color: #ef4444; font-size: 0.75rem; margin-top: 0.125rem;"></i>
                                <div>
                                    <div style="color: #1e293b; line-height: 1.4; font-size: 0.75rem;">
                                        {{ Str::limit($shipment->shipment_address ?? 'Not specified', 35) }}
                                    </div>
                                    @if($shipment->shipment_address && strlen($shipment->shipment_address) > 35)
                                    <button onclick="showFullAddress('{{ $shipment->shipment_address }}')"
                                            style="
                                                color: #3b82f6;
                                                background: none;
                                                border: none;
                                                font-size: 0.6875rem;
                                                padding: 0.1875rem 0;
                                                cursor: pointer;
                                                display: flex;
                                                align-items: center;
                                                gap: 0.1875rem;
                                            ">
                                        View full address <i class="fas fa-external-link-alt" style="font-size: 0.5625rem;"></i>
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </td>

                        {{-- Email Column with Link --}}
                        <td style="padding: 0.875rem 1.25rem; min-width: 9rem;">
                            @if($shipment->user && $shipment->user->email)
                                <a href="mailto:{{ $shipment->user->email }}"
                                   style="
                                        color: #3b82f6;
                                        text-decoration: none;
                                        font-size: 0.75rem;
                                        display: flex;
                                        align-items: center;
                                        gap: 0.375rem;
                                        transition: all 0.15s ease;
                                        padding: 0.25rem 0.5rem;
                                        border-radius: 0.375rem;
                                   "
                                   onmouseover="this.style.background='#f0f9ff'; this.style.color='#1d4ed8'"
                                   onmouseout="this.style.background='transparent'; this.style.color='#3b82f6'">
                                    <i class="fas fa-envelope" style="font-size: 0.625rem;"></i>
                                    {{ Str::limit($shipment->user->email, 22) }}
                                </a>
                            @else
                                <span style="color: #94a3b8; font-size: 0.75rem; font-style: italic;">No email</span>
                            @endif
                        </td>

                        {{-- Status Column --}}
                        <td style="padding: 0.875rem 1.25rem;">
                            @php
                                $statusConfig = [
                                    'pending' => ['bg' => 'linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%)', 'icon' => 'fa-clock'],
                                    'processing' => ['bg' => 'linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%)', 'icon' => 'fa-cogs'],
                                    'in_transit' => ['bg' => 'linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%)', 'icon' => 'fa-shipping-fast'],
                                    'delivered' => ['bg' => 'linear-gradient(135deg, #10b981 0%, #059669 100%)', 'icon' => 'fa-check-circle'],
                                    'cancelled' => ['bg' => 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)', 'icon' => 'fa-times-circle']
                                ];
                                $config = $statusConfig[$shipment->status] ?? $statusConfig['pending'];
                            @endphp
                            <div style="
                                background: {{ $config['bg'] }};
                                color: white;
                                padding: 0.25rem 0.625rem;
                                border-radius: 0.375rem;
                                font-weight: 600;
                                font-size: 0.6875rem;
                                display: inline-flex;
                                align-items: center;
                                gap: 0.25rem;
                                white-space: nowrap;
                            ">
                                <i class="fas {{ $config['icon'] }}" style="font-size: 0.5625rem;"></i>
                                {{ ucfirst($shipment->status) }}
                            </div>
                        </td>

                        {{-- Created Column --}}
                        <td style="padding: 0.875rem 1.25rem; min-width: 6.5rem;">
                            <div style="font-weight: 600; color: #1e293b; font-size: 0.75rem;">
                                {{ $shipment->created_at->format('M d, Y') }}
                            </div>
                            <div style="font-size: 0.6875rem; color: #64748b; margin-top: 0.125rem;">
                                {{ $shipment->created_at->format('h:i A') }}
                            </div>
                        </td>

                        {{-- Actions Column --}}
                        <td style="padding: 0.875rem 1.25rem; text-align: right;">
                            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 0.375rem; position: relative;">
                                {{-- Payment Image Button --}}
                                @if($shipment->payment_image)
                                <button onclick="showPaymentImage('{{ asset('storage/' . $shipment->payment_image) }}')"
                                        style="
                                            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
                                            color: #1e40af;
                                            width: 1.75rem;
                                            height: 1.75rem;
                                            border-radius: 0.375rem;
                                            border: 1px solid #93c5fd;
                                            display: flex;
                                            align-items: center;
                                            justify-content: center;
                                            cursor: pointer;
                                            transition: all 0.15s ease;
                                            font-size: 0.75rem;
                                        "
                                        onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 2px 8px rgba(30, 64, 175, 0.2)'"
                                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'"
                                        title="View Payment Proof">
                                    <i class="fas fa-receipt"></i>
                                </button>
                                @endif

                                {{-- 3-Dot Menu Button with CSS Dropdown --}}
                                <div style="position: relative;">
                                    <button class="three-dot-menu-btn"
                                            onclick="toggleMenu('menu-{{ $shipment->id }}', this)"
                                            style="
                                                width: 1.75rem;
                                                height: 1.75rem;
                                                border-radius: 0.375rem;
                                                background: #f8fafc;
                                                border: 1px solid #e2e8f0;
                                                display: flex;
                                                align-items: center;
                                                justify-content: center;
                                                cursor: pointer;
                                                color: #64748b;
                                                transition: all 0.15s ease;
                                                font-size: 0.875rem;
                                            "
                                            onmouseover="this.style.background='#f1f5f9'; this.style.borderColor='#cbd5e1'; this.style.transform='translateY(-1px)'"
                                            onmouseout="this.style.background='#f8fafc'; this.style.borderColor='#e2e8f0'; this.style.transform='translateY(0)'"
                                            title="More actions">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>

                                    {{-- Dropdown Menu - Positioned using CSS --}}
                                    <div id="menu-{{ $shipment->id }}" class="dropdown-menu" style="
                                        position: absolute;
                                        top: 100%;
                                        right: 0;
                                        background: white;
                                        border: 1px solid #e2e8f0;
                                        border-radius: 0.625rem;
                                        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
                                        z-index: 999;
                                        width: 180px;
                                        padding: 0.375rem 0;
                                        overflow: hidden;
                                        display: none;
                                    ">
                                        <a href="{{ route('admin.shipments.show', $shipment->id) }}"
                                           style="
                                                display: flex;
                                                align-items: center;
                                                gap: 0.625rem;
                                                padding: 0.625rem 0.875rem;
                                                color: #475569;
                                                text-decoration: none;
                                                transition: background 0.15s ease;
                                                font-size: 0.75rem;
                                           "
                                           onmouseover="this.style.background='#f8fafc'"
                                           onmouseout="this.style.background='transparent'">
                                            <i class="fas fa-eye" style="color: #6366f1; width: 0.875rem; font-size: 0.75rem;"></i>
                                            View Details
                                        </a>

                                        <a href="{{ route('admin.shipments.edit', $shipment->id) }}"
                                           style="
                                                display: flex;
                                                align-items: center;
                                                gap: 0.625rem;
                                                padding: 0.625rem 0.875rem;
                                                color: #475569;
                                                text-decoration: none;
                                                transition: background 0.15s ease;
                                                font-size: 0.75rem;
                                           "
                                           onmouseover="this.style.background='#f8fafc'"
                                           onmouseout="this.style.background='transparent'">
                                            <i class="fas fa-edit" style="color: #10b981; width: 0.875rem; font-size: 0.75rem;"></i>
                                            Edit Shipment
                                        </a>


                                        <button onclick="confirmDeleteShipment('{{ $shipment->id }}', '{{ $shipment->product_name }}')"
                                                style="
                                                    display: flex;
                                                    align-items: center;
                                                    gap: 0.625rem;
                                                    width: 100%;
                                                    padding: 0.625rem 0.875rem;
                                                    border: none;
                                                    background: transparent;
                                                    color: #dc2626;
                                                    text-align: left;
                                                    cursor: pointer;
                                                    transition: background 0.15s ease;
                                                    font-size: 0.75rem;
                                                "
                                                onmouseover="this.style.background='#fef2f2'"
                                                onmouseout="this.style.background='transparent'">
                                            <i class="fas fa-trash-alt" style="width: 0.875rem; font-size: 0.75rem;"></i>
                                            Delete Shipment
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" style="padding: 2.5rem 1.25rem; text-align: center;">
                            <div style="
                                width: 3rem;
                                height: 3rem;
                                margin: 0 auto 0.75rem;
                                background: #f8fafc;
                                border-radius: 50%;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                border: 2px dashed #e2e8f0;
                            ">
                                <i class="fas fa-box-open" style="font-size: 1.125rem; color: #cbd5e1;"></i>
                            </div>
                            <div style="font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.375rem;">
                                No shipments found
                            </div>
                            <div style="color: #94a3b8; max-width: 16rem; margin: 0 auto; line-height: 1.4; font-size: 0.75rem;">
                                No shipment records match your search criteria. Try adjusting your filters or create a new shipment.
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($shipments->hasPages())
        <div style="
            padding: 1rem 1.25rem;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        ">
            <div style="font-size: 0.75rem; color: #64748b;">
                Showing {{ $shipments->firstItem() ?? 0 }}-{{ $shipments->lastItem() ?? 0 }} of {{ $shipments->total() }}
            </div>
            <div style="display: flex; align-items: center; gap: 0.375rem;">
                @if(!$shipments->onFirstPage())
                <a href="{{ $shipments->previousPageUrl() }}"
                   style="
                        background: white;
                        color: #475569;
                        padding: 0.375rem 0.875rem;
                        border-radius: 0.375rem;
                        font-size: 0.75rem;
                        text-decoration: none;
                        border: 1px solid #e2e8f0;
                        display: flex;
                        align-items: center;
                        gap: 0.375rem;
                        transition: all 0.15s ease;
                   "
                   onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#cbd5e1'"
                   onmouseout="this.style.background='white'; this.style.borderColor='#e2e8f0'">
                    <i class="fas fa-chevron-left" style="font-size: 0.6875rem;"></i>
                    Previous
                </a>
                @endif

                @foreach($shipments->getUrlRange(1, $shipments->lastPage()) as $page => $url)
                    @if($page == $shipments->currentPage())
                    <span style="
                        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
                        color: white;
                        padding: 0.375rem 0.75rem;
                        border-radius: 0.375rem;
                        font-size: 0.75rem;
                        font-weight: 600;
                    ">
                        {{ $page }}
                    </span>
                    @elseif($page == 1 || $page == $shipments->lastPage() || ($page >= $shipments->currentPage() - 1 && $page <= $shipments->currentPage() + 1))
                    <a href="{{ $url }}"
                       style="
                            color: #475569;
                            padding: 0.375rem 0.75rem;
                            border-radius: 0.375rem;
                            font-size: 0.75rem;
                            text-decoration: none;
                            transition: all 0.15s ease;
                       "
                       onmouseover="this.style.background='#f8fafc'"
                       onmouseout="this.style.background='transparent'">
                        {{ $page }}
                    </a>
                    @endif
                @endforeach

                @if($shipments->hasMorePages())
                <a href="{{ $shipments->nextPageUrl() }}"
                   style="
                        background: white;
                        color: #475569;
                        padding: 0.375rem 0.875rem;
                        border-radius: 0.375rem;
                        font-size: 0.75rem;
                        text-decoration: none;
                        border: 1px solid #e2e8f0;
                        display: flex;
                        align-items: center;
                        gap: 0.375rem;
                        transition: all 0.15s ease;
                   "
                   onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#cbd5e1'"
                   onmouseout="this.style.background='white'; this.style.borderColor='#e2e8f0'">
                    Next
                    <i class="fas fa-chevron-right" style="font-size: 0.6875rem;"></i>
                </a>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

{{-- ==================== MODALS ==================== --}}

{{-- Address Modal --}}
<div id="addressModal" style="
    position: fixed;
    inset: 0;
    display: none;
    align-items: center;
    justify-content: center;
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(3px);
    z-index: 9999999;
    padding: 0.875rem;
">
    <div style="
        background: white;
        border-radius: 0.875rem;
        width: 100%;
        max-width: 28rem;
        max-height: 85vh;
        overflow: hidden;
        box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.2);
        animation: modalSlideIn 0.25s ease;
    ">
        <div style="
            padding: 1.25rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        ">
            <div style="display: flex; align-items: center; gap: 0.625rem;">
                <div style="
                    width: 2rem;
                    height: 2rem;
                    background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
                    border-radius: 0.625rem;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: white;
                ">
                    <i class="fas fa-map-marker-alt" style="font-size: 0.875rem;"></i>
                </div>
                <div>
                    <h3 style="font-size: 1rem; font-weight: 600; color: #1e293b; margin: 0;">Shipment Address</h3>
                    <p style="font-size: 0.75rem; color: #64748b; margin: 0.1875rem 0 0 0;">Full delivery address details</p>
                </div>
            </div>
            <button onclick="closeAddressModal()"
                    style="
                        width: 1.75rem;
                        height: 1.75rem;
                        border-radius: 0.375rem;
                        background: #f8fafc;
                        border: 1px solid #e2e8f0;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        cursor: pointer;
                        color: #64748b;
                        transition: all 0.15s ease;
                    "
                    onmouseover="this.style.background='#f1f5f9'; this.style.borderColor='#cbd5e1'"
                    onmouseout="this.style.background='#f8fafc'; this.style.borderColor='#e2e8f0'">
                <i class="fas fa-times" style="font-size: 0.875rem;"></i>
            </button>
        </div>
        <div id="addressDisplay" style="
            padding: 1.25rem;
            max-height: 55vh;
            overflow-y: auto;
            font-size: 0.75rem;
            line-height: 1.5;
            color: #475569;
            white-space: pre-wrap;
        "></div>
    </div>
</div>

{{-- Payment Image Modal --}}
<div id="paymentImageModal" style="
    position: fixed;
    inset: 0;
    display: none;
    align-items: center;
    justify-content: center;
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(3px);
    z-index: 9999999;
    padding: 0.875rem;
">
    <div style="
        background: white;
        border-radius: 0.875rem;
        width: 100%;
        max-width: 36rem;
        max-height: 85vh;
        overflow: hidden;
        box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.2);
        animation: modalSlideIn 0.25s ease;
    ">
        <div style="
            padding: 1.25rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
 align-items: center;
        ">
            <div style="display: flex; align-items: center; gap: 0.625rem;">
                <div style="
                    width: 2rem;
                    height: 2rem;
                    background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
                    border-radius: 0.625rem;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: white;
                ">
                    <i class="fas fa-receipt" style="font-size: 0.875rem;"></i>
                </div>
                <div>
                    <h3 style="font-size: 1rem; font-weight: 600; color: #1e293b; margin: 0;">Payment Proof</h3>
                    <p style="font-size: 0.75rem; color: #64748b; margin: 0.1875rem 0 0 0;">Payment confirmation image</p>
                </div>
            </div>
            <button onclick="closePaymentImageModal()"
                    style="
                        width: 1.75rem;
                        height: 1.75rem;
                        border-radius: 0.375rem;
                        background: #f8fafc;
                        border: 1px solid #e2e8f0;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        cursor: pointer;
                        color: #64748b;
                        transition: all 0.15s ease;
                    "
                    onmouseover="this.style.background='#f1f5f9'; this.style.borderColor='#cbd5e1'"
                    onmouseout="this.style.background='#f8fafc'; this.style.borderColor='#e2e8f0'">
                <i class="fas fa-times" style="font-size: 0.875rem;"></i>
            </button>
        </div>
        <div style="padding: 1.25rem; display: flex; justify-content: center;">
            <img id="paymentImageDisplay" src="" style="
                max-width: 100%;
                max-height: 55vh;
                border-radius: 0.375rem;
                box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            ">
        </div>
    </div>
</div>

{{-- Delete Confirmation Modal --}}
<div id="deleteModal" style="
    position: fixed;
    inset: 0;
    display: none;
    align-items: center;
    justify-content: center;
    background: rgba(0,0,0,0.5);
    backdrop-filter: blur(3px);
    z-index: 9999999;
    padding: 0.875rem;
">
    <div style="
        background: white;
        border-radius: 0.875rem;
        width: 100%;
        max-width: 24rem;
        overflow: hidden;
        box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.2);
        animation: modalSlideIn 0.25s ease;
    ">
        <div style="
            padding: 1.25rem;
            border-bottom: 1px solid #fee2e2;
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        ">
            <div style="display: flex; align-items: center; gap: 0.625rem;">
                <div style="
                    width: 2rem;
                    height: 2rem;
                    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
                    border-radius: 0.625rem;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: white;
                ">
                    <i class="fas fa-exclamation-triangle" style="font-size: 0.875rem;"></i>
                </div>
                <div>
                    <h3 style="font-size: 1rem; font-weight: 600; color: #991b1b; margin: 0;">Delete Shipment</h3>
                    <p style="font-size: 0.75rem; color: #b91c1c; margin: 0.1875rem 0 0 0;">This action cannot be undone</p>
                </div>
            </div>
        </div>
        <div style="padding: 1.25rem;">
            <div style="font-size: 0.75rem; color: #475569; line-height: 1.5; margin-bottom: 1.25rem;">
                Are you sure you want to delete the shipment
                <span id="deleteShipmentName" style="font-weight: 600; color: #1e293b;"></span>?
                <br><br>
                <span style="color: #ef4444;">All related data will be permanently removed.</span>
            </div>
            <div style="font-size: 0.75rem; color: #475569; margin-bottom: 0.625rem;">
                Type <span style="
                    background: #fee2e2;
                    color: #991b1b;
                    padding: 0.125rem 0.375rem;
                    border-radius: 0.1875rem;
                    font-family: monospace;
                    font-weight: 600;
                ">DELETE</span> to confirm:
            </div>
            <input type="text" id="deleteConfirm" style="
                width: 100%;
                padding: 0.625rem 0.875rem;
                border: 1px solid #e2e8f0;
                border-radius: 0.625rem;
                font-size: 0.75rem;
                margin-bottom: 1.25rem;
                transition: all 0.15s ease;
            "
            onfocus="this.style.borderColor='#ef4444'; this.style.boxShadow='0 0 0 2px rgba(239, 68, 68, 0.1)'"
            onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'"
            placeholder="Type DELETE here...">
            <div style="display: flex; justify-content: flex-end; gap: 0.625rem;">
                <button onclick="closeDeleteModal()"
                        style="
                            background: white;
                            color: #475569;
                            padding: 0.625rem 1.25rem;
                            border-radius: 0.625rem;
                            font-size: 0.75rem;
                            font-weight: 500;
                            border: 1px solid #e2e8f0;
                            cursor: pointer;
                            transition: all 0.15s ease;
                        "
                        onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#cbd5e1'"
                        onmouseout="this.style.background='white'; this.style.borderColor='#e2e8f0'">
                    Cancel
                </button>
                <form id="deleteForm" method="POST" style="margin: 0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" id="deleteButton" disabled
                            style="
                                background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
                                color: white;
                                padding: 0.625rem 1.25rem;
                                border-radius: 0.625rem;
                                font-size: 0.75rem;
                                font-weight: 500;
                                border: none;
                                cursor: pointer;
                                transition: all 0.2s ease;
                            "
                            onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(239, 68, 68, 0.2)'"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                        Delete Shipment
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ==================== JAVASCRIPT ==================== --}}
<script>
// Toggle dropdown menu
function toggleMenu(menuId, button) {
    const menu = document.getElementById(menuId);
    const allMenus = document.querySelectorAll('.dropdown-menu');

    // Close all other menus
    allMenus.forEach(function(otherMenu) {
        if (otherMenu.id !== menuId) {
            otherMenu.style.display = 'none';
        }
    });

    // Toggle current menu
    if (menu.style.display === 'block') {
        menu.style.display = 'none';
    } else {
        menu.style.display = 'block';
    }
}

// Close dropdowns when clicking outside
document.addEventListener('click', function(event) {
    const allMenus = document.querySelectorAll('.dropdown-menu');
    const allButtons = document.querySelectorAll('.three-dot-menu-btn');

    let clickedInside = false;

    // Check if click was inside any menu or button
    allMenus.forEach(function(menu) {
        if (menu.contains(event.target)) {
            clickedInside = true;
        }
    });

    allButtons.forEach(function(button) {
        if (button.contains(event.target)) {
            clickedInside = true;
        }
    });

    // Close all menus if clicked outside
    if (!clickedInside) {
        allMenus.forEach(function(menu) {
            menu.style.display = 'none';
        });
    }
});

// Close dropdown on ESC key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        document.querySelectorAll('.dropdown-menu').forEach(function(menu) {
            menu.style.display = 'none';
        });
    }
});

// Close dropdown on scroll (optional)
window.addEventListener('scroll', function() {
    document.querySelectorAll('.dropdown-menu').forEach(function(menu) {
        menu.style.display = 'none';
    });
});

// Address Modal
function showFullAddress(address) {
    document.getElementById('addressDisplay').textContent = address;
    document.getElementById('addressModal').style.display = 'flex';
}

function closeAddressModal() {
    document.getElementById('addressModal').style.display = 'none';
}

// Payment Image Modal
function showPaymentImage(url) {
    document.getElementById('paymentImageDisplay').src = url;
    document.getElementById('paymentImageModal').style.display = 'flex';
}

function closePaymentImageModal() {
    document.getElementById('paymentImageModal').style.display = 'none';
    document.getElementById('paymentImageDisplay').src = '';
}

// Delete Modal
let currentShipmentId = null;

function confirmDeleteShipment(id, productName) {
    currentShipmentId = id;
    document.getElementById('deleteShipmentName').textContent = productName ? `"${productName}"` : 'this shipment';
    document.getElementById('deleteForm').action = "{{ route('admin.shipments.destroy', ':id') }}".replace(':id', id);
    document.getElementById('deleteConfirm').value = '';
    document.getElementById('deleteButton').disabled = true;
    document.getElementById('deleteModal').style.display = 'flex';

    // Close any open dropdown menu
    document.querySelectorAll('.dropdown-menu').forEach(function(menu) {
        menu.style.display = 'none';
    });
}

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
    document.getElementById('deleteConfirm').value = '';
    document.getElementById('deleteButton').disabled = true;
    currentShipmentId = null;
}

// Enable delete button when user types "DELETE"
document.getElementById('deleteConfirm')?.addEventListener('input', function(e) {
    const deleteButton = document.getElementById('deleteButton');
    deleteButton.disabled = e.target.value !== 'DELETE';
});

// Close modals when clicking outside
document.addEventListener('click', function(event) {
    const addressModal = document.getElementById('addressModal');
    const paymentModal = document.getElementById('paymentImageModal');
    const deleteModal = document.getElementById('deleteModal');

    if (addressModal.style.display === 'flex' && !addressModal.contains(event.target) && !event.target.closest('[onclick*="showFullAddress"]')) {
        closeAddressModal();
    }

    if (paymentModal.style.display === 'flex' && !paymentModal.contains(event.target) && !event.target.closest('[onclick*="showPaymentImage"]')) {
        closePaymentImageModal();
    }

    if (deleteModal.style.display === 'flex' && !deleteModal.contains(event.target) && !event.target.closest('[onclick*="confirmDeleteShipment"]')) {
        closeDeleteModal();
    }
});

// Close modals with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeAddressModal();
        closePaymentImageModal();
        closeDeleteModal();
    }
});
</script>

<style>
@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-15px) scale(0.97);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Dropdown menu styles */
.dropdown-menu {
    position: absolute;
    top: 100%;
    right: 0;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 0.625rem;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    z-index: 1000;
    min-width: 180px;
    padding: 0.375rem 0;
    overflow: hidden;
    display: none;
}

/* Ensure dropdown stays within table cell */
td > div:last-child {
    position: relative;
}

/* Make sure dropdown appears above other content */
.dropdown-menu {
    z-index: 1000;
}

/* Smooth scrollbar */
::-webkit-scrollbar {
    width: 4px;
    height: 4px;
}

::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 2px;
}

::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 2px;
}

::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>
@endsection
