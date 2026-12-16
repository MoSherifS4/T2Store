@extends('layouts.app')
@section('title', __('t2.pages.privacy.title'))
@section('description', __('t2.pages.privacy.description'))

@section('content')
<x-info-page page="privacy" :draft="__('t2.pages.privacy.draft')">
    <p>{{ __('t2.pages.privacy.p1') }}</p>
    <p>{{ __('t2.pages.privacy.p2') }}</p>
</x-info-page>
@endsection
