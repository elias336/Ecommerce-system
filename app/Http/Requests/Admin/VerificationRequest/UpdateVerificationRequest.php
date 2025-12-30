<?php

namespace App\Http\Requests\Admin\VerificationRequest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVerificationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    // public function authorize(): bool
    // {
    //     return auth()->check() && auth()->user()->hasRole('admin');
    // }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $verificationRequestId = $this->route('verification_request') ? $this->route('verification_request')->id : null;

        return [
            'national_id' => [
                'sometimes',
                'required',
                'string',
                'max:20',
                Rule::unique('verification_requests')->ignore($verificationRequestId)
            ],
            'national_id_image' => [
                'nullable',
                'sometimes',
                'image',
                'mimes:jpeg,png,jpg,gif',
                'max:2048'
            ],
            'status' => [
                'sometimes',
                'required',
                'in:pending,approved,rejected'
            ],
            'rejection_reason' => [
                'nullable',
                'required_if:status,rejected',
                'string',
                'max:500'
            ],
            'reviewed_by' => [
                'nullable',
                'exists:users,id'
            ]
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('status') && in_array($this->status, ['approved', 'rejected'])) {
            $this->merge([
                // 'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);
        }

        if ($this->has('status') && $this->status !== 'rejected') {
            $this->merge([
                'rejection_reason' => null,
            ]);
        }
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'national_id.unique' => 'This national ID has already been used for another verification request.',
            'rejection_reason.required_if' => 'Rejection reason is required when status is rejected.',
            'national_id_image.max' => 'The ID image must not exceed 2MB.'
        ];
    }
}