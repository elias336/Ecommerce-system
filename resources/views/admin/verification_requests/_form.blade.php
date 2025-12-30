<div class="space-y-6">
    @if(isset($verificationRequest))
        <!-- User Information (Display only) -->
        <div class="bg-gray-50 p-4 rounded-md">
            <h3 class="text-lg font-medium text-gray-900 mb-2">User Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">User</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $verificationRequest->user->name ?? 'N/A' }}</p>
                    <p class="text-sm text-gray-500">{{ $verificationRequest->user->email ?? 'N/A' }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Request Date</label>
                    <p class="mt-1 text-sm text-gray-900">{{ $verificationRequest->created_at->format('M d, Y H:i') }}</p>
                </div>
            </div>
        </div>
    @else
        <!-- User Selection (Create only) -->
        <div>
            <label for="user_id" class="block text-sm font-medium text-gray-700">Select User *</label>
            <select name="user_id" id="user_id" required
                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md @error('user_id') border-red-500 @enderror">
                <option value="">Select a user</option>
                @foreach(App\Models\User::doesntHave('verificationRequest')->get() as $user)
                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
            @error('user_id')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    @endif

    <!-- National ID -->
    <div>
        <label for="national_id" class="block text-sm font-medium text-gray-700">National ID *</label>
        <input type="text" name="national_id" id="national_id" 
            value="{{ old('national_id', $verificationRequest->national_id ?? '') }}"
            required
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('national_id') border-red-500 @enderror"
            placeholder="Enter national ID number">
        @error('national_id')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- National ID Image -->
    <div>
        <label for="national_id_image" class="block text-sm font-medium text-gray-700">
            National ID Image
            @if(isset($verificationRequest) && $verificationRequest->national_id_image)
                <span class="text-gray-500 text-sm">(Current image will be replaced if you upload a new one)</span>
            @endif
        </label>
        
        @if(isset($verificationRequest) && $verificationRequest->national_id_image)
            <div class="mt-2 mb-4">
                <img src="{{ Storage::url($verificationRequest->national_id_image) }}" 
                     alt="National ID Image"
                     class="h-32 w-auto rounded-md border shadow-sm">
                <div class="mt-2">
                    <a href="{{ Storage::url($verificationRequest->national_id_image) }}" 
                       target="_blank"
                       class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded text-blue-700 bg-blue-100 hover:bg-blue-200">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        View Full Image
                    </a>
                </div>
            </div>
        @endif
        
        <input type="file" name="national_id_image" id="national_id_image"
            accept="image/jpeg,image/png,image/jpg,image/gif"
            class="mt-2 block w-full text-sm text-gray-500 
                   file:mr-4 file:py-2 file:px-4 
                   file:rounded-md file:border-0 
                   file:text-sm file:font-medium 
                   file:bg-blue-50 file:text-blue-700 
                   hover:file:bg-blue-100
                   @error('national_id_image') border-red-500 @enderror">
        <p class="mt-1 text-xs text-gray-500">Accepted formats: JPEG, PNG, JPG, GIF (Max: 2MB)</p>
        @error('national_id_image')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Status -->
    <div>
        <label for="status" class="block text-sm font-medium text-gray-700">Status *</label>
        <select name="status" id="status"
            class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md @error('status') border-red-500 @enderror">
            <option value="pending" {{ old('status', $verificationRequest->status ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="approved" {{ old('status', $verificationRequest->status ?? '') == 'approved' ? 'selected' : '' }}>Approved</option>
            <option value="rejected" {{ old('status', $verificationRequest->status ?? '') == 'rejected' ? 'selected' : '' }}>Rejected</option>
        </select>
        @error('status')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Rejection Reason (Conditional) -->
    <div id="rejection_reason_container" class="hidden">
        <label for="rejection_reason" class="block text-sm font-medium text-gray-700">Rejection Reason *</label>
        <textarea name="rejection_reason" id="rejection_reason" rows="3"
            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm @error('rejection_reason') border-red-500 @enderror"
            placeholder="Please provide a reason for rejection...">{{ old('rejection_reason', $verificationRequest->rejection_reason ?? '') }}</textarea>
        @error('rejection_reason')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelect = document.getElementById('status');
        const rejectionContainer = document.getElementById('rejection_reason_container');
        const rejectionReasonInput = document.getElementById('rejection_reason');
        
        function toggleRejectionReason() {
            if (statusSelect.value === 'rejected') {
                rejectionContainer.classList.remove('hidden');
                if (rejectionReasonInput) {
                    rejectionReasonInput.required = true;
                }
            } else {
                rejectionContainer.classList.add('hidden');
                if (rejectionReasonInput) {
                    rejectionReasonInput.required = false;
                    // Clear the rejection reason if status is not rejected
                    if (rejectionReasonInput.value) {
                        rejectionReasonInput.value = '';
                    }
                }
            }
        }
        
        if (statusSelect && rejectionContainer) {
            statusSelect.addEventListener('change', toggleRejectionReason);
            toggleRejectionReason(); // Initial check
        }
        
        // Handle form submission validation
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                if (statusSelect.value === 'rejected' && (!rejectionReasonInput || !rejectionReasonInput.value.trim())) {
                    e.preventDefault();
                    alert('Please provide a rejection reason.');
                    if (rejectionReasonInput) {
                        rejectionReasonInput.focus();
                    }
                }
            });
        }
    });
</script>
@endpush 