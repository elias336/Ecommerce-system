@extends('layouts.admin')

@section('content')
<style>
    /* Page styling */
    .page-header {
        text-align: center;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 2px solid #eee;
    }

    .page-title {
        font-size: 28px;
        font-weight: 600;
        color: #333;
        margin: 0;
    }

    /* Category details card */
    .category-card {
        max-width: 600px;
        margin: 0 auto;
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .card-header {
        background-color: #3490dc;
        color: white;
        padding: 20px;
        text-align: center;
    }

    .card-body {
        padding: 30px;
    }

    .detail-group {
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
    }

    .detail-group:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
    }

    .detail-label {
        font-weight: 600;
        color: #495057;
        margin-bottom: 8px;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-value {
        color: #333;
        font-size: 16px;
        line-height: 1.5;
    }

    .description-box {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        border-left: 4px solid #3490dc;
    }

    /* Action buttons */
    .action-buttons {
        display: flex;
        gap: 10px;
        margin-top: 30px;
        justify-content: center;
    }

    .btn {
        padding: 10px 20px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
    }

    .btn-back {
        background-color: #6c757d;
        color: white;
    }

    .btn-back:hover {
        background-color: #5a6268;
        color: white;
    }

    .btn-edit {
        background-color: #3490dc;
        color: white;
    }

    .btn-edit:hover {
        background-color: #2779bd;
        color: white;
    }

    /* Meta info */
    .meta-info {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #eee;
        color: #6c757d;
        font-size: 14px;
    }

    .meta-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 5px;
    }
</style>

<div class="container-fluid">
    <div class="page-header">
        <h1 class="page-title">Category Details</h1>
    </div>

    <div class="category-card">
        <div class="card-header">
            <h3 class="mb-0">{{ $category->name }}</h3>
        </div>
        
        <div class="card-body">
            <div class="detail-group">
                <div class="detail-label">Category Name</div>
                <div class="detail-value">{{ $category->name }}</div>
            </div>
            
            <div class="detail-group">
                <div class="detail-label">Description</div>
                <div class="detail-value description-box">
                    {{ $category->description ?: 'No description provided' }}
                </div>
            </div>
            
            @if($category->slug)
            <div class="detail-group">
                <div class="detail-label">URL Slug</div>
                <div class="detail-value">
                    <code>{{ $category->slug }}</code>
                </div>
            </div>
            @endif
            
            <div class="meta-info">
                <div class="meta-item">
                    <span>Created:</span>
                    <span>{{ $category->created_at->format('F d, Y h:i A') }}</span>
                </div>
                <div class="meta-item">
                    <span>Last Updated:</span>
                    <span>{{ $category->updated_at->format('F d, Y h:i A') }}</span>
                </div>
            </div>
            
            <div class="action-buttons">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-back">
                    <i class="fas fa-arrow-left"></i> Back to Categories
                </a>
                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-edit">
                    <i class="fas fa-edit"></i> Edit Category
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection