<?php

namespace App\Http\Resources;

use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Product */
class ProductResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->slug,
            'name' => $this->localizedName(),
            'name_ar' => $this->name_ar,
            'name_en' => $this->name_en,
            'category' => $this->category->code,
            'color' => $this->color->code,
            'price' => $this->price,
            'price_formatted' => Money::format($this->price),
            'currency' => config('t2.currency'),
            'availability' => $this->availability,
            'sizes' => $this->sizes,
            'is_demo' => true,
            'url' => route('product.show', $this->slug),
        ];
    }
}
