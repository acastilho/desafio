<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sku'         => 'required|string|unique:products,sku',
            'name'        => 'required|string|min:3',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|gt:0',
            'category'    => 'required|string',
            'status'      => 'nullable|in:active,inactive',
        ];
    }

    public function messages(): array
    {
        return [
            'sku.unique' => 'O SKU informado já está em uso.',
            'price.gt'   => 'O preço deve ser maior que zero.',
        ];
    }
}
