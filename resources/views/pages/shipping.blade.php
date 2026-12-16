@extends('layouts.app')
@section('title', __('t2.pages.shipping.title'))
@section('description', __('t2.pages.shipping.description'))

@section('content')
<x-info-page page="shipping" :draft="__('t2.pages.shipping.draft')">
    <p>{{ __('t2.pages.shipping.p1') }}</p>
    <h2>{{ __('t2.pages.shipping.timing_title') }}</h2>
    <p>{{ __('t2.pages.shipping.timing') }}</p>
    <h2>{{ __('t2.pages.shipping.carrier_title') }}</h2>
    <p>{{ __('t2.pages.shipping.carrier') }}</p>
</x-info-page>
@endsection
