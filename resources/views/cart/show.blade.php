@extends('layouts.app')

@section('title', __('t2.cart.title'))
@section('description', __('t2.cart.description'))

@php
    $bagConfig = [
        'summary' => $summaryJson,
        'routes' => [
            'item' => route('bag.items.update', ['key' => '__KEY__']),
            'preferences' => route('bag.preferences'),
            'discount' => route('bag.discount.store'),
        ],
        'messages' => [
            'invalid' => __('t2.cart.discount_invalid'),
            'applied' => __('t2.cart.discount_applied'),
        ],
        'captionTemplate' => __('t2.cart.line_caption', ['size' => '__S__', 'color' => '__C__']),
    ];
    $hasLines = ! $summary->isEmpty();
@endphp

@section('content')
<div class="shell pt-8 tab:pt-10" x-data="bag(@js($bagConfig))">
    <x-breadcrumb :current="__('t2.cart.crumb')" />
    <h1 class="mt-8">{{ __('t2.cart.heading') }}</h1>

    {{-- Empty bag --}}
    <div x-show="!hasLines" @if ($hasLines) style="display:none" @endif class="py-20 flex flex-col items-center text-center">
        <span class="inline-flex size-16 items-center justify-center rounded-full bg-muted mb-6">
            <x-icon name="shopping-bag" class="size-7 muted" />
        </span>
        <h2>{{ __('t2.cart.empty_title') }}</h2>
        <p class="muted mt-2">{{ __('t2.cart.empty_text') }}</p>
        <a href="{{ route('home') }}" class="btn btn-primary mt-8">{{ __('t2.cart.explore') }}</a>
    </div>

    @if ($hasLines)
    <div x-show="hasLines" class="mt-8 grid grid-cols-1 desk:grid-cols-[1fr_400px] tab:grid-cols-[1fr_340px] gap-8 desk:gap-14 items-start">

        {{-- Lines --}}
        <section>
            <ul class="border-t border-border">
                @foreach ($summary->lines as $row)
                    @php
                        $line = $row['line'];
                        $product = $row['product'];
                        $key = $line->key();
                    @endphp
                    <li class="flex gap-4 tab:gap-5 py-5 border-b border-border" x-show="has(@js($key))"
                        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
                        <a href="{{ route('product.show', $product->slug) }}" class="w-[84px] tab:w-[104px] shrink-0" tabindex="-1" aria-hidden="true">
                            <x-product-art :product="$product" :color="$row['color']" :badges="false" />
                        </a>
                        <div class="flex-1 min-w-0 flex flex-col">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <h2 class="text-[14px] font-medium leading-snug">
                                        <a href="{{ route('product.show', $product->slug) }}" class="hover:text-gold-dark transition-colors">{{ $product->localizedName() }}</a>
                                    </h2>
                                    <p class="muted text-[12px] mt-0.5">{{ __('t2.cart.line_caption', ['size' => $line->size, 'color' => $row['color']->localizedName()]) }}</p>
                                </div>
                                <button type="button" class="icon-btn -me-2 -mt-2 muted hover:text-destructive"
                                        @click="remove(@js($key))" :disabled="busy"
                                        aria-label="{{ __('t2.cart.remove', ['name' => $product->localizedName()]) }}">
                                    <x-icon name="trash-2" class="size-4" />
                                </button>
                            </div>

                            <div class="mt-auto pt-4 flex items-center justify-between gap-3">
                                <div class="inline-flex items-center border border-border rounded-md" role="group" aria-label="{{ __('t2.cart.quantity') }}">
                                    <button type="button" class="size-9 inline-flex items-center justify-center disabled:opacity-35 disabled:cursor-not-allowed hover:bg-muted rounded-s-md transition-colors"
                                            @click="changeQuantity(@js($key), -1)"
                                            :disabled="busy || quantity(@js($key)) <= 1"
                                            @disabled($line->quantity <= 1)
                                            aria-label="{{ __('t2.cart.decrease') }}">
                                        <x-icon name="minus" class="size-3.5" />
                                    </button>
                                    <span class="w-9 text-center text-[13px] tabular-nums" aria-live="polite" x-text="quantity(@js($key))">{{ $line->quantity }}</span>
                                    <button type="button" class="size-9 inline-flex items-center justify-center hover:bg-muted rounded-e-md transition-colors disabled:opacity-35"
                                            @click="changeQuantity(@js($key), 1)" :disabled="busy"
                                            aria-label="{{ __('t2.cart.increase') }}">
                                        <x-icon name="plus" class="size-3.5" />
                                    </button>
                                </div>
                                <p class="text-[14px] font-medium tabular-nums" x-text="lineTotal(@js($key))">{{ \App\Support\Money::format($row['lineTotal']) }}</p>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>

            <p class="demo-box mt-6">{{ __('t2.cart.demo_box') }}</p>
            <a href="{{ route('home') }}" class="btn-link text-[13px] mt-5">{{ __('t2.cart.continue') }}</a>
        </section>

        {{-- Summary --}}
        <aside class="rounded-lg border border-border bg-secondary/50 p-5 tab:p-6 desk:sticky desk:top-6" aria-labelledby="summary-title">
            <h2 id="summary-title" class="text-[17px] font-semibold">{{ __('t2.cart.summary') }}</h2>

            {{-- Governorate --}}
            <label class="block mt-5">
                <span class="field-label">{{ __('t2.cart.governorate') }}</span>
                <select class="select" x-model="governorate" @change="saveGovernorate()" :disabled="busy">
                    <option value="">{{ __('t2.cart.governorate_placeholder') }}</option>
                    @foreach ($governorates as $gov)
                        <option value="{{ $gov->code }}" @selected($summary->governorate === $gov->code)>{{ $gov->localizedName() }}</option>
                    @endforeach
                </select>
            </label>
            <p class="muted text-[11.5px] mt-1.5 leading-relaxed">{{ __('t2.cart.governorate_note') }}</p>

            {{-- Discount --}}
            <form class="mt-5" @submit.prevent="applyDiscount()" novalidate>
                <label for="discount-code" class="field-label">{{ __('t2.cart.discount_label') }}</label>
                <div class="flex gap-2">
                    <input id="discount-code" type="text" class="input uppercase" dir="ltr" placeholder="T2DEMO" autocomplete="off" maxlength="32"
                           x-model="code" @input="feedback = null" :aria-invalid="(feedback && feedback.type === 'error').toString()" aria-describedby="discount-feedback discount-note">
                    <button type="submit" class="btn btn-outline shrink-0" :disabled="busy">{{ __('t2.cart.apply') }}</button>
                </div>
                <p id="discount-note" class="muted text-[11.5px] mt-1.5 leading-relaxed">{{ __('t2.cart.discount_note') }}</p>
                <p id="discount-feedback" role="status" class="mt-1.5" aria-live="polite">
                    <span x-show="feedback" x-cloak :class="feedback && feedback.type === 'error' ? 'alert-error' : 'alert-success'" x-text="feedback ? feedback.message : ''"></span>
                </p>
                <button type="button" x-show="summary.discount" x-cloak class="btn-link text-[12px] mt-1" @click="removeDiscount()">{{ __('t2.cart.discount_remove') }}</button>
            </form>

            {{-- Totals --}}
            <dl class="mt-6 pt-5 border-t border-border grid gap-2.5 text-[13px]">
                <div class="row-between">
                    <dt class="muted">{{ __('t2.cart.subtotal') }}</dt>
                    <dd class="tabular-nums" x-text="summary.formatted.subtotal">{{ \App\Support\Money::format($summary->totals->subtotal) }}</dd>
                </div>
                <div class="row-between" x-show="summary.discount" @if (! $summary->discount) style="display:none" @endif>
                    <dt class="muted">{{ __('t2.cart.discount_row') }}</dt>
                    <dd class="tabular-nums text-olive" x-text="'− ' + summary.formatted.saving">− {{ \App\Support\Money::format($summary->totals->saving) }}</dd>
                </div>
                <div class="row-between">
                    <dt class="muted">{{ __('t2.cart.shipping') }}</dt>
                    <dd class="tabular-nums" x-text="summary.governorate ? summary.formatted.shipping : @js(__('t2.cart.shipping_pending'))">
                        {{ $summary->governorate ? \App\Support\Money::format($summary->totals->shipping) : __('t2.cart.shipping_pending') }}
                    </dd>
                </div>
                <div class="row-between pt-3 mt-1 border-t border-border text-[15px] font-semibold">
                    <dt>{{ __('t2.cart.total') }}</dt>
                    <dd class="tabular-nums" x-text="summary.formatted.total">{{ \App\Support\Money::format($summary->totals->total) }}</dd>
                </div>
            </dl>
            <p class="muted text-[11.5px] mt-2" x-show="!summary.governorate" @if ($summary->governorate) style="display:none" @endif>{{ __('t2.cart.total_note') }}</p>

            {{-- Payment preview --}}
            <fieldset class="mt-6 pt-5 border-t border-border">
                <legend class="text-[13px] font-semibold mb-3">{{ __('t2.cart.payment_label') }}</legend>
                @foreach (['full' => __('t2.cart.payment_full'), 'deposit' => __('t2.cart.payment_deposit')] as $method => $label)
                    <label class="flex items-start gap-3 rounded-md border border-border bg-background px-3.5 py-3 mb-2 cursor-pointer transition-colors hover:border-foreground/40"
                           :class="payment === @js($method) ? '!border-foreground' : ''">
                        <input type="radio" name="payment" value="{{ $method }}" class="mt-1 accent-[#2A3A2E]"
                               x-model="payment" @change="savePayment()" @checked($summary->paymentMethod === $method)>
                        <span class="text-[12.5px] leading-relaxed">{{ $label }}</span>
                    </label>
                @endforeach

                <div x-show="payment === 'deposit'" @if ($summary->paymentMethod !== 'deposit') style="display:none" @endif class="mt-3">
                    <dl class="grid gap-2 text-[13px]">
                        <div class="row-between">
                            <dt class="muted">{{ __('t2.cart.deposit_row') }}</dt>
                            <dd class="tabular-nums" x-text="summary.formatted.deposit">{{ \App\Support\Money::format($summary->payment->deposit) }}</dd>
                        </div>
                        <div class="row-between">
                            <dt class="muted">{{ __('t2.cart.balance_row') }}</dt>
                            <dd class="tabular-nums font-medium" x-text="summary.formatted.balance">{{ \App\Support\Money::format($summary->payment->balance) }}</dd>
                        </div>
                    </dl>
                    <p class="muted text-[11.5px] mt-2 tabular-nums" dir="ltr"
                       x-text="summary.formatted.onlineTotal + ' − ' + summary.formatted.deposit + ' = ' + summary.formatted.balance">{{ \App\Support\Money::format($summary->payment->onlineTotal) }} − {{ \App\Support\Money::format($summary->payment->deposit) }} = {{ \App\Support\Money::format($summary->payment->balance) }}</p>
                    <p class="demo-box mt-3 !text-[11.5px]">{{ __('t2.cart.deposit_box') }}</p>
                </div>

                <div x-show="payment === 'full'" @if ($summary->paymentMethod !== 'full') style="display:none" @endif class="mt-3">
                    <div class="row-between text-[13px]">
                        <span class="muted">{{ __('t2.cart.full_row') }}</span>
                        <span class="tabular-nums font-medium" x-text="summary.formatted.onlineTotal">{{ \App\Support\Money::format($summary->payment->onlineTotal) }}</span>
                    </div>
                    <p class="muted text-[11.5px] mt-2 leading-relaxed">{{ __('t2.cart.full_note') }}</p>
                </div>
            </fieldset>

            <p x-show="error" x-cloak role="alert" class="alert-error mt-4">{{ __('t2.cart.update_error') }}</p>

            <button type="button" class="btn btn-primary btn-block mt-6" disabled aria-disabled="true">
                <x-icon name="lock" class="size-4" />
                {{ __('t2.cart.checkout') }}
            </button>
            <p class="muted text-[11.5px] mt-3 leading-relaxed">{{ __('t2.cart.checkout_note') }}</p>
            <p class="muted text-[11.5px] mt-2 leading-relaxed">{{ __('t2.cart.delivery_note') }}</p>
        </aside>
    </div>
    @endif
</div>
@endsection
