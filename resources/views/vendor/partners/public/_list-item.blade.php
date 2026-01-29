<div class="swiper-slide">
    <div class="partner_block">
        <img src="{{ $partner->present()->image(224, null, ['quality' => config('croppa.quality')]) }}" srcset="{{ $partner->present()->image(224, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $partner->present()->image(224 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x' }}" alt="{{ $partner->title }}" title="{{ $partner->title }}" width="224" height="170"/>
    </div>
</div>