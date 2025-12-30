<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class RestockHistoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Change to admin check if needed
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'price'   => 'required|numeric|min:0',
            'amount'  => 'required|integer|min:1',
        ];
    }
}
