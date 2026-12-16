<?php

namespace App\Http\Requests\Cart;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCartPreferencesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'governorate' => ['sometimes', 'nullable', 'string', Rule::exists('governorates', 'code')],
            'payment' => ['sometimes', Rule::in(config('t2.payment.methods'))],
        ];
    }
}
