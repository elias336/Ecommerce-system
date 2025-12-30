@extends('layouts.admin')

@section('title', 'Category Management')
@section('page-title', 'Category Management')

@section('content')
<style>
    /* PAGE HEADER - Same as product page */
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
        background-color: #3b82f6;
        color: white;
        padding: 10px 18px;
        border-radius: 6px;
        font-weight: 600;
        border: none;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);
        transition: all 0.3s;
    }

    .btn-create:hover {
        background-color: #2563eb;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(59, 130, 246, 0.4);
    }

    /* TABLE - Same as product page */
    .categories-table {
        background: #fff;
        width: 100%;
        overflow-x: auto;
    }
    .categories-table {
        overflow: visible;
        border-radius: 12px;
    }

    .categories-table table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    /* Round top-left and top-right corners of the table */
    .categories-table thead tr:first-child th:first-child {
        border-top-left-radius: 12px;
    }

    .categories-table thead tr:first-child th:last-child {
        border-top-right-radius: 12px;
    }

    /* Round bottom-left and bottom-right corners of the table */
    .categories-table tbody tr:last-child td:first-child {
        border-bottom-left-radius: 12px;
    }

    .categories-table tbody tr:last-child td:last-child {
        border-bottom-right-radius: 12px;
    }

    /* Category Avatar */
    .category-avatar {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white;
        font-weight: 700;
        font-size: 1rem;
    }

    /* ACTION MENU - Same as product page */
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
        color: #3b82f6;
    }

    .action-dot {
        width: 4px;
        height: 4px;
        background-color: #6c757d;
        border-radius: 50%;
    }

    .action-btn:hover .action-dot {
        background-color: #3b82f6;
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
        z-index: 1000;
        display: none;
        min-width: 140px;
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
        color: #ef4444 !important;
    }

    .custom-dropdown-item.text-danger:hover {
        background-color: rgba(239, 68, 68, 0.1);
    }

    .custom-dropdown-item i {
        width: 16px;
        margin-right: 8px;
        text-align: center;
    }

    /* PAGINATION - Same as product page */
    .custom-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 30px;
        gap: 10px;
    }

    .page-info {
        font-size: 14px;
        color: #6c757d;
        margin: 0 15px;
        text-align: center;
    }

    .page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 16px;
        font-size: 14px;
        font-weight: 500;
        color: #3b82f6;
        background-color: white;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        text-decoration: none;
        transition: all 0.2s;
        min-width: 100px;
    }

    .page-btn:hover {
        background-color: #f8f9fa;
        border-color: #3b82f6;
        color: #2563eb;
        text-decoration: none;
    }

    .page-btn.disabled {
        color: #adb5bd;
        border-color: #e9ecef;
        background-color: #f8f9fa;
        cursor: not-allowed;
        pointer-events: none;
    }

    .page-btn i {
        margin: 0 5px;
    }

    /* SEARCH BAR AND ADD BUTTON ON SAME LEVEL */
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
        border-color: #3b82f6;
        box-shadow: 0 2px 15px rgba(59, 130, 246, 0.15);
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
        background: #3b82f6;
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
        background: #2563eb;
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
        border-left: 4px solid #3b82f6;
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
    }

    .clear-all-btn:hover {
        background: #dc3545;
        color: white;
    }

    /* Table styling */
    .categories-table thead th {
        background: linear-gradient(90deg, #3b82f6 0%, #2563eb 100%);
        padding: 1.25rem;
        text-align: left;
        font-size: 0.875rem;
        font-weight: 700;
        color: white;
        border-bottom: 3px solid #1d4ed8;
        white-space: nowrap;
    }

    .categories-table tbody tr {
        transition: all 0.2s;
        background: #ffffff;
    }

    .categories-table tbody tr:nth-child(even) {
        background: #f8fafc;
    }

    .categories-table tbody tr:hover {
        background: #eff6ff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.1);
    }

    .categories-table td {
        padding: 1.25rem;
        border-bottom: 2px solid #dbeafe;
        font-size: 0.875rem;
        color: #000000;
        vertical-align: middle;
        font-weight: 600;
    }

    /* Show Entries Dropdown */
    .entries-dropdown {
        padding: 0.5rem 2rem 0.5rem 0.75rem;
        border: 2px solid #93c5fd;
        border-radius: 6px;
        background-color: white;
        font-size: 0.875rem;
        color: #000000;
        font-weight: 600;
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%233b82f6' viewBox='0 0 24 24' stroke='%233b82f6'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.5rem center;
        background-size: 1.25rem;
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

        .custom-pagination {
            flex-direction: column;
            gap: 15px;
        }

        .page-info {
            margin: 10px 0;
        }

        .categories-table {
            display: block;
            overflow-x: auto;
        }

        .categories-table th,
        .categories-table td {
            min-width: 150px;
        }
    }
</style>

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="page-header">
        <h1 class="page-title">All Categories Lists</h1>
    </div>

    {{-- SEARCH BAR AND ADD BUTTON ON SAME LEVEL - REVERSED ORDER --}}
    <div class="top-controls">
        {{-- Left side controls --}}
        <div style="display: flex; align-items: center; gap: 15px;">
            {{-- Show Entries Dropdown --}}
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <label style="font-size: 0.875rem; color: #000000; font-weight: 600;">Show</label>
                <select id="entries-per-page"
                        class="entries-dropdown"
                        onchange="updateEntries(this.value)">
                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                </select>
            </div>

            {{-- Search Bar --}}
            <div class="search-box">
                <input type="text"
                       id="search-categories"
                       class="search-input"
                       placeholder="Search categories by name, description"
                       autocomplete="off">

                <button type="button" class="clear-search-btn" id="clearSearchBtn" title="Clear search">
                    <i class="fas fa-times"></i>
                </button>

                <button type="button" class="search-btn" id="searchBtn" title="Search">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>

        {{-- Add Category Button (RIGHT SIDE) --}}
        <a href="{{ route('admin.categories.create') }}" class="btn btn-create">
            <i class="fas fa-plus"></i> Add Category
        </a>
    </div>

    {{-- Search Results Info --}}
    <div class="search-results-info" id="searchResultsInfo" style="display: none;">
        <div>
            <span class="results-count" id="resultsCount">
                Found <span id="foundCount">0</span> category(s) for "<span id="searchTerm"></span>"
            </span>
        </div>
        <button type="button" class="clear-all-btn" id="clearAllSearchBtn">
            <i class="fas fa-times me-1"></i> Clear Search
        </button>
    </div>

    {{-- TABLE --}}
    <div class="categories-table">
        <table class="table">
            <thead>
                <tr>
                    <th>Category Name</th>
                    <th>Description</th>
                    <th width="80">Action</th>
                </tr>
            </thead>
            <tbody id="categories-table-body">
                @foreach ($categories as $index => $category)
                    <tr class="category-row"
                        data-name="{{ strtolower($category->name) }}"
                        data-description="{{ strtolower($category->description ?? '') }}">
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <div class="category-avatar">
                                    {{ strtoupper(substr($category->name, 0, 1)) }}
                                </div>
                                <div style="display: flex; flex-direction: column;">
                                    <span style="font-weight: 700; color: #000000; font-size: 0.875rem;">{{ $category->name }}</span>
                                    <small style="color: #64748b; font-size: 0.75rem; font-weight: 500;">Created {{ $category->created_at->format('M d, Y') }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($category->description)
                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                    <i class="fas fa-align-left" style="color: #000000;"></i>
                                    <span style="max-width: 400px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                        {{ $category->description }}
                                    </span>
                                </div>
                            @else
                                <span style="color: #94a3b8; font-style: italic; font-size: 0.875rem;">
                                    <i class="fas fa-comment-slash mr-2"></i>
                                    No description
                                </span>
                            @endif
                        </td>

                        {{-- 3 DOT ACTION MENU --}}
                        <td>
                            <div class="custom-dropdown">
                                <button class="action-btn" onclick="toggleDropdown(this)">
                                    <span class="action-dot"></span>
                                    <span class="action-dot"></span>
                                    <span class="action-dot"></span>
                                </button>

                                <div class="custom-dropdown-menu">
                                    <a class="custom-dropdown-item"
                                       href="{{ route('admin.categories.edit', $category->category_id) }}">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    <form action="{{ route('admin.categories.destroy', $category->category_id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this category?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="custom-dropdown-item text-danger">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- CUSTOM PAGINATION --}}
    @if($categories->count() > 0)
        <div class="custom-pagination">
            {{-- Previous Page Button --}}
            @if($categories->currentPage() > 1)
                <a href="{{ $categories->appends(request()->except('page'))->previousPageUrl() }}?per_page={{ request('per_page', 10) }}" class="page-btn">
                    <i class="fas fa-chevron-left"></i> Previous
                </a>
            @else
                <span class="page-btn disabled">
                    <i class="fas fa-chevron-left"></i> Previous
                </span>
            @endif

            {{-- Page Info --}}
            <span class="page-info">
                Page {{ $categories->currentPage() }} of {{ $categories->lastPage() }}
                (Showing {{ ($categories->currentPage() - 1) * $categories->perPage() + 1 }}
                to {{ min($categories->currentPage() * $categories->perPage(), $categories->total()) }}
                of {{ $categories->total() }} categories)
            </span>

            {{-- Next Page Button --}}
            @if($categories->hasMorePages())
                <a href="{{ $categories->appends(request()->except('page'))->nextPageUrl() }}?per_page={{ request('per_page', 10) }}" class="page-btn">
                    Next <i class="fas fa-chevron-right"></i>
                </a>
            @else
                <span class="page-btn disabled">
                    Next <i class="fas fa-chevron-right"></i>
                </span>
            @endif
        </div>
    @endif

</div>

{{-- REQUIRED --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<script>
// Toggle dropdown for 3-dot menu (Same as product page)
function toggleDropdown(button) {
    // Close all other dropdowns
    const allDropdowns = document.querySelectorAll('.custom-dropdown-menu');
    allDropdowns.forEach(dropdown => {
        if (dropdown !== button.nextElementSibling) {
            dropdown.classList.remove('show');
        }
    });

    // Toggle current dropdown
    const dropdownMenu = button.nextElementSibling;
    dropdownMenu.classList.toggle('show');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdowns = document.querySelectorAll('.custom-dropdown');
    let clickedInside = false;

    dropdowns.forEach(dropdown => {
        if (dropdown.contains(event.target)) {
            clickedInside = true;
        }
    });

    if (!clickedInside) {
        document.querySelectorAll('.custom-dropdown-menu').forEach(menu => {
            menu.classList.remove('show');
        });
    }
});

// Close dropdown when pressing Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        document.querySelectorAll('.custom-dropdown-menu').forEach(menu => {
            menu.classList.remove('show');
        });
    }
});

// Submit form and close dropdown
document.addEventListener('submit', function(event) {
    if (event.target.closest('form')) {
        document.querySelectorAll('.custom-dropdown-menu').forEach(menu => {
            menu.classList.remove('show');
        });
    }
});

// CATEGORIES SEARCH FUNCTIONALITY
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search-categories');
    const searchBtn = document.getElementById('searchBtn');
    const clearSearchBtn = document.getElementById('clearSearchBtn');
    const clearAllSearchBtn = document.getElementById('clearAllSearchBtn');
    const searchResultsInfo = document.getElementById('searchResultsInfo');
    const foundCount = document.getElementById('foundCount');
    const searchTerm = document.getElementById('searchTerm');
    const categoryRows = document.querySelectorAll('.category-row');

    let activeSearchTerm = '';

    // Function to perform search
    function performSearch() {
        const searchValue = searchInput.value.trim().toLowerCase();
        activeSearchTerm = searchValue;

        if (searchValue === '') {
            // Show all rows
            categoryRows.forEach(row => {
                row.style.display = '';
                // Remove highlight
                const nameCell = row.querySelector('td:first-child span');
                const descCell = row.querySelector('td:nth-child(2) span');
                if (nameCell) {
                    nameCell.innerHTML = nameCell.textContent;
                }
                if (descCell) {
                    descCell.innerHTML = descCell.textContent;
                }
            });
            clearSearchBtn.style.opacity = '0';
            searchResultsInfo.style.display = 'none';
        } else {
            // Filter rows
            let matchCount = 0;

            categoryRows.forEach(row => {
                const name = row.getAttribute('data-name');
                const description = row.getAttribute('data-description');
                const match = name.includes(searchValue) || description.includes(searchValue);

                if (match) {
                    row.style.display = '';
                    matchCount++;

                    // Highlight search term
                    const nameCell = row.querySelector('td:first-child span');
                    const descCell = row.querySelector('td:nth-child(2) span');

                    if (nameCell) {
                        const text = nameCell.textContent;
                        nameCell.innerHTML = text.replace(new RegExp(searchValue, 'gi'), match =>
                            `<span style="background-color: #ffeb3b; color: #000;">${match}</span>`
                        );
                    }
                    if (descCell) {
                        const text = descCell.textContent;
                        descCell.innerHTML = text.replace(new RegExp(searchValue, 'gi'), match =>
                            `<span style="background-color: #ffeb3b; color: #000;">${match}</span>`
                        );
                    }
                } else {
                    row.style.display = 'none';
                }
            });

            clearSearchBtn.style.opacity = '1';
            searchResultsInfo.style.display = 'flex';
            foundCount.textContent = matchCount;
            searchTerm.textContent = searchValue;
        }
    }

    // Event listeners for search
    searchInput.addEventListener('input', performSearch);
    searchBtn.addEventListener('click', performSearch);

    // Enter key in search input
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            performSearch();
        }
    });

    // Clear search button
    clearSearchBtn.addEventListener('click', function() {
        searchInput.value = '';
        performSearch();
    });

    // Clear all search button
    clearAllSearchBtn.addEventListener('click', function() {
        searchInput.value = '';
        performSearch();
    });

    // Update entries per page
    window.updateEntries = function(value) {
        const url = new URL(window.location.href);
        url.searchParams.set('per_page', value);
        url.searchParams.set('page', 1);
        window.location.href = url.toString();
    };

    // Keyboard shortcut for creating new category (Ctrl/Cmd + N)
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
            e.preventDefault();
            window.location.href = "{{ route('admin.categories.create') }}";
        }
    });

    // Initialize search if there's a search parameter
    const urlParams = new URLSearchParams(window.location.search);
    const searchQuery = urlParams.get('search');

    if (searchQuery) {
        searchInput.value = searchQuery;
        performSearch();
    }
});
</script>
@endsection
