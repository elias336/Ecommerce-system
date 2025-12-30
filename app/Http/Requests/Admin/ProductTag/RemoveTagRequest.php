<?php

namespace App\Http\Requests\Admin\ProductTag;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RemoveTagRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        // allow removing by attributes: product_id, tag_id, product_type (any combination)
        return [
            'product_id'   => ['sometimes', 'nullable', 'integer', 'exists:products,id'],
            'tag_id'       => ['sometimes', 'nullable', 'integer', 'exists:tags,id'],
            'product_type' => ['sometimes', 'nullable', Rule::in(['onetime', 'restock'])],
        ];
    }
}
