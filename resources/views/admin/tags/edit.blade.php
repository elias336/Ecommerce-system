@extends('layouts.admin')

@section('title', 'Edit Tag')
@section('page-title', 'Edit Tag')

@section('content')
<style>
    /* --- CARD STYLING --- */
    .edit-card {
        max-width: 600px;
        margin: 0 auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        overflow: hidden;
        transition: all 0.3s;
    }
    .edit-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    }
    .card-header {
        background: linear-gradient(90deg, #4e73df 0%, #2e59d9 100%);
        padding: 25px 30px;
    }
    .card-header h2 {
        color: white;
        font-size: 22px;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .card-body { padding: 35px; }

    /* --- FORM STYLING --- */
    .form-group { margin-bottom: 25px; }
    .form-label { display:block; font-weight:600; margin-bottom:8px; }
    .form-label span { color: #e74a3b; }
    .form-control {
        width: 100%;
        padding: 14px 16px;
        font-size: 15px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        transition: all 0.3s;
        color: #333;
    }
    .form-control:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 4px rgba(78,115,223,0.2);
        outline: none;
    }
    .form-control.is-invalid {
        border-color: #e74a3b;
        box-shadow: 0 0 0 4px rgba(231,74,59,0.2);
    }
    .error-message {
        color: #e74a3b;
        font-size: 13px;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* --- ACTION BUTTONS --- */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 15px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }
    .btn { padding:12px 25px; border-radius:8px; font-weight:600; display:inline-flex; align-items:center; gap:8px; text-decoration:none; border:none; cursor:pointer; transition: all 0.3s; }
    .btn-primary { background: linear-gradient(135deg, #4e73df 0%, #2e59d9 100%); color:white; }
    .btn-primary:hover { background: linear-gradient(135deg, #2e59d9 0%, #1e4fd4 100%); transform: translateY(-2px); }
    .btn-secondary { background:#f8f9fa; border:2px solid #dee2e6; color:#6c757d; }
    .btn-secondary:hover { background:#e9ecef; color:#495057; }

    /* --- BACK LINK --- */
    .back-link { display:inline-flex; align-items:center; gap:8px; color:#4e73df; margin-bottom:25px; font-weight:500; text-decoration:none; transition: all 0.3s; }
    .back-link:hover { color:#2e59d9; }

    /* --- ALERTS --- */
    .alert { max-width:600px; margin:0 auto 25px; padding:15px 20px; border-radius:8px; display:flex; align-items:center; gap:12px; font-size:14px; }
    .alert-success { background:#e8f7ee; border:1px solid #1cc88a; color:#1a8752; }
    .alert-danger { background:#fdecea; border:1px solid #e74a3b; color:#b52b1e; }

    @media (max-width:768px){
        .edit-card { margin:0 15px; }
        .card-body { padding:25px; }
        .form-actions { flex-direction:column; }
        .btn { width:100%; justify-content:center; }
    }
</style>

<div class="container-fluid py-4">

    <!-- Back Link -->
    <a href="{{ route('admin.tags.index') }}" class="back-link">
        <i class="fas fa-arrow-left"></i> Back to Tags
    </a>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <!-- Edit Card -->
    <div class="edit-card shadow-sm">
        <div class="card-header">
            <h2><i class="fas fa-edit"></i> Edit Tag</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.tags.update', $tag) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Name -->
                <div class="form-group">
                    <label for="name" class="form-label">Tag Name <span>*</span></label>
                    <input type="text" id="name" name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $tag->name) }}" required autofocus>
                    @error('name')
                        <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label for="description" class="form-label">Description (Optional)</label>
                    <textarea id="description" name="description" rows="4"
                        class="form-control @error('description') is-invalid @enderror">{{ old('description', $tag->description) }}</textarea>
                    @error('description')
                        <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <!-- Actions -->
                <div class="form-actions">
                    <a href="{{ route('admin.tags.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Tag</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

@endsection
