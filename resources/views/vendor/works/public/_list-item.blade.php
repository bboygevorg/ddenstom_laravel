<div class="swiper-slide">
    <a href="{{ $work->present()->image(345, null, ['quality' => config('croppa.quality')]) }}" data-fancybox="gallery" class="equipment_block">
        <span class="image_block">
            <img src="{{ $work->present()->image(345, null, ['quality' => config('croppa.quality')]) }}" srcset="{{ $work->present()->image(345, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $work->present()->image(345 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x' }}" alt="{{ $work->image?->alt_attribute }}" title="{{ $work->title }}" width="345" height="386"/>
        </span>
        <span class="name_block">{{ $work->title }}</span>
        <span class="description_block">{!! nl2br($work->summary) !!}</span>
    </a>
</div>