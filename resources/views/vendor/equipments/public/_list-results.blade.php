<ul class="equipment-list-results-list">
    @foreach ($items as $equipment)
        <li class="equipment-list-results-item">
            <a class="equipment-list-results-item-link" href="{{ $equipment->uri() }}" title="{{ $equipment->title }}">
                <span class="equipment-list-results-item-title">{{ $equipment->title }}</span>
            </a>
        </li>
    @endforeach
</ul>
