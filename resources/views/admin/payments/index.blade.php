@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6 bg-white shadow rounded-lg">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Payments</h1>
        <a href="{{ route('admin.payments.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Add Payment
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-2 border-b">ID</th>
                <th class="px-4 py-2 border-b">User</th>
                <th class="px-4 py-2 border-b">Product</th>
                <th class="px-4 py-2 border-b">Amount</th>
                <th class="px-4 py-2 border-b">Status</th>
                <th class="px-4 py-2 border-b">Transaction</th>
                <th class="px-4 py-2 border-b">Shipment</th>
                <th class="px-4 py-2 border-b">Payment Image</th>
                <th class="px-4 py-2 border-b">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 border-b">{{ $payment->id }}</td>
                <td class="px-4 py-2 border-b">{{ $payment->user->name ?? 'N/A' }}</td>
                <td class="px-4 py-2 border-b">
                    {{ $payment->product->name ?? 'N/A' }}
                </td>
                <td class="px-4 py-2 border-b">{{ $payment->formatted_amount }}</td>
                <td class="px-4 py-2 border-b">{{ $payment->formatted_status }}</td>
                <td class="px-4 py-2 border-b">{{ $payment->transaction_id ?? 'N/A' }}</td>
                <td class="px-4 py-2 border-b">{{ $payment->shipment_address ?? 'N/A' }}</td>
                <td class="px-4 py-2 border-b">
                    @if($payment->payment_image)
                        <img src="{{ asset('storage/' . $payment->payment_image) }}" alt="Payment Image" class="w-16 h-16 object-cover rounded">
                    @else
                        N/A
                    @endif
                </td>
                <td class="px-4 py-2 border-b space-x-2">
                    <a href="{{ route('admin.payments.show', $payment) }}" class="text-blue-500 hover:underline">View</a>
                    <a href="{{ route('admin.payments.edit', $payment) }}" class="text-green-500 hover:underline">Edit</a>
                    <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-500 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="px-4 py-2 text-center text-gray-500">No payments found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $payments->links() }}
    </div>
</div>
@endsection
