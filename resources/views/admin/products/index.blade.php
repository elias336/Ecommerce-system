@extends('layouts.admin')

@section('content')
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
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-out {
        background: #fdecea;
        color: #e74a3b;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-type {
        background: #eef2ff;
        color: #4e73df;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }

    /* ACTION MENU - UPDATED */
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
        color: #e74a3b !important;
    }

    .custom-dropdown-item.text-danger:hover {
        background-color: #fdecea;
    }

    .custom-dropdown-item i {
        width: 16px;
        margin-right: 8px;
        text-align: center;
    }

    /* PAGINATION - Added New Style */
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
        color: #4e73df;
        background-color: white;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        text-decoration: none;
        transition: all 0.2s;
        min-width: 100px;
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
        margin: 0 5px;
    }

    /* SEARCH BAR AND ADD BUTTON ON SAME LEVEL - REVERSED ORDER */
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
    }

    .clear-all-btn:hover {
        background: #dc3545;
        color: white;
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

                                    <form action="{{ route('admin.products.destroy', $product->product_id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this product?')">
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
</script>

@endsection
