@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6 max-w-lg">
    <h1 class="text-2xl font-bold mb-4">Payment Details</h1>

    <div class="bg-white shadow-md rounded-lg p-6 space-y-2">
        <p><strong>ID:</strong> {{ $payment->id }}</p>
        <p><strong>Product:</strong> {{ $payment->product->name ?? 'N/A' }}</p>
        <p><strong>Stock:</strong> {{ $payment->stock->name ?? 'N/A' }}</p>
        <p><strong>Price:</strong> ${{ $payment->price }}</p>
        <p><strong>Amount:</strong> ${{ $payment->amount }}</p>
        <p><strong>User:</strong> {{ $payment->user->name ?? 'N/A' }}</p>
        <p><strong>Created At:</strong> {{ $payment->created_at->format('Y-m-d H:i') }}</p>
        <p><strong>Updated At:</strong> {{ $payment->updated_at->format('Y-m-d H:i') }}</p>
    </div>

    <a href="{{ route('admin.payments.index') }}" class="mt-4 inline-block bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
        Back to Payments
    </a>
</div>
@endsection
