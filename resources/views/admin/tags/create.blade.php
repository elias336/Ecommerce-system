@extends('layouts.admin')

@section('title', 'Create Tag')

@section('content')
<div class="container-fluid px-4">

    {{-- Page Header --}}
    <div class="row justify-content-center mb-5">
        <div class="col-md-8 text-center">
            <h2 class="create-tag-header mb-2">You Can Create New Tag Here</h2>
            <p class="text-muted"></p>
        </div>
    </div>

    {{-- Back Button --}}
    <div class="row mb-4">
        <div class="col text-center">
            <a href="{{ route('admin.tags.index') }}" class="btn btn-outline-primary btn-lg shadow-sm">
                <i class="fas fa-arrow-left me-2"></i>Back to Tags
            </a>
        </div>
    </div>

    {{-- Display Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Card Form --}}
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg rounded-4 border-0 overflow-hidden">
                <div class="card-header text-center bg-gradient-primary text-white py-3">
                    <h4 class="mb-0">Create New Tag</h4>
                </div>
                <div class="card-body p-5">
                    <form action="{{ route('admin.tags.store') }}" method="POST">
                        @csrf

                        {{-- Tag Name --}}
                        <div class="mb-4">
                            <label for="name" class="form-label fw-bold">Tag Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror"
                                   id="name" name="name" placeholder="Enter tag name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Description --}}
                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">Description (optional)</label>
                            <textarea class="form-control form-control-lg @error('description') is-invalid @enderror"
                                      id="description" name="description" placeholder="Enter description">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex justify-content-center gap-3 mt-4">
                            <button type="reset" class="btn btn-outline-secondary btn-lg shadow-sm">
                                <i class="fas fa-redo me-1"></i>Reset
                            </button>
                            <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                <i class="fas fa-check me-1"></i>Create Tag
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Custom CSS --}}
<style>
    .create-tag-header {
        color: #0d6efd;
        font-weight: 800;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-size: 2rem;
        text-align: center;
        letter-spacing: 1px;
    }

    .bg-gradient-primary {
        background: linear-gradient(135deg, #0d6efd, #6610f2);
    }

    .form-control:focus, .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }

    button.btn-lg {
        transition: all 0.3s ease;
    }

    button.btn-lg:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .card {
        transition: all 0.4s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }
</style>
@endsection
