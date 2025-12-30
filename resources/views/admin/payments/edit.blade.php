@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6 max-w-lg bg-white shadow rounded-lg">
    <h1 class="text-2xl font-bold mb-6">Edit Payment #{{ $payment->id }}</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.payments.update', $payment) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        {{-- Product --}}
        <div>
            <label class="block mb-1 font-medium">Product</label>
            <select name="product_id" class="w-full border px-3 py-2 rounded">
                <option value="">Select Product</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ $payment->product_id == $product->id ? 'selected' : '' }}>
                        {{ $product->name }}
                    </option>
                @endforeach
            </select>
            @error('product_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- Stock --}}
        {{-- <div>
            <label class="block mb-1 font-medium">Stock</label>
            <select name="stock_id" class="w-full border px-3 py-2 rounded">
                <option value="">Select Stock</option>
                @foreach($stocks as $stock)
                    <option value="{{ $stock->id }}" {{ $payment->stock_id == $stock->id ? 'selected' : '' }}>
                        {{ $stock->name }}
                    </option>
                @endforeach
            </select>
            @error('stock_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div> --}}

        {{-- Price --}}
        <div>
            <label class="block mb-1 font-medium">Price</label>
            <input type="text" name="price" value="{{ $payment->price }}" class="w-full border px-3 py-2 rounded">
            @error('price') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- Amount --}}
        <div>
            <label class="block mb-1 font-medium">Amount</label>
            <input type="number" name="amount" value="{{ $payment->amount }}" class="w-full border px-3 py-2 rounded">
            @error('amount') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- User --}}
        <div>
            <label class="block mb-1 font-medium">User ID</label>
            <input type="number" name="user_id" value="{{ $payment->user_id }}" class="w-full border px-3 py-2 rounded">
            @error('user_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Update Payment</button>
    </form>
</div>
@endsection
