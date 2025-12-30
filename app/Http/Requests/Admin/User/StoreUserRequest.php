<?php

namespace App\Http\Requests\Admin\User;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize()
    {
        // adjust as needed (admin gate)
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|unique:users,phone',
            'profile_photo' => 'nullable|image|max:2048', // 2MB
            'is_verified' => 'sometimes|boolean',
            'verified_at' => 'nullable|date',
            'national_id' => 'nullable|string|unique:users,national_id',
        ];
    }
}
