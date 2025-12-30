@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6 max-w-4xl bg-white shadow rounded-lg">
    <h1 class="text-2xl font-bold mb-6">Payments Management</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <!-- Button to trigger modal -->
    <div class="mb-6">
        <button type="button" class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg flex items-center" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 3a1 1 0 00-1 1v5H4a1 1 0 100 2h5v5a1 1 0 102 0v-5h5a1 1 0 100-2h-5V4a1 1 0 00-1-1z" clip-rule="evenodd" />
            </svg>
            Add New Payment
        </button>
    </div>

    <!-- Your existing payments list/table would go here -->
    <div class="bg-gray-50 p-4 rounded-lg">
        <p class="text-gray-600">Payments list would be displayed here...</p>
        <!-- You can add your payments table/list content here -->
    </div>
</div>

<!-- Bootstrap Modal -->
<div class="modal fade" id="addPaymentModal" tabindex="-1" aria-labelledby="addPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header bg-blue-500 text-white">
                <h5 class="modal-title text-lg font-semibold" id="addPaymentModalLabel">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 inline mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 3a1 1 0 00-1 1v5H4a1 1 0 100 2h5v5a1 1 0 102 0v-5h5a1 1 0 100-2h-5V4a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    Add New Payment
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <!-- Modal Body -->
            <div class="modal-body p-4">
                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form id="addPaymentForm" action="{{ route('admin.payments.store') }}" method="POST" class="space-y-4">
                    @csrf

                    {{-- Product --}}
                    <div>
                        <label class="block mb-1 font-medium text-gray-700">Product *</label>
                        <select name="product_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select Product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_id') 
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p> 
                        @enderror
                    </div>

                    {{-- Price --}}
                    <div>
                        <label class="block mb-1 font-medium text-gray-700">Price *</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500">$</span>
                            </div>
                            <input type="text" name="price" value="{{ old('price') }}" 
                                   class="w-full border border-gray-300 rounded-lg pl-8 pr-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="0.00">
                                   <input type="hidden" name="total" value="{{ old('total', 0) }}">


                        </div>
                        @error('price') 
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p> 
                        @enderror
                    </div>

                    {{-- Amount --}}
                    <div>
                        <label class="block mb-1 font-medium text-gray-700">Amount *</label>
                        <input type="number" name="amount" value="{{ old('amount') }}" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               min="1" placeholder="1">
                        @error('amount') 
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p> 
                        @enderror
                    </div>

                    {{-- User ID --}}
                    <div>
                        <label class="block mb-1 font-medium text-gray-700">User ID *</label>
                        <input type="number" name="user_id" value="{{ old('user_id') }}" 
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               min="1" placeholder="User ID">
                        @error('user_id') 
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p> 
                        @enderror
                    </div>
                </form>
            </div>
            
            <!-- Modal Footer -->
            <div class="modal-footer bg-gray-50 px-4 py-3">
                <button type="button" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50" data-bs-dismiss="modal">
                    Cancel
                </button>
                <button type="submit" form="addPaymentForm" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                    Add Payment
                </button>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Modal Handling -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const addPaymentForm = document.getElementById('addPaymentForm');
    const addPaymentModal = document.getElementById('addPaymentModal');
    
    // Show modal automatically if there are validation errors
    @if($errors->any())
        var paymentModal = new bootstrap.Modal(addPaymentModal);
        paymentModal.show();
    @endif
    
    // Clear form when modal is closed
    addPaymentModal.addEventListener('hidden.bs.modal', function() {
        addPaymentForm.reset();
        // Clear validation errors
        const errorMessages = addPaymentModal.querySelectorAll('.text-red-500');
        errorMessages.forEach(el => el.textContent = '');
    });
    
    // Format price input
    const priceInput = addPaymentForm.querySelector('input[name="price"]');
    if (priceInput) {
        priceInput.addEventListener('blur', function(e) {
            let value = e.target.value.replace(/[^0-9.]/g, '');
            if (value) {
                value = parseFloat(value).toFixed(2);
                e.target.value = value;
            }
        });
    }
    
    // Optional: Auto-focus first input when modal opens
    addPaymentModal.addEventListener('shown.bs.modal', function() {
        addPaymentForm.querySelector('select[name="product_id"]').focus();
    });
});
</script>

<!-- Include Bootstrap JS if not already in layout -->
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection

@endsection