@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6 max-w-md">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Restock Record Details</h1>

    <div class="bg-white shadow-md rounded-lg p-6 space-y-4">
        <div class="flex justify-between">
            <span class="font-medium text-gray-600">ID:</span>
            <span class="text-gray-800">{{ $restockHistory->id }}</span>
        </div>

        <div class="flex justify-between">
            <span class="font-medium text-gray-600">User:</span>
            <span class="text-gray-800">{{ $restockHistory->user->name }}</span>
        </div>

        <div class="flex justify-between">
            <span class="font-medium text-gray-600">Price:</span>
            <span class="text-gray-800">${{ number_format($restockHistory->price, 2) }}</span>
        </div>

        <div class="flex justify-between">
            <span class="font-medium text-gray-600">Amount:</span>
            <span class="text-gray-800">{{ $restockHistory->amount }}</span>
        </div>

        <div class="mt-6">
            <a href="{{ route('admin.restock-histories.index') }}" 
               class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400 transition">
                Back
            </a>
        </div>
    </div>
</div>
@endsection
