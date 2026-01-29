@extends('core::public.master')

@section('title', 'Error 500 – ' . $websiteTitle)
@section('bodyClass', 'error-500')
@section('lang-switcher', '')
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
            <div class="error_num">500</div>
            <div class="section_title">@lang('Sorry, a server error occurred')</div>
            <a class="back_home" href="{{ TypiCMS::homeUrl() }}">@lang('BACK TO THE MAIN PAGE')</a>
        </div>
     </div>
@endsection
