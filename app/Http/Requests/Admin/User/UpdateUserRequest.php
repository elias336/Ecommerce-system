<?php

namespace App\Http\Requests\Admin\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $userId = $this->route('user') ? $this->route('user')->id : $this->route('id');

        return [
            'name' => 'required|string|max:255',
            'email' => ['required','email', Rule::unique('users','email')->ignore($userId)],
            'password' => 'nullable|string|min:8|confirmed',
            'phone' => ['nullable','string', Rule::unique('users','phone')->ignore($userId)],
            'profile_photo' => 'nullable|image|max:2048',
            'is_verified' => 'sometimes|boolean',
            'verified_at' => 'nullable|date',
            'national_id' => ['nullable','string', Rule::unique('users','national_id')->ignore($userId)],
        ];
    }
}
