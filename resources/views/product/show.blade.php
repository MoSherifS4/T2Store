@extends('layouts.app')

@section('title', __('t2.product.title', ['name' => $product->name_en]))
@section('description', __('t2.product.description', ['name' => $product->localizedName()]))

@php
    $palettes = $colors->mapWithKeys(fn ($c) => [$c->code => [
        'name' => $c->localizedName(),
        'style' => \App\Support\GarmentPalette::style($c->code, $c->hex),
    ]]);
    $productConfig = [
        'productId' => $product->slug,
        'name' => $product->localizedName(),
        'color' => $product->color->code,
        'colors' => $palettes,
        'endpoint' => route('bag.items.store'),
        'copy' => [
            'header' => 'T2 — DEMO / تجريبي',
            'size' => __('t2.product.copy_size'),
            'color' => __('t2.product.copy_color'),
            'notSelected' => __('t2.product.not_selected'),
        ],
        'colorLabel' => __('t2.product.color_label', ['color' => '__C__']),
    ];
@endphp

@section('content')
<div class="shell pt-8 tab:pt-10" x-data="productDetail(@js($productConfig))">
    <x-breadcrumb :current="$product->localizedName()" />

    <div class="mt-8 grid grid-cols-1 tab:grid-cols-2 gap-8 desk:gap-16 items-start">

        {{-- Gallery --}}
        <div class="tab:sticky tab:top-6">
            <div style="{{ \App\Support\GarmentPalette::style($product->color->code, $product->color->hex) }}" :style="palette">
                <div x-show="view === 'front'">
                    <x-product-art :product="$product" view="front" :paint="false" />
                </div>
                <div x-show="view === 'back'" x-cloak>
                    <x-product-art :product="$product" view="back" :paint="false" />
                </div>
            </div>

            <div class="mt-3 flex gap-3" style="{{ \App\Support\GarmentPalette::style($product->color->code, $product->color->hex) }}" :style="palette">
                @foreach (['front' => __('t2.product.front'), 'back' => __('t2.product.back_view')] as $v => $label)
                    <button type="button" class="w-[84px] rounded-sm transition-shadow outline-offset-2"
                            :class="view === @js($v) ? 'ring-1 ring-foreground' : 'opacity-75 hover:opacity-100'"
                            @click="view = @js($v)"
                            :aria-pressed="(view === @js($v)).toString()" aria-pressed="{{ $v === 'front' ? 'true' : 'false' }}"
                            aria-label="{{ $label }}">
                        <x-product-art :product="$product" :view="$v" :badges="false" :paint="false" />
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Details --}}
        <div>
            <p class="eyebrow">{{ __('t2.product.eyebrow') }}</p>
            <h1 class="mt-3">{{ $product->localizedName() }}</h1>
            <p class="mt-4 text-[22px] font-medium"><x-price :amount="$product->price" /></p>
            <p class="muted text-[12px] mt-1">{{ __('t2.product.price_note') }}</p>

            <p class="demo-box mt-6">{{ __('t2.product.demo_box') }}</p>

            {{-- Color --}}
            <fieldset class="mt-7">
                <legend class="text-[13px] font-medium" x-text="colorLabel">
                    {{ __('t2.product.color_label', ['color' => $product->color->localizedName()]) }}
                </legend>
                <div class="mt-3 flex gap-2.5">
                    @foreach ($colors as $color)
                        <button type="button" class="color-dot" style="--swatch: {{ $color->hex }}"
                                @click="selectColor(@js($color->code))"
                                :aria-pressed="(color === @js($color->code)).toString()"
                                aria-pressed="{{ $color->code === $product->color->code ? 'true' : 'false' }}"
                                aria-label="{{ $color->localizedName() }}" title="{{ $color->localizedName() }}">
                            <span></span>
                        </button>
                    @endforeach
                </div>
            </fieldset>

            {{-- Size --}}
            <fieldset class="mt-7">
                <legend class="text-[13px] font-medium">{{ __('t2.product.size_label') }}</legend>
                <div class="mt-3 flex flex-wrap gap-2.5">
                    @foreach ($sizes as $size)
                        <button type="button" class="chip" dir="ltr"
                                @click="toggleSize(@js($size))"
                                :aria-pressed="(size === @js($size)).toString()" aria-pressed="false">
                            {{ $size }}
                        </button>
                    @endforeach
                </div>
                <p x-show="sizeError" x-cloak role="alert" class="alert-error mt-3">{{ __('t2.product.size_required') }}</p>
            </fieldset>

            {{-- Actions --}}
            <div class="mt-8 grid gap-3">
                <button type="button" class="btn btn-primary btn-block" @click="add()" :disabled="adding" :aria-busy="adding.toString()">
                    <x-icon name="shopping-bag" class="size-4" x-show="!added" />
                    <x-icon name="check" class="size-4" x-show="added" x-cloak />
                    <span x-show="!added">{{ __('t2.product.add') }}</span>
                    <span x-show="added" x-cloak>{{ __('t2.product.added') }}</span>
                </button>
                <p x-show="addError" x-cloak role="alert" class="alert-error">{{ __('t2.product.add_error') }}</p>
                <a href="{{ route('cart.show') }}" x-show="added" x-cloak
                   x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                   class="btn-link justify-self-center text-[13px]">{{ __('t2.product.view_bag') }}</a>

                <button type="button" class="btn btn-outline btn-block" @click="copy()">
                    <x-icon name="copy" class="size-4" x-show="!copied" />
                    <x-icon name="check" class="size-4" x-show="copied" x-cloak />
                    <span x-show="!copied">{{ __('t2.product.copy') }}</span>
                    <span x-show="copied" x-cloak>{{ __('t2.product.copied') }}</span>
                </button>
                <p x-show="copyError" x-cloak role="alert" class="alert-error">{{ __('t2.product.copy_error') }}</p>

                <a href="{{ config('t2.instagram.url') }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-block">
                    <x-icon name="instagram" class="size-4" />
                    {{ __('t2.product.instagram') }}
                </a>
                <p class="muted text-[12px] leading-relaxed">{{ __('t2.product.instagram_note') }}</p>
            </div>

            {{-- Info --}}
            <div class="mt-10 divide-y divide-border border-y border-border">
                @foreach (['desc', 'sizing', 'delivery'] as $section)
                    <section class="py-5">
                        <h3>{{ __("t2.product.{$section}_title") }}</h3>
                        <p class="muted mt-1.5 text-[13px]">{{ __("t2.product.{$section}_text") }}</p>
                    </section>
                @endforeach
                <section class="py-5">
                    <h3>{{ __('t2.product.reviews_title') }}</h3>
                    <p class="muted mt-1.5 text-[13px]">{{ __('t2.product.reviews_text') }}</p>
                    <button type="button" class="btn btn-outline mt-4 whitespace-normal text-center" disabled>{{ __('t2.product.reviews_button') }}</button>
                </section>
            </div>
        </div>
    </div>
</div>
@endsection
