<div class="swiper-slide">
    <div class="page_row">
        <div class="info_block">
            <span class="sale_sticker">{{ $slide->sticker_tag }}</span>
            <div class="section_title">{{ $slide->sticker_title }}</div>
            <div class="section_subtitle">{{ $slide->title }}</div>
            <div class="description_block"> {!! nl2br($slide->body) !!}</div>
            @if($slide->url)
            <div class="btn_block"><a href="{{ $slide->present()->url }}" class="primary_btn">@lang('Learn more')</a></div>
            @endif
        </div>
        <div class="image_block">
            <picture>
                <source media="(min-width:1025px)" width="709" height="705"
                    srcset="{{ $slide->present()->image(709, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $slide->present()->image(709 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x' }}">
                <source media="(min-width:480px)" width="480" height="478"
                    srcset="{{ $slide->present()->image(480, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $slide->present()->image(480 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x' }}">
                <img src="{{ $slide->present()->image(244, null, ['quality' => config('croppa.quality')]) }}"
                    width="244" height="202" alt="" title="{{ $slide->present()->title_attribute }}" />
                <!--size x2-->
            </picture>
        </div>
    </div>
</div>
