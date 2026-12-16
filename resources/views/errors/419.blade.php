@extends('layouts.app')
@section('title', __('t2.errors.expired_title'))

@section('content')
<div class="shell py-20 tab:py-28 flex flex-col items-center text-center">
    <h1>{{ __('t2.errors.expired_title') }}</h1>
    <p class="muted mt-3 max-w-md">{{ __('t2.errors.expired_text') }}</p>
    <div class="mt-8 flex flex-wrap justify-center gap-3">
        <a href="{{ url()->previous() }}" class="btn btn-primary">{{ __('t2.errors.try_again') }}</a>
        <a href="{{ url('/') }}" class="btn btn-outline">{{ __('t2.errors.go_home') }}</a>
    </div>
</div>
@endsection
