@extends('layouts.admin')

@section('title', 'Product Tag Assignments')
@section('page-title', 'Product Tag Assignments')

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
        transition: all 0.2s;
    }

    .btn-create:hover {
        background-color: #2e59d9;
        color: white;
        transform: translateY(-1px);
    }

    /* FILTER CARD */
    .filter-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        border: 1px solid #e0e0e0;
    }

    .filter-card h3 {
        font-size: 16px;
        font-weight: 600;
        color: #333;
        margin: 0 0 15px 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filter-card h3 i {
        color: #4e73df;
    }

    .filter-form {
        display: flex;
        gap: 15px;
        align-items: center;
        flex-wrap: wrap;
    }

    .form-group {
        flex: 1;
        min-width: 200px;
    }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #666;
        margin-bottom: 6px;
    }

    .form-control {
        width: 100%;
        padding: 10px 12px;
        font-size: 14px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        background: white;
        transition: all 0.3s;
        color: #333;
    }

    .form-control:focus {
        outline: none;
        border-color: #4e73df;
        box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.15);
    }

    .form-control::placeholder {
        color: #9e9e9e;
    }

    .form-select {
        width: 100%;
        padding: 10px 12px;
        font-size: 14px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        background: white;
        transition: all 0.3s;
        color: #333;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23333'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 16px;
    }

    .form-select:focus {
        outline: none;
        border-color: #4e73df;
        box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.15);
    }

    .filter-btn {
        background: #4e73df;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
        height: 42px;
    }

    .filter-btn:hover {
        background: #2e59d9;
        transform: translateY(-1px);
    }

    /* TABLE CONTAINER */
    .table-container {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        margin-bottom: 30px;
        border: 1px solid #e0e0e0;
    }

    .product-tags-table {
        width: 100%;
        overflow-x: auto;
    }

    .product-tags-table table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    /* Table Header */
    .product-tags-table thead {
        background: linear-gradient(90deg, #4e73df 0%, #2e59d9 100%);
    }

    .product-tags-table thead th {
        padding: 16px;
        text-align: left;
        font-size: 14px;
        font-weight: 600;
        color: white;
        border-bottom: none;
        white-space: nowrap;
    }

    /* Table Rows */
    .product-tags-table tbody tr {
        transition: all 0.2s ease;
        border-bottom: 1px solid #eee;
    }

    .product-tags-table tbody tr:hover {
        background-color: #f8f9fa;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .product-tags-table tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .product-tags-table tbody tr:nth-child(even):hover {
        background-color: #f8f9fa;
    }

    .product-tags-table td {
        padding: 16px;
        font-size: 14px;
        color: #333;
        vertical-align: middle;
        border-bottom: 1px solid #eee;
    }

    /* Remove border from last row */
    .product-tags-table tbody tr:last-child {
        border-bottom: none;
    }

    .product-tags-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Badges */
    .type-badge {
        display: inline-block;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
        border-radius: 12px;
        background-color: #eef2ff;
        color: #4e73df;
        border: 1px solid #dee2e6;
        text-transform: capitalize;
    }

    .type-badge.onetime {
        background-color: #e8f7ee;
        color: #1cc88a;
    }

    .type-badge.restock {
        background-color: #fef5e7;
        color: #f6c23e;
    }

    /* ACTION BUTTONS */
    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn-edit {
        background: #4e73df;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .btn-edit:hover {
        background: #2e59d9;
        color: white;
        transform: translateY(-1px);
    }

    .btn-delete {
        background: #e74a3b;
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .btn-delete:hover {
        background: #d52a1a;
        transform: translateY(-1px);
    }

    /* REMOVE CARD */
    .remove-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-top: 25px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        border: 1px solid #e0e0e0;
        border-left: 4px solid #e74a3b;
    }

    .remove-card h3 {
        font-size: 16px;
        font-weight: 600;
        color: #333;
        margin: 0 0 15px 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .remove-card h3 i {
        color: #e74a3b;
    }

    .remove-card p {
        font-size: 14px;
        color: #666;
        margin: 0 0 15px 0;
        line-height: 1.5;
    }

    .remove-form {
        display: flex;
        gap: 15px;
        align-items: flex-end;
        flex-wrap: wrap;
    }

    .remove-btn {
        background: #e74a3b;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
        height: 42px;
    }

    .remove-btn:hover {
        background: #d52a1a;
        transform: translateY(-1px);
    }

    /* PAGINATION */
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

    /* EMPTY STATE */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #6c757d;
    }

    .empty-state i {
        font-size: 48px;
        color: #dee2e6;
        margin-bottom: 15px;
    }

    .empty-state h4 {
        font-size: 18px;
        font-weight: 600;
        margin: 0 0 10px 0;
        color: #495057;
    }

    .empty-state p {
        font-size: 14px;
        margin: 0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .filter-form,
        .remove-form {
            flex-direction: column;
            align-items: stretch;
        }

        .form-group {
            min-width: 100%;
        }

        .product-tags-table {
            display: block;
            overflow-x: auto;
        }

        .product-tags-table th,
        .product-tags-table td {
            min-width: 150px;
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
        <h1 class="page-title">Product Tag Assignments</h1>
        <a href="{{ route('admin.product-tags.create') }}" class="btn btn-create">
            <i class="fas fa-plus"></i> Assign Tag
        </a>
    </div>

    {{-- FILTER CARD --}}
    <div class="filter-card">
        <h3>
            <i class="fas fa-filter"></i>
            Filter Assignments
        </h3>
        <form method="GET" class="filter-form">
            <div class="form-group">
                <label class="form-label">Product ID</label>
                <input type="text"
                       name="product_id"
                       class="form-control"
                       placeholder="Enter product ID"
                       value="{{ request('product_id') }}">
            </div>

            <div class="form-group">
                <label class="form-label">Tag ID</label>
                <input type="text"
                       name="tag_id"
                       class="form-control"
                       placeholder="Enter tag ID"
                       value="{{ request('tag_id') }}">
            </div>

            <div class="form-group">
                <label class="form-label">Product Type</label>
                <select name="product_type" class="form-select">
                    <option value="">All Types</option>
                    <option value="onetime" {{ request('product_type') == 'onetime' ? 'selected' : '' }}>Onetime</option>
                    <option value="restock" {{ request('product_type') == 'restock' ? 'selected' : '' }}>Restock</option>
                </select>
            </div>

            <button type="submit" class="filter-btn">
                <i class="fas fa-search"></i> Filter
            </button>
        </form>
    </div>

    {{-- TABLE --}}
    <div class="table-container">
        <div class="product-tags-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Tag</th>
                        <th>Type</th>
                        <th>Assigned At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td style="font-weight: 600; color: #4e73df;">#{{ $item->id }}</td>
                            <td>
                                @if($item->product)
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        @if($item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}"
                                                 style="width: 30px; height: 30px; border-radius: 4px; object-fit: cover;">
                                        @endif
                                        <span>{{ $item->product->name }}</span>
                                    </div>
                                @else
                                    <span class="text-muted">Product #{{ $item->product_id }}</span>
                                @endif
                            </td>
                            <td>
                                @if($item->tag)
                                    <span style="display: inline-block; padding: 4px 10px; background: #eef2ff; color: #4e73df; border-radius: 12px; font-size: 12px; font-weight: 600;">
                                        {{ $item->tag->name }}
                                    </span>
                                @else
                                    <span class="text-muted">Tag #{{ $item->tag_id }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="type-badge {{ $item->product_type }}">
                                    {{ $item->product_type }}
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; flex-direction: column;">
                                    <span style="font-size: 13px; color: #666;">
                                        {{ $item->created_at->format('M d, Y') }}
                                    </span>
                                    <small style="font-size: 11px; color: #999;">
                                        {{ $item->created_at->format('h:i A') }}
                                    </small>
                                </div>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.product-tags.edit', $item) }}" class="btn-edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    <form action="{{ route('admin.product-tags.destroy', $item) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this assignment?')"
                                          style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="fas fa-tags"></i>
                                <h4>No Assignments Found</h4>
                                <p>No product-tag assignments match your current filters</p>
                                @if(request('product_id') || request('tag_id') || request('product_type'))
                                    <a href="{{ route('admin.product-tags.index') }}"
                                       style="color: #4e73df; text-decoration: none; font-weight: 500; margin-top: 10px; display: inline-block;">
                                        Clear filters
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- PAGINATION --}}
    @if($items->count() > 0)
        <div class="custom-pagination">
            {{-- Previous Page Button --}}
            @if($items->currentPage() > 1)
                <a href="{{ $items->appends(request()->except('page'))->previousPageUrl() }}" class="page-btn">
                    <i class="fas fa-chevron-left"></i> Previous
                </a>
            @else
                <span class="page-btn disabled">
                    <i class="fas fa-chevron-left"></i> Previous
                </span>
            @endif

            {{-- Page Info --}}
            <span class="page-info">
                Page {{ $items->currentPage() }} of {{ $items->lastPage() }}
                (Showing {{ ($items->currentPage() - 1) * $items->perPage() + 1 }}
                to {{ min($items->currentPage() * $items->perPage(), $items->total()) }}
                of {{ $items->total() }} assignments)
            </span>

            {{-- Next Page Button --}}
            @if($items->hasMorePages())
                <a href="{{ $items->appends(request()->except('page'))->nextPageUrl() }}" class="page-btn">
                    Next <i class="fas fa-chevron-right"></i>
                </a>
            @else
                <span class="page-btn disabled">
                    Next <i class="fas fa-chevron-right"></i>
                </span>
            @endif
        </div>
    @endif

    {{-- REMOVE CARD --}}
    <div class="remove-card">
        <h3>
            <i class="fas fa-trash-alt"></i>
            Remove Multiple Assignments
        </h3>
        <p>Remove all assignments that match the specified criteria</p>

        <form action="{{ route('admin.product-tags.remove_by_attributes') }}" method="POST" class="remove-form">
            @csrf

            <div class="form-group">
                <label class="form-label">Product ID</label>
                <input type="text"
                       name="product_id"
                       class="form-control"
                       placeholder="Enter product ID">
            </div>

            <div class="form-group">
                <label class="form-label">Tag ID</label>
                <input type="text"
                       name="tag_id"
                       class="form-control"
                       placeholder="Enter tag ID">
            </div>

            <div class="form-group">
                <label class="form-label">Product Type (Optional)</label>
                <select name="product_type" class="form-select">
                    <option value="">All Types</option>
                    <option value="onetime">Onetime</option>
                    <option value="restock">Restock</option>
                </select>
            </div>

            <button type="submit" class="remove-btn" onclick="return confirm('Are you sure? This will delete ALL assignments matching these criteria.')">
                <i class="fas fa-trash"></i> Remove Assignments
            </button>
        </form>
    </div>

</div>

{{-- REQUIRED --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
@endsection
