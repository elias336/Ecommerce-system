@extends('layouts.admin')

@section('title', 'Payment Details')
@section('page-title', 'Payment Details')

@section('content')
<div style="
    max-width: 1400px;
    margin: 0 auto;
    padding: 1rem;
    border-radius:10px;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    min-height: 100vh;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
">

    {{-- Breadcrumb Navigation --}}
    <div style="margin-bottom: 1.25rem;">
        <div style="display: flex; align-items: center; gap: 0.375rem; font-size: 0.6875rem; color: #64748b;">
            <a href="{{ route('admin.dashboard') }}" style="
                color: #6366f1;
                text-decoration: none;
                display: flex;
                align-items: center;
                gap: 0.25rem;
                transition: all 0.2s ease;
            "
            onmouseover="this.style.color='#4f46e5'"
            onmouseout="this.style.color='#6366f1'">
                <i class="fas fa-home" style="font-size: 0.5625rem;"></i>
                Dashboard
            </a>
            <i class="fas fa-chevron-right" style="font-size: 0.4375rem; color: #cbd5e1;"></i>
            <a href="{{ route('admin.payments.index') }}" style="
                color: #6366f1;
                text-decoration: none;
                transition: all 0.2s ease;
            "
            onmouseover="this.style.color='#4f46e5'"
            onmouseout="this.style.color='#6366f1'">
                Payments
            </a>
            <i class="fas fa-chevron-right" style="font-size: 0.4375rem; color: #cbd5e1;"></i>
            <span style="color: #475569; font-weight: 600;">#{{ $payment->id }}</span>
        </div>
    </div>

    {{-- Header --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <div>
            <h1 style="
                font-size: 1.125rem;
                font-weight: 800;
                color: #0f172a;
                margin: 0 0 0.375rem 0;
                display: flex;
                align-items: center;
                gap: 0.5rem;
                letter-spacing: -0.025em;
            ">
                <div style="
                    width: 0.25rem;
                    height: 1.5rem;
                    background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
                    border-radius: 0.5rem;
                "></div>
                Payment Details
            </h1>
            <p style="
                font-size: 0.75rem;
                color: #64748b;
                margin: 0;
                font-weight: 500;
                max-width: 400px;
                line-height: 1.3;
            ">
                Transaction #{{ $payment->id }}
            </p>
        </div>
        <a href="{{ route('admin.payments.index') }}" style="
            background: white;
            color: #475569;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.75rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.375rem;
            text-decoration: none;
            box-shadow: 0 1px 6px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(226, 232, 240, 0.8);
            transition: all 0.3s ease;
        "
        onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(0, 0, 0, 0.08)'"
        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 6px rgba(0, 0, 0, 0.04)'">
            <i class="fas fa-arrow-left" style="color: #6366f1; font-size: 0.6875rem;"></i>
            Back
        </a>
    </div>

    {{-- Main Content Grid --}}
    <div style="display: grid; grid-template-columns: 1fr 280px; gap: 1rem; margin-bottom: 1.5rem;">
        {{-- Left Column --}}
        <div>
            {{-- Main Card --}}
            <div style="
                background: white;
                border-radius: 0.75rem;
                box-shadow: 0 6px 24px rgba(0, 0, 0, 0.04);
                border: 1px solid rgba(255, 255, 255, 0.2);
                overflow: hidden;
                backdrop-filter: blur(10px);
                position: relative;
            ">
                {{-- Header Gradient --}}
                <div style="
                    background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
                    padding: 1rem;
                    color: white;
                    position: relative;
                    overflow: hidden;
                ">
                    <div style="
                        position: absolute;
                        top: -40px;
                        right: -40px;
                        width: 120px;
                        height: 120px;
                        background: rgba(255, 255, 255, 0.1);
                        border-radius: 50%;
                    "></div>

                    <div style="display: flex; justify-content: space-between; align-items: flex-start; position: relative; z-index: 2;">
                        <div>
                            <div style="
                                font-size: 0.6875rem;
                                font-weight: 600;
                                opacity: 0.9;
                                margin-bottom: 0.25rem;
                                letter-spacing: 0.05em;
                                text-transform: uppercase;
                            ">
                                ID
                            </div>
                            <div style="
                                font-size: 1.25rem;
                                font-weight: 800;
                                letter-spacing: -0.02em;
                                font-family: 'SF Mono', 'Roboto Mono', monospace;
                            ">
                                {{ $payment->id }}
                            </div>
                            <div style="
                                display: flex;
                                align-items: center;
                                gap: 0.5rem;
                                margin-top: 0.75rem;
                            ">
                                <div style="
                                    background: rgba(255, 255, 255, 0.2);
                                    padding: 0.25rem 0.75rem;
                                    border-radius: 0.75rem;
                                    font-size: 0.6875rem;
                                    font-weight: 600;
                                    backdrop-filter: blur(10px);
                                    border: 1px solid rgba(255, 255, 255, 0.1);
                                ">
                                    <i class="fas fa-calendar" style="margin-right: 0.25rem; font-size: 0.5625rem;"></i>
                                    {{ $payment->created_at->format('M d, Y') }}
                                </div>
                            </div>
                        </div>
                        <div style="
                            width: 2.5rem;
                            height: 2.5rem;
                            border-radius: 0.625rem;
                            background: rgba(255, 255, 255, 0.2);
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            backdrop-filter: blur(10px);
                            border: 1px solid rgba(255, 255, 255, 0.1);
                        ">
                            <i class="fas fa-receipt" style="font-size: 1rem;"></i>
                        </div>
                    </div>
                </div>

                {{-- Card Body --}}
                <div style="padding: 1rem;">
                    {{-- Status Section --}}
                    <div style="
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        margin-bottom: 1rem;
                        padding-bottom: 1rem;
                        border-bottom: 1px solid rgba(241, 245, 249, 0.8);
                    ">
                        <div>
                            <div style="
                                font-size: 0.6875rem;
                                font-weight: 600;
                                color: #64748b;
                                margin-bottom: 0.375rem;
                                text-transform: uppercase;
                                letter-spacing: 0.05em;
                            ">
                                Status
                            </div>
                            @php
                                $statusColors = [
                                    'completed' => ['bg' => 'linear-gradient(135deg, #10b981 0%, #059669 100%)', 'icon' => 'fa-check-circle'],
                                    'pending' => ['bg' => 'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)', 'icon' => 'fa-clock'],
                                    'failed' => ['bg' => 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)', 'icon' => 'fa-times-circle'],
                                    'cancelled' => ['bg' => 'linear-gradient(135deg, #6b7280 0%, #4b5563 100%)', 'icon' => 'fa-ban']
                                ];
                                $status = $statusColors[$payment->status] ?? $statusColors['pending'];
                            @endphp
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <div style="
                                    background: {{ $status['bg'] }};
                                    color: white;
                                    padding: 0.375rem 1rem;
                                    border-radius: 1rem;
                                    font-size: 0.75rem;
                                    font-weight: 700;
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 0.375rem;
                                    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
                                ">
                                    <i class="fas {{ $status['icon'] }}" style="font-size: 0.625rem;"></i>
                                    {{ ucfirst($payment->status) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Details Grid --}}
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.75rem; margin-bottom: 1rem;">
                        {{-- Product Card --}}
                        <div style="
                            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
                            border-radius: 0.625rem;
                            padding: 0.75rem;
                            border: 1px solid rgba(226, 232, 240, 0.8);
                            transition: all 0.3s ease;
                        "
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(0, 0, 0, 0.05)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <div style="
                                    width: 2rem;
                                    height: 2rem;
                                    border-radius: 0.5rem;
                                    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    color: white;
                                    font-size: 0.75rem;
                                ">
                                    <i class="fas fa-box"></i>
                                </div>
                                <div>
                                    <div style="font-size: 0.875rem; font-weight: 700; color: #0f172a; line-height: 1.2;">
                                        @if($payment->product && $payment->product->name)
                                            {{ $payment->product->name }}
                                        @elseif($payment->product_name)
                                            {{ $payment->product_name }}
                                        @else
                                            Product
                                        @endif
                                    </div>
                                    <div style="font-size: 0.6875rem; color: #64748b; margin-top: 0.125rem;">Product</div>
                                </div>
                            </div>
                        </div>

                        {{-- Customer Card --}}
                        <div style="
                            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
                            border-radius: 0.625rem;
                            padding: 0.75rem;
                            border: 1px solid rgba(226, 232, 240, 0.8);
                            transition: all 0.3s ease;
                        "
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(0, 0, 0, 0.05)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <div style="
                                    width: 2rem;
                                    height: 2rem;
                                    border-radius: 0.5rem;
                                    background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    color: white;
                                    font-size: 0.75rem;
                                ">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <div style="font-size: 0.875rem; font-weight: 700; color: #0f172a; line-height: 1.2;">
                                        {{ $payment->user->full_name ?? '' }}
                                    </div>
                                    <div style="font-size: 0.6875rem; color: #64748b; margin-top: 0.125rem;">Customer</div>
                                </div>
                            </div>
                        </div>

                        {{-- Financial Card --}}
                        <div style="
                            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
                            border-radius: 0.625rem;
                            padding: 0.75rem;
                            border: 1px solid rgba(226, 232, 240, 0.8);
                            transition: all 0.3s ease;
                        "
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(0, 0, 0, 0.05)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <div style="
                                    width: 2rem;
                                    height: 2rem;
                                    border-radius: 0.5rem;
                                    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    color: white;
                                    font-size: 0.75rem;
                                ">
                                    <i class="fas fa-dollar-sign"></i>
                                </div>
                                <div>
                                    <div style="font-size: 1rem; font-weight: 800; color: #0f172a; line-height: 1.2;">
                                        ${{ number_format($payment->amount, 2) }}
                                    </div>
                                    <div style="font-size: 0.6875rem; color: #64748b; margin-top: 0.125rem;">Amount</div>
                                </div>
                            </div>
                        </div>

                        {{-- Timeline Preview Card --}}
                        <div style="
                            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
                            border-radius: 0.625rem;
                            padding: 0.75rem;
                            border: 1px solid rgba(186, 230, 253, 0.5);
                            transition: all 0.3s ease;
                        "
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 16px rgba(0, 0, 0, 0.05)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <div style="
                                    width: 2rem;
                                    height: 2rem;
                                    border-radius: 0.5rem;
                                    background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    color: white;
                                    font-size: 0.75rem;
                                ">
                                    <i class="fas fa-history"></i>
                                </div>
                                <div>
                                    <div style="font-size: 0.875rem; font-weight: 700; color: #0f172a; line-height: 1.2;">
                                        Timeline
                                    </div>
                                    <div style="font-size: 0.6875rem; color: #64748b; margin-top: 0.125rem;">Flow</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Timeline Section --}}
            <div style="
                background: white;
                border-radius: 0.75rem;
                box-shadow: 0 6px 24px rgba(0, 0, 0, 0.04);
                border: 1px solid rgba(255, 255, 255, 0.2);
                padding: 1rem;
                margin-top: 1rem;
                backdrop-filter: blur(10px);
            ">
                <h3 style="
                    font-size: 0.875rem;
                    font-weight: 700;
                    color: #0f172a;
                    margin: 0 0 0.75rem 0;
                    display: flex;
                    align-items: center;
                    gap: 0.5rem;
                ">
                    <i class="fas fa-stream" style="color: #0ea5e9; font-size: 0.75rem;"></i>
                    Timeline
                </h3>
                <div style="position: relative; padding-left: 1rem;">
                    {{-- Timeline line --}}
                    <div style="
                        position: absolute;
                        left: 0.5rem;
                        top: 0;
                        bottom: 0;
                        width: 2px;
                        background: linear-gradient(to bottom, #0ea5e9, #8b5cf6);
                        border-radius: 1px;
                    "></div>

                    {{-- Timeline items --}}
                    @foreach([
                        ['icon' => 'fa-plus', 'color' => '#0ea5e9', 'title' => 'Created', 'time' => $payment->created_at],
                        ['icon' => 'fa-cogs', 'color' => '#8b5cf6', 'title' => ucfirst($payment->status), 'time' => $payment->updated_at],
                        ['icon' => 'fa-check', 'color' => '#10b981', 'title' => 'Completed', 'time' => 'Now']
                    ] as $item)
                    <div style="
                        display: flex;
                        align-items: center;
                        gap: 0.75rem;
                        position: relative;
                        margin-bottom: 1rem;
                    ">
                        <div style="
                            width: 1.5rem;
                            height: 1.5rem;
                            border-radius: 50%;
                            background: {{ $item['color'] }};
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            color: white;
                            z-index: 1;
                            flex-shrink: 0;
                            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
                        ">
                            <i class="fas {{ $item['icon'] }}" style="font-size: 0.625rem;"></i>
                        </div>
                        <div style="flex: 1;">
                            <div style="
                                font-size: 0.75rem;
                                font-weight: 700;
                                color: #0f172a;
                                margin-bottom: 0.125rem;
                            ">
                                {{ $item['title'] }}
                            </div>
                            <div style="
                                font-size: 0.625rem;
                                color: #94a3b8;
                                font-weight: 500;
                            ">
                                {{ is_string($item['time']) ? $item['time'] : $item['time']->format('M d, h:i A') }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right Column --}}
        <div>
            {{-- Quick Actions --}}
            <div style="
                background: white;
                border-radius: 0.75rem;
                box-shadow: 0 6px 24px rgba(0, 0, 0, 0.04);
                border: 1px solid rgba(255, 255, 255, 0.2);
                padding: 1rem;
                margin-bottom: 1rem;
                backdrop-filter: blur(10px);
            ">
                <h3 style="
                    font-size: 0.875rem;
                    font-weight: 700;
                    color: #0f172a;
                    margin: 0 0 0.75rem 0;
                    display: flex;
                    align-items: center;
                    gap: 0.375rem;
                ">
                    <i class="fas fa-bolt" style="color: #f59e0b; font-size: 0.75rem;"></i>
                    Actions
                </h3>
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    @if($payment->status !== 'completed')
                    <a href="{{ route('admin.payments.edit', $payment) }}" style="
                        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
                        color: white;
                        padding: 0.5rem 0.75rem;
                        border-radius: 0.5rem;
                        font-weight: 600;
                        font-size: 0.75rem;
                        text-decoration: none;
                        display: flex;
                        align-items: center;
                        gap: 0.375rem;
                        justify-content: center;
                        transition: all 0.3s ease;
                        box-shadow: 0 3px 10px rgba(99, 102, 241, 0.2);
                    "
                    onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(99, 102, 241, 0.3)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 3px 10px rgba(99, 102, 241, 0.2)'">
                        <i class="fas fa-edit" style="font-size: 0.6875rem;"></i>
                        Edit
                    </a>

                    <form action="{{ route('admin.payments.update', $payment->id) }}" method="POST" style="margin: 0;">
                        @csrf
                        @method('PUT')
                        <select name="status"
                                onchange="this.form.submit()"
                                style="
                                    width: 100%;
                                    padding: 0.5rem 0.75rem;
                                    border: 1px solid #e2e8f0;
                                    border-radius: 0.5rem;
                                    font-size: 0.75rem;
                                    background: white;
                                    color: #0f172a;
                                    font-weight: 600;
                                    cursor: pointer;
                                    transition: all 0.3s ease;
                                    appearance: none;
                                    background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="%2394a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>');
                                    background-repeat: no-repeat;
                                    background-position: right 0.5rem center;
                                    background-size: 0.625rem;
                                "
                                onfocus="this.style.borderColor='#6366f6'"
                                onblur="this.style.borderColor='#e2e8f0'">
                            <option value="">Update Status</option>
                            <option value="completed">Completed</option>
                            <option value="pending">Pending</option>
                            <option value="failed">Failed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </form>
                    @endif

                    <a href="#" onclick="window.print()" style="
                        background: white;
                        color: #475569;
                        padding: 0.5rem 0.75rem;
                        border-radius: 0.5rem;
                        font-weight: 600;
                        font-size: 0.75rem;
                        text-decoration: none;
                        display: flex;
                        align-items: center;
                        gap: 0.375rem;
                        justify-content: center;
                        border: 1px solid #e2e8f0;
                        transition: all 0.3s ease;
                    "
                    onmouseover="this.style.background='#f8fafc'"
                    onmouseout="this.style.background='white'">
                        <i class="fas fa-print" style="color: #64748b; font-size: 0.6875rem;"></i>
                        Print
                    </a>

                    @if($payment->status !== 'completed')
                    <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST" onsubmit="return confirm('Delete this payment?');" style="margin: 0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="
                            width: 100%;
                            background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
                            color: #dc2626;
                            padding: 0.5rem 0.75rem;
                            border-radius: 0.5rem;
                            font-weight: 600;
                            font-size: 0.75rem;
                            border: 1px solid #fecaca;
                            cursor: pointer;
                            display: flex;
                            align-items: center;
                            gap: 0.375rem;
                            justify-content: center;
                            transition: all 0.3s ease;
                        "
                        onmouseover="this.style.transform='translateY(-1px)'"
                        onmouseout="this.style.transform='translateY(0)'">
                            <i class="fas fa-trash-alt" style="font-size: 0.6875rem;"></i>
                            Delete
                        </button>
                    </form>
                    @else
                    <div style="
                        background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
                        border: 1px solid #a7f3d0;
                        border-radius: 0.5rem;
                        padding: 0.75rem;
                        text-align: center;
                    ">
                        <i class="fas fa-lock" style="color: #059669; font-size: 0.875rem; margin-bottom: 0.25rem;"></i>
                        <div style="font-size: 0.75rem; color: #065f46; font-weight: 700;">Locked</div>
                        <div style="font-size: 0.625rem; color: #047857; margin-top: 0.125rem;">Cannot modify</div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Summary Card --}}
            <div style="
                background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
                border-radius: 0.75rem;
                box-shadow: 0 6px 24px rgba(0, 0, 0, 0.04);
                border: 1px solid rgba(186, 230, 253, 0.5);
                padding: 1rem;
                backdrop-filter: blur(10px);
            ">
                <h3 style="
                    font-size: 0.875rem;
                    font-weight: 700;
                    color: #0c4a6e;
                    margin: 0 0 0.75rem 0;
                    display: flex;
                    align-items: center;
                    gap: 0.375rem;
                ">
                    <i class="fas fa-chart-bar" style="color: #0ea5e9; font-size: 0.75rem;"></i>
                    Summary
                </h3>
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <div style="
                        background: white;
                        border-radius: 0.5rem;
                        padding: 0.75rem;
                        border: 1px solid rgba(226, 232, 240, 0.8);
                    ">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.375rem;">
                            <div style="font-size: 0.6875rem; color: #64748b; font-weight: 500;">Value</div>
                            <div style="
                                font-size: 0.875rem;
                                font-weight: 800;
                                color: #0f172a;
                            ">
                                ${{ number_format($payment->amount, 2) }}
                            </div>
                        </div>
                        <div style="
                            width: 100%;
                            height: 3px;
                            background: #e2e8f0;
                            border-radius: 1.5px;
                            overflow: hidden;
                        ">
                            <div style="
                                width: {{ $payment->status === 'completed' ? '100%' : ($payment->status === 'pending' ? '60%' : '30%') }};
                                height: 100%;
                                background: linear-gradient(90deg, #6366f1, #8b5cf6);
                                border-radius: 1.5px;
                                transition: width 0.5s ease;
                            "></div>
                        </div>
                    </div>

                    <div style="
                        background: white;
                        border-radius: 0.5rem;
                        padding: 0.75rem;
                        border: 1px solid rgba(226, 232, 240, 0.8);
                    ">
                        <div style="font-size: 0.6875rem; color: #64748b; font-weight: 500; margin-bottom: 0.375rem;">Method</div>
                        <div style="display: flex; align-items: center; gap: 0.375rem;">
                            <div style="
                                width: 1.75rem;
                                height: 1.75rem;
                                border-radius: 0.375rem;
                                background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                color: white;
                            ">
                                <i class="fas fa-credit-card" style="font-size: 0.625rem;"></i>
                            </div>
                            <div style="font-size: 0.75rem; font-weight: 600; color: #0f172a;">Card</div>
                        </div>
                    </div>

                    <div style="
                        background: white;
                        border-radius: 0.5rem;
                        padding: 0.75rem;
                        border: 1px solid rgba(226, 232, 240, 0.8);
                    ">
                        <div style="font-size: 0.6875rem; color: #64748b; font-weight: 500; margin-bottom: 0.375rem;">Transaction ID</div>
                        <div style="
                            display: flex;
                            align-items: center;
                            gap: 0.375rem;
                            font-family: 'SF Mono', 'Roboto Mono', monospace;
                        ">
                            <div style="
                                flex: 1;
                                background: #f8fafc;
                                padding: 0.375rem 0.5rem;
                                border-radius: 0.375rem;
                                font-size: 0.6875rem;
                                color: #0f172a;
                                font-weight: 600;
                                border: 1px solid #e2e8f0;
                                word-break: break-all;
                            ">
                                {{ $payment->transaction_id ?? 'N/A' }}
                            </div>
                            <button onclick="copyToClipboard('{{ $payment->transaction_id ?? '' }}')" style="
                                width: 1.75rem;
                                height: 1.75rem;
                                border-radius: 0.375rem;
                                background: #f1f5f9;
                                border: 1px solid #e2e8f0;
                                color: #64748b;
                                cursor: pointer;
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                transition: all 0.2s ease;
                            "
                            onmouseover="this.style.background='#e2e8f0'"
                            onmouseout="this.style.background='#f1f5f9'">
                                <i class="fas fa-copy" style="font-size: 0.6875rem;"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    if (!text) return;
    navigator.clipboard.writeText(text).then(() => {
        alert('Copied!');
    });
}
</script>

<style>
* {
    transition: background-color 0.2s ease,
                border-color 0.2s ease,
                transform 0.2s ease,
                box-shadow 0.2s ease;
}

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
</style>
@endsection
