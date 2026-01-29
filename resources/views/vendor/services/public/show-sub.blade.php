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
    @vite(['resources/js/fancybox.js', 'resources/js/includes/swiper.js', 'resources/js/includes/index.js'])
@endpush
@section('content')
    <div class="content">
        @include('core::public._breadcrumbs', ['page' => $page, 'model' => $model])
        <div class="about_service">
            <div class="page_container">
                <h1 class="section_title">{{ $model->title }}</h1>
                <div class="description_block">{!! nl2br($model->sub_title) !!}</div>
                <div class="main_info">
                    <div class="info_block">
                        <div class="section_title">{{ $model->amount }}</div>

                         @if ($pricelist = Pages::where('template','price-list')->first())
                         <a href="{{ url($pricelist->uri()) }}" class="pricelist_link">
                        @lang('show full pricelist')
                        </a>
                         @endif  
                        
                        <button class="contact_btn primary_btn" aria-label="@lang('Make an appointment')">@lang('Make an appointment')</button>
                    </div>
                    <div class="image_block">
                        <picture>
                            <source media="(min-width:1025px)" width="832" height="289"
                                srcset="{{ $model->present()->image(832, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $model->present()->image(832 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x' }}">
                            <source media="(min-width:769px)" width="566" height="197"
                                srcset="{{ $model->present()->image(566 * 2, null, ['quality' => config('croppa.quality')]) }}">
                            <source media="(min-width:480px)" width="728" height="253"
                                srcset="{{ $model->present()->image(728 * 2, null, ['quality' => config('croppa.quality')]) }}">
                            <img src="{{ $model->present()->image(385, null, ['quality' => config('croppa.quality')]) }}"
                                width="385" height="134" alt="" title="" /> <!--size x2-->
                        </picture>
                    </div>
                </div>
                @empty(!$model->body)
                    <div class="service_desc">{!! $model->present()->body !!}</div>
                @endempty
            </div>
        </div>

        @include('pages::public._section-appointment', ['section' => $model])

        @include('files::public._gallery-list')
        @if (($doctors = $model->doctors) and $doctors->count() > 0)
            <div class="doctors_section">
                <div class="page_container">
                    <h2 class="small_subtitle">{{ $model->doctor_block_title }}</h2>
                    <div class="standard_text">{{ $model->doctor_block_sub_title }}</div>
                    <div class="doctors_slider">
                        @include('doctors::public._list-home', ['items' => $doctors])
                    </div>
                </div>
            </div>
        @endif
        @if ($similarAndPrices)
            <div class="pricelist_section">
                <h3 class="small_subtitle">{{ $model->price_block_title }}</h3>
                <div class="standard_text">{{ $model->price_block_sub_title }}</div>
                <ul class="price_list">
                    <li class="list_title">
                        <span>@lang('service')</span>
                        <span>@lang('amount')</span>
                    </li>
                    @foreach ($similarAndPrices as $price)
                        <li>
                            <span><a href="{{ $price->uri() }}">{{ $price->title }}</a></span>
                            <span>{{ $price->amount }}</span>
                        </li>
                    @endforeach
                </ul>
                @if($pricelist = Pages::where('template','price-list')->first())
                <div class="all_price_btn">
                    <a href="{{ url($pricelist->uri()) }}" class="view_more">@lang('All pricelist')</a>
                </div>
                @endif
            </div>
        @endif
        @if ($similarAndPrices)
            <div class="similar_links">
                <h3 class="small_subtitle">@lang('Also see')</h3>
                <ul class="links_list">
                    @foreach ($similarAndPrices->take(5) as $item)
                        <li><a href="{{ $item->uri() }}">{{ $item->title }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endif
        @include('contacts::public._contact-us-block', ['model' => $model])
    </div>
@endsection
