@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6 max-w-lg">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Add Restock Record</h1>

    <form action="{{ route('admin.restock-histories.store') }}" method="POST" class="bg-white shadow-md rounded-lg p-6 space-y-4">
        @csrf

        <div>
            <label for="user_id" class="block text-sm font-medium text-gray-700 mb-1">User ID</label>
            <input type="number" name="user_id" id="user_id" required
                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div>
            <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price</label>
            <input type="number" step="0.01" name="price" id="price" required
                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div>
            <label for="amount" class="block text-sm font-medium text-gray-700 mb-1">Amount</label>
            <input type="number" name="amount" id="amount" required
                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                Save
            </button>
        </div>
    </form>
</div>
@endsection
