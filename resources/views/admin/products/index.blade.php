@extends('layouts.admin')

@section('content')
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

    [data-theme="dark"] .products-table {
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

    [data-theme="dark"] .product-img {
        border: 1px solid #555;
    }

    [data-theme="dark"] .badge-stock {
        background: rgba(28, 200, 138, 0.2);
        color: #1cc88a;
    }

    [data-theme="dark"] .badge-out {
        background: rgba(231, 74, 59, 0.2);
        color: #f47a6a;
    }

    [data-theme="dark"] .badge-type {
        background: rgba(78, 115, 223, 0.2);
        color: #8ba1f5;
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

    [data-theme="dark"] .custom-dropdown-item.text-danger:hover {
        background-color: rgba(255, 107, 107, 0.1);
    }

    [data-theme="dark"] .page-info {
        color: #b0b0b0;
    }

    [data-theme="dark"] .page-btn {
        color: #8ba1f5;
        background-color: #2a2d33;
        border: 1px solid #555;
    }

    [data-theme="dark"] .page-btn:hover {
        background-color: #3a3d43;
        border-color: #8ba1f5;
        color: #a8b9ff;
    }

    [data-theme="dark"] .page-btn.disabled {
        color: #666;
        border-color: #444;
        background-color: #2a2d33;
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

    [data-theme="dark"] .text-muted {
        color: #b0b0b0 !important;
    }

    [data-theme="dark"] .modal-content {
        background: #2a2d33;
        color: #f0f0f0;
    }

    [data-theme="dark"] .modal-header {
        background: #dc3545;
        border-bottom: 1px solid #dc3545;
    }

    [data-theme="dark"] .modal-footer {
        border-top: 1px solid #444;
    }

    [data-theme="dark"] .btn-secondary {
        background: #666;
        border: 1px solid #666;
        color: #fff;
    }

    [data-theme="dark"] .btn-secondary:hover {
        background: #777;
        border: 1px solid #777;
    }

    [data-theme="dark"] .btn-danger {
        background: #dc3545;
        border: 1px solid #dc3545;
    }

    [data-theme="dark"] .btn-danger:hover {
        background: #c82333;
        border: 1px solid #c82333;
    }

    /* ==================== */
    /* ORIGINAL CODE BELOW */
    /* DO NOT TOUCH BELOW */
    /* ==================== */

    /* PAGE HEADER */
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        padding-bottom: 12px;
        border-bottom: 2px solid #eee;
    }

    .page-title {
        font-size: 20px;
        font-weight: 600;
        color: #333;
        margin: 0;
    }

    .btn-create {
        background-color: #4e73df;
        color: white;
        padding: 8px 15px;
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
    .products-table {
        background: #fff;
        width: 100%;
        overflow-x: auto;
    }
.products-table {
    overflow: visible; /* ensures rounding is visible */
    border-radius: 12px; /* round only outer edges */
}

.products-table table {
    width: 100%;
    border-collapse: separate; /* required for border-radius */
    border-spacing: 0;
}

/* Round top-left and top-right corners of the table */
.products-table thead tr:first-child th:first-child {
    border-top-left-radius: 12px;
}

.products-table thead tr:first-child th:last-child {
    border-top-right-radius: 12px;
}

/* Round bottom-left and bottom-right corners of the table */
.products-table tbody tr:last-child td:first-child {
    border-bottom-left-radius: 12px;
}

.products-table tbody tr:last-child td:last-child {
    border-bottom-right-radius: 12px;
}

    /* IMAGE */
    .product-img {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ddd;
    }

    /* BADGES */
    .badge-stock {
        background: #e8f7ee;
        color: #1cc88a;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-out {
        background: #fdecea;
        color: #e74a3b;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-type {
        background: #eef2ff;
        color: #4e73df;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        text-transform: capitalize;
    }

    /* ACTION MENU - UPDATED */
    .action-btn {
        background: transparent;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        font-size: 18px;
        color: #6c757d;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 3px;
        padding: 5px 10px;
        transition: all 0.2s;
        width: 38px;
        height: 38px;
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
        z-index: 1000;
        display: none;
        min-width: 130px;
        padding: 6px 0;
        margin: 2px 0 0;
        font-size: 13px;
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
        padding: 6px 14px;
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

    .custom-dropdown-item.text-danger:hover {
        background-color: #fdecea;
    }

    .custom-dropdown-item i {
        width: 14px;
        margin-right: 6px;
        text-align: center;
        font-size: 12px;
    }

    /* PAGINATION - Added New Style */
    .custom-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 25px;
        gap: 8px;
    }

    .page-info {
        font-size: 13px;
        color: #6c757d;
        margin: 0 12px;
        text-align: center;
    }

    .page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 14px;
        font-size: 13px;
        font-weight: 500;
        color: #4e73df;
        background-color: white;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        text-decoration: none;
        transition: all 0.2s;
        min-width: 90px;
    }

    .page-btn:hover {
        background-color: #f8f9fa;
        border-color: #4e73df;
        color: #2e59d9;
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
        margin: 0 4px;
        font-size: 12px;
    }

    /* SEARCH BAR AND ADD BUTTON ON SAME LEVEL - REVERSED ORDER */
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
        padding: 10px 40px 10px 18px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 14px;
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
        font-size: 14px;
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
        font-size: 14px;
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
        font-size: 16px;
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
        padding: 8px 14px;
        margin-bottom: 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-left: 4px solid #4e73df;
        font-size: 13px;
    }

    .results-count {
        font-weight: 500;
        color: #333;
        font-size: 13px;
    }

    .clear-all-btn {
        background: none;
        border: 1px solid #dc3545;
        color: #dc3545;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .clear-all-btn:hover {
        background: #dc3545;
        color: white;
    }

    /* TABLE TEXT SIZES */
    .table thead th {
        font-size: 13px;
        font-weight: 600;
        color: #6c757d;
    }

    .table tbody td {
        font-size: 13px;
        color: #333;
    }

    .table tbody .text-muted {
        font-size: 13px;
    }

    .table tbody .text-muted a {
        font-size: 13px;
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

        .custom-pagination {
            flex-direction: column;
            gap: 12px;
        }

        .page-info {
            margin: 8px 0;
        }

        .page-title {
            font-size: 18px;
        }

        .btn-create {
            font-size: 12px;
            padding: 7px 12px;
        }
    }

    /* ==================== */
    /* DARK THEME MODAL FIXES */
    /* ==================== */
    [data-theme="dark"] .modal-header .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }
</style>

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="page-header">
        <h1 class="page-title">All Product Lists</h1>
    </div>

    {{-- SEARCH BAR AND ADD BUTTON ON SAME LEVEL - REVERSED ORDER --}}
    <div class="top-controls">
        {{-- Search Bar (LEFT SIDE) --}}
        <form action="{{ route('admin.products.index') }}" method="GET" id="searchForm">
            <div class="search-box">
                <input type="text"
                       name="search"
                       class="search-input"
                       placeholder="Search products by name, category"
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
        </form>

        {{-- Add Product Button (RIGHT SIDE) --}}
        <a href="{{ route('admin.products.create') }}" class="btn btn-create">
            <i class="fas fa-plus"></i> Add Product
        </a>
    </div>

    {{-- Search Results Info --}}
    @if(request()->has('search'))
        <div class="search-results-info">
            <div>
                <span class="results-count">
                    Found {{ $products->total() }} product(s)
                    @if(request('search'))
                        for "{{ request('search') }}"
                    @endif
                </span>
            </div>
            <a href="{{ route('admin.products.index') }}" class="clear-all-btn">
                <i class="fas fa-times me-1"></i> Clear Search
            </a>
        </div>
    @endif

    {{-- TABLE --}}
    <div class="products-table">
        <table class="table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Type</th>
                    <th width="80">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="product-img">
                            @else
                                <img src="https://via.placeholder.com/48" class="product-img">
                            @endif
                        </td>

                        <td>{{ $product->name }}</td>

                        <td>{{ $product->category->name ?? '—' }}</td>

                        <td>${{ number_format($product->price, 2) }}</td>

                        <td>
                            @if($product->stock > 0)
                                <span class="badge-stock">{{ $product->stock }}</span>
                            @else
                                <span class="badge-out">Out</span>
                            @endif
                        </td>

                        <td>
                            <span class="badge-type">{{ $product->product_type }}</span>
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
               href="{{ route('admin.products.edit', $product->product_id) }}">
                <i class="fas fa-edit"></i> Edit
            </a>

            {{-- Delete Button triggers Bootstrap Modal --}}
            <button type="button"
                    class="custom-dropdown-item text-danger"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteModal-{{ $product->product_id }}">
                <i class="fas fa-trash"></i> Delete
            </button>
        </div>
    </div>

    {{-- Bootstrap Delete Confirmation Modal --}}
    <div class="modal fade" id="deleteModal-{{ $product->product_id }}" tabindex="-1" aria-labelledby="deleteModalLabel-{{ $product->product_id }}" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
          <div class="modal-header bg-danger text-white">
            <h5 class="modal-title" id="deleteModalLabel-{{ $product->product_id }}">
                <i class="fas fa-exclamation-triangle me-2"></i> Confirm Delete
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            Are you sure you want to delete
            <strong>{{ $product->name }}</strong>? This action cannot be undone.
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
            <form action="{{ route('admin.products.destroy', $product->product_id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="fas fa-trash-alt me-1"></i> Delete
                </button>
            </form>
          </div>
        </div>
      </div>
    </div>
</td>

                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            @if(request()->has('search'))
                                No products found matching "{{ request('search') }}"
                                <a href="{{ route('admin.products.index') }}" class="d-block mt-2">Clear search</a>
                            @else
                                No products found
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- CUSTOM PAGINATION --}}
    @if($products->count() > 0)
        <div class="custom-pagination">
            {{-- Previous Page Button --}}
            @if($products->currentPage() > 1)
                <a href="{{ $products->appends(request()->except('page'))->previousPageUrl() }}" class="page-btn">
                    <i class="fas fa-chevron-left"></i> Previous
                </a>
            @else
                <span class="page-btn disabled">
                    <i class="fas fa-chevron-left"></i> Previous
                </span>
            @endif

            {{-- Page Info --}}
            <span class="page-info">
                Page {{ $products->currentPage() }} of {{ $products->lastPage() }}
                (Showing {{ ($products->currentPage() - 1) * $products->perPage() + 1 }}
                to {{ min($products->currentPage() * $products->perPage(), $products->total()) }}
                of {{ $products->total() }} products)
            </span>

            {{-- Next Page Button --}}
            @if($products->hasMorePages())
                <a href="{{ $products->appends(request()->except('page'))->nextPageUrl() }}" class="page-btn">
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
// Toggle dropdown for 3-dot menu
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

// BEST SEARCH BAR FUNCTIONALITY
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const tableRows = document.querySelectorAll('.products-table tbody tr');

    searchInput.addEventListener('keyup', function() {
        const filter = this.value.toLowerCase();

        tableRows.forEach(row => {
            const name = row.children[1].textContent.toLowerCase();       // 2nd column: Name
            const category = row.children[2].textContent.toLowerCase();   // 3rd column: Category

            if(name.includes(filter) || category.includes(filter)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
});

// ========================
// DARK THEME ENHANCEMENTS
// ========================

// Theme detection and enhancement
document.addEventListener('DOMContentLoaded', function() {
    // Function to check current theme
    function getCurrentTheme() {
        return document.documentElement.getAttribute('data-theme') || 'light';
    }

    // Apply initial dark theme adjustments
    if (getCurrentTheme() === 'dark') {
        applyDarkThemeAdjustments();
    }

    // Listen for theme changes
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.attributeName === 'data-theme') {
                if (getCurrentTheme() === 'dark') {
                    applyDarkThemeAdjustments();
                } else {
                    removeDarkThemeAdjustments();
                }
            }
        });
    });

    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['data-theme']
    });
});

// Apply dark theme specific adjustments
function applyDarkThemeAdjustments() {
    // Adjust modal backgrounds for better visibility
    const modals = document.querySelectorAll('.modal-content');
    modals.forEach(modal => {
        if (!modal.classList.contains('dark-adjusted')) {
            modal.classList.add('dark-adjusted');
        }
    });

    // Add data-theme attribute to body for cascade
    document.body.setAttribute('data-theme', 'dark');
}

// Remove dark theme adjustments
function removeDarkThemeAdjustments() {
    document.body.removeAttribute('data-theme');
}
</script>

@endsection
