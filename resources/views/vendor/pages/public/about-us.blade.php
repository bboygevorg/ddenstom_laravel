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
        <div class="about_section">
            <div class="page_container">
                <div class="section_head">
                    <h2 class="section_title">{{ $page->title }}</h2>
                    <div class="standard_text">{{ $page->sub_title }}</div>
                </div>

                <div class="page_row">
                    <div class="image_block">
                        <picture class="image_inner">
                            <source media="(min-width:480px)" width="530" height="530"
                                srcset="{{ $page->present()->image(530, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $page->present()->image(530 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x' }}">
                            <img src="{{ $page->present()->image(374, null, ['quality' => config('croppa.quality')]) }}"
                                width="374" height="374" alt="" title="" />
                        </picture>
                    </div>
                    <div class="info_block">
                        @empty(!$page->summary)
                            <div class="standard_text">{!! nl2br($page->summary) !!}</div>
                        @endempty
                        <ul class="stats_list">
                            @if (config('typicms.clients_count'))
                                <li>
                                    <div class="stat_count" data-start="1"
                                        data-count="{{ config('typicms.clients_count') }}"
                                        data-finish="+{{ config('typicms.clients_count') }}">1</div>
                                    <div class="stat_type">@lang('Clients')</div>
                                </li>
                            @endif
                            @if (config('typicms.doctors_count'))
                                <li>
                                    <div class="stat_count" data-start="1"
                                        data-count="{{ config('typicms.doctors_count') }}"
                                        data-finish="+{{ config('typicms.doctors_count') }}">1</div>
                                    <div class="stat_type">@lang('Doctors')</div>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
                @empty(!$page->body)
                    <div class="service_desc">{!! $page->present()->body !!}</div>
                @endempty
            </div>
        </div>
        @include('contacts::public._contact-us-block', ['model' => $page])
    </div>
@endsection
