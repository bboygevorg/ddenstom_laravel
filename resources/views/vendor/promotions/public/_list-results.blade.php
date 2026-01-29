<ul class="promotion-list-results-list">
    @foreach ($items as $promotion)
        <li class="promotion-list-results-item">
            <a class="promotion-list-results-item-link" href="{{ $promotion->uri() }}" title="{{ $promotion->title }}">
                <span class="promotion-list-results-item-title">{{ $promotion->title }}</span>
            </a>
        </li>
    @endforeach
</ul>
