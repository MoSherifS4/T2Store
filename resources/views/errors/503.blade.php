@extends('layouts.app')
@section('title', __('t2.errors.error_title'))
@section('description', __('t2.errors.error_text'))

@section('content')
<div class="shell py-20 tab:py-28 flex flex-col items-center text-center">
    <h1>{{ __('t2.errors.error_title') }}</h1>
    <p class="muted mt-3 max-w-md">{{ __('t2.errors.error_text') }}</p>
    <div class="mt-8 flex flex-wrap justify-center gap-3">
        <button type="button" class="btn btn-primary" onclick="window.location.reload()">{{ __('t2.errors.try_again') }}</button>
        <a href="{{ url('/') }}" class="btn btn-outline">{{ __('t2.errors.go_home') }}</a>
    </div>
</div>
@endsection
