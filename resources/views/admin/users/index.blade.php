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
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        });
    })->paginate($perPage);

    // Store current query parameters for pagination
    $queryParams = request()->except('page');
@endphp

<style>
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
        font-size: 24px;
        font-weight: 600;
        color: #333;
        margin: 0;
    }

    .btn-create {
        background-color: #4e73df;
        color: white;
        padding: 10px 18px;
        border-radius: 6px;
        font-weight: 600;
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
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
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #ddd;
    }

    .avatar-initials {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 700;
        font-size: 18px;
        border: 2px solid #ddd;
    }

    /* BADGES */
    .badge-verified {
        background: #e8f7ee;
        color: #1cc88a;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-pending {
        background: #fff3cd;
        color: #856404;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-banned {
        background: #fdecea;
        color: #e74a3b;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }

    /* ACTION MENU */
    .action-btn {
        background: transparent;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        font-size: 20px;
        color: #6c757d;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 3px;
        padding: 5px 10px;
        transition: all 0.2s;
        width: 40px;
        height: 40px;
        justify-content: center;
    }

    .action-btn:hover {
        background-color: #f8f9fa;
        border-color: #adb5bd;
        color: #4e73df;
    }

    .action-dot {
        width: 4px;
        height: 4px;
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
        min-width: 160px;
        padding: 8px 0;
        margin: 2px 0 0;
        font-size: 14px;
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
        padding: 8px 16px;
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
        width: 16px;
        margin-right: 8px;
        text-align: center;
    }

    /* AURORA-STYLE PAGINATION */
    .aurora-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 30px;
        padding: 20px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .pagination-info {
        font-size: 14px;
        color: #6c757d;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .pagination-info .highlight {
        color: #4e73df;
        font-weight: 600;
    }

    .pagination-controls {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .pagination-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        background: #fff;
        color: #6c757d;
        font-size: 14px;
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
        font-size: 12px;
    }

    .pagination-dots {
        color: #adb5bd;
        font-size: 14px;
        padding: 0 4px;
    }

    .pagination-perpage {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-left: 20px;
    }

    .perpage-label {
        font-size: 14px;
        color: #6c757d;
    }

    .perpage-select {
        padding: 8px 12px;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        background: #fff;
        color: #333;
        font-size: 14px;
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
        margin-bottom: 25px;
    }

    .search-box {
        position: relative;
        width: 350px;
    }

    .search-input {
        width: 100%;
        padding: 12px 45px 12px 20px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 15px;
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
    }

    .search-btn {
        position: absolute;
        right: 0;
        top: 0;
        height: 100%;
        width: 50px;
        background: #4e73df;
        border: none;
        border-radius: 0 10px 10px 0;
        color: white;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .search-btn:hover {
        background: #2e59d9;
    }

    .clear-search-btn {
        position: absolute;
        right: 50px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #9e9e9e;
        cursor: pointer;
        font-size: 18px;
        padding: 5px;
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
        padding: 10px 15px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-left: 4px solid #4e73df;
    }

    .results-count {
        font-weight: 500;
        color: #333;
    }

    .clear-all-btn {
        background: none;
        border: 1px solid #dc3545;
        color: #dc3545;
        padding: 5px 12px;
        border-radius: 4px;
        font-size: 13px;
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
    }

    .user-modal-content {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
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
        width: 50px;
        height: 50px;
        border: 5px solid #f3f3f3;
        border-top: 5px solid #4e73df;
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
            gap: 15px;
            align-items: stretch;
        }

        .search-box {
            width: 100%;
        }

        .aurora-pagination {
            flex-direction: column;
            gap: 15px;
            align-items: stretch;
        }

        .pagination-controls {
            flex-wrap: wrap;
            justify-content: center;
        }

        .pagination-perpage {
            margin-left: 0;
            margin-top: 10px;
            justify-content: center;
        }
    }
</style>

<div class="container-fluid">
    {{-- HEADER --}}
    <div class="page-header">
        <h1 class="page-title">All Users Are Found Here </h1>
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
                    <th>User</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th width="80">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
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
                                    <strong>{{ $user->full_name }}</strong>
                                </div>
                            </div>
                        </td>

                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <i class="fas fa-envelope" style="color: #6c757d; font-size: 14px;"></i>
                                {{ $user->email }}
                            </div>
                        </td>

                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <i class="fas fa-phone" style="color: #6c757d; font-size: 14px;"></i>
                                {{ $user->phone ?? 'N/A' }}
                            </div>
                        </td>

                        <td>
                            @if($user->is_banned)
                                <span class="badge-banned">
                                    <i class="fas fa-user-slash"></i> Banned
                                </span>
                            @elseif($user->is_verified)
                                <span class="badge-verified">
                                    <i class="fas fa-check-circle"></i> Verified
                                </span>
                            @else
                                <span class="badge-pending">
                                    <i class="fas fa-clock"></i> Pending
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
                                    <a class="custom-dropdown-item" href="javascript:viewUser({{ $user->id }})">
                                        <i class="fas fa-eye"></i> View Details
                                    </a>

                                    <a class="custom-dropdown-item" href="javascript:editUser({{ $user->id }})">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    @if($user->is_banned)
                                        <button type="button" class="custom-dropdown-item text-success" onclick="unbanUser({{ $user->id }})">
                                            <i class="fas fa-user-check"></i> Unban User
                                        </button>
                                    @else
                                        <button type="button" class="custom-dropdown-item text-danger" onclick="showBanModal({{ $user->id }})">
                                            <i class="fas fa-user-slash"></i> Ban User
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            @if(request()->has('search'))
                                No users found matching "{{ request('search') }}"
                                <a href="{{ route('admin.users.index') }}" class="d-block mt-2">Clear search</a>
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
            <h3 style="font-size: 1.5rem; font-weight: 700; color: #333; margin: 0 0 0.5rem 0; display: flex; align-items: center; gap: 0.75rem;">
                <i class="fas fa-exclamation-triangle" style="color: #e74a3b;"></i>
                Ban User
            </h3>
            <p style="color: #6c757d; font-size: 0.875rem; margin: 0;">
                Please provide a reason for banning this user. This action will restrict their access to the platform.
            </p>
        </div>

        <form id="banForm" action="" method="POST">
            @csrf
            <input type="hidden" name="user_id" id="banUserId">

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.875rem; font-weight: 600; color: #333; margin-bottom: 0.5rem;">
                    <i class="fas fa-comment-dots mr-2" style="color: #4e73df;"></i>
                    Ban Reason
                </label>
                <textarea id="banReason"
                          name="reason"
                          rows="4"
                          style="width: 100%; padding: 0.75rem; border: 1px solid #dee2e6; border-radius: 6px; font-size: 0.875rem; color: #333; resize: vertical; transition: all 0.2s;"
                          placeholder="Enter the reason for banning this user..."
                          required></textarea>
                <p style="margin-top: 0.5rem; font-size: 0.75rem; color: #6b7280;">
                    This reason will be visible to the user and recorded in the moderation logs.
                </p>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 1rem;">
                <button type="button"
                        onclick="closeBanModal()"
                        style="padding: 0.75rem 1.5rem; border: 1px solid #dee2e6; border-radius: 6px; background: white; color: #6b7280; font-size: 0.875rem; font-weight: 600; cursor: pointer; transition: all 0.2s;"
                        onmouseover="this.style.backgroundColor='#f9fafb'; this.style.borderColor='#9ca3af';"
                        onmouseout="this.style.backgroundColor='white'; this.style.borderColor='#dee2e6';">
                    Cancel
                </button>
                <button type="submit"
                        style="padding: 0.75rem 1.5rem; border: none; border-radius: 6px; background: #e74a3b; color: white; font-size: 0.875rem; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 0.5rem;"
                        onmouseover="this.style.backgroundColor='#c82333';"
                        onmouseout="this.style.backgroundColor='#e74a3b';">
                    <i class="fas fa-ban"></i>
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

<script>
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
});

// Update items per page with loading indicator
function updatePerPage(value) {
    showLoading();
    const url = new URL(window.location.href);
    url.searchParams.set('per_page', value);
    url.searchParams.set('page', 1);
    window.location.href = url.toString();
}

// View user details
function viewUser(userId) {
    window.location.href = `/admin/users/${userId}`;
}

// Edit user
function editUser(userId) {
    window.location.href = `/admin/users/${userId}/edit`;
}

// Show ban modal
function showBanModal(userId) {
    const modal = document.getElementById('banModal');
    const form = document.getElementById('banForm');
    const userIdInput = document.getElementById('banUserId');

    if (modal && form && userIdInput) {
        // Set user ID in form
        userIdInput.value = userId;
        form.action = `/admin/users/${userId}/ban`;

        // Show modal
        modal.style.display = 'flex';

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

// Ban user (submit form)
const banForm = document.getElementById('banForm');
if (banForm) {
    banForm.addEventListener('submit', function(e) {
        e.preventDefault();

        showLoading();

        const formData = new FormData(this);
        const userId = formData.get('user_id');
        const reason = formData.get('reason');

        // Make AJAX request
        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                user_id: userId,
                reason: reason
            })
        })
        .then(response => response.json())
        .then(data => {
            hideLoading();
            if (data.success) {
                alert('User banned successfully!');
                closeBanModal();
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            hideLoading();
            console.error('Error:', error);
            alert('An error occurred while banning the user.');
        });
    });
}

// Unban user
function unbanUser(userId) {
    if (confirm('Are you sure you want to unban this user?')) {
        showLoading();
        fetch(`/admin/users/${userId}/unban`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            hideLoading();
            if (data.success) {
                alert('User unbanned successfully!');
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            hideLoading();
            console.error('Error:', error);
            alert('An error occurred while unbanning the user.');
        });
    }
}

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

// Preserve search parameters in pagination links
document.addEventListener('DOMContentLoaded', function() {
    // Get all pagination links
    const paginationLinks = document.querySelectorAll('.pagination-btn:not(.disabled)');

    paginationLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href && href !== '#') {
            // Check if link already has query parameters
            if (href.indexOf('?') === -1) {
                // Add current search parameters
                const url = new URL(window.location.href);
                const searchParams = new URLSearchParams(url.search);
                searchParams.delete('page'); // Remove page from parameters

                const queryString = searchParams.toString();
                if (queryString) {
                    link.href = href + '?' + queryString;
                }
            }
        }
    });
});
</script>
@endsection
