@extends('layouts.app')

@section('title', __('t2.product.missing_title'))
@section('description', __('t2.collection.description'))

@section('content')
<div class="shell py-20 tab:py-28 text-center">
    <p class="eyebrow">{{ __('t2.product.eyebrow') }}</p>
    <h1 class="mt-3">{{ __('t2.product.missing') }}</h1>
    <a href="{{ route('home') }}" class="btn btn-outline mt-8">{{ __('t2.product.back') }}</a>
</div>
@endsection
