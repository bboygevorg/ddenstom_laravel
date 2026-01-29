@extends('pages::public.master')

@section('bodyClass', 'body-promotions body-promotions-index body-page body-page-' . $page->id)
@push('css')
    <link rel="stylesheet" href="{{ Vite::asset('resources/scss/index.scss') }}">
    <link rel="stylesheet" media="screen and (min-width: 1025px)" href="{{ Vite::asset('resources/scss/index-l.scss') }}">
    <link rel="stylesheet" media="screen and (max-width: 1024px)" href="{{ Vite::asset('resources/scss/index-m.scss') }}">
@endpush
@push('js')
    @vite(['resources/js/includes/index.js'])
@endpush
@section('page')
    <div class="content">
        <div class="promotions_section">
            <div class="page_container">
                <h1 class="section_title">{{ $page->title }}</h1>
                <div class="description_block">{{ $page->sub_title }}</div>
                @includeWhen($models->count() > 0, 'promotions::public._list', ['items' => $models])
            </div>
        </div>
        @if ($homepage = Pages::where('is_home', 1)->first())
            @if ($servicsection = $homepage->publishedSections->where('template', 'services')->first())
                @include('pages::public._section-services', ['section' => $servicsection])
            @endif
        @endif
        @include('contacts::public._contact-us-block', ['model' => $page])
    </div>
@endsection
