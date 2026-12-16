<?php

namespace App\Http\Requests\Api;

use App\Support\ProductFilters;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', Rule::exists('categories', 'code')],
            'size' => ['nullable', Rule::in(['all', 'S', 'M', 'L', 'XL'])],
            'color' => ['nullable', 'string', function (string $attr, mixed $value, \Closure $fail) {
                if ($value !== 'all' && ! \App\Models\Color::where('code', $value)->exists()) {
                    $fail(__('validation.exists', ['attribute' => $attr]));
                }
            }],
            'price' => ['nullable', Rule::in(['all', ProductFilters::PRICE_UNDER, ProductFilters::PRICE_OVER])],
            'availability' => ['nullable', Rule::in(['all', 'ready', 'preorder'])],
            'sort' => ['nullable', Rule::in(ProductFilters::SORTS)],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:'.config('t2.products_max_per_page')],
            'page' => ['nullable', 'integer', 'min:1'],
            'lang' => ['nullable', Rule::in(array_keys(config('t2.locales')))],
        ];
    }

    public function filters(): ProductFilters
    {
        return ProductFilters::fromArray($this->validated());
    }

    public function perPage(): ?int
    {
        return $this->filled('per_page') ? (int) $this->validated('per_page') : null;
    }
}
