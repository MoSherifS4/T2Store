@props(['product', 'color' => null, 'view' => 'front', 'badges' => true, 'paint' => true])
{{-- Product illustration in its 4:4.85 frame. $color is a Color model (defaults to the product's own). --}}
@php
    $color = $color ?? $product->color;
@endphp
{{-- paint=false: colours are inherited from a parent (used where the colour can change). --}}
<div {{ $attributes->merge(['class' => 'product-art']) }} @if ($paint) style="{{ \App\Support\GarmentPalette::style($color->code, $color->hex) }}" @endif>
    <x-garment :category="$product->category->code" :view="$view" />
    @if ($badges)
        <span class="demo-badge">{{ __('t2.demo') }}</span>
        <span class="avail-label">{{ $product->isPreorder() ? __('t2.collection.badge_preorder') : __('t2.collection.badge_ready') }}</span>
    @endif
</div>
