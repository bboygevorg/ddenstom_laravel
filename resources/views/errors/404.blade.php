@extends('core::public.master')

@section('title', 'Error 404 – ' . $websiteTitle)

@section('bodyClass', 'error-404')
@section('showfutter', false)
@push('css')
    <link rel="stylesheet" href="{{ Vite::asset('resources/scss/index.scss') }}">
    <link rel="stylesheet" media="screen and (min-width: 1025px)" href="{{ Vite::asset('resources/scss/index-l.scss') }}">
    <link rel="stylesheet" media="screen and (max-width: 1024px)" href="{{ Vite::asset('resources/scss/index-m.scss') }}">
@endpush
@push('js')
    @vite(['resources/js/includes/index.js'])
@endpush
@section('content')
<div class="content">
    <div class="error_container">
        <div class="error_num">404</div>
        <div class="section_title">@lang('Page not found')</div>
        <div class="standard_text">@lang('Oops! The page you are looking for does not exist. It may have been moved or deleted.')</div>
        <a class="back_home" href="{{ TypiCMS::homeUrl() }}">@lang('BACK TO THE MAIN PAGE')</a>
    </div>
 </div>
@endsection
