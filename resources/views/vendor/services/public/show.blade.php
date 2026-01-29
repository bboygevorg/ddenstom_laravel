@extends('core::public.master')

@section('title', $model->title . ' – ' . __('Services') . ' – ' . $websiteTitle)
@section('ogTitle', $model->title)
@section('description', $model->summary)
@section('ogImage', $model->present()->ogImage())
@section('bodyClass', 'body-services body-service-' . $model->id . ' body-page body-page-' . $page->id)
@push('css')
<link rel="stylesheet" href="{{ Vite::asset('resources/scss/fancybox.css') }}">
    <link rel="stylesheet" href="{{ Vite::asset('resources/scss/swiper.min.css') }}">
    <link rel="stylesheet" href="{{ Vite::asset('resources/scss/index.scss') }}">
    <link rel="stylesheet" media="screen and (min-width: 1025px)" href="{{ Vite::asset('resources/scss/index-l.scss') }}">
    <link rel="stylesheet" media="screen and (max-width: 1024px)" href="{{ Vite::asset('resources/scss/index-m.scss') }}">
@endpush
@push('js')
<script src="{{ asset('js/masonry.pkgd.min.js') }}"></script>
    @vite(['resources/js/fancybox.js','resources/js/includes/swiper.js', 'resources/js/includes/index.js'])
@endpush
@section('content')
    <div class="content">
        @include('core::public._breadcrumbs', ['page' => $page,'model'=>$model])
        <div class="sub_services">
            <div class="page_container">
                <h1 class="section_title">{{ $model->title }}</h1>
                <div class="description_block">{!! nl2br($model->summary) !!}</div>
                @if ($model->menulinks)
                    @if ($menulinks = Menus::getServiceMenu($model->menulinks->id))
                        @if ($menulinks->count() > 0)
                            <ul class="services_list">
                                @foreach ($menulinks as $menulink)
                                    @include('menus::public._item')
                                @endforeach
                            </ul>
                        @endif
                    @endif
                @endif
            </div>
        </div>

        @include('pages::public._section-slides',['section'=>$model])
        @include('pages::public._section-proud_of',['section'=>$model])
        @include('contacts::public._contact-us-block',['model'=>$model])
    </div>
@endsection
