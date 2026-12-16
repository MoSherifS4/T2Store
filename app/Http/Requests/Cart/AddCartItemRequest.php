<?php

namespace App\Http\Requests\Cart;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddCartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'product_id' => ['required', 'string', Rule::exists('products', 'slug')],
            'size' => ['required', Rule::in(['S', 'M', 'L', 'XL'])],
            'color' => ['required', 'string', Rule::exists('colors', 'code')],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'size.required' => __('t2.product.size_required'),
            'size.in' => __('t2.product.size_required'),
        ];
    }
}
