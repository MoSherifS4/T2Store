@extends('layouts.app')
@section('title', __('t2.pages.contact.title'))
@section('description', __('t2.pages.contact.description'))

@section('content')
<x-info-page page="contact">
    <p>{{ __('t2.pages.contact.p1') }}</p>
    <p>
        <a href="{{ config('t2.instagram.url') }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
            <x-icon name="instagram" class="size-4" />
            <span dir="ltr">{{ config('t2.instagram.handle') }}</span>
            <x-icon name="arrow-up-right" class="size-4 rtl:-scale-x-100" />
        </a>
    </p>
    <p class="muted text-[13px]">{{ __('t2.pages.contact.p2') }}</p>
</x-info-page>
@endsection
