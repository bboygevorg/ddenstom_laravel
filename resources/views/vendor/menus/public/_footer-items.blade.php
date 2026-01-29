<ul>
    <li>
        <a href="{{ $menulink->items->count() > 0 ? '#' : url($menulink->href) }}"
            @if ($menulink->target === '_blank') target="_blank" rel="noopener noreferrer" @endif>
            {{ $menulink->title }}
        </a>

    </li>
</ul>
