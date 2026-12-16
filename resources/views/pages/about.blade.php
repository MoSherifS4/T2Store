@extends('layouts.app')
@section('title', __('t2.pages.about.title'))
@section('description', __('t2.pages.about.description'))

@section('content')
<x-info-page page="about">
    <p>{{ __('t2.pages.about.p1') }}</p>
    <p>{{ __('t2.pages.about.p2') }}</p>
    <a href="{{ route('home') }}" class="btn btn-outline mt-4">{{ __('t2.pages.about.cta') }}</a>
</x-info-page>
@endsection
