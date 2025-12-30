@extends('admin.layouts.app')

@section('content')

{{-- 🔥 Custom CSS --}}
<style>
    .remove-container {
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
        color: #d9534f;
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
    .btn-danger {
        width: 100%;
        padding: 12px;
        font-size: 16px;
        border-radius: 8px;
    }
    small.text-danger {
        font-size: 13px;
    }
</style>

<div class="remove-container">
    <h1>Remove Tag by Attributes</h1>

    <form action="{{ route('admin.product-tags.removeByAttributes') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Product</label>
            <select name="product_id" class="form-control">
                <option value="">-- Select Product --</option>
                @foreach($products as $product)
                <option value="{{ $product->id }}">{{ $product->name }}</option>
                @endforeach
            </select>
            @error('product_id') 
                <small class="text-danger">{{ $message }}</small> 
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tag</label>
            <select name="tag_id" class="form-control">
                <option value="">-- Select Tag --</option>
                @foreach($tags as $tag)
                <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                @endforeach
            </select>
            @error('tag_id') 
                <small class="text-danger">{{ $message }}</small> 
            @enderror
        </div>

        <button class="btn btn-danger">Remove Tag</button>
    </form>
</div>

@endsection
