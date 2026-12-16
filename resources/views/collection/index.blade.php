@extends('layouts.app')

@section('title', __('t2.collection.title'))
@section('description', __('t2.collection.description'))

@php
    $collectionConfig = [
        'endpoint' => route('api.products.index'),
        'perPage' => (int) config('t2.products_max_per_page'),
        'locale' => app()->getLocale() === 'ar' ? 'ar-EG' : 'en-EG',
        'countTemplate' => __('t2.collection.count', ['count' => '__N__']),
        'ids' => $products->pluck('slug')->values(),
    ];
@endphp

@section('content')
<div class="shell pt-10 tab:pt-14" x-data="collection(@js($collectionConfig))">

    {{-- Heading --}}
    <div class="flex items-end justify-between gap-6">
        <div>
            <p class="eyebrow">{{ __('t2.collection.eyebrow') }}</p>
            <h1 class="mt-3">{{ __('t2.collection.heading') }}</h1>
            <p class="muted mt-2 text-[14px]">{{ __('t2.collection.subtitle') }}</p>
        </div>
        <p class="hidden tab:flex items-center gap-2 muted text-[12px] pb-1">
            <x-icon name="leaf" class="size-4 text-olive" />
            <span>{{ __('t2.collection.aside') }}</span>
        </p>
    </div>

    {{-- Category tabs --}}
    <div class="mt-9 border-b border-border">
        <div class="tabs flex gap-7 overflow-x-auto -mb-px" role="group" aria-label="{{ __('t2.collection.categories_label') }}">
            @foreach ($categories as $category)
                <button type="button" class="tab"
                        @click="setCategory(@js($category->code))"
                        :aria-pressed="(filters.category === @js($category->code)).toString()"
                        aria-pressed="{{ $category->code === 'all' ? 'true' : 'false' }}">
                    {{ $category->localizedName() }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- Tools --}}
    <div class="mt-5 flex flex-wrap tab:flex-nowrap items-center gap-3">
        <label class="relative flex-1 min-w-full tab:min-w-0">
            <span class="sr-only">{{ __('t2.collection.search_label') }}</span>
            <x-icon name="search" class="size-4 muted absolute top-1/2 -translate-y-1/2 start-3.5 pointer-events-none" />
            <input type="search" class="input ps-10" autocomplete="off"
                   placeholder="{{ __('t2.collection.search_placeholder') }}"
                   x-model="filters.query" @input.debounce.250ms="refresh()">
        </label>

        <p class="hidden tab:block muted text-[12px] whitespace-nowrap px-1" aria-live="polite" x-text="countText">
            {{ __('t2.collection.count', ['count' => \Illuminate\Support\Number::format($products->count(), locale: app()->getLocale() === 'ar' ? 'ar_EG' : 'en')]) }}
        </p>

        <button type="button" class="btn btn-outline flex-1 tab:flex-none"
                @click="panelOpen = !panelOpen"
                :aria-expanded="panelOpen.toString()" aria-expanded="false" aria-controls="filter-panel">
            <x-icon name="sliders-horizontal" class="size-4" />
            {{ __('t2.collection.filters') }}
        </button>

        <label class="flex-1 tab:flex-none tab:w-[190px]">
            <span class="sr-only">{{ __('t2.collection.sort.label') }}</span>
            <select class="select" x-model="sort" @change="refresh()">
                @foreach (\App\Support\ProductFilters::SORTS as $sort)
                    <option value="{{ $sort }}">{{ __("t2.collection.sort.$sort") }}</option>
                @endforeach
            </select>
        </label>
    </div>

    {{-- Filter panel --}}
    <div id="filter-panel" x-show="panelOpen" x-cloak
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="mt-4 rounded-lg border border-border bg-secondary/50 p-4 tab:p-5 grid grid-cols-2 tab:grid-cols-3 desk:grid-cols-5 gap-4 items-end">
        <label>
            <span class="field-label">{{ __('t2.collection.filter.size') }}</span>
            <select class="select" x-model="filters.size" @change="refresh()">
                <option value="all">{{ __('t2.collection.filter.size_all') }}</option>
                @foreach ($sizes as $size)
                    <option value="{{ $size }}">{{ $size }}</option>
                @endforeach
            </select>
        </label>
        <label>
            <span class="field-label">{{ __('t2.collection.filter.color') }}</span>
            <select class="select" x-model="filters.color" @change="refresh()">
                <option value="all">{{ __('t2.collection.filter.color_all') }}</option>
                @foreach ($colors as $color)
                    <option value="{{ $color->code }}">{{ $color->localizedName() }}</option>
                @endforeach
            </select>
        </label>
        <label>
            <span class="field-label">{{ __('t2.collection.filter.price') }}</span>
            <select class="select" x-model="filters.price" @change="refresh()">
                <option value="all">{{ __('t2.collection.filter.price_all') }}</option>
                <option value="under-700">{{ __('t2.collection.filter.under-700') }}</option>
                <option value="700-plus">{{ __('t2.collection.filter.700-plus') }}</option>
            </select>
        </label>
        <label>
            <span class="field-label">{{ __('t2.collection.filter.availability') }}</span>
            <select class="select" x-model="filters.availability" @change="refresh()">
                <option value="all">{{ __('t2.collection.filter.availability_all') }}</option>
                <option value="ready">{{ __('t2.collection.filter.ready') }}</option>
                <option value="preorder">{{ __('t2.collection.filter.preorder') }}</option>
            </select>
        </label>
        <button type="button" class="btn btn-ghost h-[42px] min-h-0 col-span-2 tab:col-span-1 justify-self-start underline underline-offset-4 decoration-border" @click="clearAll()">
            {{ __('t2.collection.filter.clear') }}
        </button>
    </div>

    {{-- Active filter tag --}}
    <div x-show="isFiltered" x-cloak class="mt-5 flex items-center gap-3 text-[12px]">
        <span class="inline-flex items-center gap-1.5 rounded-sm bg-accent px-2.5 py-1 font-medium">
            <x-icon name="sliders-horizontal" class="size-3.5" />
            {{ __('t2.collection.filtered') }}
        </span>
        <button type="button" class="btn-link text-[12px]" @click="clearAll()">{{ __('t2.collection.clear_all') }}</button>
    </div>

    <p x-show="error" x-cloak role="alert" class="alert-error mt-5">{{ __('t2.collection.load_error') }}</p>

    {{-- Product grid --}}
    <div class="mt-8 grid grid-cols-2 tab:grid-cols-3 desk:grid-cols-4 gap-x-4 tab:gap-x-6 gap-y-10 transition-opacity duration-200"
         :class="{ 'opacity-60': loading }" :aria-busy="loading.toString()">
        @foreach ($products as $product)
            <article class="product-card min-w-0" x-show="isVisible(@js($product->slug))" :style="{ order: orderOf(@js($product->slug)) }">
                <a href="{{ route('product.show', $product->slug) }}" tabindex="-1" aria-hidden="true" class="block">
                    <x-product-art :product="$product" />
                </a>
                <div class="mt-3.5 flex items-start justify-between gap-3">
                    <h2 class="text-[13.5px] font-medium leading-snug">
                        <a href="{{ route('product.show', $product->slug) }}" class="hover:text-gold-dark transition-colors">{{ $product->localizedName() }}</a>
                    </h2>
                    <x-price :amount="$product->price" class="text-[13.5px] whitespace-nowrap" />
                </div>
                <p class="muted text-[11.5px] mt-0.5">{{ __('t2.collection.caption') }}</p>
                <span class="swatch mt-2.5" style="--swatch: {{ $product->color->hex }}"
                      title="{{ $product->color->localizedName() }}" role="img" aria-label="{{ $product->color->localizedName() }}"></span>
            </article>
        @endforeach
    </div>

    {{-- Empty state --}}
    <div x-show="!loading && visibleIds.length === 0" x-cloak class="py-20 flex flex-col items-center text-center">
        <span class="inline-flex size-14 items-center justify-center rounded-full bg-muted mb-5">
            <x-icon name="search" class="size-6 muted" />
        </span>
        <h2 class="text-[18px] font-semibold">{{ __('t2.collection.empty_title') }}</h2>
        <p class="muted mt-1.5">{{ __('t2.collection.empty_text') }}</p>
        <button type="button" class="btn btn-outline mt-6" @click="clearAll()">{{ __('t2.collection.filter.clear') }}</button>
    </div>

    <p class="muted text-[12px] text-center mt-14">{{ __('t2.collection.footnote') }}</p>
</div>
@endsection
