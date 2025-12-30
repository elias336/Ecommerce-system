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

    /* Container styling */
    .edit-form-container {
        max-width: 500px;
        margin: 0 auto;
        background: #f9f9f9;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        padding: 30px;
    }

    .edit-form {
        width: 100%;
    }

    label {
        display: block;
        font-weight: bold;
        margin-top: 15px;
        margin-bottom: 5px;
        color: #555;
    }

    input[type="text"],
    textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 14px;
        box-sizing: border-box;
    }

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    button {
        margin-top: 20px;
        width: 100%;
        padding: 10px;
        background-color: #38a169;
        color: white;
        font-size: 16px;
        font-weight: bold;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background 0.3s;
    }

    button:hover {
        background-color: #2f855a;
    }

    /* Error messages */
    .error-messages {
        background-color: #ffe5e5;
        border: 1px solid #ffcccc;
        color: #cc0000;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 20px;
    }

    .error-messages ul {
        margin: 0;
        padding-left: 20px;
    }

    /* Back button */
    .back-btn {
        display: inline-block;
        margin-bottom: 20px;
        padding: 8px 16px;
        background-color: #6c757d;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-size: 14px;
        transition: background 0.3s;
    }

    .back-btn:hover {
        background-color: #5a6268;
        color: white;
    }
</style>

<div class="container-fluid">
    <div class="page-header">
        <h1 class="page-title">Edit Category</h1>
    </div>

    <div class="text-center mb-4">
        <a href="{{ route('admin.categories.index') }}" class="back-btn">
            <i class="fas fa-arrow-left"></i> Back to Categories
        </a>
    </div>

    <div class="edit-form-container">
        @if ($errors->any())
            <div class="error-messages">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="edit-form">
            @csrf
            @method('PUT')
            
            <label for="name">Name:</label>
            <input type="text" 
                   name="name" 
                   id="name" 
                   value="{{ old('name', $category->name) }}"
                   placeholder="Enter category name">

            <label for="description">Description:</label>
            <textarea name="description" 
                      id="description" 
                      placeholder="Enter category description">{{ old('description', $category->description) }}</textarea>

            <button type="submit">Update Category</button>
        </form>
    </div>
</div>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script>
    // Focus on name field when page loads
    document.addEventListener('DOMContentLoaded', function() {
        const nameField = document.getElementById('name');
        if (nameField) {
            nameField.focus();
            nameField.select();
        }
    });
</script>
@endsection