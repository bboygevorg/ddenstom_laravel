<!DOCTYPE html>
<html lang="{{ config('app.locale') }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, viewport-fit=cover" />
    <title>@yield('title')</title>
    <meta name="description" content="@yield('description')" />
    <meta name="keywords" content="@yield('keywords')" />

    <meta property="og:site_name" content="{{ $websiteTitle }}" />
    <meta property="og:title" content="@yield('ogTitle')" />
    <meta property="og:description" content="@yield('description')" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ URL::full() }}" />
    <meta property="og:image" content="@yield('ogImage')" />
    <meta name="twitter:card" content="summary_large_image" />

    @include('core::public._favicons')
    @stack('css')
</head>

<body class="body-{{ $lang }} @yield('bodyClass') @if ($navbar) has-navbar @endif"
    id="top">


    @section('site-header')
        @include('core::public._site_header')
    @show

    @yield('content')

    @if(!View::hasSection('showfutter'))
        @section('site-footer')
            @include('core::public._site_footer')
        @show
    @endif

    @can('see unpublished items')
        @if (request('preview'))
            <script src="{{ asset('js/previewmode.js') }}"></script>
        @endif
    @endcan

    @stack('js')
    @stack('template')
    @stack('notification')
    
{!!  GoogleReCaptchaV3::init() !!}
</body>

</html>
