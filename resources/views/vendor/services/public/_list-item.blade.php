<li>
    <a href="{{ $service->uri() }}" class="service_block">
        <span class="image_block">
            <picture>
                <source media="(min-width:480px)" width="345" height="238"
                    srcset="{{ $service->present()->image(345, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $service->present()->image(345 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x' }}">
                <img src="{{ $service->present()->image(374, null, ['quality' => config('croppa.quality')]) }}"
                    width="178" height="123" alt="{{ $service->image?->alt_attribute }}"
                    title="{{ $service->title }}" /> <!--size x2-->
            </picture>
        </span>
        <span class="service_name">{{ $service->title }}</span>
        <span class="description_block">{!! nl2br($service->summary) !!}</span>
        <span class="service_link">@lang('Learn more')</span>
    </a>
    @if (@$loop->last && isset($action) && $items->count() > 7)
    <div class="actions_block">
        @if (TypiCMS::getPageLinkedToModule('services'))
            <a href="{{ url(TypiCMS::getPageLinkedToModule('services')->uri()) }}">@lang('All services')</a>
        @endif
        @if (TypiCMS::getPageLinkedToModule('contacts'))
            <a href="{{ url(TypiCMS::getPageLinkedToModule('contacts')->uri()) }}">@lang('Contact us')</a>
        @endif
    </div>
@endif
</li>
