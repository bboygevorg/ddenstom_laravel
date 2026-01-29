<button class="back_to_top" aria-label="@lang('To top')">@lang('To top')</button>
<div class="footer">
    <div class="footer_top">
        <picture>
            <source media="(min-width:1441px)" width="1920" height="293"
                srcset="{{ asset('img/footer_bg1920.jpg') }} 1x, {{ asset('img/footer_bg1920@2x.jpg') }} 2x">
            <source media="(min-width:1025px)" width="1440" height="293"
                srcset="{{ asset('img/footer_bg1440.jpg') }} 1x, {{ asset('img/footer_bg1440@2x.jpg') }} 2x">
            <source media="(min-width:769px)" width="1024" height="293"
                srcset="{{ asset('img/footer_bg1024.jpg') }} 1x, {{ asset('img/footer_bg1024@2x.jpg') }} 2x">
            <source media="(min-width:480px)" width="768" height="350"
                srcset="{{ asset('img/footer_bg768@2x.jpg') }}">

            <img class="footer_image" src="{{ asset('img/footer_bg425@2x.jpg') }}" width="420" height="350"
                alt="" title="" />
        </picture>
        <div class="page_container">
            <div class="left_col">
                <div class="logo_block">
                    <img src="{{ Storage::url('settings/' . config('typicms.footer_logo')) }}"
                        srcset="{{ Storage::url('settings/' . config('typicms.footer_logo')) }} 1x, {{ Storage::url('settings/' . config('typicms.footer_logo')) }} 2x"
                        alt="" title="" width="164" height="68" />
                </div>

                <div class="slogan_block">{{ TypiCMS::baseline() }}</div>
                @menu('social')
            </div>
            @menu('footer')
        </div>
    </div>
    <div class="footer_middle">
        <div class="page_container">
            @if (config('typicms.footer_short_text'))
                <div class="services_info">{!! nl2br(config('typicms.footer_short_text')) !!}</div>
            @endif
            @if (config('typicms.privacy_url'))
                <ul class="policy_menu">
                    <li><a href="{{ config('typicms.privacy_url') }}" target="_blank">@lang('Privacy Policy')</a></li>
                </ul>
            @endif
            <div class="payment_methods">
                <img src="{{ asset('img/payment/Visa.svg') }}" alt="" title="" width="35"
                    height="24" />
                <img src="{{ asset('img/payment/Mastercard.svg') }}" alt="" title="" width="35"
                    height="24" />
                <img src="{{ asset('img/payment/Maestro.svg') }}" alt="" title="" width="35"
                    height="24" />
                <img src="{{ asset('img/payment/PayPal.svg') }}" alt="" title="" width="35"
                    height="24" />
                <img src="{{ asset('img/payment/GooglePay.svg') }}" alt="" title="" width="35"
                    height="24" />
                <img src="{{ asset('img/payment/ApplePay.svg') }}" alt="" title="" width="35"
                    height="24" />
            </div>
        </div>
    </div>
    @if (Blocks::render('footer_long_text'))
        <div class="footer_bottom">
            <div class="page_container">
                <div class="copyrights">
                     @block('footer_long_text')
                </div>
            </div>
        </div>
    @endif
</div>
