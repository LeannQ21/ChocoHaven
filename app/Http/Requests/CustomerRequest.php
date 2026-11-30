<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $customer = $this->route('customer');

        return [
            'full_name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email:rfc',
                'max:100',
                Rule::unique('customers', 'email')->ignore($customer),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
        ];
    }
}