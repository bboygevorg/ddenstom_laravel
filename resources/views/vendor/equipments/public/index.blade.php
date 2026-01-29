@extends('pages::public.master')

@section('bodyClass', 'body-equipments body-equipments-index body-page body-page-' . $page->id)
@push('css')
    <link rel="stylesheet" href="{{ Vite::asset('resources/scss/fancybox.css') }}">
    <link rel="stylesheet" href="{{ Vite::asset('resources/scss/swiper.min.css') }}">
    <link rel="stylesheet" href="{{ Vite::asset('resources/scss/index.scss') }}">
    <link rel="stylesheet" media="screen and (min-width: 1025px)" href="{{ Vite::asset('resources/scss/index-l.scss') }}">
    <link rel="stylesheet" media="screen and (max-width: 1024px)" href="{{ Vite::asset('resources/scss/index-m.scss') }}">
@endpush
@push('js')
    @vite(['resources/js/fancybox.js', 'resources/js/includes/swiper.js', 'resources/js/includes/index.js'])
@endpush
@section('page')
    <div class="content">
        <div class="property_section">
            <div class="page_container">
                <h2 class="section_title">{{ $page->title }}</h2>
                <div class="section_subtitle">{{ $page->sub_title }}</div>
                @includeWhen($models->count() > 0, 'equipments::public._list', ['items' => $models])
            </div>
        </div>
        @if ($page->publishedSections->count() > 0)
            @foreach ($page->publishedSections as $section)
                @include($templateDir . '._section-' . ($section->template ?? 'default'))
            @endforeach
        @endif
        @include('contacts::public._contact-us-block',['model'=>$page])
    </div>
@endsection
