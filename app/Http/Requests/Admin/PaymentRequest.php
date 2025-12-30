<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Adjust based on admin auth
    }

    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:products,id',
            'price'      => 'required|numeric|min:0',
            'amount'     => 'required|numeric|min:0',
            'user_id'    => 'required|exists:users,id',
        ];
    }
}
