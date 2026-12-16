<?php

namespace App\Http\Requests\Api;

use App\Support\Cart\CartLine;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CalculateCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'lines' => ['present', 'array', 'max:100'],
            'lines.*.product_id' => ['required', 'string', Rule::exists('products', 'slug')],
            'lines.*.size' => ['nullable', Rule::in(['S', 'M', 'L', 'XL'])],
            'lines.*.color' => ['nullable', 'string', Rule::exists('colors', 'code')],
            'lines.*.quantity' => ['required', 'integer', 'min:1', 'max:99'],
            // An unknown governorate is not an error: it simply ships for 0 (not chosen).
            'governorate' => ['nullable', 'string', 'max:40'],
            'discount_code' => ['nullable', 'string', 'max:32'],
        ];
    }

    /** @return list<CartLine> */
    public function lines(): array
    {
        return array_map(fn (array $row) => new CartLine(
            $row['product_id'],
            $row['size'] ?? 'M',
            $row['color'] ?? '',
            (int) $row['quantity'],
        ), $this->validated('lines', []));
    }
}
