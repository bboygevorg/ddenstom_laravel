@extends('core::public.master')

@section('title', $model->title . ' – ' . __('Promotions') . ' – ' . $websiteTitle)
@section('ogTitle', $model->title)
@section('description', $model->summary)
@section('ogImage', $model->present()->ogImage())
@section('bodyClass', 'body-promotions body-promotion-' . $model->id . ' body-page body-page-' . $page->id)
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
        <div class="promotions_section">
            <div class="page_container">
                <h1 class="section_title">{{ $model->title }}</h1>
                <div class="description_block">{{ $model->sub_title }}</div>
                <div class="about_promotion">
                    <div class="image_block">
                        <picture>
                            <source media="(min-width:1025px)" width="467" height="467"
                                srcset="{{ $model->present()->image(467, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $model->present()->image(467 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x' }}">
                            <img src="{{ $model->present()->image(360, null, ['quality' => config('croppa.quality')]) }}"
                                alt="" title="" width="360" height="360" /> <!--size x2-->
                        </picture>

                    </div>
                    <div class="info_block">
                        @empty(!$model->body)
                            <div class="standard_text">{!! $model->present()->body !!}</div>
                        @endempty

                        <button class="primary_btn contact_btn" aria-label="@lang('Make an appointment')">@lang('Make an appointment')</button>
                    </div>
                </div>
                @empty(!$model->sale_title)
                    <div class="conditions_block">
                        <div class="discount_block">
                            <span class="discount_size">{{ $model->sale_title }}</span>
                            <span class="discount_label">@lang('Sale')</span>
                        </div>
                        <div class="info_block">
                            @empty(!$model->sale_body)
                                <div class="standard_text">{!! $model->present()->sale_body !!}</div>
                            @endempty
                        </div>
                    </div>
                @endempty
            </div>
        </div>
        @if ($homepage = Pages::where('is_home', 1)->first())
            @if ($servicsection = $homepage->publishedSections->where('template', 'services')->first())
                @include('pages::public._section-services', ['section' => $servicsection])
            @endif
        @endif
        @include('contacts::public._contact-us-block', ['model' => $model])
    </div>
@endsection
