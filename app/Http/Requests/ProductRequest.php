<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:100',
            ],
            'price' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0.01',
                'max:99999999.99',
            ],
            'stock_quantity' => [
                'required',
                'integer',
                'min:0',
                'max:4294967295',
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:max_width=4096,max_height=4096',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter the chocolate name.',
            'price.min' => 'The price must be at least ₱0.01.',
            'price.decimal' => 'Use no more than two decimal places.',
            'stock_quantity.integer' => 'Stock must be a whole number.',
            'stock_quantity.min' => 'Stock cannot be negative.',
            'image.mimes' => 'Choose a JPEG, PNG, or WebP image.',
            'image.max' => 'The image must not exceed 2 MB.',
            'image.dimensions' => 'The image must not exceed 4096 pixels per side.',
        ];
    }
}