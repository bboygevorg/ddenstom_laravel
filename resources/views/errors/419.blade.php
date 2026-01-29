@extends('core::public.master')

@section('title', 'Error 419 – ' . $websiteTitle)

@section('bodyClass', 'error-419')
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
            <div class="error_num">419</div>
            <div class="section_title">@lang('Page Expired')</div>
            <div class="standard_text">@lang('Please refresh the page and try again')</div>
            <a class="back_home" href="{{ TypiCMS::homeUrl() }}">@lang('BACK TO THE MAIN PAGE')</a>
        </div>
     </div>
@endsection
