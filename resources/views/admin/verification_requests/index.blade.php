@extends('layouts.admin')

@section('title', 'Verification Requests')
@section('page-title', 'Verification Dashboard')

@section('content')
<style>
    /* ==================== */
    /* DARK THEME OVERRIDES */
    /* ==================== */
    [data-theme="dark"] {
        color-scheme: dark;
    }

    /* Main container */
    [data-theme="dark"] div[style*="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%)"] {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%) !important;
        color: #e2e8f0;
    }

    /* Breadcrumb */
    [data-theme="dark"] div[style*="color: #64748b"] {
        color: #94a3b8 !important;
    }

    [data-theme="dark"] a[href*="dashboard"][style*="color: #3b82f6"] {
        color: #60a5fa !important;
    }

    [data-theme="dark"] a[href*="dashboard"][style*="color: #3b82f6"]:hover {
        color: #93c5fd !important;
    }

    [data-theme="dark"] span[style*="color: #475569"] {
        color: #cbd5e1 !important;
    }

    /* Header Section */
    [data-theme="dark"] div[style*="background: white;"]:has(h1:contains("Verification Dashboard")) {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #e2e8f0 !important;
    }

    [data-theme="dark"] h1[style*="color: #1e293b"] {
        color: #f1f5f9 !important;
    }

    [data-theme="dark"] p[style*="color: #64748b"] {
        color: #94a3b8 !important;
    }

    /* Header buttons */
    [data-theme="dark"] button[title="Refresh Data"],
    [data-theme="dark"] button[title="Export Report"] {
        background: #334155 !important;
        border-color: #475569 !important;
        color: #cbd5e1 !important;
    }

    [data-theme="dark"] button[title="Refresh Data"]:hover,
    [data-theme="dark"] button[title="Export Report"]:hover {
        background: #475569 !important;
        border-color: #64748b !important;
        color: #e2e8f0 !important;
    }

    /* Stats Cards - Preserve gradients but adjust opacity */
    [data-theme="dark"] div[style*="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%)"] {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3) !important;
    }

    [data-theme="dark"] div[style*="background: linear-gradient(135deg, #10b981 0%, #059669 100%)"] {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3) !important;
    }

    [data-theme="dark"] div[style*="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%)"] {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
        box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3) !important;
    }

    [data-theme="dark"] div[style*="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%)"] {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%) !important;
        box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3) !important;
    }

    /* Stats card icons background */
    [data-theme="dark"] div[style*="background: rgba(255, 255, 255, 0.2)"] {
        background: rgba(255, 255, 255, 0.3) !important;
        border-color: rgba(255, 255, 255, 0.2) !important;
    }

    /* Alerts */
    [data-theme="dark"] div[style*="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%)"] {
        background: linear-gradient(135deg, #064e3b 0%, #065f46 100%) !important;
        border-color: #047857 !important;
        color: #a7f3d0 !important;
    }

    [data-theme="dark"] div[style*="background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%)"] {
        background: linear-gradient(135deg, #7f1d1d 0%, #991b1b 100%) !important;
        border-color: #dc2626 !important;
        color: #fecaca !important;
    }

    /* Success alert icon */
    [data-theme="dark"] div[style*="background: #10b981"] {
        background: #059669 !important;
    }

    [data-theme="dark"] div[style*="background: #ef4444"] {
        background: #dc2626 !important;
    }

    [data-theme="dark"] div[style*="color: #065f46"] {
        color: #a7f3d0 !important;
    }

    [data-theme="dark"] div[style*="color: #047857"] {
        color: #86efac !important;
    }

    [data-theme="dark"] div[style*="color: #991b1b"] {
        color: #fecaca !important;
    }

    [data-theme="dark"] div[style*="color: #b91c1c"] {
        color: #fca5a5 !important;
    }

    /* Alert close buttons */
    [data-theme="dark"] button[onclick*="parentElement.style.display='none'"][style*="color: #059669"] {
        color: #86efac !important;
    }

    [data-theme="dark"] button[onclick*="parentElement.style.display='none'"][style*="color: #059669"]:hover {
        background: rgba(134, 239, 172, 0.1) !important;
    }

    [data-theme="dark"] button[onclick*="parentElement.style.display='none'"][style*="color: #dc2626"] {
        color: #fca5a5 !important;
    }

    [data-theme="dark"] button[onclick*="parentElement.style.display='none'"][style*="color: #dc2626"]:hover {
        background: rgba(252, 165, 165, 0.1) !important;
    }

    /* Filters Card */
    [data-theme="dark"] div[style*="background: white; border-radius: 0.875rem; padding: 1.25rem; margin-bottom: 1.5rem;"]:has(span:contains("Filters:")) {
        background: #1e293b !important;
        border-color: #334155 !important;
    }

    /* Filter select */
    [data-theme="dark"] select[name="status"] {
        background: #334155 !important;
        border-color: #475569 !important;
        color: #e2e8f0 !important;
    }

    [data-theme="dark"] select[name="status"]:hover {
        background: #475569 !important;
        border-color: #64748b !important;
    }

    /* Search input */
    [data-theme="dark"] input[name="search"] {
        background: #334155 !important;
        border-color: #475569 !important;
        color: #e2e8f0 !important;
    }

    [data-theme="dark"] input[name="search"]::placeholder {
        color: #94a3b8 !important;
    }

    [data-theme="dark"] input[name="search"]:focus {
        border-color: #60a5fa !important;
        box-shadow: 0 0 0 2px rgba(96, 165, 250, 0.2) !important;
        background: #475569 !important;
    }

    /* Search icon */
    [data-theme="dark"] div[style*="color: #94a3b8"] > i.fa-search {
        color: #94a3b8 !important;
    }

    /* Apply Filters button */
    [data-theme="dark"] button[type="submit"][style*="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%)"] {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%) !important;
    }

    /* Reset button */
    [data-theme="dark"] a[href*="verification-requests"][style*="background: white; color: #475569"] {
        background: #334155 !important;
        border-color: #475569 !important;
        color: #cbd5e1 !important;
    }

    [data-theme="dark"] a[href*="verification-requests"][style*="background: white; color: #475569"]:hover {
        background: #475569 !important;
        border-color: #64748b !important;
        color: #e2e8f0 !important;
    }

    /* Main Table Container */
    [data-theme="dark"] div[style*="background: white; border-radius: 0.875rem; overflow: visible;"] {
        background: #1e293b !important;
        border-color: #334155 !important;
    }

    /* Table header */
    [data-theme="dark"] h2[style*="color: #1e293b"] {
        color: #f1f5f9 !important;
    }

    [data-theme="dark"] span[style*="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%)"] {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%) !important;
    }

    [data-theme="dark"] p[style*="color: #64748b"] {
        color: #94a3b8 !important;
    }

    /* Table */
    [data-theme="dark"] thead tr {
        background: #0f172a !important;
    }

    [data-theme="dark"] th[style*="color: #64748b"] {
        color: #94a3b8 !important;
        border-bottom-color: #334155 !important;
        background: #0f172a !important;
    }

    [data-theme="dark"] tbody tr {
        background: #1e293b !important;
    }

    [data-theme="dark"] tbody tr:hover {
        background: #334155 !important;
    }

    [data-theme="dark"] tbody td {
        color: #e2e8f0 !important;
        border-bottom-color: #334155 !important;
    }

    /* User avatar */
    [data-theme="dark"] div[style*="background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%)"] {
        background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%) !important;
        color: #93c5fd !important;
    }

    /* User name */
    [data-theme="dark"] div[style*="font-weight: 600; color: #1e293b"] {
        color: #f1f5f9 !important;
    }

    /* Email link */
    [data-theme="dark"] a[href^="mailto:"][style*="color: #3b82f6"] {
        color: #60a5fa !important;
    }

    [data-theme="dark"] a[href^="mailto:"][style*="color: #3b82f6"]:hover {
        background: rgba(96, 165, 250, 0.1) !important;
        color: #93c5fd !important;
    }

    /* Date text */
    [data-theme="dark"] div[style*="font-size: 0.6875rem; color: #64748b"] {
        color: #94a3b8 !important;
    }

    /* 3-dot menu button */
    [data-theme="dark"] button.three-dot-menu-btn {
        background: #334155 !important;
        border-color: #475569 !important;
        color: #cbd5e1 !important;
    }

    [data-theme="dark"] button.three-dot-menu-btn:hover {
        background: #475569 !important;
        border-color: #64748b !important;
        color: #e2e8f0 !important;
    }

    /* Dropdown menu */
    [data-theme="dark"] .dropdown-menu {
        background: #1e293b !important;
        border-color: #334155 !important;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4) !important;
    }

    [data-theme="dark"] .dropdown-menu a,
    [data-theme="dark"] .dropdown-menu button {
        color: #cbd5e1 !important;
    }

    [data-theme="dark"] .dropdown-menu a:hover,
    [data-theme="dark"] .dropdown-menu button:hover {
        background: #334155 !important;
        color: #ffffff !important;
    }

    [data-theme="dark"] .dropdown-menu i[style*="color: #6366f1"] {
        color: #818cf8 !important;
    }

    [data-theme="dark"] .dropdown-menu i[style*="color: #10b981"] {
        color: #34d399 !important;
    }

    [data-theme="dark"] .dropdown-menu i[style*="color: #ef4444"] {
        color: #f87171 !important;
    }

    /* Empty state */
    [data-theme="dark"] div[style*="background: #f8fafc"] {
        background: #334155 !important;
        border-color: #475569 !important;
    }

    [data-theme="dark"] div[style*="color: #475569"] {
        color: #cbd5e1 !important;
    }

    [data-theme="dark"] div[style*="color: #94a3b8"] {
        color: #94a3b8 !important;
    }

    /* Pagination */
    [data-theme="dark"] div[style*="border-top: 1px solid #e2e8f0"] {
        border-top-color: #334155 !important;
        background: #1e293b !important;
    }

    [data-theme="dark"] a[href*="page"][style*="background: white; color: #475569"] {
        background: #334155 !important;
        border-color: #475569 !important;
        color: #cbd5e1 !important;
    }

    [data-theme="dark"] a[href*="page"][style*="background: white; color: #475569"]:hover {
        background: #475569 !important;
        border-color: #64748b !important;
        color: #e2e8f0 !important;
    }

    [data-theme="dark"] a[href*="page"][style*="color: #475569"] {
        color: #cbd5e1 !important;
    }

    [data-theme="dark"] a[href*="page"][style*="color: #475569"]:hover {
        background: #334155 !important;
    }

    [data-theme="dark"] span[style*="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%)"] {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%) !important;
    }

    /* Modals */
    [data-theme="dark"] #approveModal > div:first-child,
    [data-theme="dark"] #rejectModal > div:first-child,
    [data-theme="dark"] #confirmRejectModal > div:first-child {
        background: #1e293b !important;
        color: #e2e8f0 !important;
    }

    [data-theme="dark"] #approveModal > div:first-child > div:first-child,
    [data-theme="dark"] #rejectModal > div:first-child > div:first-child,
    [data-theme="dark"] #confirmRejectModal > div:first-child > div:first-child {
        border-bottom-color: #334155 !important;
    }

    /* Approve Modal Specifics */
    [data-theme="dark"] div[style*="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%)"] {
        background: linear-gradient(135deg, #064e3b 0%, #065f46 100%) !important;
    }

    [data-theme="dark"] h3[style*="color: #065f46"] {
        color: #a7f3d0 !important;
    }

    [data-theme="dark"] div[style*="background: linear-gradient(135deg, #10b981 0%, #059669 100%)"] {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    }

    [data-theme="dark"] div[style*="background: #f8fafc; border: 1px solid #e2e8f0"] {
        background: #334155 !important;
        border-color: #475569 !important;
    }

    [data-theme="dark"] div[style*="background: #f0f9ff; border: 1px solid #e0f2fe"] {
        background: #1e3a8a !important;
        border-color: #1e40af !important;
    }

    [data-theme="dark"] h4[style*="color: #1e40af"] {
        color: #93c5fd !important;
    }

    [data-theme="dark"] div[style*="background: white; border: 1px solid #dbeafe"] {
        background: #334155 !important;
        border-color: #475569 !important;
    }

    [data-theme="dark"] div[style*="background: #dbeafe"] {
        background: #1e40af !important;
    }

    [data-theme="dark"] i[style*="color: #3b82f6"] {
        color: #93c5fd !important;
    }

    [data-theme="dark"] span[style*="color: #1e40af"] {
        color: #93c5fd !important;
    }

    [data-theme="dark"] p[style*="color: #64748b"] {
        color: #94a3b8 !important;
    }

    /* Modal footer */
    [data-theme="dark"] div[style*="background: #f8fafc;"] {
        background: #0f172a !important;
        border-top-color: #334155 !important;
    }

    [data-theme="dark"] div[style*="color: #64748b"] {
        color: #94a3b8 !important;
    }

    [data-theme="dark"] i[style*="color: #f59e0b"] {
        color: #f59e0b !important;
    }

    [data-theme="dark"] button[style*="background: white; color: #475569"] {
        background: #334155 !important;
        border-color: #475569 !important;
        color: #cbd5e1 !important;
    }

    [data-theme="dark"] button[style*="background: white; color: #475569"]:hover {
        background: #475569 !important;
        border-color: #64748b !important;
        color: #e2e8f0 !important;
    }

    /* Reject Modal Specifics */
    [data-theme="dark"] div[style*="background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%)"] {
        background: linear-gradient(135deg, #7f1d1d 0%, #991b1b 100%) !important;
    }

    [data-theme="dark"] h3[style*="color: #991b1b"] {
        color: #fecaca !important;
    }

    [data-theme="dark"] p[style*="color: #b91c1c"] {
        color: #fca5a5 !important;
    }

    [data-theme="dark"] div[style*="background: #fef2f2"] {
        background: #7f1d1d !important;
        border-color: #991b1b !important;
        color: #fecaca !important;
    }

    [data-theme="dark"] strong[style*="font-size: 0.8125rem"] {
        color: #fecaca !important;
    }

    [data-theme="dark"] textarea#rejectionReason {
        background: #334155 !important;
        border-color: #475569 !important;
        color: #e2e8f0 !important;
    }

    [data-theme="dark"] textarea#rejectionReason:focus {
        background: #475569 !important;
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.2) !important;
    }

    [data-theme="dark"] label[style*="color: #475569"] {
        color: #cbd5e1 !important;
    }

    [data-theme="dark"] span[style*="color: #94a3b8"] {
        color: #94a3b8 !important;
    }

    /* Scrollbar for dark theme */
    [data-theme="dark"] ::-webkit-scrollbar-track {
        background: #334155;
    }

    [data-theme="dark"] ::-webkit-scrollbar-thumb {
        background: #475569;
    }

    [data-theme="dark"] ::-webkit-scrollbar-thumb:hover {
        background: #64748b;
    }

    /* Smooth transitions for theme switching */
    div[style*="background: white"],
    div[style*="background: #f8fafc"],
    div[style*="background: linear-gradient"],
    table,
    th,
    td,
    button,
    input,
    select,
    textarea {
        transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
    }

    /* ==================== */
    /* ORIGINAL CODE BELOW */
    /* DO NOT TOUCH BELOW */
    /* ==================== */
</style>

<div style="
    max-width: 100%;
    border-radius:10px;
    padding: 1rem 1.25rem;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    height: 100vh;
    overflow-y: auto;
">

    {{-- Original content continues exactly as you provided --}}
    {{-- Breadcrumb Navigation --}}
    <div style="margin-bottom: 1.5rem;">
        <div style="display: flex; align-items: center; gap: 0.375rem; font-size: 0.75rem; color: #64748b;">
            <a href="{{ route('admin.dashboard') }}" style="color: #3b82f6; text-decoration: none; display: flex; align-items: center; gap: 0.25rem;">
                <i class="fas fa-home" style="font-size: 0.625rem;"></i>
                Dashboard
            </a>
            <span style="color: #cbd5e1;">/</span>
            <span style="color: #475569; font-weight: 500;">Verification Management</span>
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
                        Verification Dashboard
                    </h1>
                    <p style="font-size: 0.75rem; color: #64748b; margin: 0; font-weight: 400; opacity: 0.9;">
                        Review, approve, and manage user identity verification requests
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

            {{-- Stats Cards --}}
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.875rem;">
                {{-- Pending --}}
                <div style="
                    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
                    border-radius: 0.75rem;
                    padding: 1.125rem;
                    transition: all 0.3s ease;
                    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.15);
                    position: relative;
                    overflow: hidden;
                "
                onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 25px rgba(245, 158, 11, 0.2)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(245, 158, 11, 0.15)'">
                    <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(255, 255, 255, 0.1); border-radius: 50%;"></div>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; position: relative; z-index: 2;">
                        <div>
                            <div style="font-size: 0.6875rem; color: rgba(255, 255, 255, 0.9); margin-bottom: 0.375rem; font-weight: 500;">Pending</div>
                            <div style="font-size: 1.25rem; font-weight: 700; color: white;">{{ $stats['pending'] ?? 0 }}</div>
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

                {{-- Approved --}}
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
                            <div style="font-size: 0.6875rem; color: rgba(255, 255, 255, 0.9); margin-bottom: 0.375rem; font-weight: 500;">Approved</div>
                            <div style="font-size: 1.25rem; font-weight: 700; color: white;">{{ $stats['approved'] ?? 0 }}</div>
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

                {{-- Rejected --}}
                <div style="
                    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
                    border-radius: 0.75rem;
                    padding: 1.125rem;
                    transition: all 0.3s ease;
                    box-shadow: 0 4px 15px rgba(239, 68, 68, 0.15);
                    position: relative;
                    overflow: hidden;
                "
                onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 25px rgba(239, 68, 68, 0.2)'"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(239, 68, 68, 0.15)'">
                    <div style="position: absolute; top: -20px; right: -20px; width: 80px; height: 80px; background: rgba(255, 255, 255, 0.1); border-radius: 50%;"></div>
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; position: relative; z-index: 2;">
                        <div>
                            <div style="font-size: 0.6875rem; color: rgba(255, 255, 255, 0.9); margin-bottom: 0.375rem; font-weight: 500;">Rejected</div>
                            <div style="font-size: 1.25rem; font-weight: 700; color: white;">{{ $stats['rejected'] ?? 0 }}</div>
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
                            <i class="fas fa-times-circle" style="font-size: 0.875rem; color: white;"></i>
                        </div>
                    </div>
                </div>

                {{-- Completion Rate --}}
                @php
                    $completed = ($stats['approved'] ?? 0) + ($stats['rejected'] ?? 0);
                    $total = $stats['total'] ?? 0;
                    $rate = $total > 0 ? round(($completed / $total) * 100) : 0;
                @endphp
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
                            <div style="font-size: 0.6875rem; color: rgba(255, 255, 255, 0.9); margin-bottom: 0.375rem; font-weight: 500;">Completion Rate</div>
                            <div style="font-size: 1.25rem; font-weight: 700; color: white;">{{ $rate }}%</div>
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
                            <i class="fas fa-chart-line" style="font-size: 0.875rem; color: white;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div style="
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border: 1px solid #10b981;
            border-radius: 0.625rem;
            padding: 0.875rem 1rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        ">
            <div style="
                width: 1.75rem;
                height: 1.75rem;
                background: #10b981;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                flex-shrink: 0;
            ">
                <i class="fas fa-check" style="font-size: 0.875rem;"></i>
            </div>
            <div style="flex: 1;">
                <div style="font-size: 0.8125rem; font-weight: 600; color: #065f46;">Success</div>
                <div style="font-size: 0.75rem; color: #047857; margin-top: 0.125rem;">{{ session('success') }}</div>
            </div>
            <button onclick="this.parentElement.style.display='none'"
                    style="
                        background: transparent;
                        border: none;
                        color: #059669;
                        cursor: pointer;
                        padding: 0.25rem;
                        border-radius: 0.375rem;
                    "
                    onmouseover="this.style.background='rgba(6, 95, 70, 0.1)'"
                    onmouseout="this.style.background='transparent'">
                <i class="fas fa-times" style="font-size: 0.875rem;"></i>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div style="
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            border: 1px solid #ef4444;
            border-radius: 0.625rem;
            padding: 0.875rem 1rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        ">
            <div style="
                width: 1.75rem;
                height: 1.75rem;
                background: #ef4444;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                flex-shrink: 0;
            ">
                <i class="fas fa-exclamation-circle" style="font-size: 0.875rem;"></i>
            </div>
            <div style="flex: 1;">
                <div style="font-size: 0.8125rem; font-weight: 600; color: #991b1b;">Error</div>
                <div style="font-size: 0.75rem; color: #b91c1c; margin-top: 0.125rem;">{{ session('error') }}</div>
            </div>
            <button onclick="this.parentElement.style.display='none'"
                    style="
                        background: transparent;
                        border: none;
                        color: #dc2626;
                        cursor: pointer;
                        padding: 0.25rem;
                        border-radius: 0.375rem;
                    "
                    onmouseover="this.style.background='rgba(153, 27, 27, 0.1)'"
                    onmouseout="this.style.background='transparent'">
                <i class="fas fa-times" style="font-size: 0.875rem;"></i>
            </button>
        </div>
    @endif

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
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>

                <div style="position: relative; flex: 1; max-width: 20rem;">
                    <div style="position: relative;">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Search by user or email..."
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

                <a href="{{ route('admin.verification-requests.index') }}"
                   style="
                        background: white;
                        color: #475569;
                        padding: 0.5rem 1.25rem;
                        border-radius: 0.625rem;
                        font-size: 0.75rem;
                        font-weight: 500;
                        text-decoration: none;
                        border: 1px solid #e2e8f0;
                        cursor: pointer;
                        transition: all 0.15s ease;
                   "
                   onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#cbd5e1'"
                   onmouseout="this.style.background='white'; this.style.borderColor='#e2e8f0'">
                    <i class="fas fa-redo" style="margin-right: 0.375rem; font-size: 0.6875rem;"></i>
                    Reset
                </a>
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
                    <span>Verification Requests</span>
                    <span style="
                        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
                        color: white;
                        padding: 0.1875rem 0.625rem;
                        border-radius: 0.75rem;
                        font-size: 0.6875rem;
                        font-weight: 600;
                    ">
                        {{ $verificationRequests->total() }} requests
                    </span>
                </h2>
                <p style="font-size: 0.75rem; color: #64748b; margin: 0.1875rem 0 0 0;">
                    Showing {{ $verificationRequests->firstItem() ?? 0 }}-{{ $verificationRequests->lastItem() ?? 0 }} of {{ $verificationRequests->total() }} requests
                </p>
            </div>
        </div>

        {{-- Table --}}
        <div>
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
                        ">USER</th>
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
                        ">SUBMITTED</th>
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
                    @forelse($verificationRequests as $verificationRequest)
                    <tr style="
                        border-bottom: 1px solid #f1f5f9;
                        transition: background 0.15s ease;
                    "
                    onmouseover="this.style.background='#f8fafc'"
                    onmouseout="this.style.background='white'">
                        {{-- User Column --}}
                        <td style="padding: 0.875rem 1.25rem; min-width: 10rem;">
                            <div style="display: flex; align-items: center; gap: 0.625rem;">
                                <div style="
                                    width: 2rem;
                                    height: 2rem;
                                    background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
                                    border-radius: 0.5rem;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    color: #0369a1;
                                    flex-shrink: 0;
                                ">
                                    <i class="fas fa-user" style="font-size: 0.75rem;"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 600; color: #1e293b; font-size: 0.8125rem;">
                                        {{ $verificationRequest->user->full_name }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        {{-- Email Column --}}
                        <td style="padding: 0.875rem 1.25rem; min-width: 12rem;">
                            <a href="mailto:{{ $verificationRequest->user->email }}"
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
                                {{ Str::limit($verificationRequest->user->email, 25) }}
                            </a>
                        </td>

                        {{-- Status Column --}}
                        <td style="padding: 0.875rem 1.25rem;">
                            @if($verificationRequest->status === 'approved')
                                <div style="
                                    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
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
                                    <i class="fas fa-check-circle" style="font-size: 0.5625rem;"></i>
                                    Approved
                                </div>
                            @elseif($verificationRequest->status === 'rejected')
                                <div style="
                                    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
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
                                    <i class="fas fa-times-circle" style="font-size: 0.5625rem;"></i>
                                    Rejected
                                </div>
                                @if($verificationRequest->rejection_reason)
                                <div style="margin-top: 0.25rem;">
                                    <button onclick="showRejectionReason('{{ $verificationRequest->rejection_reason }}')"
                                            style="
                                                color: #dc2626;
                                                background: none;
                                                border: none;
                                                font-size: 0.6875rem;
                                                padding: 0.1875rem 0;
                                                cursor: pointer;
                                                display: flex;
                                                align-items: center;
                                                gap: 0.1875rem;
                                            ">
                                        View reason <i class="fas fa-external-link-alt" style="font-size: 0.5625rem;"></i>
                                    </button>
                                </div>
                                @endif
                            @else
                                <div style="
                                    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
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
                                    <i class="fas fa-clock" style="font-size: 0.5625rem;"></i>
                                    Pending
                                </div>
                            @endif
                        </td>

                        {{-- Date Column --}}
                        <td style="padding: 0.875rem 1.25rem; min-width: 6.5rem;">
                            <div style="font-weight: 600; color: #1e293b; font-size: 0.75rem;">
                                {{ $verificationRequest->created_at->format('M d, Y') }}
                            </div>
                            <div style="font-size: 0.6875rem; color: #64748b; margin-top: 0.125rem;">
                                {{ $verificationRequest->created_at->format('h:i A') }}
                            </div>
                        </td>

                        {{-- Actions Column --}}
                        <td style="padding: 0.875rem 1.25rem; text-align: right;">
                            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 0.375rem; position: relative;">
                                {{-- 3-Dot Menu --}}
                                <div style="position: relative;">
                                    <button class="three-dot-menu-btn"
                                            onclick="toggleMenu('menu-{{ $verificationRequest->id }}', this)"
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

                                    {{-- Dropdown Menu --}}
                                    <div id="menu-{{ $verificationRequest->id }}" class="dropdown-menu" style="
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
                                        {{-- View Details --}}
                                        <a href="{{ route('admin.verification-requests.show', $verificationRequest) }}"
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

                                        {{-- Approve (only for pending) --}}
                                        @if($verificationRequest->status === 'pending')
                                            <div style="border-bottom: 1px solid #f1f5f9;">
                                                <button onclick="openApproveModal('{{ $verificationRequest->id }}', '{{ $verificationRequest->user->full_name }}', '{{ $verificationRequest->user->email }}', '{{ $verificationRequest->created_at->format('M d, Y') }}')"
                                                        style="
                                                            display: flex;
                                                            align-items: center;
                                                            gap: 0.625rem;
                                                            width: 100%;
                                                            padding: 0.625rem 0.875rem;
                                                            border: none;
                                                            background: transparent;
                                                            color: #10b981;
                                                            text-align: left;
                                                            cursor: pointer;
                                                            transition: background 0.15s ease;
                                                            font-size: 0.75rem;
                                                        "
                                                        onmouseover="this.style.background='#f0fdf4'"
                                                        onmouseout="this.style.background='transparent'">
                                                    <i class="fas fa-check" style="color: #10b981; width: 0.875rem; font-size: 0.75rem;"></i>
                                                    Approve Request
                                                </button>
                                            </div>

                                            {{-- Reject (only for pending) --}}
                                            <div>
                                                <button onclick="openRejectModal('{{ $verificationRequest->id }}', '{{ $verificationRequest->user->full_name }}')"
                                                        style="
                                                            display: flex;
                                                            align-items: center;
                                                            gap: 0.625rem;
                                                            width: 100%;
                                                            padding: 0.625rem 0.875rem;
                                                            border: none;
                                                            background: transparent;
                                                            color: #ef4444;
                                                            text-align: left;
                                                            cursor: pointer;
                                                            transition: background 0.15s ease;
                                                            font-size: 0.75rem;
                                                        "
                                                        onmouseover="this.style.background='#fef2f2'"
                                                        onmouseout="this.style.background='transparent'">
                                                    <i class="fas fa-times" style="color: #ef4444; width: 0.875rem; font-size: 0.75rem;"></i>
                                                    Reject Request
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="5" style="padding: 2.5rem 1.25rem; text-align: center;">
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
                                <i class="fas fa-id-card" style="font-size: 1.125rem; color: #cbd5e1;"></i>
                            </div>
                            <div style="font-size: 0.875rem; font-weight: 600; color: #475569; margin-bottom: 0.375rem;">
                                No verification requests found
                            </div>
                            <div style="color: #94a3b8; max-width: 16rem; margin: 0 auto; line-height: 1.4; font-size: 0.75rem;">
                                When users submit verification requests, they will appear here.
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($verificationRequests->hasPages())
        <div style="
            padding: 1rem 1.25rem;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        ">
            <div style="font-size: 0.75rem; color: #64748b;">
                Showing {{ $verificationRequests->firstItem() ?? 0 }}-{{ $verificationRequests->lastItem() ?? 0 }} of {{ $verificationRequests->total() }}
            </div>
            <div style="display: flex; align-items: center; gap: 0.375rem;">
                @if(!$verificationRequests->onFirstPage())
                <a href="{{ $verificationRequests->previousPageUrl() }}"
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

                @foreach($verificationRequests->getUrlRange(1, $verificationRequests->lastPage()) as $page => $url)
                    @if($page == $verificationRequests->currentPage())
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
                    @elseif($page == 1 || $page == $verificationRequests->lastPage() || ($page >= $verificationRequests->currentPage() - 1 && $page <= $verificationRequests->currentPage() + 1))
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

                @if($verificationRequests->hasMorePages())
                <a href="{{ $verificationRequests->nextPageUrl() }}"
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

{{-- Approve Confirmation Modal --}}
<div id="approveModal" style="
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
        max-width: 32rem;
        overflow: hidden;
        box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.2);
        animation: modalSlideIn 0.25s ease;
    ">
        <div style="
            padding: 1.25rem;
            border-bottom: 1px solid #d1fae5;
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        ">
            <div style="display: flex; align-items: center; gap: 0.625rem;">
                <div style="
                    width: 2.5rem;
                    height: 2.5rem;
                    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                    border-radius: 0.75rem;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: white;
                    flex-shrink: 0;
                ">
                    <i class="fas fa-check-circle" style="font-size: 1rem;"></i>
                </div>
                <div>
                    <h3 style="font-size: 1.125rem; font-weight: 700; color: #065f46; margin: 0;">Approve Verification Request</h3>
                    <p style="font-size: 0.75rem; color: #047857; margin: 0.25rem 0 0 0;">Confirm approval of user verification</p>
                </div>
            </div>
        </div>

        <form id="approveForm" method="POST" style="margin: 0;">
            @csrf
            <div id="approveModalBody" style="padding: 1.5rem;">
                {{-- User Info Card --}}
                <div id="approveUserInfo" style="
                    background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
                    border: 1px solid #bbf7d0;
                    border-radius: 0.75rem;
                    padding: 1.25rem;
                    margin-bottom: 1.5rem;
                ">
                    {{-- User info will be inserted here --}}
                </div>

                {{-- Confirmation Question --}}
                <div style="
                    background: #f8fafc;
                    border: 1px solid #e2e8f0;
                    border-radius: 0.75rem;
                    padding: 1.25rem;
                    margin-bottom: 1.5rem;
                    border-left: 4px solid #10b981;
                ">
                    <div style="display: flex; align-items: flex-start; gap: 0.75rem; margin-bottom: 0.75rem;">
                        <div style="
                            width: 2rem;
                            height: 2rem;
                            background: #fef3c7;
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            flex-shrink: 0;
                            margin-top: 0.125rem;
                        ">
                            <i class="fas fa-question-circle" style="color: #d97706; font-size: 0.875rem;"></i>
                        </div>
                        <div>
                            <h4 style="font-size: 0.9375rem; font-weight: 700; color: #92400e; margin: 0 0 0.5rem 0;">
                                Are you sure you want to approve this verification request?
                            </h4>
                            <p style="font-size: 0.75rem; color: #64748b; line-height: 1.5; margin: 0;">
                               
                            </p>
                        </div>
                    </div>
                </div>

                {{-- What Happens Next --}}
                <div style="
                    background: #f0f9ff;
                    border: 1px solid #e0f2fe;
                    border-radius: 0.75rem;
                    padding: 1.25rem;
                ">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.875rem;">
                        <div style="
                            width: 2rem;
                            height: 2rem;
                            background: #3b82f6;
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            color: white;
                            flex-shrink: 0;
                        ">
                            <i class="fas fa-info-circle" style="font-size: 0.875rem;"></i>
                        </div>
                        <h4 style="font-size: 0.875rem; font-weight: 700; color: #1e40af; margin: 0;">What happens next?</h4>
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 0.75rem;">
                        <div style="
                            background: white;
                            border-radius: 0.625rem;
                            padding: 0.875rem;
                            border: 1px solid #dbeafe;
                        ">
                            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                                <div style="
                                    width: 1.5rem;
                                    height: 1.5rem;
                                    background: #dbeafe;
                                    border-radius: 0.375rem;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    color: #3b82f6;
                                ">
                                    <i class="fas fa-check" style="font-size: 0.6875rem;"></i>
                                </div>
                                <span style="font-size: 0.75rem; font-weight: 600; color: #1e40af;">Account Verified</span>
                            </div>
                            <p style="font-size: 0.6875rem; color: #64748b; margin: 0; line-height: 1.4;">
                                User account will be marked as officially verified
                            </p>
                        </div>
                        <div style="
                            background: white;
                            border-radius: 0.625rem;
                            padding: 0.875rem;
                            border: 1px solid #dbeafe;
                        ">
                            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                                <div style="
                                    width: 1.5rem;
                                    height: 1.5rem;
                                    background: #dbeafe;
                                    border-radius: 0.375rem;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    color: #3b82f6;
                                ">
                                    <i class="fas fa-envelope" style="font-size: 0.6875rem;"></i>
                                </div>
                                <span style="font-size: 0.75rem; font-weight: 600; color: #1e40af;">Email Sent</span>
                            </div>
                            <p style="font-size: 0.6875rem; color: #64748b; margin: 0; line-height: 1.4;">
                                Confirmation email sent to user's registered address
                            </p>
                        </div>
                        <div style="
                            background: white;
                            border-radius: 0.625rem;
                            padding: 0.875rem;
                            border: 1px solid #dbeafe;
                        ">
                            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                                <div style="
                                    width: 1.5rem;
                                    height: 1.5rem;
                                    background: #dbeafe;
                                    border-radius: 0.375rem;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    color: #3b82f6;
                                ">
                                    <i class="fas fa-shield-alt" style="font-size: 0.6875rem;"></i>
                                </div>
                                <span style="font-size: 0.75rem; font-weight: 600; color: #1e40af;">Enhanced Access</span>
                            </div>
                            <p style="font-size: 0.6875rem; color: #64748b; margin: 0; line-height: 1.4;">
                                User gains access to verified-only features
                            </p>
                        </div>
                        <div style="
                            background: white;
                            border-radius: 0.625rem;
                            padding: 0.875rem;
                            border: 1px solid #dbeafe;
                        ">
                            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                                <div style="
                                    width: 1.5rem;
                                    height: 1.5rem;
                                    background: #dbeafe;
                                    border-radius: 0.375rem;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    color: #3b82f6;
                                ">
                                    <i class="fas fa-history" style="font-size: 0.6875rem;"></i>
                                </div>
                                <span style="font-size: 0.75rem; font-weight: 600; color: #1e40af;">Status Updated</span>
                            </div>
                            <p style="font-size: 0.6875rem; color: #64748b; margin: 0; line-height: 1.4;">
                                Request status changes from Pending to Approved
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Modal Footer --}}
            <div style="
                padding: 1.5rem;
                border-top: 1px solid #e2e8f0;
                display: flex;
                justify-content: space-between;
                align-items: center;
                background: #f8fafc;
            ">
                <div style="font-size: 0.75rem; color: #64748b;">
                    <i class="fas fa-exclamation-circle me-1" style="color: #f59e0b;"></i>
                    This action cannot be undone
                </div>
                <div style="display: flex; gap: 0.75rem;">
                    <button type="button" onclick="closeApproveModal()"
                            style="
                                background: white;
                                color: #475569;
                                padding: 0.625rem 1.5rem;
                                border-radius: 0.625rem;
                                font-size: 0.75rem;
                                font-weight: 600;
                                border: 1px solid #e2e8f0;
                                cursor: pointer;
                                transition: all 0.2s ease;
                                display: flex;
                                align-items: center;
                                gap: 0.5rem;
                            "
                            onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#cbd5e1'; this.style.transform='translateY(-1px)'"
                            onmouseout="this.style.background='white'; this.style.borderColor='#e2e8f0'; this.style.transform='translateY(0)'">
                        <i class="fas fa-times" style="font-size: 0.75rem;"></i>
                        Cancel
                    </button>
                    <button type="submit"
                            style="
                                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                                color: white;
                                padding: 0.625rem 1.75rem;
                                border-radius: 0.625rem;
                                font-size: 0.75rem;
                                font-weight: 600;
                                border: none;
                                cursor: pointer;
                                transition: all 0.2s ease;
                                display: flex;
                                align-items: center;
                                gap: 0.5rem;
                            "
                            onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(16, 185, 129, 0.2)'"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                        <i class="fas fa-check" style="font-size: 0.75rem;"></i>
                        Yes, Approve Verification
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Reject Modal --}}
<div id="rejectModal" style="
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
                    <h3 style="font-size: 1rem; font-weight: 600; color: #991b1b; margin: 0;">Reject Verification</h3>
                    <p style="font-size: 0.75rem; color: #b91c1c; margin: 0.1875rem 0 0 0;">This action requires a rejection reason</p>
                </div>
            </div>
        </div>

        <form id="rejectForm" method="POST" style="margin: 0;">
            @csrf
            <div id="rejectModalBody" style="padding: 1.25rem;">
                <div id="rejectUserInfo" style="
                    background: #fef2f2;
                    border: 1px solid #fecaca;
                    border-radius: 0.625rem;
                    padding: 0.875rem;
                    margin-bottom: 1rem;
                    font-size: 0.75rem;
                    color: #7f1d1d;
                ">
                    <!-- User info will be inserted here -->
                </div>
                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">
                        Rejection Reason <span style="color: #ef4444;">*</span>
                        <span style="color: #94a3b8; font-weight: normal;">(This will be visible to the user)</span>
                    </label>
                    <textarea name="rejection_reason"
                              id="rejectionReason"
                              style="
                                  width: 100%;
                                  border: 1px solid #e2e8f0;
                                  border-radius: 0.625rem;
                                  padding: 0.625rem 0.875rem;
                                  font-size: 0.75rem;
                                  min-height: 6rem;
                                  resize: vertical;
                                  transition: all 0.15s ease;
                              "
                             <textarea name="rejection_reason"
          id="rejectionReason"
          style="
              width: 100%;
              border: 1px solid #e2e8f0;
              border-radius: 0.625rem;
              padding: 0.75rem 1rem;
              font-size: 0.8125rem;
              min-height: 7rem;
              resize: vertical;
              transition: all 0.2s ease;
              color: #1e293b;
              background-color: #f8fafc;
              font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
              line-height: 1.5;
          "
          onfocus="this.style.borderColor='#ef4444';
                   this.style.boxShadow='0 0 0 3px rgba(239, 68, 68, 0.1)';
                   this.style.background='white';
                   this.style.color='#0f172a'"
          onblur="this.style.borderColor='#e2e8f0';
                   this.style.boxShadow='none';
                   this.style.background='#f8fafc';
                   this.style.color='#1e293b'"
          placeholder="Please provide a clear reason for rejection. This will be visible to the user..."
          required></textarea>
                </div>
            </div>
            <div style="
                padding: 1.25rem;
                border-top: 1px solid #e2e8f0;
                display: flex;
                justify-content: flex-end;
                gap: 0.625rem;
            ">
                <button type="button" onclick="closeRejectModal()"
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
                <button type="submit"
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
                    <i class="fas fa-times me-1" style="font-size: 0.75rem;"></i>
                    Reject Request
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Rejection Reason Modal --}}
{{-- Step 1: Confirm Reject Modal --}}
<div id="confirmRejectModal" style="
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
                    <h3 style="font-size: 1rem; font-weight: 600; color: #991b1b; margin: 0;">Reject Verification Request</h3>
                    <p style="font-size: 0.75rem; color: #b91c1c; margin: 0.1875rem 0 0 0;">Confirm before proceeding</p>
                </div>
            </div>
        </div>

        <div id="confirmRejectModalBody" style="padding: 1.5rem;">
            <div id="confirmRejectUserInfo" style="
                background: #fef2f2;
                border: 1px solid #fecaca;
                border-radius: 0.75rem;
                padding: 1.25rem;
                margin-bottom: 1.5rem;
            ">
                <!-- User info will be inserted here -->
            </div>

            {{-- Warning Message --}}
            <div style="
                background: #fef3c7;
                border: 1px solid #fcd34d;
                border-radius: 0.75rem;
                padding: 1rem;
                margin-bottom: 1.5rem;
                border-left: 4px solid #f59e0b;
            ">
                <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
                    <div style="
                        width: 2rem;
                        height: 2rem;
                        background: #f59e0b;
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        color: white;
                        flex-shrink: 0;
                        margin-top: 0.125rem;
                    ">
                        <i class="fas fa-question-circle" style="font-size: 0.875rem;"></i>
                    </div>
                    <div>
                        <h4 style="font-size: 0.9375rem; font-weight: 700; color: #92400e; margin: 0 0 0.5rem 0;">
                            Are you sure you want to reject this verification request?
                        </h4>
                        <p style="font-size: 0.75rem; color: #92400e; line-height: 1.5; margin: 0;">
                            The user will be notified with your rejection reason. This action cannot be undone.
                        </p>
                    </div>
                </div>
            </div>

            {{-- What Happens Next --}}
            <div style="
                background: #fef2f2;
                border: 1px solid #fecaca;
                border-radius: 0.75rem;
                padding: 1rem;
            ">
                <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.875rem;">
                    <div style="
                        width: 1.75rem;
                        height: 1.75rem;
                        background: #ef4444;
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        color: white;
                        flex-shrink: 0;
                    ">
                        <i class="fas fa-info-circle" style="font-size: 0.875rem;"></i>
                    </div>
                    <h4 style="font-size: 0.875rem; font-weight: 700; color: #991b1b; margin: 0;">What happens next?</h4>
                </div>
                <ul style="
                    font-size: 0.75rem;
                    color: #7f1d1d;
                    margin: 0;
                    padding-left: 1.25rem;
                    line-height: 1.6;
                ">
                    <li style="margin-bottom: 0.5rem;">User will receive a rejection notification</li>
                    <li style="margin-bottom: 0.5rem;">You'll be asked to provide a rejection reason</li>
                    <li style="margin-bottom: 0.5rem;">User can submit a new request after addressing issues</li>
                    <li>Request status will change from Pending to Rejected</li>
                </ul>
            </div>
        </div>

        <div style="
            padding: 1.25rem;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
        ">
            <button type="button" onclick="closeConfirmRejectModal()"
                    style="
                        background: white;
                        color: #475569;
                        padding: 0.625rem 1.5rem;
                        border-radius: 0.625rem;
                        font-size: 0.75rem;
                        font-weight: 600;
                        border: 1px solid #e2e8f0;
                        cursor: pointer;
                        transition: all 0.2s ease;
                        display: flex;
                        align-items: center;
                        gap: 0.5rem;
                    "
                    onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#cbd5e1'; this.style.transform='translateY(-1px)'"
                    onmouseout="this.style.background='white'; this.style.borderColor='#e2e8f0'; this.style.transform='translateY(0)'">
                <i class="fas fa-times" style="font-size: 0.75rem;"></i>
                No, Go Back
            </button>
            <button type="button" onclick="proceedToRejectReason()"
                    style="
                        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
                        color: white;
                        padding: 0.625rem 1.75rem;
                        border-radius: 0.625rem;
                        font-size: 0.75rem;
                        font-weight: 600;
                        border: none;
                        cursor: pointer;
                        transition: all 0.2s ease;
                        display: flex;
                        align-items: center;
                        gap: 0.5rem;
                    "
                    onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(239, 68, 68, 0.2)'"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                <i class="fas fa-exclamation-circle" style="font-size: 0.75rem;"></i>
                Yes, Proceed to Reject
            </button>
        </div>
    </div>
</div>

{{-- Step 2: Reject Reason Modal (unchanged but with better textarea) --}}
<div id="rejectModal" style="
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
                    <i class="fas fa-comment-alt" style="font-size: 0.875rem;"></i>
                </div>
                <div>
                    <h3 style="font-size: 1rem; font-weight: 600; color: #991b1b; margin: 0;">Provide Rejection Reason</h3>
                    <p style="font-size: 0.75rem; color: #b91c1c; margin: 0.1875rem 0 0 0;">This reason will be visible to the user</p>
                </div>
            </div>
        </div>

        <form id="rejectForm" method="POST" style="margin: 0;">
            @csrf
            <div id="rejectModalBody" style="padding: 1.25rem;">
                <div id="rejectUserInfo" style="
                    background: #fef2f2;
                    border: 1px solid #fecaca;
                    border-radius: 0.625rem;
                    padding: 0.875rem;
                    margin-bottom: 1rem;
                    font-size: 0.75rem;
                    color: #7f1d1d;
                ">
                    <!-- User info will be inserted here -->
                </div>
                <div style="margin-bottom: 1.25rem;">
                    <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #475569; margin-bottom: 0.5rem;">
                        Rejection Reason <span style="color: #ef4444;">*</span>
                        <span style="color: #94a3b8; font-weight: normal;">(Required - be specific and helpful)</span>
                    </label>
                    <textarea name="rejection_reason"
                              id="rejectionReason"
                              style="
                                  width: 100%;
                                  border: 1px solid #e2e8f0;
                                  border-radius: 0.625rem;
                                  padding: 0.75rem 1rem;
                                  font-size: 0.8125rem;
                                  min-height: 8rem;
                                  resize: vertical;
                                  transition: all 0.2s ease;
                                  color: #1e293b;
                                  background-color: #f8fafc;
                                  line-height: 1.5;
                              "
                              onfocus="this.style.borderColor='#ef4444';
                                       this.style.boxShadow='0 0 0 3px rgba(239, 68, 68, 0.1)';
                                       this.style.background='white';
                                       this.style.color='#0f172a'"
                              onblur="this.style.borderColor='#e2e8f0';
                                       this.style.boxShadow='none';
                                       this.style.background='#f8fafc';
                                       this.style.color='#1e293b'"
                              placeholder="Please provide a clear and specific reason for rejection. This will help the user understand what needs to be corrected..."
                              required></textarea>
                    <div style="font-size: 0.6875rem; color: #64748b; margin-top: 0.375rem; padding-left: 0.5rem;">
                        <i class="fas fa-lightbulb" style="color: #f59e0b; margin-right: 0.25rem;"></i>
                        Tip: Be specific about what documents are missing or unclear
                    </div>
                </div>
            </div>
            <div style="
                padding: 1.25rem;
                border-top: 1px solid #e2e8f0;
                display: flex;
                justify-content: space-between;
                align-items: center;
            ">
                <button type="button" onclick="goBackToConfirmReject()"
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
                            display: flex;
                            align-items: center;
                            gap: 0.5rem;
                        "
                        onmouseover="this.style.background='#f8fafc'; this.style.borderColor='#cbd5e1'"
                        onmouseout="this.style.background='white'; this.style.borderColor='#e2e8f0'">
                    <i class="fas fa-arrow-left" style="font-size: 0.75rem;"></i>
                    Back
                </button>
                <div style="display: flex; gap: 0.625rem;">
                    <button type="button" onclick="closeRejectModal()"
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
                    <button type="submit"
                            style="
                                background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
                                color: white;
                                padding: 0.625rem 1.5rem;
                                border-radius: 0.625rem;
                                font-size: 0.75rem;
                                font-weight: 600;
                                border: none;
                                cursor: pointer;
                                transition: all 0.2s ease;
                                display: flex;
                                align-items: center;
                                gap: 0.5rem;
                            "
                            onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(239, 68, 68, 0.2)'"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                        <i class="fas fa-paper-plane" style="font-size: 0.75rem;"></i>
                        Submit Rejection
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- ==================== JAVASCRIPT ==================== --}}
<script>
// Toggle dropdown menu
function toggleMenu(menuId, button) {
    const menu = document.getElementById(menuId);
    const allMenus = document.querySelectorAll('.dropdown-menu');

    allMenus.forEach(function(otherMenu) {
        if (otherMenu.id !== menuId) {
            otherMenu.style.display = 'none';
        }
    });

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

// Approve modal functions
function openApproveModal(requestId, userName, userEmail, submittedDate) {
    // Set form action
    document.getElementById('approveForm').action = "{{ route('admin.verification-requests.approve', ':id') }}".replace(':id', requestId);

    // Set user info
    document.getElementById('approveUserInfo').innerHTML = `
        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
            <div style="
                width: 3.5rem;
                height: 3.5rem;
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                border-radius: 1rem;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                flex-shrink: 0;
            ">
                <i class="fas fa-user-check" style="font-size: 1.25rem;"></i>
            </div>
            <div>
                <h4 style="font-size: 1rem; font-weight: 700; color: #065f46; margin: 0 0 0.25rem 0;">${userName}</h4>
                <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
                    <div style="display: flex; align-items: center; gap: 0.375rem;">
                        <div style="
                            width: 1.25rem;
                            height: 1.25rem;
                            background: #d1fae5;
                            border-radius: 0.25rem;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            color: #065f46;
                        ">
                            <i class="fas fa-envelope" style="font-size: 0.625rem;"></i>
                        </div>
                        <span style="font-size: 0.75rem; color: #047857; font-weight: 500;">${userEmail}</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.375rem;">
                        <div style="
                            width: 1.25rem;
                            height: 1.25rem;
                            background: #d1fae5;
                            border-radius: 0.25rem;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            color: #065f46;
                        ">
                            <i class="fas fa-calendar-alt" style="font-size: 0.625rem;"></i>
                        </div>
                        <span style="font-size: 0.75rem; color: #047857; font-weight: 500;">Submitted: ${submittedDate}</span>
                    </div>
                </div>
            </div>
        </div>
        <div style="
            background: white;
            border-radius: 0.5rem;
            padding: 0.75rem;
            border-left: 3px solid #10b981;
        ">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <div style="
                    width: 1.5rem;
                    height: 1.5rem;
                    background: #fef3c7;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #d97706;
                ">
                    <i class="fas fa-exclamation" style="font-size: 0.75rem;"></i>
                </div>
                <p style="font-size: 0.75rem; color: #92400e; margin: 0; font-weight: 500;">
                    This user has submitted their verification documents for review.
                </p>
            </div>
        </div>
    `;

    // Show modal
    document.getElementById('approveModal').style.display = 'flex';

    // Close any open dropdown menu
    document.querySelectorAll('.dropdown-menu').forEach(function(menu) {
        menu.style.display = 'none';
    });
}

function closeApproveModal() {
    document.getElementById('approveModal').style.display = 'none';
}

// Reject modal functions
function openRejectModal(requestId, userName) {
    // Set form action
    document.getElementById('rejectForm').action = "{{ route('admin.verification-requests.reject', ':id') }}".replace(':id', requestId);

    // Set user info
    document.getElementById('rejectUserInfo').innerHTML = `
        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
            <i class="fas fa-user" style="font-size: 0.75rem;"></i>
            <strong style="font-size: 0.8125rem;">${userName}</strong>
        </div>
        <div style="font-size: 0.75rem; color: #7f1d1d;">
            This action will reject the verification request. The user will be notified with your reason.
        </div>
    `;

    // Clear previous reason
    document.getElementById('rejectionReason').value = '';

    // Show modal
    document.getElementById('rejectModal').style.display = 'flex';
}

function closeRejectModal() {
    document.getElementById('rejectModal').style.display = 'none';
    document.getElementById('rejectionReason').value = '';
}

// Rejection reason viewer
function showRejectionReason(reason) {
    document.getElementById('reasonDisplay').textContent = reason;
    document.getElementById('reasonModal').style.display = 'flex';
}

function closeReasonModal() {
    document.getElementById('reasonModal').style.display = 'none';
}

// Close modals when clicking outside
document.addEventListener('click', function(event) {
    const rejectModal = document.getElementById('rejectModal');
    const reasonModal = document.getElementById('reasonModal');
    const approveModal = document.getElementById('approveModal');

    if (rejectModal.style.display === 'flex' && !rejectModal.contains(event.target) && !event.target.closest('[onclick*="openRejectModal"]')) {
        closeRejectModal();
    }

    if (reasonModal.style.display === 'flex' && !reasonModal.contains(event.target) && !event.target.closest('[onclick*="showRejectionReason"]')) {
        closeReasonModal();
    }

    if (approveModal.style.display === 'flex' && !approveModal.contains(event.target) && !event.target.closest('[onclick*="openApproveModal"]')) {
        closeApproveModal();
    }
});

// Close modals with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeRejectModal();
        closeReasonModal();
        closeApproveModal();
    }
});

// Form validation for reject modal
document.getElementById('rejectForm')?.addEventListener('submit', function(e) {
    const reason = document.getElementById('rejectionReason').value.trim();
    if (!reason) {
        e.preventDefault();
        alert('Please provide a rejection reason.');
        return false;
    }
    return true;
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

/* Responsive adjustments */
@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr) !important;
    }

    .table-responsive {
        overflow-x: auto;
    }
}
</style>
@endsection
