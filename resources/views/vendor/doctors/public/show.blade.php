@extends('core::public.master')

@section('title', $model->title . ' – ' . __('Doctors') . ' – ' . $websiteTitle)
@section('ogTitle', $model->title)
@section('description', $model->summary)
@section('ogImage', $model->present()->ogImage())
@section('bodyClass', 'body-doctors body-doctor-' . $model->id . ' body-page body-page-' . $page->id)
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
        <div class="about_doctor">
            <div class="page_container">
                <div class="page_row">
                    <div class="image_block">
                        <img src="{{ $model->present()->image(467, null, ['quality' => config('croppa.quality')]) }}"
                            srcset="{{ $model->present()->image(467, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $model->present()->image(467 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x' }}"
                            alt="" title="" width="467" height="467" />
                    </div>
                    <div class="info_block">
                        <h1 class="section_title">{{ $model->title }}</h1>
                        <div class="detail_block">{{ $model->work_position }}</div>
                        <div class="detail_block">{{ $model->sub_title }}</div>
                        <button class="primary_btn contact_btn" aria-label="@lang('Make an appointment')">@lang('Make an appointment')</button>
                        @empty(!$model->body)
                        <div class="detail_block">@lang('Education')</div>
                            <div class="description_block">{!! $model->present()->body !!}</div>
                        @endempty
                    </div>
                </div>
            </div>
        </div>
        @if ($model->images->count() > 0)
            <div class="guaranty_section">
                <div class="page_container">
                    <h3 class="small_subtitle">@lang('Gallery')</h3>
                    <div class="standard_text">@lang('Gallery sub title')</div>
                    <div class="gallery_list">
                        <ul>
                            @foreach ($model->images as $image)
                                <li>
                                    <a href="{{ $image->present()->image(345, null, ['quality' => config('croppa.quality')]) }}"
                                        data-fancybox="gallery_images" aria-label="gallery image {{ $loop->iteration }}">
                                        <img src="{{ $image->present()->image(345, null, ['quality' => config('croppa.quality')]) }}"
                                            srcset="{{ $image->present()->image(345, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $image->present()->image(345 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x' }}"
                                            alt="" title="" width="345" height="184" />
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif
        @if ($model->videos->count() > 0)
        <div class="lets_start">
            <div class="page_container">
                <div class="inner_container">
                    <div class="info_block">
                        <h2 class="section_title">@lang('Video Title')</h2>
                        <div class="section_subtitle">@lang('Video sub title')</div>
                    </div>
                    @foreach ($model->videos as $videos)
                    <div class="btn_block">
                        <a href="{{ Storage::url($videos->path) }}" class="primary_btn" data-fancybox="video_blog">@lang('View')</a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
        @if (isset($model->certificates) && $model->certificates->count() > 0)
            <div class="property_section">
                <div class="page_container">
                    <h2 class="section_title">@lang("Doctor's certificates")</h2>
                    <div class="section_subtitle">@lang("Doctor's certificates sub title")</div>
                    <div class="equipments_slider">
                        <div class="swiper-wrapper">
                            @foreach ($model->certificates as $item)
                                <div class="swiper-slide">
                                    <a href="{{ $item->present()->image(345, null, ['quality' => config('croppa.quality')]) }}"
                                        data-fancybox="certificates" class="equipment_block">
                                        <span class="image_block">
                                            <img src="{{ $item->present()->image(345, null, ['quality' => config('croppa.quality')]) }}"
                                                srcset="{{ $item->present()->image(345, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $item->present()->image(345 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x' }}"
                                                alt="{{ $item->image?->alt_attribute }}" title="{{ $item->title }}"
                                                width="345" height="386" />
                                        </span>
                                        <span class="name_block">{{ $item->title }}</span>
                                        @empty(!$item->summary)
                                            <span class="description_block">{!! nl2br($item->summary) !!}</span>
                                        @endempty
                                    </a>
                                </div>
                            @endforeach
                        </div>
                        @if ($model->certificates->count() > 4)
                        <button class="swiper-prev icon_left" aria-label="previous slide"></button>
                        <button class="swiper-next icon_right" aria-label="next slide"></button>
                        @endif
                    </div>
                </div>
            </div>
        @endif
        @if (
            ($doctors = Doctors::published()->take(4)->order()->get()) and
                $doctors->count() > 0)
            <div class="doctors_section">
                <div class="page_container">
                    <h2 class="small_subtitle">@lang('Our doctors')</h2>
                    <div class="standard_text">@lang('Our doctors sub title')</div>
                    <div class="doctors_slider">
                        @include('doctors::public._list-home', ['items' => $doctors])
                    </div>
                </div>
            </div>
        @endif
        @include('contacts::public._contact-us-block', ['model' => $model])

    </div>
@endsection
