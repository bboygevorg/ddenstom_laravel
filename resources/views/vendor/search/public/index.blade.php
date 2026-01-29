@extends('pages::public.master')

@section('bodyClass', 'body-search body-search-index body-page body-page-' . $page->id)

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
        <div class="search_results">
            <div class="page_container">
                @if (!$errors->has('search'))
                    @if ($count)
                        <h1 class="section_title"> @lang('Search results for') <span class="search_key">{{ request('search') }}</span></h1>
                        @foreach ($results as $key => $result)
                            @include($result['module'] . '::public._list-results', [
                                'items' => $result['models'],
                            ])
                        @endforeach
                    @else
                        <div class="section_subtitle"> @lang('There are no results that match your query.')</div>
                    @endif
                @else
                    <div class="section_subtitle">{{ $errors->first('search') }}</div>
                @endif
            </div>
        </div>
        @if ($page->publishedSections->count() > 0)
            @foreach ($page->publishedSections as $section)
                @include(
                    'pages::' .
                        config('typicms.template_dir', 'public') .
                        '._section-' .
                        ($section->template ?? 'default'))
            @endforeach
        @endif
        @include('contacts::public._contact-us-block', ['model' => $page])
    </div>
@endsection
