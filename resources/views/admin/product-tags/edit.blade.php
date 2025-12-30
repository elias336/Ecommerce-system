@extends('layouts.admin')

@section('title', 'Shipments')       

@section('content')

{{-- 🔥 Custom CSS --}}
<style>
    .edit-container {
        max-width: 600px;
        margin: 40px auto;
        background: #ffffff;
        padding: 25px 30px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    h1 {
        font-size: 26px;
        font-weight: 600;
        text-align: center;
        margin-bottom: 25px;
    }
    label {
        font-weight: 500;
        margin-bottom: 6px;
    }
    select.form-control {
        height: 45px;
        border-radius: 8px;
    }
    .btn-primary {
        width: 100%;
        padding: 12px;
        font-size: 16px;
        border-radius: 8px;
    }
</style>

<div class="edit-container">
    <h1>Edit Product Tag Assignment</h1>

    <form action="{{ route('admin.product-tags.update', $productTag->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Product</label>
            <select name="product_id" class="form-control">
                @foreach($products as $product)
                <option value="{{ $product->id }}" 
                    {{ $productTag->product_id == $product->id ? 'selected' : '' }}>
                    {{ $product->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Tag</label>
            <select name="tag_id" class="form-control">
                @foreach($tags as $tag)
                <option value="{{ $tag->id }}" 
                    {{ $productTag->tag_id == $tag->id ? 'selected' : '' }}>
                    {{ $tag->name }}
                </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
