<div class="page_loader">
    <img src="{{ asset('css/images/loader.svg') }}" alt="" title="" width="129" height="80" />
</div>
<span class="page_bg">
    <span class="top_right" style="background-image: url({{ asset('css/images/decor/top_right.svg') }})"></span>
    <span class="middle_right" style="background-image: url({{ asset('css/images/decor/middle_right.svg') }})"></span>
    <span class="bottom_right" style="background-image: url({{ asset('css/images/decor/bottom_right.svg') }})"></span>
    <span class="top_left" style="background-image: url({{ asset('css/images/decor/top_left.svg') }})"></span>
    <span class="middle_left" style="background-image: url({{ asset('css/images/decor/middle_left.svg') }})"></span>
    <span class="bottom_left" style="background-image: url({{ asset('css/images/decor/bottom_left.svg') }})"></span>
</span>
<div class="header">
    <div class="header_top">
        <div class="page_container">
            <div class="hot_info">
                @if (config('typicms.' . config('app.locale') . '.working_time'))
                    <span
                        class="info_block icon_clock">{{ config('typicms.' . config('app.locale') . '.working_time') }}</span>
                @endif
                @if (config('typicms.' . config('app.locale') . '.address'))
                @if (TypiCMS::getPageLinkedToModule('contacts'))
                <a href="{{ url(TypiCMS::getPageLinkedToModule('contacts')->uri()) }}"
                class="info_block icon_pin">{{ config('typicms.' . config('app.locale') . '.address') }}</a>
                @else
                <a href="#"
                class="info_block icon_pin">{{ config('typicms.' . config('app.locale') . '.address') }}</a>
                @endif
                   
                @endif
                @if (config('typicms.phone_number'))
                    <a href="tel:{{ config('typicms.phone_number') }}"
                        class="info_block icon_phone">{{ config('typicms.phone_number') }}</a>
                @endif
                @if (config('typicms.whatsapp_phone_number'))
                    <a href="https://wa.me/{{ config('typicms.whatsapp_phone_number') }}"
                        class="info_block icon_whatsapp"
                        target="_blank">{{ config('typicms.whatsapp_phone_number') }}</a>
                @endif


            </div>
            @include('search::public._form')
            <button class="sign_btn contact_btn" aria-label="@lang('Make an appointment')">@lang('Make an appointment')</button>
        </div>
    </div>
    <div class="header_bottom">
        <div class="page_container">
            <div class="main_logo">
                @if (isset($page) && $page['is_home'] != '1')
                    <a href="{{ TypiCMS::homeUrl() }}">{{ TypiCMS::title() }}
                @endif
                <picture>
                    <source media="(min-width: 1025px)"
                        srcset="{{ Storage::url('settings/' . config('typicms.image')) }}" width="159"
                        height="66" />
                    <img src="{{ Storage::url('settings/' . config('typicms.footer_logo')) }}"
                        alt="{{ TypiCMS::title() }}" title="{{ TypiCMS::title() }}" width="64" height="28" />
                </picture>
                @if (isset($page) && $page['is_home'] != '1')
                    </a>
                @endif
            </div>
            <div class="menu_block">
                <div class="menu_inner">
                    @menu('header')
                </div>
            </div>
            <button class="menu_btn" aria-label="mobile menu">
                <span></span>
            </button>
        </div>
    </div>
</div>

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var autocompleteInput = document.getElementById('autocompleteInput');
            var resultsList = document.getElementById('autocompleteResultsList');
            var path = "{{ route($lang . '::search-autocomplete') }}";
            autocompleteInput.addEventListener('input', async function() {
                var searchTerm = autocompleteInput.value;
                resultsList.innerHTML = '';
                if (searchTerm.length > 2) {
                    try {
                        var response = await fetch(`${path}?term=${searchTerm}`, {
                            headers: {
                                'X-Fetch-Request': 'true',
                            },
                        });
                        var jsonResponse = await response.json();
                        var resultsArray = JSON.parse(jsonResponse);
                        if (resultsArray.results) {
                            resultsList.innerHTML = '';
                            resultsArray.results.forEach(function(result) {
                                var li = document.createElement('li');
                                var a = document.createElement('a');
                                a.href = result.uri;
                                a.textContent = result.title;
                                li.appendChild(a);
                                resultsList.appendChild(li);
                            });
                        }

                    } catch (error) {
                        console.error(error);
                    }
                }
            });
        });
    </script>
@endpush
