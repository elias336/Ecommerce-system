<?php

namespace App\Http\Requests\Admin\ProductTag;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignTagRequest extends FormRequest
{
    public function authorize()
    {
        // adjust as needed (e.g. Auth::user()->can('manage product tags'))
        return true;
    }

    public function rules()
    {
        return [
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'tag_id'     => ['required', 'integer', 'exists:tags,id'],
            'product_type' => ['required', Rule::in(['onetime', 'restock'])],
        ];
    }
}
