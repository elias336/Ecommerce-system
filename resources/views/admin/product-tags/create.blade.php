@extends('layouts.admin')

@section('content')

{{-- 🔥 Custom CSS --}}
<style>
    .assign-container {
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
        margin-top: 15px;
        margin-bottom: 6px;
        display: block;
    }
    select {
        width: 100%;
        height: 45px;
        border-radius: 8px;
        border: 1px solid #ced4da;
        padding: 8px;
        font-size: 15px;
    }
    button {
        margin-top: 20px;
        width: 100%;
        padding: 12px;
        font-size: 16px;
        font-weight: 600;
        background: #0d6efd;
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.2s ease;
    }
    button:hover {
        background: #0b5ed7;
    }
</style>

<div class="assign-container">
    <h1>Assign Tag to Product</h1>

    <form action="{{ route('admin.product-tags.store') }}" method="POST">
        @csrf

        <label>Product</label>
        <select name="product_id" required>
            @foreach($products as $p)
                <option value="{{ $p->id }}">{{ $p->id }} — {{ $p->name }}</option>
            @endforeach
        </select>

        <label>Tag</label>
        <select name="tag_id" required>
            @foreach($tags as $t)
                <option value="{{ $t->id }}">{{ $t->id }} — {{ $t->name }}</option>
            @endforeach
        </select>

        <label>Product Type</label>
        <select name="product_type" required>
            <option value="onetime">onetime</option>
            <option value="restock">restock</option>
        </select>

        <button>Assign</button>
    </form>
</div>

@endsection
