<li>
    <a href="{{ $promotion->uri() }}" class="promotion_block">
        <span class="image_block">
            <img src="{{ $promotion->present()->image(222, null, ['quality' => config('croppa.quality')]) }}" srcset="{{ $promotion->present()->image(222, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $promotion->present()->image(222 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x' }}" alt="{{ $promotion->title }}" title="{{ $promotion->title }}" width="222" height="222"/>
        </span>
        <span class="info_block">
            <span class="promotion_title">{{ $promotion->title }}</span>
            <span class="standard_text">{{ $promotion->short_title }}</span>
            <span class="btn_block">@lang('Learn more')</span>
        </span>
    </a>
</li>