<?php

namespace App\Http\Requests\Admin\Order;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Adjust if you have admin policies
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'order_number' => 'required|unique:orders,order_number',
            'total_amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,processing,completed,cancelled',
        ];
    }
}
