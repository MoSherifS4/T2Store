@extends('layouts.app')
@section('title', __('t2.pages.setup.meta_title'))
@section('description', __('t2.pages.setup.description'))

@section('content')
<x-info-page page="setup" :draft="__('t2.pages.setup.draft')">
    <p>{{ __('t2.pages.setup.intro') }}</p>
    <ol>
        @foreach (__('t2.pages.setup.items') as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ol>
    <h2>{{ __('t2.pages.setup.internal_title') }}</h2>
    <p class="demo-box">{{ __('t2.pages.setup.internal') }}</p>
</x-info-page>
@endsection
