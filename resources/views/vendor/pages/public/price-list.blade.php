@extends('pages::public.master')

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
        @if (
            ($serviceprices = Services::published()->order()->get()) and
                $serviceprices->count() > 0)
            <div class="pricelist_section">
                <h1 class="section_title">{{ $page->title }}</h1>
                <div class="standard_text">{{ $page->sub_title }}</div>
                @foreach ($serviceprices as $serv)
                    @if ($serv->publishedSections && count($serv->publishedSections) > 0)
                        <div class="list_group">
                            <button class="group_title toggle_btn icon_down"
                                aria-label="{{ $serv->title }}">{{ $serv->title }}</button>
                            <div class="group_inner">
                                <div class="standard_text">{!! nl2br($serv->summary) !!}</div>

                                <ul class="price_list">
                                    <li class="list_title">
                                        <span>@lang('service')</span>
                                        <span>@lang('amount')</span>
                                    </li>
                                    @foreach ($serv->publishedSections as $section)
                                        <li>
                                            <span><a href="{{ $section->uri() }}">{{ $section->title }}</a></span>
                                            <span>{{ $section->amount }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
        @if ($homepage = Pages::where('is_home', 1)->first())
            @if ($servicsection = $homepage->publishedSections->where('template', 'services')->first())
                @include('pages::public._section-services', ['section' => $servicsection])
            @endif
        @endif
        @include('contacts::public._contact-us-block', ['model' => $page])
    </div>
@endsection
