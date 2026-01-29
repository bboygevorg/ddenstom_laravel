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
        <div class="gallery_section">
            <div class="page_container">
                <h1 class="section_title">{{ $page->title }}</h1>
                <div class="standard_text">{{ $page->sub_title }}</div>
                @if ($page->images->count() > 0)
                    <div class="gallery_list">
                        <ul>
                            @foreach ($page->images as $image)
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
                @endif
            </div>
        </div>
        @include('contacts::public._contact-us-block', ['model' => $page])
    </div>
@endsection
