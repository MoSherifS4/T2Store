@props(['page', 'draft' => null])
{{-- Shared layout for About, Contact, Shipping, Returns, Privacy and Setup. --}}
<div class="shell pt-8 tab:pt-10">
    <x-breadcrumb :current="__('t2.pages.'.$page.'.title')" />

    <header class="mt-10 tab:mt-14 mb-8">
        <p class="eyebrow">T2 / {{ __('t2.pages.'.$page.'.kind') }}</p>
        <h1 class="mt-3">{{ __('t2.pages.'.$page.'.title') }}</h1>
    </header>

    <div class="prose-t2 text-[14.5px] text-foreground/90">
        @if ($draft)
            <p class="!mb-6"><span class="draft-label">{{ $draft }}</span></p>
        @endif
        {{ $slot }}
    </div>
</div>
