@extends('layouts.app')
@section('title', __('t2.pages.returns.title'))
@section('description', __('t2.pages.returns.description'))

@section('content')
<x-info-page page="returns" :draft="__('t2.pages.returns.draft')">
    <p>{{ __('t2.pages.returns.p1') }}</p>
    <p>{{ __('t2.pages.returns.p2') }}</p>
    <p><a href="{{ config('t2.consumer_protection_url') }}" target="_blank" rel="noopener noreferrer" class="btn-link">{{ __('t2.pages.returns.link') }}</a></p>
</x-info-page>
@endsection
