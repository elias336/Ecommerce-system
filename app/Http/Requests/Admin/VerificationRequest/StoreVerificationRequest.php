<?php

namespace App\Http\Requests\Admin\VerificationRequest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVerificationRequest extends FormRequest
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
        return [
            'user_id' => [
                'required',
                'exists:users,id',
                Rule::unique('verification_requests')->whereNull('deleted_at')
            ],
            'national_id' => [
                'required',
                'string',
                'max:20',
                'unique:verification_requests,national_id'
            ],
            'national_id_image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif',
                'max:2048' // 2MB
            ],
            'status' => [
                'required',
                'in:pending,approved,rejected'
            ],
            'rejection_reason' => [
                'nullable',
                'required_if:status,rejected',
                'string',
                'max:500'
            ]
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'user_id.unique' => 'This user already has a verification request.',
            'national_id.unique' => 'This national ID has already been used for verification.',
            'rejection_reason.required_if' => 'Rejection reason is required when status is rejected.',
            'national_id_image.max' => 'The ID image must not exceed 2MB.',
            'national_id_image.mimes' => 'The ID image must be a JPEG, PNG, JPG, or GIF file.'
        ];
    }
}