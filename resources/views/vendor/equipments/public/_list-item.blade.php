<li>
    <a href="{{ $equipment->present()->image(345, null, ['quality' => config('croppa.quality')]) }}"
        data-fancybox="gallery" class="equipment_block">
        <span class="image_block">
            <img src="{{ $equipment->present()->image(345, null, ['quality' => config('croppa.quality')]) }}"
                srcset="{{ $equipment->present()->image(345, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $equipment->present()->image(345 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x' }}"
                alt="{{ $equipment->image?->alt_attribute }}" title="{{ $equipment->title }}" width="345"
                height="386" />
        </span>
        <span class="name_block">{{ $equipment->title }}</span>
        @empty(!$equipment->summary)
            <span class="description_block">{!! nl2br($equipment->summary) !!}</span>
        @endempty
    </a>
</li>
