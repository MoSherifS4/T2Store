@props(['current'])
<nav aria-label="Breadcrumb" {{ $attributes->merge(['class' => 'text-[12px] muted']) }}>
    <ol class="flex flex-wrap items-center gap-1.5">
        <li><a href="{{ route('home') }}" class="hover:text-gold-dark transition-colors">{{ __('t2.layout.nav.collection') }}</a></li>
        <li aria-hidden="true">/</li>
        <li aria-current="page" class="text-foreground">{{ $current }}</li>
    </ol>
</nav>
