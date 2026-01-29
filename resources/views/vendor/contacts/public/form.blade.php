@extends('pages::public.master')

@section('bodyClass', 'body-contacts body-contacts-form body-page body-page-' . $page->id)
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
        @include('pages::public._section-map', ['section' => $page])
        @include('contacts::public._contact-us-block', ['model' => $page])
    </div>
@endsection
