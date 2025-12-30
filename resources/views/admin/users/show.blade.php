@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Shipment Details #{{ $shipment->id }}</h1>
        <div class="flex space-x-3">
            <a href="{{ route('admin.shipments.edit', $shipment) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition duration-300">
                Edit
            </a>
            <a href="{{ route('admin.shipments.index') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition duration-300">
                Back to List
            </a>
        </div>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Basic Information -->
                <div>
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Basic Information</h2>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Shipment ID</dt>
                            <dd class="mt-1 text-sm text-gray-900">#{{ $shipment->id }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $shipment->getStatusBadgeClass() }}">
                                    {{ ucfirst($shipment->status) }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Created At</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $shipment->created_at->format('F d, Y H:i:s') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $shipment->updated_at->format('F d, Y H:i:s') }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- User & Payment Information -->
                <div>
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Related Information</h2>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">User</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                {{ $shipment->user->name }}<br>
                                <span class="text-gray-500">{{ $shipment->user->email }}</span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Payment</dt>
                            <dd class="mt-1 text-sm text-gray-900">
                                @if($shipment->payment)
                                    Payment #{{ $shipment->payment->id }}<br>
                                    <span class="text-gray-500">${{ number_format($shipment->payment->amount, 2) }}</span>
                                @else
                                    <span class="text-gray-400">No payment associated</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>

                <!-- Delivery Address -->
                <div class="md:col-span-2">
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Delivery Address</h2>
                    <div class="bg-gray-50 p-4 rounded-md">
                        <p class="text-sm text-gray-900 whitespace-pre-wrap">{{ $shipment->delivery_address }}</p>
                    </div>
                </div>

                <!-- Cancel Reason (if cancelled) -->
                @if($shipment->status === 'cancelled' && $shipment->cancel_reason)
                    <div class="md:col-span-2">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Cancel Reason</h2>
                        <div class="bg-red-50 p-4 rounded-md border border-red-200">
                            <p class="text-sm text-red-900">{{ $shipment->cancel_reason }}</p>
                        </div>
                    </div>
                @endif

                <!-- Cancel Shipment Form (if cancellable) -->
                @if($shipment->isCancellable())
                    <div class="md:col-span-2 mt-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Cancel Shipment</h2>
                        <form action="{{ route('admin.shipments.cancel', $shipment) }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label for="cancel_reason" class="block text-sm font-medium text-gray-700">Cancel Reason</label>
                                <textarea name="cancel_reason" id="cancel_reason" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm" required></textarea>
                                @error('cancel_reason')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition duration-300" onclick="return confirm('Are you sure you want to cancel this shipment?')">
                                Cancel Shipment
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection