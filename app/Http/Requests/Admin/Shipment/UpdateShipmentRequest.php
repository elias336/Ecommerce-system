<?php

namespace App\Http\Requests\Admin\Shipment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $shipmentId = $this->route('shipment');

        return [
            'user_id' => 'required|exists:users,id',
            'payment_id' => 'nullable|exists:payments,id',
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'shipment_address' => 'required|string',
            'payment_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => [
                'required',
                Rule::in(['pending', 'processing', 'shipped', 'delivered', 'cancelled'])
            ],
            'cancellation_reason' => 'nullable|string|required_if:status,cancelled',
            'order_number' => [
                'required',
                Rule::unique('shipments', 'order_number')->ignore($shipmentId),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'User is required.',
            'user_id.exists' => 'Selected user does not exist.',
            'payment_id.exists' => 'Selected payment does not exist.',
            'name.required' => 'Name is required.',
            'amount.required' => 'Amount is required.',
            'amount.numeric' => 'Amount must be a number.',
            'amount.min' => 'Amount must be at least 0.',
            'shipment_address.required' => 'Shipment address is required.',
            'payment_image.image' => 'Payment image must be an image file.',
            'payment_image.mimes' => 'Payment image must be a jpeg, png, jpg, or gif file.',
            'payment_image.max' => 'Payment image must not exceed 2MB.',
            'status.required' => 'Status is required.',
            'status.in' => 'Invalid status selected.',
            'cancellation_reason.required_if' => 'Cancellation reason is required when status is cancelled.',
            'order_number.required' => 'Order number is required.',
            'order_number.unique' => 'This order number already exists.',
        ];
    }
}