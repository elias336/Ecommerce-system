@extends('layouts.admin')

@section('title', 'User Management')
@section('page-title', 'User Lists')

@section('content')
@php
    use App\Models\User;

    // Get search parameter
    $search = request('search');
    $perPage = request('per_page', 10);

    // Query users with search functionality
    $users = User::when($search, function($query) use ($search) {
        return $query->where(function($q) use ($search) {
            $q->where('full_name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        });
    })->paginate($perPage);

    // Store current query parameters for pagination
    $queryParams = request()->except('page');
@endphp

<style>
    /* ==================== */
    /* DARK THEME OVERRIDES */
    /* ==================== */
    [data-theme="dark"] .page-header {
        border-bottom: 2px solid #444;
    }

    [data-theme="dark"] .page-title {
        color: #f0f0f0;
    }

    [data-theme="dark"] .users-table {
        background: #1a1d23;
        color: #f0f0f0;
    }

    [data-theme="dark"] .table {
        color: #f0f0f0;
        background: #1a1d23;
    }

    [data-theme="dark"] .table thead th {
        color: #b0b0b0;
        border-bottom: 1px solid #444;
        background: #2a2d33;
    }

    [data-theme="dark"] .table tbody td {
        color: #f0f0f0;
        border-bottom: 1px solid #333;
        background: #1a1d23;
    }

    [data-theme="dark"] .table tbody tr:hover td {
        background: #2a2d33;
    }

    [data-theme="dark"] .user-avatar {
        border: 2px solid #555;
    }

    [data-theme="dark"] .avatar-initials {
        border: 2px solid #555;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    [data-theme="dark"] .badge-verified {
        background: rgba(28, 200, 138, 0.2);
        color: #1cc88a;
    }

    [data-theme="dark"] .badge-pending {
        background: rgba(255, 193, 7, 0.2);
        color: #ffc107;
    }

    [data-theme="dark"] .badge-banned {
        background: rgba(231, 74, 59, 0.2);
        color: #f47a6a;
    }

    [data-theme="dark"] .badge-active {
        background: rgba(28, 200, 138, 0.2);
        color: #1cc88a;
    }

    [data-theme="dark"] .badge-inactive {
        background: rgba(108, 117, 125, 0.2);
        color: #adb5bd;
    }

    [data-theme="dark"] .action-btn {
        border: 1px solid #555;
        color: #b0b0b0;
        background: #2a2d33;
    }

    [data-theme="dark"] .action-btn:hover {
        background-color: #3a3d43;
        border-color: #666;
        color: #8ba1f5;
    }

    [data-theme="dark"] .action-dot {
        background-color: #b0b0b0;
    }

    [data-theme="dark"] .action-btn:hover .action-dot {
        background-color: #8ba1f5;
    }

    [data-theme="dark"] .custom-dropdown-menu {
        background-color: #2a2d33;
        border: 1px solid #555;
        color: #f0f0f0;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.3);
    }

    [data-theme="dark"] .custom-dropdown-item {
        color: #f0f0f0;
    }

    [data-theme="dark"] .custom-dropdown-item:hover {
        background-color: #3a3d43;
        color: #ffffff;
    }

    [data-theme="dark"] .custom-dropdown-item.text-danger {
        color: #ff6b6b !important;
    }

    [data-theme="dark"] .custom-dropdown-item.text-success {
        color: #1cc88a !important;
    }

    [data-theme="dark"] .custom-dropdown-item.text-danger:hover {
        background-color: rgba(255, 107, 107, 0.1);
    }

    [data-theme="dark"] .custom-dropdown-item.text-success:hover {
        background-color: rgba(28, 200, 138, 0.1);
    }

    [data-theme="dark"] .aurora-pagination {
        background: #2a2d33;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    [data-theme="dark"] .pagination-info {
        color: #b0b0b0;
    }

    [data-theme="dark"] .pagination-info .highlight {
        color: #8ba1f5;
    }

    [data-theme="dark"] .pagination-btn {
        background: #1a1d23;
        border: 1px solid #444;
        color: #b0b0b0;
    }

    [data-theme="dark"] .pagination-btn:hover {
        background: #3a3d43;
        border-color: #8ba1f5;
        color: #8ba1f5;
    }

    [data-theme="dark"] .pagination-btn.active {
        background: #4e73df;
        border-color: #4e73df;
        color: white;
    }

    [data-theme="dark"] .pagination-btn.active:hover {
        background: #2e59d9;
        border-color: #2e59d9;
        color: white;
    }

    [data-theme="dark"] .pagination-btn.disabled {
        color: #666;
        border-color: #333;
        background: #1a1d23;
    }

    [data-theme="dark"] .pagination-dots {
        color: #666;
    }

    [data-theme="dark"] .perpage-label {
        color: #b0b0b0;
    }

    [data-theme="dark"] .perpage-select {
        background: #1a1d23;
        border: 1px solid #444;
        color: #f0f0f0;
    }

    [data-theme="dark"] .perpage-select:focus {
        border-color: #8ba1f5;
        box-shadow: 0 0 0 3px rgba(139, 161, 245, 0.1);
    }

    [data-theme="dark"] .search-input {
        border: 2px solid #555;
        background: #2a2d33;
        color: #f0f0f0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    [data-theme="dark"] .search-input:focus {
        border-color: #8ba1f5;
        box-shadow: 0 2px 15px rgba(139, 161, 245, 0.2);
    }

    [data-theme="dark"] .search-input::placeholder {
        color: #888;
    }

    [data-theme="dark"] .search-btn {
        background: #4e73df;
    }

    [data-theme="dark"] .search-btn:hover {
        background: #2e59d9;
    }

    [data-theme="dark"] .clear-search-btn {
        color: #888;
    }

    [data-theme="dark"] .clear-search-btn:hover {
        color: #ff6b6b;
    }

    [data-theme="dark"] .search-results-info {
        background: #2a2d33;
        border-left: 4px solid #8ba1f5;
        color: #f0f0f0;
    }

    [data-theme="dark"] .results-count {
        color: #f0f0f0;
    }

    [data-theme="dark"] .clear-all-btn {
        border: 1px solid #ff6b6b;
        color: #ff6b6b;
    }

    [data-theme="dark"] .clear-all-btn:hover {
        background: #ff6b6b;
        color: white;
    }

    [data-theme="dark"] .user-modal-content {
        background: #2a2d33;
        color: #f0f0f0;
    }

    [data-theme="dark"] .loading-spinner {
        background: rgba(26, 29, 35, 0.8);
    }

    [data-theme="dark"] .spinner {
        border: 4px solid #2a2d33;
        border-top: 4px solid #8ba1f5;
    }

    [data-theme="dark"] .text-center.text-muted {
        color: #b0b0b0 !important;
    }

    [data-theme="dark"] .btn-create {
        background-color: #4e73df;
        color: white;
    }

    [data-theme="dark"] .btn-create:hover {
        background-color: #2e59d9;
    }

    [data-theme="dark"] .fas.fa-envelope,
    [data-theme="dark"] .fas.fa-phone {
        color: #b0b0b0;
    }

    [data-theme="dark"] hr {
        border-color: #444;
    }

    [data-theme="dark"] .user-modal-content button[type="button"]:not(.btn-danger) {
        background: #1a1d23;
        border-color: #444;
        color: #b0b0b0;
    }

    [data-theme="dark"] .user-modal-content button[type="button"]:not(.btn-danger):hover {
        background: #2a2d33;
        border-color: #666;
    }

    [data-theme="dark"] .user-modal-content textarea {
        background: #1a1d23;
        border-color: #444;
        color: #f0f0f0;
    }

    [data-theme="dark"] .user-modal-content textarea::placeholder {
        color: #888;
    }

    [data-theme="dark"] .user-modal-content label {
        color: #b0b0b0;
    }

    [data-theme="dark"] .user-modal-content p {
        color: #b0b0b0;
    }

    /* Modal backdrop for dark theme */
    [data-theme="dark"] .user-modal {
        background: rgba(0, 0, 0, 0.7);
    }

    /* ==================== */
    /* ORIGINAL CODE BELOW */
    /* ==================== */

    /* PAGE HEADER */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 2px solid #eee;
    }

    .page-title {
        font-size: 18px;
        font-weight: 600;
        color: #333;
        margin: 0;
    }

    .btn-create {
        background-color: #4e73df;
        color: white;
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: 600;
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 13px;
    }

    .btn-create:hover {
        background-color: #2e59d9;
        color: white;
    }

    /* TABLE */
    .users-table {
        background: #fff;
        width: 100%;
        overflow-x: auto;
        position: relative;
    }

    .users-table {
        overflow-y: visible;
        border-radius: 12px;
    }

    .users-table table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 13px;
    }

    /* Round top-left and top-right corners of the table */
    .users-table thead tr:first-child th:first-child {
        border-top-left-radius: 12px;
    }

    .users-table thead tr:first-child th:last-child {
        border-top-right-radius: 12px;
    }

    /* Round bottom-left and bottom-right corners of the table */
    .users-table tbody tr:last-child td:first-child {
        border-bottom-left-radius: 12px;
    }

    .users-table tbody tr:last-child td:last-child {
        border-bottom-right-radius: 12px;
    }

    /* IMAGE */
    .user-avatar {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #ddd;
    }

    .avatar-initials {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 700;
        font-size: 14px;
        border: 2px solid #ddd;
    }

    /* BADGES */
    .badge-verified {
        background: #e8f7ee;
        color: #1cc88a;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 600;
    }

    .badge-pending {
        background: #fff3cd;
        color: #856404;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 600;
    }

    .badge-banned {
        background: #fdecea;
        color: #e74a3b;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 600;
    }

    .badge-active {
        background: #e8f7ee;
        color: #1cc88a;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 600;
    }

    .badge-inactive {
        background: #f8f9fa;
        color: #6c757d;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 600;
    }

    /* ACTION MENU */
    .action-btn {
        background: transparent;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        font-size: 16px;
        color: #6c757d;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 3px;
        padding: 4px 8px;
        transition: all 0.2s;
        width: 36px;
        height: 36px;
        justify-content: center;
    }

    .action-btn:hover {
        background-color: #f8f9fa;
        border-color: #adb5bd;
        color: #4e73df;
    }

    .action-dot {
        width: 3px;
        height: 3px;
        background-color: #6c757d;
        border-radius: 50%;
    }

    .action-btn:hover .action-dot {
        background-color: #4e73df;
    }

    /* Custom Dropdown Menu */
    .custom-dropdown {
        position: relative;
        display: inline-block;
    }

    .custom-dropdown-menu {
        position: absolute;
        right: 0;
        top: 100%;
        z-index: 9999;
        display: none;
        min-width: 150px;
        padding: 6px 0;
        margin: 2px 0 0;
        font-size: 12px;
        color: #212529;
        text-align: left;
        list-style: none;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid rgba(0,0,0,.15);
        border-radius: 6px;
        box-shadow: 0 0.5rem 1rem rgba(0,0,0,.15);
        max-height: 300px;
        overflow-y: auto;
    }

    .custom-dropdown-menu.dropup {
        bottom: 100%;
        top: auto;
        margin-bottom: 2px;
    }

    .custom-dropdown-menu.show {
        display: block;
    }

    .custom-dropdown-item {
        display: block;
        width: 100%;
        padding: 6px 12px;
        clear: both;
        font-weight: 400;
        color: #212529;
        text-align: inherit;
        text-decoration: none;
        white-space: nowrap;
        background-color: transparent;
        border: 0;
        cursor: pointer;
        transition: background-color 0.2s;
        font-size: 12px;
    }

    .custom-dropdown-item:hover {
        background-color: #f8f9fa;
        color: #16181b;
        text-decoration: none;
    }

    .custom-dropdown-item.text-danger {
        color: #e74a3b !important;
    }

    .custom-dropdown-item.text-success {
        color: #1cc88a !important;
    }

    .custom-dropdown-item.text-danger:hover {
        background-color: #fdecea;
    }

    .custom-dropdown-item.text-success:hover {
        background-color: #e8f7ee;
    }

    .custom-dropdown-item i {
        width: 14px;
        margin-right: 6px;
        text-align: center;
        font-size: 11px;
    }

    /* AURORA-STYLE PAGINATION */
    .aurora-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 25px;
        padding: 15px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .pagination-info {
        font-size: 12px;
        color: #6c757d;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .pagination-info .highlight {
        color: #4e73df;
        font-weight: 600;
    }

    .pagination-controls {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .pagination-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        background: #fff;
        color: #6c757d;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
    }

    .pagination-btn:hover {
        background: #f8f9fa;
        border-color: #4e73df;
        color: #4e73df;
        transform: translateY(-1px);
    }

    .pagination-btn.active {
        background: #4e73df;
        border-color: #4e73df;
        color: white;
    }

    .pagination-btn.active:hover {
        background: #2e59d9;
        border-color: #2e59d9;
        color: white;
    }

    .pagination-btn.disabled {
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }

    .pagination-btn i {
        font-size: 10px;
    }

    .pagination-dots {
        color: #adb5bd;
        font-size: 12px;
        padding: 0 4px;
    }

    .pagination-perpage {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-left: 15px;
    }

    .perpage-label {
        font-size: 12px;
        color: #6c757d;
    }

    .perpage-select {
        padding: 6px 10px;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        background: #fff;
        color: #333;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .perpage-select:focus {
        outline: none;
        border-color: #4e73df;
        box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.1);
    }

    /* SEARCH BAR AND ADD BUTTON */
    .top-controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .search-box {
        position: relative;
        width: 350px;
    }

    .search-input {
        width: 100%;
        padding: 10px 40px 10px 16px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 13px;
        background: white;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .search-input:focus {
        outline: none;
        border-color: #4e73df;
        box-shadow: 0 2px 15px rgba(78, 115, 223, 0.15);
    }

    .search-input::placeholder {
        color: #9e9e9e;
        font-size: 13px;
    }

    .search-btn {
        position: absolute;
        right: 0;
        top: 0;
        height: 100%;
        width: 45px;
        background: #4e73df;
        border: none;
        border-radius: 0 10px 10px 0;
        color: white;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
    }

    .search-btn:hover {
        background: #2e59d9;
    }

    .clear-search-btn {
        position: absolute;
        right: 45px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #9e9e9e;
        cursor: pointer;
        font-size: 14px;
        padding: 4px;
        opacity: 0;
        transition: all 0.2s ease;
    }

    .search-input:not(:placeholder-shown) + .clear-search-btn {
        opacity: 1;
    }

    .clear-search-btn:hover {
        color: #f44336;
    }

    .search-results-info {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 8px 12px;
        margin-bottom: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-left: 4px solid #4e73df;
        font-size: 13px;
    }

    .results-count {
        font-weight: 500;
        color: #333;
    }

    .clear-all-btn {
        background: none;
        border: 1px solid #dc3545;
        color: #dc3545;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 11px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
    }

    .clear-all-btn:hover {
        background: #dc3545;
        color: white;
    }

    /* Modal Styling */
    .user-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .user-modal-content {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        font-size: 13px;
        max-height: 90vh;
        overflow-y: auto;
    }

    /* Loading Spinner */
    .loading-spinner {
        display: none;
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.8);
        justify-content: center;
        align-items: center;
        z-index: 1000;
    }

    .spinner {
        width: 45px;
        height: 45px;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #4e73df;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .top-controls {
            flex-direction: column;
            gap: 12px;
            align-items: stretch;
        }

        .search-box {
            width: 100%;
        }

        .aurora-pagination {
            flex-direction: column;
            gap: 12px;
            align-items: stretch;
        }

        .pagination-controls {
            flex-wrap: wrap;
            justify-content: center;
        }

        .pagination-perpage {
            margin-left: 0;
            margin-top: 8px;
            justify-content: center;
        }
    }
</style>

<div class="container-fluid">
    {{-- HEADER --}}
    <div class="page-header">
        <h1 class="page-title">All Users Are Found Here</h1>
    </div>

    {{-- SEARCH BAR AND ADD BUTTON --}}
    <div class="top-controls">
        {{-- Search Bar (LEFT SIDE) --}}
        <form action="{{ route('admin.users.index') }}" method="GET" id="searchForm">
            <div class="search-box">
                <input type="text"
                       name="search"
                       class="search-input"
                       placeholder="Search users by name, email, phone"
                       value="{{ request('search') }}"
                       id="searchInput"
                       autocomplete="off">

                <button type="button" class="clear-search-btn" id="clearSearchBtn" title="Clear search">
                    <i class="fas fa-times"></i>
                </button>

                <button type="submit" class="search-btn" title="Search">
                    <i class="fas fa-search"></i>
                </button>
            </div>

            {{-- Hidden inputs to preserve pagination parameters --}}
            <input type="hidden" name="per_page" value="{{ request('per_page', 10) }}">
        </form>

        {{-- Add User Button (RIGHT SIDE) --}}
        <a href="{{ route('admin.users.create') }}" class="btn-create">
            <i class="fas fa-plus"></i> Add User
        </a>
    </div>

    {{-- Search Results Info --}}
    @if(request()->has('search'))
        <div class="search-results-info">
            <div>
                <span class="results-count">
                    Found {{ $users->total() }} user(s)
                    @if(request('search'))
                        for "{{ request('search') }}"
                    @endif
                </span>
            </div>
            <a href="{{ route(name: 'admin.users.index') }}" class="clear-all-btn">
                <i class="fas fa-times me-1"></i> Clear Search
            </a>
        </div>
    @endif

    {{-- Loading Spinner --}}
    <div class="loading-spinner" id="loadingSpinner">
        <div class="spinner"></div>
    </div>

    {{-- TABLE --}}
    <div class="users-table">
        <table class="table">
            <thead>
                <tr>
                    <th style="font-size: 13px;">User</th>
                    <th style="font-size: 13px;">Email</th>
                    <th style="font-size: 13px;">Phone</th>
                    <th style="font-size: 13px;">Status</th>
                    <th width="80" style="font-size: 13px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                @php
                                    // Try multiple possible image field names
                                    $imageField = null;
                                    $imageValue = null;

                                    // Check all possible field names
                                    $possibleFields = ['profile_photo', 'profile_photo_path', 'photo', 'avatar', 'image', 'profile_picture'];

                                    foreach ($possibleFields as $field) {
                                        if (!empty($user->$field)) {
                                            $imageField = $field;
                                            $imageValue = $user->$field;
                                            break;
                                        }
                                    }

                                    // Build image URL if we found an image
                                    $imageUrl = null;
                                    if ($imageValue) {
                                        // Clean the path - remove any leading slashes
                                        $cleanPath = ltrim($imageValue, '/');

                                        // Try different URL formats
                                        try {
                                            // If it's already a full URL, use it
                                            if (filter_var($imageValue, FILTER_VALIDATE_URL)) {
                                                $imageUrl = $imageValue;
                                            }
                                            // Try with storage URL
                                            elseif (Storage::disk('public')->exists($cleanPath)) {
                                                $imageUrl = Storage::url($cleanPath);
                                            }
                                            // Try with asset function as fallback
                                            else {
                                                $imageUrl = asset('storage/' . $cleanPath);
                                            }
                                        } catch (\Exception $e) {
                                            $imageUrl = null;
                                        }
                                    }
                                @endphp

                                @if($imageUrl)
                                    <img src="{{ $imageUrl }}"
                                         alt="{{ $user->full_name }}"
                                         class="user-avatar"
                                         onerror="this.onerror=null; this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="avatar-initials" style="display: none;">
                                        {{ strtoupper(substr($user->full_name, 0, 1)) }}
                                    </div>
                                @else
                                    <div class="avatar-initials">
                                        {{ strtoupper(substr($user->full_name, 0, 1)) }}
                                    </div>
                                @endif

                                <div style="display: flex; flex-direction: column;">
                                    <strong style="font-size: 13px;">{{ $user->full_name }}</strong>
                                </div>
                            </div>
                        </td>

                        <td>
                            <div style="display: flex; align-items: center; gap: 6px;">
                                <i class="fas fa-envelope" style="color: #6c757d; font-size: 12px;"></i>
                                <span style="font-size: 13px;">{{ $user->email }}</span>
                            </div>
                        </td>

                        <td>
                            <div style="display: flex; align-items: center; gap: 6px;">
                                <i class="fas fa-phone" style="color: #6c757d; font-size: 12px;"></i>
                                <span style="font-size: 13px;">{{ $user->phone ?? 'N/A' }}</span>
                            </div>
                        </td>

                        <td>
                            @if($user->status === 'banned')
                                <span class="badge-banned">
                                    <i class="fas fa-user-slash" style="font-size: 10px;"></i> Banned
                                </span>
                            @elseif($user->status === 'active')
                                @if($user->is_verified)
                                    <span class="badge-verified">
                                        <i class="fas fa-check-circle" style="font-size: 10px;"></i> Verified
                                    </span>
                                @else
                                    <span class="badge-active">
                                        <i class="fas fa-circle" style="font-size: 10px;"></i> Active
                                    </span>
                                @endif
                            @elseif($user->status === 'inactive')
                                <span class="badge-inactive">
                                    <i class="fas fa-clock" style="font-size: 10px;"></i> Inactive
                                </span>
                            @else
                                <span class="badge-pending">
                                    <i class="fas fa-clock" style="font-size: 10px;"></i> Pending
                                </span>
                            @endif
                        </td>

                        {{-- 3 DOT ACTION MENU --}}
                        <td>
                            <div class="custom-dropdown" id="dropdown-{{ $user->id }}">
                                <button class="action-btn" onclick="toggleDropdown(this, {{ $user->id }})">
                                    <span class="action-dot"></span>
                                    <span class="action-dot"></span>
                                    <span class="action-dot"></span>
                                </button>

                                <div class="custom-dropdown-menu" id="dropdown-menu-{{ $user->id }}">
                                    <a class="custom-dropdown-item" href="{{ route('admin.users.show', $user->id) }}">
                                        <i class="fas fa-eye"></i> View Details
                                    </a>

                                    <a class="custom-dropdown-item" href="{{ route('admin.users.edit', $user->id) }}">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    @if($user->status === 'banned')
                                        <button type="button" class="custom-dropdown-item text-success" onclick="unbanUser({{ $user->id }})">
                                            <i class="fas fa-user-check"></i> Unban User
                                        </button>
                                    @else
                                        <button type="button" class="custom-dropdown-item text-danger" onclick="showBanModal({{ $user->id }}, '{{ addslashes($user->full_name) }}')">
                                            <i class="fas fa-user-slash"></i> Ban User
                                        </button>
                                    @endif

                                    <hr style="margin: 6px 0; border-color: #e9ecef;">

                                    <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" class="d-inline" id="delete-form-{{ $user->id }}" onsubmit="return confirmDelete(event, {{ $user->id }})">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="custom-dropdown-item text-danger" style="width: 100%; text-align: left;">
                                            <i class="fas fa-trash"></i> Delete User
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4" style="font-size: 13px;">
                            @if(request()->has('search'))
                                No users found matching "{{ request('search') }}"
                                <a href="{{ route('admin.users.index') }}" class="d-block mt-2" style="font-size: 12px;">Clear search</a>
                            @else
                                No users found
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- AURORA-STYLE PAGINATION --}}
    @if($users->count() > 0)
        <div class="aurora-pagination">
            {{-- Left Side: Pagination Info --}}
            <div class="pagination-info">
                <span>Showing</span>
                <span class="highlight">{{ $users->firstItem() ?? 0 }}-{{ $users->lastItem() ?? 0 }}</span>
                <span>of</span>
                <span class="highlight">{{ $users->total() }}</span>
                <span>entries</span>
            </div>

            {{-- Right Side: Pagination Controls --}}
            <div class="pagination-controls">
                {{-- Previous Button --}}
                <a href="{{ $users->previousPageUrl() ? $users->previousPageUrl() . '&' . http_build_query($queryParams) : '#' }}"
                   class="pagination-btn {{ $users->onFirstPage() ? 'disabled' : '' }}"
                   title="Previous">
                    <i class="fas fa-chevron-left"></i>
                </a>

                {{-- Page Numbers --}}
                @php
                    $current = $users->currentPage();
                    $last = $users->lastPage();
                    $start = max($current - 2, 1);
                    $end = min($current + 2, $last);
                @endphp

                {{-- First Page --}}
                @if($start > 1)
                    <a href="{{ $users->url(1) . '&' . http_build_query($queryParams) }}" class="pagination-btn">1</a>
                    @if($start > 2)
                        <span class="pagination-dots">...</span>
                    @endif
                @endif

                {{-- Page Range --}}
                @for($i = $start; $i <= $end; $i++)
                    <a href="{{ $users->url($i) . '&' . http_build_query($queryParams) }}"
                       class="pagination-btn {{ $i == $current ? 'active' : '' }}">
                        {{ $i }}
                    </a>
                @endfor

                {{-- Last Page --}}
                @if($end < $last)
                    @if($end < $last - 1)
                        <span class="pagination-dots">...</span>
                    @endif
                    <a href="{{ $users->url($last) . '&' . http_build_query($queryParams) }}" class="pagination-btn">{{ $last }}</a>
                @endif

                {{-- Next Button --}}
                <a href="{{ $users->nextPageUrl() ? $users->nextPageUrl() . '&' . http_build_query($queryParams) : '#' }}"
                   class="pagination-btn {{ !$users->hasMorePages() ? 'disabled' : '' }}"
                   title="Next">
                    <i class="fas fa-chevron-right"></i>
                </a>

                {{-- Items Per Page --}}
                <div class="pagination-perpage">
                    <span class="perpage-label">Show:</span>
                    <select class="perpage-select" onchange="updatePerPage(this.value)">
                        <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                    </select>
                </div>
            </div>
        </div>
    @endif

</div>

<!-- Ban User Modal -->
<div class="user-modal" id="banModal">
    <div class="user-modal-content">
        <div style="margin-bottom: 1.5rem;">
            <h3 style="font-size: 1.1rem; font-weight: 700; color: #333; margin: 0 0 0.5rem 0; display: flex; align-items: center; gap: 0.75rem;">
                <i class="fas fa-exclamation-triangle" style="color: #e74a3b; font-size: 0.9rem;"></i>
                Ban User
            </h3>
            <p style="color: #6c757d; font-size: 0.75rem; margin: 0;">
                Please provide a reason for banning this user. This action will restrict their access to the platform.
            </p>
        </div>

        <form id="banForm" method="POST">
            @csrf
            <input type="hidden" name="user_id" id="banUserId">

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #333; margin-bottom: 0.5rem;">
                    <i class="fas fa-comment-dots mr-2" style="color: #4e73df; font-size: 0.75rem;"></i>
                    Ban Reason
                </label>
                <textarea id="banReason"
                          name="reason"
                          rows="4"
                          style="width: 100%; padding: 0.75rem; border: 1px solid #dee2e6; border-radius: 6px; font-size: 0.75rem; color: #333; resize: vertical; transition: all 0.2s;"
                          placeholder="Enter the reason for banning this user..."
                          required></textarea>
                <p style="margin-top: 0.5rem; font-size: 0.65rem; color: #6b7280;">
                    This reason will be visible to the user and recorded in the moderation logs.
                </p>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 1rem;">
                <button type="button"
                        onclick="closeBanModal()"
                        style="padding: 0.75rem 1.5rem; border: 1px solid #dee2e6; border-radius: 6px; background: white; color: #6b7280; font-size: 0.75rem; font-weight: 600; cursor: pointer; transition: all 0.2s;"
                        onmouseover="this.style.backgroundColor='#f9fafb'; this.style.borderColor='#9ca3af';"
                        onmouseout="this.style.backgroundColor='white'; this.style.borderColor='#dee2e6';">
                    Cancel
                </button>
                <button type="submit"
                        style="padding: 0.75rem 1.5rem; border: none; border-radius: 6px; background: #e74a3b; color: white; font-size: 0.75rem; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 0.5rem;"
                        onmouseover="this.style.backgroundColor='#c82333';"
                        onmouseout="this.style.backgroundColor='#e74a3b';">
                    <i class="fas fa-ban" style="font-size: 0.75rem;"></i>
                    Ban User
                </button>
            </div>
        </form>
    </div>
</div>

{{-- REQUIRED --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// ========================
// THEME MANAGEMENT SYSTEM
// ========================
(function() {
    // Check saved theme or system preference
    const savedTheme = localStorage.getItem('theme');
    const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

    // Determine initial theme
    let initialTheme = 'light';
    if (savedTheme) {
        initialTheme = savedTheme;
    } else if (systemPrefersDark) {
        initialTheme = 'dark';
    }

    // Apply theme
    document.documentElement.setAttribute('data-theme', initialTheme);

    // Theme toggle function
    window.toggleTheme = function() {
        const currentTheme = document.documentElement.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);

        // Update SweetAlert2 theme if modal is open
        if (Swal.isVisible()) {
            Swal.close();
        }
    };
})();

// ========================
// DARK THEME ADJUSTMENTS
// ========================
document.addEventListener('DOMContentLoaded', function() {
    // Function to apply dark theme specific adjustments
    function applyDarkThemeAdjustments() {
        // Update SweetAlert2 configuration for dark theme
        const currentTheme = document.documentElement.getAttribute('data-theme');
        if (currentTheme === 'dark') {
            // Update SweetAlert2 defaults for dark theme
            Object.assign(Swal, {
                customClass: {
                    popup: 'rounded-xl shadow-lg p-6 bg-gray-800 text-white',
                    title: 'text-white',
                    htmlContainer: 'text-gray-300',
                    confirmButton: 'px-5 py-2 font-semibold text-white rounded-lg bg-blue-600 hover:bg-blue-700',
                    cancelButton: 'px-5 py-2 font-semibold text-gray-300 rounded-lg border border-gray-600 hover:bg-gray-700'
                }
            });
        }
    }

    // Apply initial adjustments
    applyDarkThemeAdjustments();

    // Listen for theme changes
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.attributeName === 'data-theme') {
                applyDarkThemeAdjustments();

                // Force SweetAlert2 to reinitialize with new theme
                if (Swal.isVisible()) {
                    Swal.close();
                }
            }
        });
    });

    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['data-theme']
    });
});

// ========================
// ORIGINAL FUNCTIONS
// ========================

// Toggle dropdown for 3-dot menu with edge detection
function toggleDropdown(button, userId) {
    const dropdownMenu = document.getElementById(`dropdown-menu-${userId}`);
    const isVisible = dropdownMenu.classList.contains('show');

    // Close all other dropdowns first
    document.querySelectorAll('.custom-dropdown-menu').forEach(menu => {
        if (menu.id !== `dropdown-menu-${userId}`) {
            menu.classList.remove('show');
            menu.classList.remove('dropup');
        }
    });

    if (!isVisible) {
        // Show the dropdown
        dropdownMenu.classList.add('show');

        // Check if dropdown would go off screen
        const dropdownRect = dropdownMenu.getBoundingClientRect();
        const buttonRect = button.getBoundingClientRect();
        const viewportHeight = window.innerHeight;

        // If dropdown bottom is below viewport, show it above the button
        if (dropdownRect.bottom > viewportHeight) {
            dropdownMenu.classList.add('dropup');
        } else {
            dropdownMenu.classList.remove('dropup');
        }
    } else {
        dropdownMenu.classList.remove('show');
        dropdownMenu.classList.remove('dropup');
    }
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    // Check if click is inside any dropdown
    const clickedInsideDropdown = event.target.closest('.custom-dropdown') ||
                                  event.target.closest('.custom-dropdown-menu');

    if (!clickedInsideDropdown) {
        document.querySelectorAll('.custom-dropdown-menu').forEach(menu => {
            menu.classList.remove('show');
            menu.classList.remove('dropup');
        });
    }
});

// Close dropdown when pressing Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        document.querySelectorAll('.custom-dropdown-menu').forEach(menu => {
            menu.classList.remove('show');
            menu.classList.remove('dropup');
        });
    }
});

// Close dropdowns when scrolling
window.addEventListener('scroll', function() {
    document.querySelectorAll('.custom-dropdown-menu').forEach(menu => {
        if (menu.classList.contains('show')) {
            menu.classList.remove('show');
            menu.classList.remove('dropup');
        }
    });
}, { passive: true });

// Show loading spinner
function showLoading() {
    const spinner = document.getElementById('loadingSpinner');
    if (spinner) spinner.style.display = 'flex';
}

// Hide loading spinner
function hideLoading() {
    const spinner = document.getElementById('loadingSpinner');
    if (spinner) spinner.style.display = 'none';
}

// SEARCH BAR FUNCTIONALITY
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const clearSearchBtn = document.getElementById('clearSearchBtn');

    // Clear search button functionality
    if (clearSearchBtn) {
        clearSearchBtn.addEventListener('click', function() {
            if (searchInput) {
                searchInput.value = '';
                searchInput.focus();
            }
        });
    }

    // Show/hide clear button based on input
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            if (clearSearchBtn) {
                clearSearchBtn.style.opacity = this.value ? '1' : '0';
            }
        });

        // Initialize clear button visibility
        if (clearSearchBtn) {
            clearSearchBtn.style.opacity = searchInput.value ? '1' : '0';
        }
    }

    // Add CSRF token to all fetch requests
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ||
                      document.querySelector('input[name="_token"]')?.value;

    if (csrfToken) {
        window.csrfToken = csrfToken;
    }
});

// Update items per page with loading indicator
function updatePerPage(value) {
    showLoading();
    const url = new URL(window.location.href);
    url.searchParams.set('per_page', value);
    url.searchParams.set('page', 1);
    window.location.href = url.toString();
}

// Show ban modal
function showBanModal(userId, userName) {
    const modal = document.getElementById('banModal');
    const form = document.getElementById('banForm');
    const userIdInput = document.getElementById('banUserId');

    if (modal && form && userIdInput) {
        // Set user ID in form
        userIdInput.value = userId;

        // Set form action
        form.action = `/admin/users/${userId}/ban`;

        // Clear previous reason
        document.getElementById('banReason').value = '';

        // Update modal title with user name
        const title = modal.querySelector('h3');
        if (title) {
            title.innerHTML = `<i class="fas fa-exclamation-triangle" style="color: #e74a3b; font-size: 0.9rem;"></i> Ban ${userName}`;
        }

        // Show modal
        modal.style.display = 'flex';

        // Focus on reason textarea
        setTimeout(() => {
            document.getElementById('banReason').focus();
        }, 100);

        // Close any open dropdowns
        document.querySelectorAll('.custom-dropdown-menu').forEach(menu => {
            menu.classList.remove('show');
            menu.classList.remove('dropup');
        });
    }
}

// Close ban modal
function closeBanModal() {
    const modal = document.getElementById('banModal');
    const banReason = document.getElementById('banReason');

    if (modal) modal.style.display = 'none';
    if (banReason) banReason.value = '';
}

// Handle ban form submission
document.getElementById('banForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();

    const userId = document.getElementById('banUserId').value;
    const reason = document.getElementById('banReason').value.trim();

    if (!reason) {
        // Use SweetAlert2 for better dark theme support
        Swal.fire({
            title: 'Missing Reason',
            text: 'Please provide a ban reason',
            icon: 'warning',
            confirmButtonColor: '#4e73df',
        });
        return;
    }

    // Get CSRF token
    const csrfToken = window.csrfToken || document.querySelector('input[name="_token"]')?.value;

    if (!csrfToken) {
        Swal.fire({
            title: 'Security Error',
            text: 'Security token missing. Please refresh the page.',
            icon: 'error',
            confirmButtonColor: '#e74a3b',
        });
        return;
    }

    // Show loading
    showLoading();

    try {
        const response = await fetch(`/admin/users/${userId}/ban`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                reason: reason
            })
        });

        const data = await response.json();

        if (data.success) {
            Swal.fire({
                title: 'Success!',
                text: data.message || 'User banned successfully!',
                icon: 'success',
                confirmButtonColor: '#1cc88a',
            }).then(() => {
                closeBanModal();
                location.reload();
            });
        } else {
            Swal.fire({
                title: 'Error',
                text: data.message || 'Failed to ban user',
                icon: 'error',
                confirmButtonColor: '#e74a3b',
            });
        }
    } catch (error) {
        console.error('Ban error:', error);
        Swal.fire({
            title: 'Network Error',
            text: 'An error occurred while banning the user.',
            icon: 'error',
            confirmButtonColor: '#e74a3b',
        });
    } finally {
        hideLoading();
    }
});

// Unban user function
async function unbanUser(userId) {
    // Get current theme for SweetAlert2
    const currentTheme = document.documentElement.getAttribute('data-theme');

    Swal.fire({
        title: 'Confirm Unban',
        text: 'Are you sure you want to unban this user?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#1cc88a',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, unban!',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
        customClass: {
            popup: currentTheme === 'dark' ? 'bg-gray-800 text-white' : '',
            title: currentTheme === 'dark' ? 'text-white' : '',
            htmlContainer: currentTheme === 'dark' ? 'text-gray-300' : '',
            confirmButton: 'px-5 py-2 font-semibold text-white rounded-lg',
            cancelButton: currentTheme === 'dark'
                ? 'px-5 py-2 font-semibold text-gray-300 rounded-lg border border-gray-600 hover:bg-gray-700'
                : 'px-5 py-2 font-semibold text-gray-700 rounded-lg border border-gray-300'
        }
    }).then(async (result) => {
        if (result.isConfirmed) {
            // Get CSRF token
            const csrfToken = window.csrfToken || document.querySelector('input[name="_token"]')?.value;

            if (!csrfToken) {
                Swal.fire({
                    title: 'Security Error',
                    text: 'Security token missing. Please refresh the page.',
                    icon: 'error',
                    confirmButtonColor: '#e74a3b',
                });
                return;
            }

            showLoading();

            try {
                const response = await fetch(`/admin/users/${userId}/unban`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    }
                });

                const data = await response.json();

                if (data.success) {
                    Swal.fire({
                        title: 'Success!',
                        text: data.message || 'User unbanned successfully!',
                        icon: 'success',
                        confirmButtonColor: '#1cc88a',
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Error',
                        text: data.message || 'Failed to unban user',
                        icon: 'error',
                        confirmButtonColor: '#e74a3b',
                    });
                }
            } catch (error) {
                console.error('Unban error:', error);
                Swal.fire({
                    title: 'Network Error',
                    text: 'An error occurred while unbanning the user.',
                    icon: 'error',
                    confirmButtonColor: '#e74a3b',
                });
            } finally {
                hideLoading();
            }
        }
    });
}

// Confirm delete function with theme support
function confirmDelete(event, userId) {
    event.preventDefault(); // prevent form submit

    // Get current theme for SweetAlert2 styling
    const currentTheme = document.documentElement.getAttribute('data-theme');

    Swal.fire({
        title: 'Are you sure?',
        text: "This action cannot be undone!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74a3b',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
        customClass: {
            popup: currentTheme === 'dark' ? 'rounded-xl shadow-lg p-6 bg-gray-800 text-white' : 'rounded-xl shadow-lg p-6',
            title: currentTheme === 'dark' ? 'text-white' : '',
            htmlContainer: currentTheme === 'dark' ? 'text-gray-300' : '',
            confirmButton: 'px-5 py-2 font-semibold text-white rounded-lg',
            cancelButton: currentTheme === 'dark'
                ? 'px-5 py-2 font-semibold text-gray-300 rounded-lg border border-gray-600 hover:bg-gray-700'
                : 'px-5 py-2 font-semibold text-gray-700 rounded-lg border border-gray-300'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            showLoading();
            document.getElementById(`delete-form-${userId}`).submit();
        }
    });

    return false;
}

// Preserve search parameters in pagination links
document.addEventListener('DOMContentLoaded', function() {
    // Get all pagination links
    const paginationLinks = document.querySelectorAll('.pagination-btn:not(.disabled)');

    paginationLinks.forEach(link => {
        const originalHref = link.getAttribute('href');

        if (originalHref && originalHref !== '#') {
            try {
                // Create a URL object
                const url = new URL(originalHref, window.location.origin);
                const currentUrl = new URL(window.location.href);

                // Copy all query parameters except 'page' from current URL
                currentUrl.searchParams.forEach((value, key) => {
                    if (key !== 'page' && value) {
                        url.searchParams.set(key, value);
                    }
                });

                // Update the link
                link.href = url.toString();
            } catch (error) {
                console.error('Error updating pagination link:', error);
            }
        }
    });
});

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    const modal = document.getElementById('banModal');
    if (event.target === modal) {
        closeBanModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeBanModal();
    }
});
</script>
@endsection
