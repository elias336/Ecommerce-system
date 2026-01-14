@extends('layouts.admin')

@section('title', 'Payments Management')
@section('page-title')
    <span style="font-size: 18px;">Payments Dashboard</span>
@endsection

@section('content')
<style>
    /* ==================== */
    /* DARK THEME OVERRIDES */
    /* ==================== */
    [data-theme="dark"] {
        background: #12141a !important;
        color: #f0f0f0;
    }

    [data-theme="dark"] div[style*="background:#f9fafb"],
    [data-theme="dark"] .container-fluid {
        background: #12141a !important;
    }

    /* Stats Cards Dark Theme */
    [data-theme="dark"] div[style*="background:linear-gradient(135deg, #667eea 0%, #764ba2 100%)"] {
        background: linear-gradient(135deg, #8ba1f5 0%, #667eea 100%) !important;
    }

    [data-theme="dark"] div[style*="background:linear-gradient(135deg, #10b981 0%, #059669 100%)"] {
        background: linear-gradient(135deg, #1cc88a 0%, #17a371 100%) !important;
    }

    [data-theme="dark"] div[style*="background:linear-gradient(135deg, #f59e0b 0%, #d97706 100%)"] {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%) !important;
    }

    [data-theme="dark"] div[style*="background:linear-gradient(135deg, #ef4444 0%, #dc2626 100%)"] {
        background: linear-gradient(135deg, #f47a6a 0%, #e74a3b 100%) !important;
    }

    /* Stats Card Icons Dark Theme */
    [data-theme="dark"] div[style*="background:rgba(255,255,255,0.2)"] {
        background: rgba(255, 255, 255, 0.1) !important;
        border-color: rgba(255, 255, 255, 0.15) !important;
    }

    /* Cards & Containers Dark Theme */
    [data-theme="dark"] div[style*="background:#ffffff"] {
        background: #1a1d23 !important;
        border-color: #2a2d33 !important;
        color: #f0f0f0 !important;
    }

    [data-theme="dark"] h1,
    [data-theme="dark"] h2,
    [data-theme="dark"] .modal-title {
        color: #f0f0f0 !important;
    }

    [data-theme="dark"] p[style*="color:#6b7280"],
    [data-theme="dark"] .text-muted {
        color: #b0b0b0 !important;
    }

    /* Header Dark Theme */
    [data-theme="dark"] .header-title {
        color: #f0f0f0 !important;
    }

    [data-theme="dark"] .header-subtitle {
        color: #b0b0b0 !important;
    }

    /* Buttons Dark Theme */
    [data-theme="dark"] button[style*="background:#ffffff"] {
        background: #2a2d33 !important;
        border-color: #444 !important;
        color: #b0b0b0 !important;
    }

    [data-theme="dark"] button[style*="background:#ffffff"]:hover {
        background: #3a3d43 !important;
        border-color: #555 !important;
        color: #f0f0f0 !important;
    }

    [data-theme="dark"] button[style*="color:#3b82f6"] i {
        color: #8ba1f5 !important;
    }

    /* Search and Filter Dark Theme */
    [data-theme="dark"] input[type="text"] {
        background: #2a2d33 !important;
        border-color: #444 !important;
        color: #f0f0f0 !important;
    }

    [data-theme="dark"] input[type="text"]::placeholder {
        color: #888 !important;
    }

    [data-theme="dark"] select {
        background: #2a2d33 !important;
        border-color: #444 !important;
        color: #f0f0f0 !important;
    }

    [data-theme="dark"] select option {
        background: #1a1d23 !important;
        color: #f0f0f0 !important;
    }

    [data-theme="dark"] form[style*="background:linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%)"] select {
        background: linear-gradient(135deg, #8ba1f5 0%, #667eea 100%) !important;
        color: white !important;
        border-color: rgba(255, 255, 255, 0.2) !important;
    }

    /* Table Dark Theme */
    [data-theme="dark"] thead tr {
        background: #2a2d33 !important;
    }

    [data-theme="dark"] th {
        color: #b0b0b0 !important;
        border-bottom-color: #444 !important;
    }

    [data-theme="dark"] tbody tr {
        border-bottom-color: #333 !important;
    }

    [data-theme="dark"] tbody tr:hover {
        background: #2a2d33 !important;
    }

    [data-theme="dark"] td {
        color: #f0f0f0 !important;
    }

    /* Table Text Colors */
    [data-theme="dark"] div[style*="color:#111827"] {
        color: #f0f0f0 !important;
    }

    [data-theme="dark"] div[style*="color:#6b7280"] {
        color: #b0b0b0 !important;
    }

    /* Email Links Dark Theme */
    [data-theme="dark"] a[style*="color:#2563eb"] {
        color: #8ba1f5 !important;
    }

    [data-theme="dark"] a[style*="color:#2563eb"]:hover {
        color: #a0b4f8 !important;
    }

    /* Status Badges Dark Theme */
    [data-theme="dark"] span[style*="background:#10b981"] {
        background: rgba(28, 200, 138, 0.2) !important;
        color: #1cc88a !important;
    }

    [data-theme="dark"] span[style*="background:#f59e0b"] {
        background: rgba(255, 193, 7, 0.2) !important;
        color: #ffc107 !important;
    }

    [data-theme="dark"] span[style*="background:#ef4444"] {
        background: rgba(231, 74, 59, 0.2) !important;
        color: #f47a6a !important;
    }

    [data-theme="dark"] span[style*="background:#6b7280"] {
        background: rgba(107, 114, 128, 0.2) !important;
        color: #adb5bd !important;
    }

    /* Action Buttons Dark Theme */
    [data-theme="dark"] button[style*="background:#fff"] {
        background: #2a2d33 !important;
        border-color: #444 !important;
        color: #b0b0b0 !important;
    }

    [data-theme="dark"] button[style*="background:#fff"]:hover {
        background: #3a3d43 !important;
        border-color: #555 !important;
        color: #f0f0f0 !important;
    }

    /* Dropdown Menu Dark Theme */
    [data-theme="dark"] .dropdown-menu {
        background: #2a2d33 !important;
        border-color: #444 !important;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3) !important;
    }

    [data-theme="dark"] .dropdown-menu a,
    [data-theme="dark"] .dropdown-menu button {
        color: #f0f0f0 !important;
    }

    [data-theme="dark"] .dropdown-menu a:hover,
    [data-theme="dark"] .dropdown-menu button:hover {
        background: #3a3d43 !important;
    }

    [data-theme="dark"] .dropdown-menu div[style*="border-top:1px solid #f3f4f6"] {
        border-color: #444 !important;
    }

    [data-theme="dark"] .dropdown-menu div[style*="color:#6b7280"] {
        color: #b0b0b0 !important;
    }

    [data-theme="dark"] .dropdown-menu form select {
        background: #1a1d23 !important;
        border-color: #444 !important;
        color: #f0f0f0 !important;
    }

    [data-theme="dark"] .dropdown-menu form select option {
        background: #2a2d33 !important;
        color: #f0f0f0 !important;
    }

    /* Pagination Dark Theme */
    [data-theme="dark"] div[style*="background:#f9fafb"] {
        background: #2a2d33 !important;
        border-color: #444 !important;
    }

    [data-theme="dark"] a[style*="color:#6b7280"],
    [data-theme="dark"] span[style*="color:#6b7280"] {
        color: #b0b0b0 !important;
    }

    [data-theme="dark"] a[style*="color:#6b7280"]:hover {
        color: #f0f0f0 !important;
        background: #3a3d43 !important;
    }

    [data-theme="dark"] span[style*="background:#3b82f6"] {
        background: #8ba1f5 !important;
        color: white !important;
    }

    [data-theme="dark"] span[style*="color:#9ca3af"] {
        color: #666 !important;
    }

    /* Empty State Dark Theme */
    [data-theme="dark"] div[style*="background:#f9fafb"]:has(i.fa-receipt) {
        background: #2a2d33 !important;
        border-color: #444 !important;
    }

    [data-theme="dark"] i[style*="color:#d1d5db"] {
        color: #666 !important;
    }

    [data-theme="dark"] div[style*="color:#6b7280"]:has(+ div[style*="color:#9ca3af"]) {
        color: #f0f0f0 !important;
    }

    [data-theme="dark"] div[style*="color:#9ca3af"] {
        color: #b0b0b0 !important;
    }

    /* Delete Button Dark Theme */
    [data-theme="dark"] button[style*="color:#dc2626"] {
        color: #f47a6a !important;
    }

    [data-theme="dark"] button[style*="color:#dc2626"]:hover {
        background: rgba(244, 122, 106, 0.1) !important;
    }

    [data-theme="dark"] i[style*="color:#dc2626"] {
        color: #f47a6a !important;
    }

    /* Locked Payments Dark Theme */
    [data-theme="dark"] i[style*="color:#10b981"] {
        color: #1cc88a !important;
    }

    /* Search Icon Container */
    [data-theme="dark"] span[style*="background-color:#3b82f6"] {
        background-color: #8ba1f5 !important;
    }

    /* ==================== */
    /* ORIGINAL STYLES */
    /* ==================== */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-4px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Ensure dropdowns appear above everything */
    [id^="menu-"] {
        z-index: 10000 !important;
        background-color: white !important;
    }

    [data-theme="dark"] [id^="menu-"] {
        background-color: #2a2d33 !important;
    }

    /* Make sure table doesn't clip dropdowns */
    table {
        position: relative;
    }

    td {
        position: static !important;
        overflow: visible !important;
    }

    /* Smooth transitions for dropdown */
    [id^="menu-"] {
        animation: fadeIn 0.2s ease;
    }

    /* Hover effects */
    tr:hover {
        background-color: #f9fafb !important;
    }

    [data-theme="dark"] tr:hover {
        background-color: #2a2d33 !important;
    }

    /* Container styling */
    .container-fluid {
        padding: 1rem 1.25rem;
        min-height: 100vh;
    }

    /* Stats card animations */
    .stats-card {
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .stats-card:hover {
        transform: translateY(-2px);
    }

    /* Action button hover effects */
    .action-btn:hover {
        background: #f3f4f6 !important;
    }

    [data-theme="dark"] .action-btn:hover {
        background: #3a3d43 !important;
    }

    /* Email link hover */
    .email-link:hover {
        text-decoration: underline;
    }

    /* Status badge hover */
    .status-badge:hover {
        opacity: 0.9;
    }

    /* Pagination link hover */
    .pagination-link:hover {
        background: #f3f4f6 !important;
    }

    [data-theme="dark"] .pagination-link:hover {
        background: #3a3d43 !important;
    }

    /* Active page indicator */
    .page-active {
        background: #3b82f6 !important;
        color: white !important;
        font-weight: 600;
    }

    [data-theme="dark"] .page-active {
        background: #8ba1f5 !important;
    }

    /* Dropdown position classes */
    .dropdown-below::before {
        content: '';
        position: absolute;
        top: -5px;
        right: 15px;
        width: 10px;
        height: 10px;
        background: inherit;
        border-top: 1px solid #d1d5db;
        border-left: 1px solid #d1d5db;
        transform: rotate(45deg);
        z-index: -1;
    }

    [data-theme="dark"] .dropdown-below::before {
        border-color: #444;
    }

    .dropdown-above::before {
        content: '';
        position: absolute;
        bottom: -5px;
        right: 15px;
        width: 10px;
        height: 10px;
        background: inherit;
        border-bottom: 1px solid #d1d5db;
        border-right: 1px solid #d1d5db;
        transform: rotate(45deg);
        z-index: -1;
    }

    [data-theme="dark"] .dropdown-above::before {
        border-color: #444;
    }

    /* Scrollbar styling */
    ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    ::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 3px;
    }

    [data-theme="dark"] ::-webkit-scrollbar-track {
        background: #2a2d33;
    }

    ::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }

    [data-theme="dark"] ::-webkit-scrollbar-thumb {
        background: #444;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    [data-theme="dark"] ::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    /* Form select focus state */
    select:focus {
        outline: none;
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1) !important;
    }

    [data-theme="dark"] select:focus {
        border-color: #8ba1f5 !important;
        box-shadow: 0 0 0 2px rgba(139, 161, 245, 0.1) !important;
    }

    /* Input focus state */
    input:focus {
        outline: none;
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1) !important;
    }

    [data-theme="dark"] input:focus {
        border-color: #8ba1f5 !important;
        box-shadow: 0 0 0 2px rgba(139, 161, 245, 0.1) !important;
    }

    /* Button focus state */
    button:focus {
        outline: none;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1) !important;
    }

    [data-theme="dark"] button:focus {
        box-shadow: 0 0 0 2px rgba(139, 161, 245, 0.1) !important;
    }

    /* Table header sticky if needed */
    thead {
        position: sticky;
        top: 0;
        z-index: 10;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr) !important;
        }

        .toolbar {
            flex-direction: column !important;
            gap: 10px !important;
        }

        .search-input {
            width: 100% !important;
        }
    }

    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr !important;
        }
    }
</style>

<div style="max-width:100%;margin:0 auto;border-radius:10px;padding:15px;font-family:'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;background:#f9fafb;min-height:100vh;">

    {{-- EXTRA SMALL Colorful Cards Section --}}
    <div class="stats-grid" style="display:grid;grid-template-columns:repeat(4, 1fr);gap:10px;margin-bottom:20px;">
        {{-- Total Revenue Card --}}
        <div class="stats-card" style="background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);border-radius:8px;padding:12px;box-shadow:0 3px 8px rgba(102, 126, 234, 0.18);color:white;transition:all 0.2s ease;cursor:pointer;"
             onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 15px rgba(102, 126, 234, 0.25)'"
             onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 3px 8px rgba(102, 126, 234, 0.18)'">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:8px;">
                <div>
                    <div style="font-size:10px;font-weight:600;opacity:0.9;margin-bottom:2px;text-transform:uppercase;letter-spacing:0.3px;">Total Revenue</div>
                    <div style="font-size:18px;font-weight:800;letter-spacing:-0.3px;">${{ number_format($payments->where('status', 'completed')->sum('amount'), 2) }}</div>
                </div>
                <div style="width:32px;height:32px;border-radius:6px;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;border:1px solid rgba(255,255,255,0.1);">
                    <i class="fas fa-dollar-sign" style="font-size:12px;"></i>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:4px;padding-top:8px;border-top:1px solid rgba(255,255,255,0.2);">
                <div style="display:flex;align-items:center;gap:2px;font-size:10px;font-weight:600;">
                    <i class="fas fa-arrow-up" style="font-size:8px;"></i>
                    <span>12.5%</span>
                </div>
                <div style="font-size:9px;opacity:0.8;margin-left:auto;">vs last month</div>
            </div>
        </div>

        {{-- Completed Payments Card --}}
        <div class="stats-card" style="background:linear-gradient(135deg, #10b981 0%, #059669 100%);border-radius:8px;padding:12px;box-shadow:0 3px 8px rgba(16, 185, 129, 0.18);color:white;transition:all 0.2s ease;cursor:pointer;"
             onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 15px rgba(16, 185, 129, 0.25)'"
             onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 3px 8px rgba(16, 185, 129, 0.18)'">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:8px;">
                <div>
                    <div style="font-size:10px;font-weight:600;opacity:0.9;margin-bottom:2px;text-transform:uppercase;letter-spacing:0.3px;">Completed</div>
                    <div style="font-size:18px;font-weight:800;letter-spacing:-0.3px;">{{ $payments->where('status', 'completed')->count() }}</div>
                </div>
                <div style="width:32px;height:32px;border-radius:6px;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;border:1px solid rgba(255,255,255,0.1);">
                    <i class="fas fa-check-circle" style="font-size:12px;"></i>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:4px;padding-top:8px;border-top:1px solid rgba(255,255,255,0.2);">
                <div style="font-size:10px;font-weight:600;">
                    {{ number_format(($payments->where('status', 'completed')->count() / max($payments->count(), 1)) * 100, 1) }}%
                </div>
                <div style="font-size:9px;opacity:0.8;margin-left:auto;">success rate</div>
            </div>
        </div>

        {{-- Pending Payments Card --}}
        <div class="stats-card" style="background:linear-gradient(135deg, #f59e0b 0%, #d97706 100%);border-radius:8px;padding:12px;box-shadow:0 3px 8px rgba(245, 158, 11, 0.18);color:white;transition:all 0.2s ease;cursor:pointer;"
             onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 15px rgba(245, 158, 11, 0.25)'"
             onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 3px 8px rgba(245, 158, 11, 0.18)'">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:8px;">
                <div>
                    <div style="font-size:10px;font-weight:600;opacity:0.9;margin-bottom:2px;text-transform:uppercase;letter-spacing:0.3px;">Pending</div>
                    <div style="font-size:18px;font-weight:800;letter-spacing:-0.3px;">{{ $payments->where('status', 'pending')->count() }}</div>
                </div>
                <div style="width:32px;height:32px;border-radius:6px;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;border:1px solid rgba(255,255,255,0.1);">
                    <i class="fas fa-clock" style="font-size:12px;"></i>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:4px;padding-top:8px;border-top:1px solid rgba(255,255,255,0.2);">
                <div style="display:flex;align-items:center;gap:2px;font-size:10px;font-weight:600;">
                    <i class="fas fa-exclamation-circle" style="font-size:8px;"></i>
                    <span>Action required</span>
                </div>
                <div style="font-size:9px;opacity:0.8;margin-left:auto;">review needed</div>
            </div>
        </div>

        {{-- Failed/Cancelled Card --}}
        <div class="stats-card" style="background:linear-gradient(135deg, #ef4444 0%, #dc2626 100%);border-radius:8px;padding:12px;box-shadow:0 3px 8px rgba(239, 68, 68, 0.18);color:white;transition:all 0.2s ease;cursor:pointer;"
             onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 15px rgba(239, 68, 68, 0.25)'"
             onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 3px 8px rgba(239, 68, 68, 0.18)'">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:8px;">
                <div>
                    <div style="font-size:10px;font-weight:600;opacity:0.9;margin-bottom:2px;text-transform:uppercase;letter-spacing:0.3px;">Failed/Cancelled</div>
                    <div style="font-size:18px;font-weight:800;letter-spacing:-0.3px;">{{ $payments->whereIn('status', ['failed', 'cancelled'])->count() }}</div>
                </div>
                <div style="width:32px;height:32px;border-radius:6px;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;border:1px solid rgba(255,255,255,0.1);">
                    <i class="fas fa-times-circle" style="font-size:12px;"></i>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:4px;padding-top:8px;border-top:1px solid rgba(255,255,255,0.2);">
                <div style="display:flex;align-items:center;gap:2px;font-size:10px;font-weight:600;">
                    <i class="fas fa-chart-line" style="font-size:8px;"></i>
                    <span>Monitor</span>
                </div>
                <div style="font-size:9px;opacity:0.8;margin-left:auto;">issues detected</div>
            </div>
        </div>
    </div>

    {{-- Header --}}
    <div style="background:#ffffff;border-radius:10px;padding:16px;margin-bottom:16px;box-shadow:0 1px 4px rgba(0,0,0,0.05);border:1px solid #e5e7eb;width:100%;">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <div>
                <h1 class="header-title" style="font-size:14px;font-weight:700;color:#111827;margin:0 0 3px 0;">Payments Lists</h1>
                <p class="header-subtitle" style="font-size:11px;color:#6b7280;margin:0;font-weight:500;">Real-time insights and management for all payment transactions</p>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                <button style="background:#ffffff;color:#374151;padding:6px 12px;border:none;border-radius:6px;font-weight:600;font-size:11px;cursor:pointer;display:flex;align-items:center;gap:4px;box-shadow:0 1px 2px rgba(0,0,0,0.08);border:1px solid #e5e7eb;transition:all 0.2s;"
                        onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)'"
                        onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 1px 2px rgba(0,0,0,0.08)'">
                    <i class="fas fa-file-export" style="color:#3b82f6;font-size:11px;"></i>
                    Export Report
                </button>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <div style="background:#ffffff;border-radius:10px;box-shadow:0 1px 4px rgba(0,0,0,0.05);border:1px solid #e5e7eb;overflow:hidden;width:100%;">
        {{-- Toolbar --}}
        <div class="toolbar" style="display:flex;justify-content:space-between;align-items:center;padding:16px;border-bottom:1px solid #e5e7eb;">
            <div>
                <h2 style="font-size:16px;font-weight:700;color:#111827;margin:0;display:flex;align-items:center;gap:6px;">
                    <span>All Payments</span>
                    <span style="background:#3b82f6;color:white;padding:2px 8px;border-radius:10px;font-size:11px;font-weight:600;">{{ $payments->total() }} transactions</span>
                </h2>
                <p style="font-size:11px;color:#6b7280;margin:3px 0 0 0;font-weight:500;">Manage and monitor all payment activities</p>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                <form method="GET" action="{{ route('admin.payments.index') }}" style="margin:0;">
                    <div style="display:flex;border-radius:5px;overflow:hidden;border:1px solid #d1d5db;">
                        <span style="display:flex;align-items:center;padding:0 10px;background-color:#3b82f6;border-right:1px solid #d1d5db;">
                            <i class="fas fa-search" style="color:white;font-size:12px;"></i>
                        </span>
                        <input type="text" name="search" placeholder="Search payments..." value="{{ request('search') }}"
                               class="search-input"
                               style="border:none;padding:6px 10px;font-size:13px;width:180px;outline:none;">
                    </div>
                </form>

                <form method="GET" action="{{ route('admin.payments.index') }}" style="margin:0;">
                    <select name="status" onchange="this.form.submit()"
                            style="padding:6px 10px;border:1px solid #3b82f6;border-radius:5px;font-size:13px;background:linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);color:white;min-width:110px;font-weight:500;cursor:pointer;box-shadow:0 1px 3px rgba(59, 130, 246, 0.25);"
                            onmouseover="this.style.boxShadow='0 2px 6px rgba(59, 130, 246, 0.35)';this.style.transform='translateY(-1px)'"
                            onmouseout="this.style.boxShadow='0 1px 3px rgba(59, 130, 246, 0.25)';this.style.transform='translateY(0)'">
                        <option value="" style="background:white;color:#374151;padding:6px;">All Status</option>
                        <option value="completed" {{ request('status')=='completed'?'selected':'' }} style="background:white;color:#374151;padding:6px;">Completed</option>
                        <option value="pending" {{ request('status')=='pending'?'selected':'' }} style="background:white;color:#374151;padding:6px;">Pending</option>
                        <option value="failed" {{ request('status')=='failed'?'selected':'' }} style="background:white;color:#374151;padding:6px;">Failed</option>
                        <option value="cancelled" {{ request('status')=='cancelled'?'selected':'' }} style="background:white;color:#374151;padding:6px;">Cancelled</option>
                    </select>
                </form>
            </div>
        </div>

        {{-- Table Container --}}
        <div style="overflow-x:auto;position:relative;width:100%;">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="background:#f9fafb;">
                        <th style="padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#6b7280;border-bottom:1px solid #e5e7eb;">CUSTOMER</th>
                        <th style="padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#6b7280;border-bottom:1px solid #e5e7eb;">EMAIL</th>
                        <th style="padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#6b7280;border-bottom:1px solid #e5e7eb;">PRODUCT</th>
                        <th style="padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#6b7280;border-bottom:1px solid #e5e7eb;">AMOUNT</th>
                        <th style="padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#6b7280;border-bottom:1px solid #e5e7eb;">STATUS</th>
                        <th style="padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#6b7280;border-bottom:1px solid #e5e7eb;">DATE</th>
                        <th style="padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:#6b7280;border-bottom:1px solid #e5e7eb;">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                    <tr style="border-bottom:1px solid #f3f4f6;" id="row-{{ $payment->id }}">
                        {{-- Customer --}}
                        <td style="padding:10px 14px;">
                            <div style="display:flex;align-items:center;gap:8px;">
                                <div style="font-weight:600;color:#111827;font-size:13px;">{{ $payment->user->full_name ?? 'N/A' }}</div>
                            </div>
                        </td>

                        {{-- Email --}}
                        <td style="padding:10px 14px;">
                            <div style="font-size:13px;color:#6b7280;">
                                <a href="mailto:{{ $payment->user->email }}" class="email-link"
                                   style="color:#2563eb;text-decoration:none;">
                                    {{ $payment->user->email ?? 'N/A' }}
                                </a>
                            </div>
                        </td>

                        {{-- Product --}}
                        <td style="padding:10px 14px;">
                            <div>
                                <div style="font-weight:600;color:#111827;font-size:13px;margin-bottom:1px;">{{ $payment->product->name ?? '' }}</div>
                                <div style="font-size:11px;color:#6b7280;">
                                    {{ $payment->shipment_address ?? 'No address' }}
                                </div>
                            </div>
                        </td>

                        {{-- Amount --}}
                        <td style="padding:10px 14px;">
                            <div style="font-size:11px;font-weight:700;color:#111827;">${{ number_format($payment->amount, 2) }}</div>
                        </td>

                        {{-- Status --}}
                        <td style="padding:10px 14px;">
                            @php
                                $statusColors = [
                                    'completed' => ['bg' => '#10b981', 'text' => 'white'],
                                    'pending' => ['bg' => '#f59e0b', 'text' => 'white'],
                                    'failed' => ['bg' => '#ef4444', 'text' => 'white'],
                                    'cancelled' => ['bg' => '#6b7280', 'text' => 'white']
                                ];
                                $colors = $statusColors[$payment->status] ?? $statusColors['pending'];
                            @endphp
                            <span class="status-badge" style="display:inline-block;padding:4px 10px;border-radius:16px;font-size:11px;font-weight:600;background:{{ $colors['bg'] }};color:{{ $colors['text'] }};">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </td>

                        {{-- Date --}}
                        <td style="padding:10px 14px;">
                            <div style="font-size:11px;font-weight:600;color:#111827;">{{ $payment->created_at->format('M d, Y') }}</div>
                        </td>

                        {{-- Actions --}}
                        <td style="padding:10px 14px;position:relative;">
                            <div style="display:flex;align-items:center;gap:6px;">
                                <button onclick="toggleDropdown('menu-{{ $payment->id }}', this, event)"
                                        class="action-btn"
                                        style="width:32px;height:32px;border-radius:5px;background:#fff;border:1px solid #d1d5db;display:flex;align-items:center;justify-content:center;cursor:pointer;color:#6b7280;"
                                        title="More actions">
                                    <i class="fas fa-ellipsis-h" style="font-size:13px;"></i>
                                </button>

                                {{-- DROPDOWN MENU - FIXED POSITIONING --}}
                                <div id="menu-{{ $payment->id }}"
                                     style="display:none;
                                            position:fixed;
                                            background:#ffffff;
                                            border:1px solid #d1d5db;
                                            border-radius:6px;
                                            box-shadow:0 8px 20px rgba(0,0,0,0.12);
                                            z-index:10000;
                                            width:200px;">

                                    {{-- Dropdown Items --}}
                                    <div style="padding:3px 0;">
                                        <a href="{{ route('admin.payments.show', $payment) }}"
                                           style="display:flex;align-items:center;gap:6px;padding:6px 10px;color:#374151;text-decoration:none;font-size:13px;transition:background 0.2s;"
                                           onmouseover="this.style.backgroundColor='#f9fafb'"
                                           onmouseout="this.style.backgroundColor='transparent'">
                                            <i class="fas fa-eye" style="color:#3b82f6;width:14px;"></i>
                                            View Details
                                        </a>

                                        @if($payment->status !== 'completed')
                                        <div style="padding:10px;border-top:1px solid #f3f4f6;border-bottom:1px solid #f3f4f6;">
                                            <div style="font-size:10px;font-weight:600;color:#6b7280;margin-bottom:3px;text-transform:uppercase;">Update Status</div>
                                            <form method="POST" action="{{ route('admin.payments.update', $payment->id) }}" style="margin:0;">
                                                @csrf
                                                @method('PUT')
                                                <select name="status"
                                                        onchange="this.form.submit()"
                                                        style="width:100%;padding:5px 6px;border:1px solid #d1d5db;border-radius:4px;font-size:11px;background:#fff;color:#374151;cursor:pointer;">
                                                    <option value="pending" {{ $payment->status=='pending'?'selected':'' }}>Pending</option>
                                                    <option value="completed">Mark as Completed</option>
                                                    <option value="failed" {{ $payment->status=='failed'?'selected':'' }}>Failed</option>
                                                    <option value="cancelled" {{ $payment->status=='cancelled'?'selected':'' }}>Cancelled</option>
                                                </select>
                                            </form>
                                        </div>

                                        <form action="{{ route('admin.payments.destroy', $payment) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this payment?');"
                                              style="margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    style="display:flex;align-items:center;gap:6px;width:100%;padding:6px 10px;border:none;background:none;color:#dc2626;text-align:left;font-size:13px;cursor:pointer;transition:background 0.2s;"
                                                    onmouseover="this.style.backgroundColor='#fef2f2'"
                                                    onmouseout="this.style.backgroundColor='transparent'">
                                                <i class="fas fa-trash-alt" style="color:#dc2626;width:14px;"></i>
                                                Delete Payment
                                            </button>
                                        </form>
                                        @else
                                        <div style="padding:10px;text-align:center;">
                                            <i class="fas fa-lock" style="color:#10b981;font-size:14px;margin-bottom:3px;"></i>
                                            <div style="font-size:11px;color:#6b7280;">Completed payments are locked</div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="padding:30px 14px;text-align:center;">
                            <div style="width:60px;height:60px;margin:0 auto 12px;background:#f9fafb;border-radius:50%;display:flex;align-items:center;justify-content:center;border:2px dashed #e5e7eb;">
                                <i class="fas fa-receipt" style="font-size:24px;color:#d1d5db;"></i>
                            </div>
                            <div style="font-size:16px;font-weight:700;color:#6b7280;margin-bottom:6px;">No payments found</div>
                            <div style="font-size:12px;color:#9ca3af;max-width:350px;margin:0 auto;line-height:1.5;">No payment records match your search criteria. Try adjusting your filters or search terms.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($payments->hasPages())
        <div style="padding:16px;border-top:1px solid #e5e7eb;display:flex;justify-content:center;">
            <div style="display:flex;align-items:center;gap:6px;background:#f9fafb;padding:6px;border-radius:6px;border:1px solid #e5e7eb;">
                @if($payments->onFirstPage())
                <span style="padding:5px 10px;border-radius:5px;color:#9ca3af;font-size:13px;cursor:not-allowed;display:flex;align-items:center;gap:3px;">
                    <i class="fas fa-chevron-left" style="font-size:9px;"></i>
                    Previous
                </span>
                @else
                <a href="{{ $payments->previousPageUrl() }}" class="pagination-link"
                   style="padding:5px 10px;border-radius:5px;color:#6b7280;font-size:13px;text-decoration:none;display:flex;align-items:center;gap:3px;">
                    <i class="fas fa-chevron-left" style="font-size:9px;"></i>
                    Previous
                </a>
                @endif

                @foreach($payments->getUrlRange(1, $payments->lastPage()) as $page => $url)
                @if($page == $payments->currentPage())
                <span class="page-active" style="padding:5px 8px;background:#3b82f6;color:white;border-radius:5px;font-size:13px;font-weight:600;">
                    {{ $page }}
                </span>
                @else
                <a href="{{ $url }}" class="pagination-link"
                   style="padding:5px 8px;border-radius:5px;color:#6b7280;font-size:13px;text-decoration:none;">
                    {{ $page }}
                </a>
                @endif
                @endforeach

                @if($payments->hasMorePages())
                <a href="{{ $payments->nextPageUrl() }}" class="pagination-link"
                   style="padding:5px 10px;border-radius:5px;color:#6b7280;font-size:13px;text-decoration:none;display:flex;align-items:center;gap:3px;">
                    Next
                    <i class="fas fa-chevron-right" style="font-size:9px;"></i>
                </a>
                @else
                <span style="padding:5px 10px;border-radius:5px;color:#9ca3af;font-size:13px;cursor:not-allowed;display:flex;align-items:center;gap:3px;">
                    Next
                    <i class="fas fa-chevron-right" style="font-size:9px;"></i>
                </span>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

<script>
let activeDropdown = null;

function toggleDropdown(menuId, button, e) {
    e.stopPropagation();
    e.preventDefault();

    const menu = document.getElementById(menuId);

    // Close other open dropdowns
    if (activeDropdown && activeDropdown !== menu) {
        activeDropdown.style.display = 'none';
        activeDropdown = null;
    }

    if (menu.style.display === 'block') {
        menu.style.display = 'none';
        activeDropdown = null;
    } else {
        const buttonRect = button.getBoundingClientRect();
        const menuHeight = 320;
        const menuWidth = 200;

        // Calculate available space
        const spaceBelow = window.innerHeight - buttonRect.bottom;
        const spaceAbove = buttonRect.top;

        // Decide position
        let top, positionClass;

        if (spaceBelow >= menuHeight || spaceBelow > spaceAbove) {
            // Position below (default)
            top = buttonRect.bottom + window.scrollY;
            positionClass = 'dropdown-below';
        } else {
            // Position above
            top = buttonRect.top + window.scrollY - menuHeight;
            positionClass = 'dropdown-above';
        }

        // Calculate horizontal position
        let left = buttonRect.right + window.scrollX - menuWidth;
        if (left < 10) left = 10;

        // Apply styles
        menu.style.position = 'fixed';
        menu.style.top = top + 'px';
        menu.style.left = left + 'px';
        menu.style.display = 'block';
        menu.style.zIndex = '10000';

        // Add position class for arrow styling
        menu.classList.remove('dropdown-below', 'dropdown-above');
        menu.classList.add(positionClass);

        activeDropdown = menu;

        setTimeout(() => {
            document.addEventListener('click', closeDropdownOnClickOutside);
        }, 0);
    }
}

function closeDropdownOnClickOutside(e) {
    if (activeDropdown && !activeDropdown.contains(e.target) && !e.target.closest('button[onclick*="toggleDropdown"]')) {
        activeDropdown.style.display = 'none';
        activeDropdown = null;
        document.removeEventListener('click', closeDropdownOnClickOutside);
    }
}

// Close dropdown with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && activeDropdown) {
        activeDropdown.style.display = 'none';
        activeDropdown = null;
        document.removeEventListener('click', closeDropdownOnClickOutside);
    }
});

// Close dropdown when scrolling
window.addEventListener('scroll', function() {
    if (activeDropdown) {
        activeDropdown.style.display = 'none';
        activeDropdown = null;
        document.removeEventListener('click', closeDropdownOnClickOutside);
    }
});

// Close dropdown on window resize
window.addEventListener('resize', function() {
    if (activeDropdown) {
        activeDropdown.style.display = 'none';
        activeDropdown = null;
        document.removeEventListener('click', closeDropdownOnClickOutside);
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

@endsection
