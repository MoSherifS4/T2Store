@extends('layouts.app')
@section('title', __('t2.errors.not_found_title'))
@section('description', __('t2.errors.not_found_text'))

@section('content')
<div class="shell py-20 tab:py-28 flex flex-col items-center text-center">
    <p class="text-gold-dark font-medium tracking-[.3em] text-[44px] tab:text-[64px] leading-none" dir="ltr">404</p>
    <h1 class="mt-6">{{ __('t2.errors.not_found_title') }}</h1>
    <p class="muted mt-3 max-w-md">{{ __('t2.errors.not_found_text') }}</p>
    <a href="{{ route('home') }}" class="btn btn-primary mt-8">{{ __('t2.errors.go_home') }}</a>
</div>
@endsection
