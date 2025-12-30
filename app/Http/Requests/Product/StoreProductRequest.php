<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'product_type' => ['required', Rule::in(['ontime', 'restock'])]
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Product name is required',
            'category_id.required' => 'Please select a category',
            'price.required' => 'Price is required',
            'price.min' => 'Price must be at least 0',
            'stock.min' => 'Stock cannot be negative',
            'image.image' => 'The file must be an image',
            'image.max' => 'Image size should not exceed 2MB',
        ];
    }
}