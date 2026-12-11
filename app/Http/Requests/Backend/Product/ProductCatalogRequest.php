<?php

namespace App\Http\Requests\Backend\Product;

use Illuminate\Foundation\Http\FormRequest;

class ProductCatalogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'            => ['required', 'min:2', 'max:255'],
            'catalog_type_id' => ['required', 'exists:catalog_types,id'],
            'category_ids'    => ['required', 'array', 'min:1'],
            'category_ids.*'  => ['required', 'integer', 'distinct', 'exists:categories,id'],
            'status'          => ['required', 'in:active,inactive']
        ];
    }
}
