@extends('pages::public.master')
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
        <div class="standard_textpage">
            <div class="page_container">
                <h1 class="section_title">{{ $page->title }}</h1>
                <div class="description_block">{{ $page->sub_title }}</div>
                @empty(!$page->body)
                <div class="inner_text">{!! $page->present()->body !!}</div>
            @endempty
            </div>
        </div>

        @include('contacts::public._contact-us-block',['model'=>$page])
    </div>
@endsection
