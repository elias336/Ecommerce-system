@extends('layouts.admin')

@section('title', 'Tags')
@section('page-title', 'Tags')

@section('content')
<div class="container-fluid py-4">

    <!-- Header with Add Button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-primary fw-bold"><i class="fas fa-tags me-2"></i> Tags</h3>
        <a href="{{ route('admin.tags.create') }}" class="btn btn-gradient-primary shadow-sm">
            <i class="fas fa-plus"></i> Add New Tag
        </a>
    </div>

    <!-- Tags Card -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="bg-gradient-primary text-white">
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tags as $tag)
                        <tr class="align-middle">
                            <td class="fw-medium">{{ $tag->name }}</td>
                            <td class="text-muted">{{ $tag->description ?? '—' }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.tags.edit', $tag) }}" class="btn btn-sm btn-primary me-1" data-bs-toggle="tooltip" title="Edit Tag">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this tag?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" data-bs-toggle="tooltip" title="Delete Tag">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-3 text-muted">No tags found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Custom Styles -->
<style>
    /* Gradient button */
    .btn-gradient-primary {
        background: linear-gradient(135deg, #4e73df, #2e59d9);
        color: white;
        font-weight: 500;
        transition: all 0.3s;
    }

    .btn-gradient-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(78, 115, 223, 0.4);
        background: linear-gradient(135deg, #2e59d9, #1e4fd4);
        color: white;
    }

    /* Table hover animation */
    .table-hover tbody tr:hover {
        background-color: rgba(78, 115, 223, 0.1);
        transition: background-color 0.3s;
    }

    /* Card styling */
    .card {
        border-radius: 12px;
    }

    /* Table headers */
    .table thead th {
        border: none;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    /* Table cells */
    .table td {
        vertical-align: middle;
    }

    /* Tooltip icons */
    [data-bs-toggle="tooltip"] {
        position: relative;
    }

    /* Text-muted for description */
    .text-muted {
        font-style: italic;
    }
</style>

<!-- Enable Bootstrap tooltips -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });
</script>
@endsection
