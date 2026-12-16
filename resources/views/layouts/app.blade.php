<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', __('t2.collection.title')){{ __('t2.title_suffix') }}</title>
    <meta name="description" content="@yield('description', __('t2.collection.description'))">
    <meta name="theme-color" content="#2A3A2E">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('images/t2-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600&family=Noto+Sans+Arabic:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col" data-bag-count="{{ $bagCount }}" data-locale="{{ $locale }}">
    <a href="#main"
       class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:start-3 focus:z-[60] focus:bg-primary focus:text-primary-foreground focus:px-4 focus:py-2 focus:rounded-md">
        {{ __('t2.layout.skip') }}
    </a>

    @include('partials.header')

    <main id="main" tabindex="-1" class="flex-1 focus:outline-none page-enter">
        @yield('content')
    </main>

    @include('partials.service-band')
    @include('partials.footer')

    {{-- Shared SVG defs for the garment illustrations (soft drop shadow). --}}
    <svg width="0" height="0" class="absolute" aria-hidden="true" focusable="false">
        <defs>
            <filter id="garment-shadow" x="-20%" y="-20%" width="140%" height="150%">
                <feDropShadow dx="0" dy="7" stdDeviation="7" flood-color="#1E281E" flood-opacity=".14" />
            </filter>
        </defs>
    </svg>
</body>
</html>
