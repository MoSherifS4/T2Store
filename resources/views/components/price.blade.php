@props(['amount'])
<span {{ $attributes->merge(['class' => 'tabular-nums']) }}>{{ \App\Support\Money::format((int) $amount) }}</span>
